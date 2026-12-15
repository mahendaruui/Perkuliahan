<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use App\Domain\Model\ItemProduk;
use App\Domain\Model\Mahasiswa;
use App\Infrastructure\IO\CsvExportService;
use App\Infrastructure\IO\CsvMahasiswaReader;
use App\Infrastructure\Logging\DailyAuditLogger;
use App\Infrastructure\Persistence\JsonMahasiswaRepository;
use App\Infrastructure\Persistence\JsonProdukRepository;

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

function hapusDirektoriRekursif(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }

    $items = scandir($dir);
    if ($items === false) {
        return;
    }

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . '/' . $item;
        if (is_dir($path)) {
            hapusDirektoriRekursif($path);
        } else {
            unlink($path);
        }
    }
    rmdir($dir);
}

$tmpDir = sys_get_temp_dir() . '/oop_php_p12_test_' . bin2hex(random_bytes(4));
mkdir($tmpDir, 0755, true);

echo "PRAKTIKUM 12 — TES FILE HANDLING & REPOSITORY\n";
echo str_repeat('=', 56), "\n";

try {
    // 1. CsvMahasiswaReader
    echo "\nCsvMahasiswaReader (SplFileObject)\n";
    $reader = new CsvMahasiswaReader();
    $hasilCsv = $reader->bacaData(__DIR__ . '/../storage/data/mahasiswa_import.csv');

    check('membaca 6 record mahasiswa dari CSV contoh', count($hasilCsv) === 6);
    check('record pertama adalah Cut Meurah Intan (240101)', $hasilCsv[0]->nim === '240101' && $hasilCsv[0]->nama === 'Cut Meurah Intan');
    check('IPK dibaca sebagai float 3.92', abs($hasilCsv[0]->ipk - 3.92) < 0.0001);
    expectException('file CSV tidak ditemukan memicu RuntimeException', RuntimeException::class, static function () use ($reader, $tmpDir): void {
        $reader->bacaData($tmpDir . '/tidak_ada.csv');
    });

    // 2. JsonMahasiswaRepository
    echo "\nJsonMahasiswaRepository\n";
    $mhsJson = $tmpDir . '/mahasiswa.json';
    $mhsRepo = new JsonMahasiswaRepository($mhsJson);

    check('file JSON otomatis dibuat saat inisialisasi', is_file($mhsJson));
    check('repository awal kosong', count($mhsRepo->ambilSemua()) === 0);

    foreach ($hasilCsv as $mhs) {
        $mhsRepo->simpan($mhs);
    }

    check('menyimpan 6 mahasiswa ke JSON', count($mhsRepo->ambilSemua()) === 6);
    check('cariBerdasarkanNim("240103") menemukan Siti Nurhaliza', $mhsRepo->cariBerdasarkanNim('240103')?->nama === 'Siti Nurhaliza');
    check('cariBerdasarkanNim("999999") mengembalikan null', $mhsRepo->cariBerdasarkanNim('999999') === null);

    // Upsert NIM yang sama
    $mhsRepo->simpan(new Mahasiswa('240102', 'Teuku Rayhan', 3.75, 'Informatika'));
    check('upsert NIM 240102 memperbarui IPK menjadi 3.75 tanpa duplikasi', count($mhsRepo->ambilSemua()) === 6 && abs(($mhsRepo->cariBerdasarkanNim('240102')?->ipk ?? 0.0) - 3.75) < 0.0001);

    check('hapus("240104") mengembalikan true dan mengurangi jumlah', $mhsRepo->hapus('240104') === true && count($mhsRepo->ambilSemua()) === 5);
    check('hapus("999999") mengembalikan false', $mhsRepo->hapus('999999') === false);

    // JSON rusak memicu JsonException
    $rusakJson = $tmpDir . '/rusak.json';
    file_put_contents($rusakJson, '{json-korup');
    $rusakRepo = new JsonMahasiswaRepository($rusakJson);
    expectException('JSON korup memicu JsonException', JsonException::class, static fn () => $rusakRepo->ambilSemua());

    // 3. JsonProdukRepository
    echo "\nJsonProdukRepository (File Locking)\n";
    $produkJson = $tmpDir . '/produk.json';
    $produkRepo = new JsonProdukRepository($produkJson);

    $produkRepo->simpan(new ItemProduk('SKU-001', 'Keyboard Mekanik', 750_000, 10, 'Elektronik'));
    $produkRepo->simpan(new ItemProduk('SKU-002', 'Mouse Wireless', 250_000, 3, 'Elektronik'));

    check('menyimpan 2 produk ke JSON', count($produkRepo->ambilSemua()) === 2);

    $ditambah = $produkRepo->tambahStok('SKU-002', 5);
    check('tambahStok("SKU-002", 5) menghasilkan stok 8', $ditambah->stok === 8 && $produkRepo->cariBerdasarkanSku('SKU-002')?->stok === 8);

    $dikurang = $produkRepo->kurangStok('SKU-001', 4);
    check('kurangStok("SKU-001", 4) menghasilkan stok 6', $dikurang->stok === 6 && $produkRepo->cariBerdasarkanSku('SKU-001')?->stok === 6);

    expectException('kurangStok melebihi stok tersedia ditolak', InvalidArgumentException::class, static fn () => $produkRepo->kurangStok('SKU-001', 99));
    expectException('tambahStok <= 0 ditolak', InvalidArgumentException::class, static fn () => $produkRepo->tambahStok('SKU-001', 0));
    expectException('operasi stok SKU tidak ada memicu RuntimeException', RuntimeException::class, static fn () => $produkRepo->tambahStok('SKU-999', 1));

    // 4. CsvExportService
    echo "\nCsvExportService\n";
    $eksporPath = $tmpDir . '/output/laporan_kelulusan.csv';
    $exporter = new CsvExportService();
    $jumlahBaris = $exporter->eksporLaporanKelulusan($mhsRepo->ambilSemua(), $eksporPath);

    check('eksporLaporanKelulusan mengembalikan 5 baris data', $jumlahBaris === 5);
    check('berkas laporan_kelulusan.csv terbuat', is_file($eksporPath));

    $isiCsv = file($eksporPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    check('CSV berisi header + 5 baris data (total 6 baris)', is_array($isiCsv) && count($isiCsv) === 6);
    check('header CSV memuat NIM,Nama,Program Studi,IPK,Predikat', is_array($isiCsv) && str_contains($isiCsv[0], 'NIM') && str_contains($isiCsv[0], 'Predikat'));

    // 5. DailyAuditLogger
    echo "\nDailyAuditLogger\n";
    $logDir = $tmpDir . '/logs';
    $logger = new DailyAuditLogger($logDir);
    $logFile = $logger->log('info', 'Ekspor laporan berhasil.', '2026-12-15');
    $logger->log('warning', 'Percobaan akses tidak sah.', '2026-12-15');

    check('berkas log harian terbentuk dengan format audit_YYYY-MM-DD.log', basename($logFile) === 'audit_2026-12-15.log' && is_file($logFile));
    $entriLog = $logger->bacaLog('2026-12-15');
    check('bacaLog() mengembalikan 2 entri', count($entriLog) === 2);
    check('format baris log memuat [INFO] dan [WARNING]', str_contains($entriLog[0], '[INFO]') && str_contains($entriLog[1], '[WARNING]'));
    expectException('pesan log kosong ditolak', InvalidArgumentException::class, static fn () => $logger->log('info', '   '));
} finally {
    hapusDirektoriRekursif($tmpDir);
}

echo PHP_EOL, str_repeat('-', 56), PHP_EOL;
echo "HASIL: {$lulus} lulus, {$gagal} gagal\n";

exit($gagal > 0 ? 1 : 0);
