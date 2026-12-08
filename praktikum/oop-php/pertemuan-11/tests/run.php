<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use App\Domain\Model\ItemProduk;
use App\Domain\Model\Mahasiswa;
use App\Domain\Model\MahasiswaCollection;
use App\Domain\Model\ProdukCollection;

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

function expectException(string $label, callable $aksi): void
{
    try {
        $aksi();
        check($label, false);
    } catch (InvalidArgumentException) {
        check($label, true);
    } catch (Throwable) {
        check($label, false);
    }
}

function contohMahasiswa(): MahasiswaCollection
{
    return new MahasiswaCollection(
        new Mahasiswa('240101', 'Cut Meurah Intan', 3.92),
        new Mahasiswa('240102', 'Teuku Rayhan', 3.45),
        new Mahasiswa('240103', 'Siti Nurhaliza', 3.88, 'Sistem Informasi'),
        new Mahasiswa('240104', 'Muhammad Fajar', 3.20),
        new Mahasiswa('240105', 'Zulfa Safira', 3.95),
        new Mahasiswa('240106', 'Rizky Pratama', 3.38, 'Sistem Informasi'),
    );
}

function contohProduk(): ProdukCollection
{
    return new ProdukCollection(
        new ItemProduk('SKU-001', 'Keyboard Mekanik', 750_000, 12, 'Elektronik'),
        new ItemProduk('SKU-002', 'Mouse Wireless', 250_000, 4, 'Elektronik'),
        new ItemProduk('SKU-003', 'Monitor 24 inci', 1_850_000, 6, 'Elektronik'),
        new ItemProduk('SKU-004', 'Flashdisk 64GB', 120_000, 25, 'Aksesoris'),
        new ItemProduk('SKU-005', 'Headset Gaming', 650_000, 3, 'Aksesoris'),
        new ItemProduk('SKU-006', 'Kabel HDMI', 85_000, 40, 'Aksesoris'),
        new ItemProduk('SKU-007', 'Kursi Ergonomis', 2_450_000, 2, 'Furnitur'),
        new ItemProduk('SKU-008', 'Meja Kerja', 1_750_000, 5, 'Furnitur'),
    );
}

echo "PRAKTIKUM 11 — TES KOLEKSI OBJEK\n";
echo str_repeat('=', 56), "\n";

echo "\nMahasiswaCollection\n";
$angkatan = contohMahasiswa();

check('count() mengembalikan 6 mahasiswa', count($angkatan) === 6);
check('rata-rata IPK = 3.63', abs($angkatan->hitungRataRataIpk() - 3.63) < 0.0001);
check('mahasiswa dengan IPK tertinggi = Zulfa Safira', $angkatan->urutkanBerdasarkanIpkTertinggi()->pertama()?->nama === 'Zulfa Safira');
check('filterCumLaude() menghasilkan 3 mahasiswa', count($angkatan->filterCumLaude()) === 3);
check('koleksi asli tetap 6 setelah filter', count($angkatan) === 6);
check('pencarian NIM 240103 ditemukan', $angkatan->cariBerdasarkanNim('240103')?->nama === 'Siti Nurhaliza');
check('pencarian NIM yang tidak ada = null', $angkatan->cariBerdasarkanNim('999999') === null);
check('ambilSemuaNama() mengembalikan 6 nama', count($angkatan->ambilSemuaNama()) === 6);

$cumlaude = $angkatan->filterCumLaude()->urutkanBerdasarkanIpkTertinggi();
$json = json_decode(json_encode($cumlaude, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);

check('json_encode() menghasilkan 3 record', is_array($json) && count($json) === 3);
check('record JSON memiliki nim, nama, dan ipk', isset($json[0]['nim'], $json[0]['nama'], $json[0]['ipk']));
expectException('IPK di luar 0–4 ditolak', static fn () => new Mahasiswa('X', 'Tidak Valid', 4.5));
expectException('batas IPK filter tidak valid ditolak', static fn () => $angkatan->filterCumLaude(5.0));

echo "\nProdukCollection\n";
$produk = contohProduk();

check('count() mengembalikan 8 SKU', count($produk) === 8);
check('total nilai aset = Rp 43.100.000', abs($produk->hitungTotalNilaiAset() - 43_100_000.0) < 0.01);
check('kategoriTersedia() = 3 kategori', count($produk->kategoriTersedia()) === 3);
check('filterByKategori("Elektronik") = 3 item', count($produk->filterByKategori('Elektronik')) === 3);
check('filterByKategori() tidak case-sensitive', count($produk->filterByKategori('elektronik')) === 3);
check('ambilStokKritis(5) = 4 item', count($produk->ambilStokKritis(5)) === 4);
check('paginate(2, 3) = 3 item', count($produk->paginate(2, 3)) === 3);
check('paginate(3, 3) = 2 item', count($produk->paginate(3, 3)) === 2);
check('halaman di luar jangkauan = koleksi kosong', count($produk->paginate(4, 3)) === 0);
check('koleksi asli tetap 8 setelah pagination', count($produk) === 8);
check('urutkan termahal: Kursi Ergonomis', $produk->urutkanBerdasarkanHarga(termahalDulu: true)->pertama()?->nama === 'Kursi Ergonomis');
check('ambilSemuaSku() berbentuk list', array_is_list($produk->ambilSemuaSku()));

expectException('halaman 0 ditolak', static fn () => $produk->paginate(0, 3));
expectException('perHalaman 0 ditolak', static fn () => $produk->paginate(1, 0));
expectException('stok negatif ditolak', static fn () => new ItemProduk('X', 'X', 1000, -1, 'X'));

echo "\n", str_repeat('-', 56), "\n";
echo "HASIL: {$lulus} lulus, {$gagal} gagal\n";

exit($gagal === 0 ? 0 : 1);
