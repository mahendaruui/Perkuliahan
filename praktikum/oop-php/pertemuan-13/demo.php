<?php

declare(strict_types=1);

require __DIR__ . '/src/autoload.php';

use App\Application\Service\KalkulatorPajakService;
use App\Application\Service\TransaksiPipelineService;
use App\Domain\Diskon\DiskonFlashSale;
use App\Domain\Diskon\DiskonMemberReguler;
use App\Domain\Model\Pesanan;
use App\Domain\Perangkat\BisaCetakDokumen;
use App\Infrastructure\Notification\EmailNotifier;
use App\Infrastructure\Notification\WhatsAppNotifier;
use App\Infrastructure\Payment\QrisPaymentProcessor;
use App\Infrastructure\Payment\TransferBankPaymentProcessor;
use App\Infrastructure\Perangkat\MesinFotokopiMultifungsi;
use App\Infrastructure\Perangkat\PrinterRumahan;
use App\Infrastructure\Printing\InvoicePdfPrinter;

const LEBAR = 66;

function judul(string $teks): void
{
    echo PHP_EOL, str_repeat('=', LEBAR), PHP_EOL;
    echo $teks, PHP_EOL;
    echo str_repeat('=', LEBAR), PHP_EOL;
}

function subjudul(string $teks): void
{
    echo PHP_EOL, $teks, PHP_EOL;
    echo str_repeat('-', LEBAR), PHP_EOL;
}

function rupiah(float $nilai): string
{
    return 'Rp ' . number_format($nilai, 0, ',', '.');
}

function demoSrp(): void
{
    judul('PRAKTIKUM 13 · PRINSIP DESAIN SOLID');
    echo "Kasus 1 — Single Responsibility Principle (SRP)\n";

    $pesanan = new Pesanan('INV-2026-001', 'Cut Meurah Intan', '081234567890', 500_000.0);
    $kalkulator = new KalkulatorPajakService();
    $printer = new InvoicePdfPrinter();

    $pajak = $kalkulator->hitungPpn($pesanan->subtotal);
    $invoice = $printer->render($pesanan, $pajak);

    echo 'Nomor Pesanan : ', $pesanan->nomorPesanan, PHP_EOL;
    echo 'Subtotal      : ', rupiah($pesanan->subtotal), PHP_EOL;
    echo 'PPN (11%)     : ', rupiah($pajak), PHP_EOL;
    echo 'Hasil Render  : ', $invoice, PHP_EOL;
}

function demoIsp(): void
{
    judul('KASUS 2 — INTERFACE SEGREGATION & LISKOV SUBSTITUTION (ISP/LSP)');

    $cetakDokumen = static function (BisaCetakDokumen $perangkat, string $dokumen): void {
        echo '  ', $perangkat->cetak($dokumen), PHP_EOL;
    };

    $rumahan = new PrinterRumahan();
    $kantor = new MesinFotokopiMultifungsi();

    subjudul('Substitusi BisaCetakDokumen (LSP)');
    $cetakDokumen($rumahan, 'KRS_Semester_4.pdf');
    $cetakDokumen($kantor, 'KRS_Semester_4.pdf');

    subjudul('Kemampuan tambahan MesinFotokopiMultifungsi');
    echo '  ', $kantor->scan('Transkrip_Nilai.pdf'), PHP_EOL;
    echo '  ', $kantor->fax('0651-123456', 'Surat_Tugas.pdf'), PHP_EOL;
}

function demoPipeline(): void
{
    judul('KASUS 3 — CHECKOUT PIPELINE (OCP & DIP)');

    $pesanan1 = new Pesanan('ORD-101', 'Teuku Iskandar', '08119876543', 500_000.0);
    $waNotifier = new WhatsAppNotifier();
    $pipeline1 = new TransaksiPipelineService(
        diskonStrategy: new DiskonFlashSale(),
        paymentProcessor: new QrisPaymentProcessor(),
        notifier: $waNotifier,
    );

    $hasil1 = $pipeline1->selesaikanTransaksi($pesanan1);

    subjudul('Skenario A: Flash Sale (20%) + QRIS + WhatsApp');
    echo 'Pelanggan     : ', $hasil1['pelanggan'], PHP_EOL;
    echo 'Strategi      : ', $hasil1['strategi_diskon'], PHP_EOL;
    echo 'Subtotal      : ', rupiah($hasil1['subtotal']), PHP_EOL;
    echo 'Diskon        : ', rupiah($hasil1['diskon']), PHP_EOL;
    echo 'PPN (11%)     : ', rupiah($hasil1['pajak']), PHP_EOL;
    echo 'Total Bayar   : ', rupiah($hasil1['total_bayar']), PHP_EOL;
    echo 'Pembayaran    : ', $hasil1['metode_pembayaran'], ' (SUKSES)', PHP_EOL;
    echo 'Notifikasi    : ', $waNotifier->riwayatTerkirim()[0]['pesan'], PHP_EOL;
    echo 'Dokumen       : ', $hasil1['invoice'], PHP_EOL;

    // Ekstensi tanpa mengubah TransaksiPipelineService (OCP + DIP)
    $pesanan2 = new Pesanan('ORD-102', 'Siti Nurhaliza', 'siti@kampus.ac.id', 1_000_000.0);
    $emailNotifier = new EmailNotifier();
    $pipeline2 = new TransaksiPipelineService(
        diskonStrategy: new DiskonMemberReguler(),
        paymentProcessor: new TransferBankPaymentProcessor(),
        notifier: $emailNotifier,
    );

    $hasil2 = $pipeline2->selesaikanTransaksi($pesanan2);

    subjudul('Skenario B: Member Reguler (5%) + Transfer Bank VA + Email');
    echo 'Pelanggan     : ', $hasil2['pelanggan'], PHP_EOL;
    echo 'Strategi      : ', $hasil2['strategi_diskon'], PHP_EOL;
    echo 'Total Bayar   : ', rupiah($hasil2['total_bayar']), PHP_EOL;
    echo 'Pembayaran    : ', $hasil2['metode_pembayaran'], ' (SUKSES)', PHP_EOL;
    echo 'Notifikasi    : ', $emailNotifier->riwayatTerkirim()[0]['pesan'], PHP_EOL;
    echo 'Dokumen       : ', $hasil2['invoice'], PHP_EOL;
}

$mode = $argv[1] ?? 'semua';

match ($mode) {
    'srp' => demoSrp(),
    'isp' => demoIsp(),
    'pipeline' => demoPipeline(),
    default => (static function (): void {
        demoSrp();
        demoIsp();
        demoPipeline();
    })(),
};
