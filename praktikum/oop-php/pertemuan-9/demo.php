<?php

declare(strict_types=1);

use App\Application\Controller\TagihanController;
use App\Application\Service\KrsEngineService;
use App\Core\Psr4Autoloader;
use App\Domain\Model\{Mahasiswa, MataKuliah};
use App\Infrastructure\Persistence\InMemoryMahasiswaRepository;

use function App\Helper\formatRupiah;
use const App\Helper\MAX_SKS_SEMESTER;

/** @var Psr4Autoloader $loader */
$loader = require __DIR__ . '/src/autoload.php';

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

function demoIsolasi(): void
{
    judul('PRAKTIKUM 9 · NAMESPACE & PSR-4 AUTOLOADING');
    echo "Kasus 1 — Isolasi Name Collision & Aliasing (use / as)\n";

    $mahasiswa = new Mahasiswa('240101', 'Cut Meurah Intan', 3.92);
    $controller = new TagihanController();
    $hasil = $controller->prosesPembayaranUkt($mahasiswa, 'UKT-2026-001', 3_500_000.0);

    echo 'Mahasiswa        : ', $hasil['mahasiswa'], PHP_EOL;
    echo 'Nominal UKT      : ', $hasil['nominal'], PHP_EOL;
    echo 'Waktu Proses     : ', $hasil['waktu'], PHP_EOL;

    subjudul('Dua class bernama "Invoice" hidup berdampingan');
    echo 'Class Payment    : ', $hasil['payment_class'], PHP_EOL;
    echo '  -> ', $hasil['payment_invoice'], PHP_EOL;
    echo 'Class Accounting : ', $hasil['accounting_class'], PHP_EOL;
    echo '  -> ', $hasil['accounting_invoice'], PHP_EOL;

    subjudul('Dua class bernama "Transaction" juga terisolasi');
    echo '  -> ', $hasil['payment_tx'], PHP_EOL;
    echo '  -> ', $hasil['accounting_tx'], PHP_EOL;

    subjudul('Resolusi Nama Simbol (FQN vs Use Function/Const)');
    $fqnMhs = new \App\Domain\Model\Mahasiswa('240102', 'Teuku Rayhan', 3.45);
    echo 'FQN langsung     : ', $fqnMhs->getRingkasan(), PHP_EOL;
    echo 'use function     : ', formatRupiah(1_250_000.0), PHP_EOL;
    echo 'use const        : MAX_SKS_SEMESTER = ', MAX_SKS_SEMESTER, PHP_EOL;
}

function demoPsr4(Psr4Autoloader $loader): void
{
    judul('KASUS 2 — PEMETAAN PSR-4, LAZY LOADING & CLASSMAP');

    subjudul('Prefix PSR-4 terdaftar (setara composer.json)');
    foreach ($loader->getPrefixes() as $prefix => $dirs) {
        echo sprintf("  %-14s => %s\n", $prefix, $dirs[0]);
    }

    subjudul('Simulasi resolusi path matematis PSR-4');
    $contohFqcn = [
        \App\Domain\Model\Mahasiswa::class,
        \Payment\Invoice::class,
        \Accounting\Invoice::class,
        'App\\Core\\Database\\Connection',
    ];
    foreach ($contohFqcn as $fqcn) {
        $resolved = $loader->resolveFile($fqcn);
        $target = $resolved ?? ($loader->mapPath($fqcn) . ' (simulasi)');
        $relatif = str_replace(__DIR__ . DIRECTORY_SEPARATOR, '', $target);
        echo sprintf("  %-34s -> %s\n", $fqcn, $relatif);
    }

    // Trigger lazy load kelas baru yang belum tentu dipakai di mode isolasi
    $repo = new InMemoryMahasiswaRepository();
    unset($repo);

    subjudul('Log Lazy Loading (hanya file yang benar-benar dipakai)');
    $log = $loader->getLoadedLog();
    echo 'Jumlah class di-autoload sejauh ini: ', count($log), PHP_EOL;
    foreach ($log as $entri) {
        $relatif = str_replace(__DIR__ . DIRECTORY_SEPARATOR, '', $entri['file']);
        echo sprintf("  %-44s (%s)\n", $entri['class'], $relatif);
    }

    subjudul('Simulasi Classmap O(1) (`composer dump-autoload -o`)');
    $classmap = $loader->buildClassmap();
    echo 'Total class terindeks dalam classmap: ', count($classmap), PHP_EOL;
    foreach (array_slice($classmap, 0, 5, true) as $fqcn => $path) {
        $relatif = str_replace(__DIR__ . DIRECTORY_SEPARATOR, '', $path);
        echo sprintf("  %-44s => %s\n", $fqcn, $relatif);
    }
    if (count($classmap) > 5) {
        echo '  ... dan ', count($classmap) - 5, ' class lainnya', PHP_EOL;
    }
}

function demoAkademik(): void
{
    judul('KASUS 3 — ARSITEKTUR MULTI-TIER & GROUP USE (KRS ENGINE)');

    $repo = new InMemoryMahasiswaRepository();
    $repo->simpan(new Mahasiswa('240101', 'Cut Meurah Intan', 3.92, 'Informatika'));
    $repo->simpan(new Mahasiswa('240102', 'Teuku Rayhan', 3.15, 'Sistem Informasi'));
    $repo->simpan(new Mahasiswa('240103', 'Muhammad Fajar', 2.40, 'Informatika'));

    $service = new KrsEngineService($repo);

    $paketMk = [
        new MataKuliah('IFR214', 'Pemrograman Berorientasi Objek', 3),
        new MataKuliah('IFR215', 'Basis Data Lanjut', 3),
        new MataKuliah('IFR216', 'Jaringan Komputer', 3),
        new MataKuliah('IFR217', 'Rekayasa Perangkat Lunak', 3),
    ];

    $hasil = $service->daftarkanKrs('240101', ...$paketMk);
    echo 'Mahasiswa : ', $hasil['mahasiswa']->getRingkasan(), PHP_EOL;
    echo 'Kuota SKS : ', $hasil['total_sks'], ' / ', $hasil['batas_sks'], ' SKS', PHP_EOL;

    subjudul('Mata kuliah terdaftar');
    foreach ($hasil['mata_kuliah'] as $mk) {
        echo sprintf("  %-8s %-34s %d SKS\n", $mk->kode, $mk->nama, $mk->sks);
    }

    subjudul('Perbandingan batas SKS berdasarkan IPK');
    foreach ($repo->ambilSemua() as $mhs) {
        echo sprintf("  %-18s (IPK %.2f) -> maks %d SKS\n", $mhs->nama, $mhs->ipk, $service->hitungMaksimalSks($mhs));
    }
}

$mode = $argv[1] ?? 'all';

if (!in_array($mode, ['isolasi', 'psr4', 'akademik', 'all'], true)) {
    fwrite(STDERR, "Penggunaan: php demo.php [isolasi|psr4|akademik|all]\n");
    exit(1);
}

if ($mode === 'isolasi' || $mode === 'all') {
    demoIsolasi();
}

if ($mode === 'psr4' || $mode === 'all') {
    demoPsr4($loader);
}

if ($mode === 'akademik' || $mode === 'all') {
    demoAkademik();
}

judul('Selesai — jalankan `php tests/run.php` untuk menguji PSR-4 & Namespace.');
