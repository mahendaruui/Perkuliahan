<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use App\Application\Service\GlobalExceptionHandler;
use App\Application\Service\TransferService;
use App\Domain\Exception\AkunTerkunciException;
use App\Domain\Exception\BatasHarianTerlampauiException;
use App\Domain\Exception\DomainExceptionBase;
use App\Domain\Exception\SaldoTidakCukupException;
use App\Domain\Exception\TransferDanaException;
use App\Domain\Model\ProfilPengguna;
use App\Domain\Model\RekeningBank;
use App\Infrastructure\Exception\KoneksiGatewayException;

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

function expectException(string $label, string $expectedClass, callable $aksi): ?Throwable
{
    try {
        $aksi();
        check($label, false);
        return null;
    } catch (Throwable $e) {
        check($label, $e instanceof $expectedClass);
        return $e;
    }
}

echo "PRAKTIKUM 10 — TES EXCEPTION HANDLING & ROBUST ERROR FLOW\n";
echo str_repeat('=', 60), "\n";

echo "\n1. Fail-Fast & Hierarki Throwable (RekeningBank)\n";
$rek = new RekeningBank('UUI-001', 'Cut Meurah Intan', 2_000_000.0, batasHarian: 1_500_000.0);
$rek->tarik(500_000.0);
check('tarik() mengurangi saldo menjadi Rp 1.500.000', abs($rek->getSaldo() - 1_500_000.0) < 0.01);
check('akumulasi harian tercatat Rp 500.000', abs($rek->getAkumulasiHariIni() - 500_000.0) < 0.01);

$errLimit = expectException(
    'melebihi sisa limit harian melempar BatasHarianTerlampauiException',
    BatasHarianTerlampauiException::class,
    static fn () => $rek->tarik(1_100_000.0),
);
check('BatasHarianTerlampauiException mewarisi DomainExceptionBase & RuntimeException', $errLimit instanceof DomainExceptionBase && $errLimit instanceof RuntimeException);

$rek2 = new RekeningBank('UUI-002', 'Teuku Rayhan', 800_000.0, batasHarian: 5_000_000.0);
$errSaldo = expectException(
    'tarik melebihi saldo melempar SaldoTidakCukupException',
    SaldoTidakCukupException::class,
    static fn () => $rek2->tarik(1_200_000.0),
);
check('SaldoTidakCukupException menyimpan kekurangan Rp 400.000', $errSaldo instanceof SaldoTidakCukupException && abs($errSaldo->kekurangan() - 400_000.0) < 0.01);

expectException(
    'nominal <= 0 melempar InvalidArgumentException (LogicException)',
    InvalidArgumentException::class,
    static fn () => $rek2->tarik(0.0),
);
expectException(
    'saldo awal negatif ditolak saat konstruksi',
    InvalidArgumentException::class,
    static fn () => new RekeningBank('UUI-X', 'Invalid', -100.0),
);

$rek2->kunci();
expectException(
    'rekening terkunci melempar AkunTerkunciException',
    AkunTerkunciException::class,
    static fn () => $rek2->tarik(10_000.0),
);

echo "\n2. PHP 8.0+ Throw Expression (ProfilPengguna)\n";
$profil = ProfilPengguna::dariArray(['username' => 'zulfa', 'email' => 'zulfa@uui.ac.id', 'tier' => 'vip']);
check('diskonTier() VIP = 0.20', abs($profil->diskonTier() - 0.20) < 0.0001);
expectException(
    'dariArray() tanpa username memicu InvalidArgumentException via ?? throw',
    InvalidArgumentException::class,
    static fn () => ProfilPengguna::dariArray(['email' => 'a@b.com']),
);
expectException(
    'dariArray() tanpa email memicu InvalidArgumentException via ?? throw',
    InvalidArgumentException::class,
    static fn () => ProfilPengguna::dariArray(['username' => 'budi']),
);
expectException(
    'diskonTier() tier tidak dikenal memicu DomainException via match throw',
    DomainException::class,
    static fn () => (new ProfilPengguna('budi', 'budi@uui.ac.id', 'GOLD'))->diskonTier(),
);

