<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use App\Application\Service\KalkulatorPajakService;
use App\Application\Service\TransaksiPipelineService;
use App\Domain\Diskon\DiskonFlashSale;
use App\Domain\Diskon\DiskonMemberReguler;
use App\Domain\Diskon\DiskonStrategyInterface;
use App\Domain\Diskon\TanpaDiskon;
use App\Domain\Model\Pesanan;
use App\Domain\Notification\NotifierInterface;
use App\Domain\Payment\PaymentProcessorInterface;
use App\Domain\Perangkat\BisaCetakDokumen;
use App\Domain\Perangkat\BisaFaksimili;
use App\Domain\Perangkat\BisaPindaiDokumen;
use App\Infrastructure\Notification\EmailNotifier;
use App\Infrastructure\Notification\WhatsAppNotifier;
use App\Infrastructure\Payment\QrisPaymentProcessor;
use App\Infrastructure\Payment\TransferBankPaymentProcessor;
use App\Infrastructure\Perangkat\MesinFotokopiMultifungsi;
use App\Infrastructure\Perangkat\PrinterRumahan;
use App\Infrastructure\Printing\InvoicePdfPrinter;

$lulus = 0;
$gagal = 0;

function check(string $label, bool $kondisi): void
{
    global $lulus, $gagal;

    if ($kondisi) {
        $lulus++;
        echo "  PASS  {$label}\n";
        return;
    }

    $gagal++;
    echo "  FAIL  {$label}\n";
}

function expectException(string $label, string $expectedClass, callable $aksi): void
{
    try {
        $aksi();
        check($label, false);
    } catch (Throwable $e) {
        check($label, $e instanceof $expectedClass);
    }
}

echo "PRAKTIKUM 13 — TES PRINSIP SOLID\n";
echo str_repeat('=', 56), "\n";

// 1. SRP: Pesanan, KalkulatorPajakService, InvoicePdfPrinter
echo "\nSingle Responsibility Principle (SRP)\n";
$pesanan = new Pesanan('INV-001', 'Cut Meurah Intan', '081234567890', 500_000.0);
$kalkulator = new KalkulatorPajakService();
$printer = new InvoicePdfPrinter();

$pajak = $kalkulator->hitungPpn($pesanan->subtotal);
check('PPN 11% dari 500.000 = 55.000', abs($pajak - 55_000.0) < 0.01);
check('InvoicePdfPrinter merender nomor pesanan dan total', str_contains($printer->render($pesanan, $pajak), 'INV-001') && str_contains($printer->render($pesanan, $pajak), '555.000'));
expectException('subtotal negatif pada Pesanan ditolak', InvalidArgumentException::class, static fn () => new Pesanan('INV-X', 'Budi', '081', -100.0));
expectException('persen pajak > 1.0 ditolak', InvalidArgumentException::class, static fn () => $kalkulator->hitungPpn(100_000.0, 1.5));

// 2. OCP: DiskonStrategyInterface
echo "\nOpen/Closed Principle (OCP)\n";
check('TanpaDiskon mengembalikan 0', abs((new TanpaDiskon())->hitungDiskon(500_000.0) - 0.0) < 0.01);
check('DiskonMemberReguler 5% dari 500.000 = 25.000', abs((new DiskonMemberReguler())->hitungDiskon(500_000.0) - 25_000.0) < 0.01);
check('DiskonFlashSale 20% dari 500.000 = 100.000', abs((new DiskonFlashSale())->hitungDiskon(500_000.0) - 100_000.0) < 0.01);

// Strategi baru tanpa menyentuh kode lama
$diskonMahasiswa = new class implements DiskonStrategyInterface {
    public function namaStrategi(): string
    {
        return 'Diskon Mahasiswa (10%)';
    }

    public function hitungDiskon(float $subtotal): float
    {
        return $subtotal * 0.10;
    }
};
check('strategi diskon baru dapat ditambahkan tanpa ubah kode eksisting', abs($diskonMahasiswa->hitungDiskon(200_000.0) - 20_000.0) < 0.01);

// 3. ISP & LSP
echo "\nInterface Segregation & Liskov Substitution (ISP/LSP)\n";
$rumahan = new PrinterRumahan();
$kantor = new MesinFotokopiMultifungsi();

