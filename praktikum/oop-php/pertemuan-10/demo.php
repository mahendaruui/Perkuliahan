<?php

declare(strict_types=1);

require __DIR__ . '/src/autoload.php';

use App\Application\Service\GlobalExceptionHandler;
use App\Application\Service\TransferService;
use App\Domain\Exception\AkunTerkunciException;
use App\Domain\Exception\BatasHarianTerlampauiException;
use App\Domain\Exception\SaldoTidakCukupException;
use App\Domain\Exception\TransferDanaException;
use App\Domain\Model\ProfilPengguna;
use App\Domain\Model\RekeningBank;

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

function demoPerbankan(): void
{
    judul('PRAKTIKUM 10 · EXCEPTION HANDLING & ROBUST ERROR FLOW');
    echo "Kasus 1 — Fail-Fast & Custom Domain Exceptions (RekeningBank)\n";

    $rekening = new RekeningBank('UUI-ACC-1024', 'Cut Meurah Intan', 2_000_000.0, batasHarian: 1_500_000.0);
    echo 'Saldo awal      : ', rupiah($rekening->getSaldo()), PHP_EOL;

    // 1. Penarikan valid
    $rekening->tarik(500_000.0);
    echo 'Tarik Rp 500rb  : OK (sisa saldo ', rupiah($rekening->getSaldo()), ')', PHP_EOL;

    // 2. Melampaui batas harian (sisa limit 1.000.000)
    try {
        $rekening->tarik(1_200_000.0);
    } catch (BatasHarianTerlampauiException $e) {
        echo 'Limit harian    : [', $e->kodeError(), '] ', $e->getMessage(), PHP_EOL;
    }

    // 3. Saldo tidak cukup (pakai rekening dengan batas harian longgar)
    $rekeningB = new RekeningBank('UUI-ACC-2048', 'Teuku Rayhan', 1_000_000.0, batasHarian: 10_000_000.0);
    try {
        $rekeningB->tarik(1_500_000.0);
    } catch (SaldoTidakCukupException $e) {
        echo 'Saldo kurang    : [', $e->kodeError(), '] ', $e->getMessage(), PHP_EOL;
        echo '  Kekurangan    : ', rupiah($e->kekurangan()), PHP_EOL;
    }

    // 4. Akun terkunci
    $rekeningB->kunci();
    try {
        $rekeningB->tarik(100_000.0);
    } catch (AkunTerkunciException $e) {
        echo 'Akun diblokir   : [', $e->kodeError(), '] ', $e->getMessage(), PHP_EOL;
    }
}

function demoEkspresi(): void
{
    judul('KASUS 2 — FITUR PHP 8.0+ (THROW EXPRESSION & NON-CAPTURING)');

    $profil = ProfilPengguna::dariArray([
        'username' => 'cut_meurah',
        'email' => 'cut@uui.ac.id',
        'tier' => 'vip',
    ]);
    echo 'Profil valid    : ', $profil->username, ' · tier ', $profil->tier, ' (diskon ', ($profil->diskonTier() * 100), '%)', PHP_EOL;

    subjudul('Null Coalescing `?? throw`');
    try {
        ProfilPengguna::dariArray(['username' => 'tanpa_email']);
    } catch (InvalidArgumentException $e) {
        echo 'Tertangkap      : ', $e->getMessage(), PHP_EOL;
    }

    subjudul('Match Expression `default => throw`');
    try {
        $anonim = new ProfilPengguna('budi', 'budi@uui.ac.id', 'PLATINUM');
        $anonim->diskonTier();
    } catch (DomainException $e) {
        echo 'Tertangkap      : ', $e->getMessage(), PHP_EOL;
    }
}