echo "\n3. Try-Catch-Finally, Multi-Catch, Non-Capturing & Chaining\n";
$sumber = new RekeningBank('UUI-A', 'Zulfa', 3_000_000.0, batasHarian: 5_000_000.0);
$tujuan = new RekeningBank('UUI-B', 'Siti', 500_000.0);
$service = new TransferService();

$resOk = $service->prosesTransferLokal($sumber, $tujuan, 1_000_000.0);
check('prosesTransferLokal() sukses memindahkan Rp 1.000.000', $resOk['status'] === 'SUKSES' && abs($tujuan->getSaldo() - 1_500_000.0) < 0.01);
check('finally melepaskan lock meskipun try mengeksekusi return', !$service->isLockAktif() && count($service->riwayatCleanup()) === 1);

$resLimit = $service->prosesTransferLokal($sumber, $tujuan, 4_500_000.0);
check('multi-catch menangkap BatasHarianTerlampauiException', $resLimit['status'] === 'DITOLAK' && $resLimit['kode'] === 'BATAS_HARIAN_TERLAMPAUI');
check('finally tetap melepas lock saat multi-catch return', !$service->isLockAktif());

$sumberKecil = new RekeningBank('UUI-C', 'Fajar', 100_000.0, batasHarian: 5_000_000.0);
$resSaldo = $service->prosesTransferLokal($sumberKecil, $tujuan, 250_000.0);
check('multi-catch menangkap SaldoTidakCukupException', $resSaldo['status'] === 'DITOLAK' && $resSaldo['kode'] === 'SALDO_TIDAK_CUKUP');

$tujuan->kunci();
$resTerkunci = $service->prosesTransferLokal($sumber, $tujuan, 100_000.0);
check('non-capturing catch menangani AkunTerkunciException', $resTerkunci['status'] === 'TERKUNCI' && $resTerkunci['kode'] === 'AKUN_TERKUNCI');

$saldoSebelumGateway = $sumber->getSaldo();
$errChain = expectException(
    'transferAntarBank() saat gateway down melempar TransferDanaException',
    TransferDanaException::class,
    static fn () => $service->transferAntarBank($sumber, 'BSI', 200_000.0, simulasiGatewayDown: true),
);
check('exception chaining menyimpan KoneksiGatewayException di getPrevious()', $errChain?->getPrevious() instanceof KoneksiGatewayException);
check('saldo sumber di-rollback saat transfer antar-bank gagal', abs($sumber->getSaldo() - $saldoSebelumGateway) < 0.01);
check('finally tetap melepas lock meski transferAntarBank melempar exception', !$service->isLockAktif());

echo "\n4. GlobalExceptionHandler (OWASP Produksi vs Debug)\n";
$prodHandler = new GlobalExceptionHandler(modeProduksi: true);
$debugHandler = new GlobalExceptionHandler(modeProduksi: false);

$fatalTeknis = new TransferDanaException('Transfer gagal.', 503, new KoneksiGatewayException('tcp://10.20.1.8:8443 secret=XYZ'));
$hasilProd = $prodHandler->tangani($fatalTeknis);
$hasilDebug = $debugHandler->tangani($fatalTeknis);

check('log internal menyimpan rantai penyebab lengkap', str_contains($hasilProd['log_internal'], 'CAUSED BY') && str_contains($hasilProd['log_internal'], 'secret=XYZ'));
check('mode produksi menyembunyikan detail KoneksiGatewayException', !str_contains(json_encode($hasilProd['respon'], JSON_THROW_ON_ERROR), 'secret=XYZ'));
check('mode debug menampilkan caused_by untuk developer', ($hasilDebug['respon']['caused_by'] ?? '') !== '');

$runtimeAsing = new RuntimeException('Detail koneksi DB internal: password=rahasia');
$hasilRuntimeProd = $prodHandler->tangani($runtimeAsing);
check('error non-domain di produksi di-mask menjadi INTERNAL_ERROR HTTP 500', $hasilRuntimeProd['status_http'] === 500 && $hasilRuntimeProd['respon']['kode'] === 'INTERNAL_ERROR' && !str_contains($hasilRuntimeProd['respon']['pesan'], 'rahasia'));

echo "\n", str_repeat('-', 60), "\n";
echo "HASIL: {$lulus} lulus, {$gagal} gagal\n";

exit($gagal === 0 ? 0 : 1);
