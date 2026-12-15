<?php

declare(strict_types=1);

require __DIR__ . '/src/autoload.php';

use App\Domain\Model\ItemProduk;
use App\Domain\Model\Mahasiswa;
use App\Infrastructure\IO\CsvExportService;
use App\Infrastructure\IO\CsvMahasiswaReader;
use App\Infrastructure\Logging\DailyAuditLogger;
use App\Infrastructure\Persistence\JsonMahasiswaRepository;
use App\Infrastructure\Persistence\JsonProdukRepository;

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

function demoMahasiswa(DailyAuditLogger $logger): void
{
    judul('PRAKTIKUM 12 · FILE HANDLING & REPOSITORY PATTERN');
    echo "Kasus 1 — Stream CSV (SplFileObject) & JsonMahasiswaRepository\n";

    $csvPath = __DIR__ . '/storage/data/mahasiswa_import.csv';
    $jsonPath = __DIR__ . '/storage/data/mahasiswa.json';
    $laporanPath = __DIR__ . '/storage/output/laporan_kelulusan.csv';

    $reader = new CsvMahasiswaReader();
    $daftarImpor = $reader->bacaData($csvPath);

    $repo = new JsonMahasiswaRepository($jsonPath);
    foreach ($daftarImpor as $mhs) {
        $repo->simpan($mhs);
    }

    // Tambah/update satu data baru secara persisten
    $repo->simpan(new Mahasiswa('240107', 'Nadia Putri', 3.78, 'Informatika'));
    $semua = $repo->ambilSemua();

    $logger->log('info', sprintf('Impor %d mahasiswa dari CSV dan simpan ke %s.', count($semua), basename($jsonPath)));

    subjudul('Data mahasiswa tersimpan di mahasiswa.json');
    printf("%-8s %-20s %-17s %5s  %s\n", 'NIM', 'NAMA', 'PROGRAM STUDI', 'IPK', 'PREDIKAT');
    foreach ($semua as $mhs) {
        printf(
            "%-8s %-20s %-17s %5.2f  %s\n",
            $mhs->nim,
            $mhs->nama,
            $mhs->programStudi,
            $mhs->ipk,
            $mhs->statusKelulusan(),
        );
    }

    $exporter = new CsvExportService();
    $jumlahEkspor = $exporter->eksporLaporanKelulusan($semua, $laporanPath);
    $logger->log('info', sprintf('Ekspor %d baris laporan kelulusan ke %s.', $jumlahEkspor, basename($laporanPath)));

    subjudul('Hasil ekspor CSV & validasi JSON');
    echo 'Berkas JSON      : ', $jsonPath, PHP_EOL;
    echo 'Laporan CSV      : ', $laporanPath, ' (', $jumlahEkspor, ' baris)', PHP_EOL;
    if (function_exists('json_validate')) {
        $valid = json_validate((string) file_get_contents($jsonPath));
        echo 'json_validate()  : ', $valid ? 'VALID (PHP 8.3+ native)' : 'TIDAK VALID', PHP_EOL;
    }
}

function demoProduk(DailyAuditLogger $logger): void
{
    judul('KASUS 2 — JSON PRODUK REPOSITORY & FILE LOCKING (LOCK_EX)');

    $produkPath = __DIR__ . '/storage/data/produk.json';
    $repo = new JsonProdukRepository($produkPath);

    $seed = [
        new ItemProduk('SKU-001', 'Keyboard Mekanik', 750_000, 12, 'Elektronik'),
        new ItemProduk('SKU-002', 'Mouse Wireless', 250_000, 4, 'Elektronik'),
        new ItemProduk('SKU-003', 'Monitor 24 inci', 1_850_000, 6, 'Elektronik'),
        new ItemProduk('SKU-004', 'Flashdisk 64GB', 120_000, 25, 'Aksesoris'),
    ];

    foreach ($seed as $item) {
        $repo->simpan($item);
    }

    // Operasi stok atomik dengan flock(LOCK_EX)
    $setelahTambah = $repo->tambahStok('SKU-002', 6);
    $setelahKurang = $repo->kurangStok('SKU-001', 3);

    $logger->log('info', "Stok SKU-002 ditambah menjadi {$setelahTambah->stok}; SKU-001 dikurangi menjadi {$setelahKurang->stok}.");

    subjudul('Inventaris produk setelah transaksi stok (LOCK_EX)');
    printf("%-9s %-20s %14s %6s  %s\n", 'SKU', 'NAMA', 'HARGA', 'STOK', 'STATUS');
    foreach ($repo->ambilSemua() as $item) {
        printf(
            "%-9s %-20s %14s %6d  %s\n",
            $item->sku,
            $item->nama,
            rupiah($item->harga),
            $item->stok,
            $item->stokKritis() ? 'KRITIS' : 'AMAN',
        );
    }
}

function demoLogger(DailyAuditLogger $logger): void
{
    judul('KASUS 3 — PERSISTENT DAILY AUDIT LOGGER');

    $logger->log('warning', 'Percobaan akses kredensial tidak sah dari IP 192.168.1.50.');
    $baris = $logger->bacaLog();

    echo 'Direktori log : ', __DIR__ . '/storage/logs', PHP_EOL;
    echo 'Total entri   : ', count($baris), ' baris hari ini', PHP_EOL;

    subjudul('5 entri audit log terakhir');
    foreach (array_slice($baris, -5) as $entri) {
        echo '  ', $entri, PHP_EOL;
    }
}

$mode = $argv[1] ?? 'semua';
$logger = new DailyAuditLogger(__DIR__ . '/storage/logs');

match ($mode) {
    'mahasiswa' => demoMahasiswa($logger),
    'produk' => demoProduk($logger),
    'logger' => demoLogger($logger),
    default => (static function () use ($logger): void {
        demoMahasiswa($logger);
        demoProduk($logger);
        demoLogger($logger);
    })(),
};
