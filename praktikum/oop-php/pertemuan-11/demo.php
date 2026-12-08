<?php

declare(strict_types=1);

require __DIR__ . '/src/autoload.php';

use App\Domain\Model\ItemProduk;
use App\Domain\Model\Mahasiswa;
use App\Domain\Model\MahasiswaCollection;
use App\Domain\Model\ProdukCollection;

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

function demoYudisium(): void
{
    $angkatan = new MahasiswaCollection(
        new Mahasiswa('240101', 'Cut Meurah Intan', 3.92),
        new Mahasiswa('240102', 'Teuku Rayhan', 3.45),
        new Mahasiswa('240103', 'Siti Nurhaliza', 3.88, 'Sistem Informasi'),
        new Mahasiswa('240104', 'Muhammad Fajar', 3.20),
        new Mahasiswa('240105', 'Zulfa Safira', 3.95),
        new Mahasiswa('240106', 'Rizky Pratama', 3.38, 'Sistem Informasi'),
    );

    judul('PRAKTIKUM 11 · OBJECT COLLECTIONS');
    echo "Kasus 1 — Analisis Data Yudisium\n";

    $tertinggi = $angkatan->urutkanBerdasarkanIpkTertinggi()->pertama();
    $dicari = $angkatan->cariBerdasarkanNim('240103');

    echo 'Total mahasiswa : ', count($angkatan), ' orang', PHP_EOL;
    printf("Rata-rata IPK   : %.2f\n", $angkatan->hitungRataRataIpk());
    echo 'IPK tertinggi   : ', $tertinggi?->nama ?? '-', ' (', number_format($tertinggi?->ipk ?? 0, 2), ')', PHP_EOL;
    echo 'Cari NIM 240103 : ', $dicari?->nama ?? 'tidak ditemukan', PHP_EOL;

    subjudul('Daftar mahasiswa (foreach atas koleksi)');
    printf("%-8s %-22s %-16s %5s\n", 'NIM', 'NAMA', 'PROGRAM STUDI', 'IPK');

    foreach ($angkatan as $mahasiswa) {
        printf(
            "%-8s %-22s %-16s %5.2f\n",
            $mahasiswa->nim,
            $mahasiswa->nama,
            $mahasiswa->programStudi,
            $mahasiswa->ipk,
        );
    }

    $cumlaude = $angkatan->filterCumLaude()->urutkanBerdasarkanIpkTertinggi();

    subjudul('Mahasiswa cumlaude (IPK >= 3.50, urut tertinggi)');
    foreach ($cumlaude as $mahasiswa) {
        printf("  %-8s %-24s %.2f\n", $mahasiswa->nim, $mahasiswa->nama, $mahasiswa->ipk);
    }

    subjudul('Bukti immutable transformation');
    echo 'Koleksi asli    : ', count($angkatan), ' mahasiswa', PHP_EOL;
    echo 'Hasil filter    : ', count($cumlaude), ' mahasiswa', PHP_EOL;
    echo 'Semua nama      : ', implode(', ', $angkatan->ambilSemuaNama()), PHP_EOL;

    subjudul('Serialisasi JSON (JsonSerializable)');
    echo json_encode(
        $cumlaude,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
    ), PHP_EOL;
}

function demoProduk(): void
{
    $produk = new ProdukCollection(
        new ItemProduk('SKU-001', 'Keyboard Mekanik', 750_000, 12, 'Elektronik'),
        new ItemProduk('SKU-002', 'Mouse Wireless', 250_000, 4, 'Elektronik'),
        new ItemProduk('SKU-003', 'Monitor 24 inci', 1_850_000, 6, 'Elektronik'),
        new ItemProduk('SKU-004', 'Flashdisk 64GB', 120_000, 25, 'Aksesoris'),
        new ItemProduk('SKU-005', 'Headset Gaming', 650_000, 3, 'Aksesoris'),
        new ItemProduk('SKU-006', 'Kabel HDMI', 85_000, 40, 'Aksesoris'),
        new ItemProduk('SKU-007', 'Kursi Ergonomis', 2_450_000, 2, 'Furnitur'),
        new ItemProduk('SKU-008', 'Meja Kerja', 1_750_000, 5, 'Furnitur'),
    );

    judul('Kasus 2 — Koleksi Produk & Nilai Aset');

    echo 'Total SKU        : ', count($produk), PHP_EOL;
    echo 'Total nilai aset : ', rupiah($produk->hitungTotalNilaiAset()), PHP_EOL;
    echo 'Kategori         : ', implode(', ', $produk->kategoriTersedia()), PHP_EOL;

    $kritis = $produk->ambilStokKritis(5);

    subjudul('Stok kritis (ambang <= 5)');
    foreach ($kritis as $item) {
        printf("  %-8s %-20s stok %2d\n", $item->sku, $item->nama, $item->stok);
    }

    $elektronik = $produk->filterByKategori('Elektronik');

    subjudul('Filter kategori "Elektronik"');
    echo 'Jumlah: ', count($elektronik), ' SKU', PHP_EOL;
    foreach ($elektronik as $item) {
        echo '  - ', $item->nama, ' · ', rupiah($item->harga), PHP_EOL;
    }

    $termahal = $produk->urutkanBerdasarkanHarga(termahalDulu: true)->pertama();

    subjudul('Produk termahal');
    echo '  ', $termahal?->nama ?? '-', ' · ', rupiah($termahal?->harga ?? 0), PHP_EOL;

    $halaman = 2;
    $perHalaman = 3;
    $totalHalaman = (int) ceil(count($produk) / $perHalaman);
    $potongan = $produk->paginate($halaman, $perHalaman);

    subjudul("Pagination — halaman {$halaman} dari {$totalHalaman}");
    foreach ($potongan as $item) {
        printf("  %-8s %-20s %s\n", $item->sku, $item->nama, rupiah($item->nilaiAset()));
    }

    $sku = $produk->ambilSemuaSku();
    $label = ['EL' => 'Elektronik', 'AK' => 'Aksesoris'];
    $labelLengkap = [...$label, 'FR' => 'Furnitur'];

    subjudul('Fitur array modern PHP 8.1+');
    echo 'array_is_list($sku)          : ', array_is_list($sku) ? 'true' : 'false', PHP_EOL;
    echo 'array_is_list($labelLengkap) : ', array_is_list($labelLengkap) ? 'true' : 'false', PHP_EOL;
    echo 'String-key unpacking         : ', implode(', ', $labelLengkap), PHP_EOL;

    subjudul('JSON halaman 2');
    echo json_encode(
        $potongan,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
    ), PHP_EOL;
}

$mode = $argv[1] ?? 'all';

if (!in_array($mode, ['yudisium', 'produk', 'all'], true)) {
    fwrite(STDERR, "Penggunaan: php demo.php [yudisium|produk|all]\n");
    exit(1);
}

if ($mode === 'yudisium' || $mode === 'all') {
    demoYudisium();
}

if ($mode === 'produk' || $mode === 'all') {
    demoProduk();
}

judul('Selesai — jalankan `php tests/run.php` untuk memeriksa perilaku koleksi.');