check('PrinterRumahan mengimplementasikan BisaCetakDokumen', $rumahan instanceof BisaCetakDokumen);
check('PrinterRumahan tidak dipaksa mengimplementasikan scan/fax', !($rumahan instanceof BisaPindaiDokumen) && !($rumahan instanceof BisaFaksimili));
check('MesinFotokopiMultifungsi mengimplementasikan cetak, scan, dan fax', $kantor instanceof BisaCetakDokumen && $kantor instanceof BisaPindaiDokumen && $kantor instanceof BisaFaksimili);

$ujiCetak = static fn (BisaCetakDokumen $p): string => $p->cetak('Dokumen.pdf');
check('LSP: kedua printer dapat mensubstitusi BisaCetakDokumen', str_contains($ujiCetak($rumahan), 'Dokumen.pdf') && str_contains($ujiCetak($kantor), 'Dokumen.pdf'));

// 4. DIP & TransaksiPipelineService
echo "\nDependency Inversion Principle (DIP) & Checkout Pipeline\n";
$wa = new WhatsAppNotifier();
$pipeline = new TransaksiPipelineService(
    diskonStrategy: new DiskonFlashSale(),
    paymentProcessor: new QrisPaymentProcessor(),
    notifier: $wa,
);
$hasil = $pipeline->selesaikanTransaksi($pesanan);

// Subtotal 500.000 - Diskon 20% (100.000) = 400.000 + PPN 11% (44.000) = 444.000
check('diskon Flash Sale 20% = 100.000', abs($hasil['diskon'] - 100_000.0) < 0.01);
check('PPN 11% setelah diskon = 44.000', abs($hasil['pajak'] - 44_000.0) < 0.01);
check('total bayar akhir = 444.000', abs($hasil['total_bayar'] - 444_000.0) < 0.01);
check('pembayaran QRIS berhasil dan notifikasi WhatsApp tercatat', $hasil['pembayaran_sukses'] === true && $hasil['notifikasi_terkirim'] === true && count($wa->riwayatTerkirim()) === 1);

// Mengganti implementasi tanpa ubah TransaksiPipelineService
$email = new EmailNotifier();
$pipelineEmail = new TransaksiPipelineService(
    diskonStrategy: new DiskonMemberReguler(),
    paymentProcessor: new TransferBankPaymentProcessor(),
    notifier: $email,
);
$hasilEmail = $pipelineEmail->selesaikanTransaksi(new Pesanan('INV-002', 'Siti', 'siti@uui.ac.id', 1_000_000.0));
check('substitusi TransferBank + EmailNotifier berjalan mulus', $hasilEmail['metode_pembayaran'] === 'Transfer Bank VA' && $hasilEmail['kanal_notifikasi'] === 'Email' && count($email->riwayatTerkirim()) === 1);

// Pengujian dengan Mock/Stub berkat DIP
$paymentGagal = new class implements PaymentProcessorInterface {
    public function namaMetode(): string
    {
        return 'Mock Gateway Gagal';
    }

    public function bayar(float $nominal): bool
    {
        return false;
    }
};
$spyNotifier = new class implements NotifierInterface {
    public int $jumlahPanggil = 0;

    public function kanal(): string
    {
        return 'Spy';
    }

    public function kirimNotifikasi(string $tujuan, string $pesan): bool
    {
        $this->jumlahPanggil++;
        return true;
    }
};

$pipelineGagal = new TransaksiPipelineService(
    diskonStrategy: new TanpaDiskon(),
    paymentProcessor: $paymentGagal,
    notifier: $spyNotifier,
);
expectException('pembayaran gagal memicu RuntimeException', RuntimeException::class, static fn () => $pipelineGagal->selesaikanTransaksi($pesanan));
check('notifikasi tidak dikirim ketika pembayaran gagal', $spyNotifier->jumlahPanggil === 0);

echo PHP_EOL, str_repeat('-', 56), PHP_EOL;
echo "HASIL: {$lulus} lulus, {$gagal} gagal\n";

exit($gagal > 0 ? 1 : 0);