function demoChaining(): void
{
    judul('KASUS 3 — TRY-CATCH-FINALLY, MULTI-CATCH & EXCEPTION CHAINING');

    $sumber = new RekeningBank('UUI-101', 'Zulfa Safira', 3_000_000.0, batasHarian: 5_000_000.0);
    $tujuan = new RekeningBank('UUI-202', 'Siti Nurhaliza', 500_000.0);
    $service = new TransferService();

    // 1. Sukses + finally tetap jalan meski try melakukan return
    $hasil1 = $service->prosesTransferLokal($sumber, $tujuan, 750_000.0);
    echo 'Transfer sukses : ', $hasil1['pesan'], PHP_EOL;
    echo 'Status lock     : ', $service->isLockAktif() ? 'TERKUNCI' : 'DILEPAS (via finally)', PHP_EOL;

    // 2. Multi-Catch
    $hasil2 = $service->prosesTransferLokal($sumber, $tujuan, 10_000_000.0);
    echo 'Multi-catch     : [', $hasil2['kode'], '] ', $hasil2['pesan'], PHP_EOL;

    // 3. Non-Capturing Catch
    $tujuan->kunci();
    $hasil3 = $service->prosesTransferLokal($sumber, $tujuan, 100_000.0);
    echo 'Non-capturing   : [', $hasil3['kode'], '] ', $hasil3['pesan'], PHP_EOL;

    subjudul('Exception Chaining (`$previous`) saat gateway down');
    $saldoSebelum = $sumber->getSaldo();
    try {
        $service->transferAntarBank($sumber, 'BSI', 250_000.0, simulasiGatewayDown: true);
    } catch (TransferDanaException $e) {
        echo 'Pesan UI (aman) : ', $e->getMessage(), PHP_EOL;
        echo 'Root cause log  : ', $e->getPrevious()?->getMessage() ?? '-', PHP_EOL;
        echo 'Saldo rollback  : ', rupiah($sumber->getSaldo()), ' (tetap ', rupiah($saldoSebelum), ')', PHP_EOL;
        echo 'Total cleanup   : ', count($service->riwayatCleanup()), ' kali oleh blok finally', PHP_EOL;
    }
}

function demoHandler(): void
{
    judul('KASUS 4 — GLOBAL EXCEPTION HANDLER (OWASP PRODUKSI VS DEBUG)');

    $sumber = new RekeningBank('UUI-101', 'Zulfa Safira', 3_000_000.0);
    $service = new TransferService();

    try {
        $service->transferAntarBank($sumber, 'MANDIRI', 200_000.0, simulasiGatewayDown: true);
    } catch (Throwable $e) {
        $prodHandler = new GlobalExceptionHandler(modeProduksi: true);
        $debugHandler = new GlobalExceptionHandler(modeProduksi: false);

        $outProd = $prodHandler->tangani($e);
        $outDebug = $debugHandler->tangani($e);

        subjudul('Respons JSON Mode Produksi (Aman, tanpa kebocoran token/IP)');
        echo 'HTTP Status: ', $outProd['status_http'], PHP_EOL;
        echo json_encode($outProd['respon'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL;

        subjudul('Log Internal Server (Menyimpan seluruh rantai $previous)');
        echo $outProd['log_internal'], PHP_EOL;

        subjudul('Respons JSON Mode Debug (Lengkap untuk developer lokal)');
        echo json_encode($outDebug['respon'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL;
    }
}

$mode = $argv[1] ?? 'all';

if (!in_array($mode, ['perbankan', 'ekspresi', 'chaining', 'handler', 'all'], true)) {
    fwrite(STDERR, "Penggunaan: php demo.php [perbankan|ekspresi|chaining|handler|all]\n");
    exit(1);
}

if ($mode === 'perbankan' || $mode === 'all') {
    demoPerbankan();
}

if ($mode === 'ekspresi' || $mode === 'all') {
    demoEkspresi();
}

if ($mode === 'chaining' || $mode === 'all') {
    demoChaining();
}

if ($mode === 'handler' || $mode === 'all') {
    demoHandler();
}

judul('Selesai — jalankan `php tests/run.php` untuk menguji exception handling.');
