<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Model\ItemProduk;
use App\Domain\Repository\ProdukRepositoryInterface;
use InvalidArgumentException;
use JsonException;
use RuntimeException;

/**
 * Implementasi Repository Produk berbasis berkas JSON dengan LOCK_EX untuk operasi stok.
 */
final class JsonProdukRepository implements ProdukRepositoryInterface
{
    public function __construct(
        private readonly string $filePath,
    ) {
        $direktori = dirname($this->filePath);
        if (!is_dir($direktori) && !mkdir($direktori, 0755, true) && !is_dir($direktori)) {
            throw new RuntimeException("Gagal membuat direktori penyimpanan: {$direktori}");
        }

        if (!is_file($this->filePath)) {
            $this->tulisJson([]);
        }
    }

    /**
     * @return array<string, ItemProduk>
     */
    public function ambilSemua(): array
    {
        $json = file_get_contents($this->filePath);
        if ($json === false) {
            throw new RuntimeException("Gagal membaca berkas: {$this->filePath}");
        }

        if (trim($json) === '') {
            return [];
        }

        if (function_exists('json_validate') && !json_validate($json)) {
            throw new JsonException("Format JSON tidak valid pada berkas: {$this->filePath}");
        }

        /** @var array<int, array{sku: string, nama: string, harga: float|int, stok: int, kategori?: string}> $data */
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        $koleksi = [];
        foreach ($data as $item) {
            $produk = new ItemProduk(
                sku: (string) $item['sku'],
                nama: (string) $item['nama'],
                harga: (float) $item['harga'],
                stok: (int) $item['stok'],
                kategori: (string) ($item['kategori'] ?? 'Umum'),
            );
            $koleksi[$produk->sku] = $produk;
        }

        return $koleksi;
    }

    public function cariBerdasarkanSku(string $sku): ?ItemProduk
    {
        $semua = $this->ambilSemua();
        return $semua[$sku] ?? null;
    }

    public function simpan(ItemProduk $produk): void
    {
        $semua = $this->ambilSemua();
        $semua[$produk->sku] = $produk;

        $this->tulisJson(array_values($semua));
    }

    public function tambahStok(string $sku, int $jumlah): ItemProduk
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah penambahan stok harus lebih dari 0.');
        }

        return $this->ubahStokDenganLock($sku, static fn (ItemProduk $p): int => $p->stok + $jumlah);
    }

    public function kurangStok(string $sku, int $jumlah): ItemProduk
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah pengurangan stok harus lebih dari 0.');
        }

        return $this->ubahStokDenganLock($sku, static function (ItemProduk $p) use ($jumlah): int {
            $sisa = $p->stok - $jumlah;
            if ($sisa < 0) {
                throw new InvalidArgumentException(
                    "Stok produk {$p->sku} tidak mencukupi (tersedia: {$p->stok}, diminta: {$jumlah})."
                );
            }
            return $sisa;
        });
    }

    public function hapus(string $sku): bool
    {
        $semua = $this->ambilSemua();
        if (!isset($semua[$sku])) {
            return false;
        }

        unset($semua[$sku]);
        $this->tulisJson(array_values($semua));

        return true;
    }

    /**
     * Memastikan baca-ubah-tulis stok berjalan dalam satu penguncian eksklusif (flock LOCK_EX).
     *
     * @param callable(ItemProduk): int $hitungStokBaru
     */
    private function ubahStokDenganLock(string $sku, callable $hitungStokBaru): ItemProduk
    {
        $handle = fopen($this->filePath, 'c+');
        if ($handle === false) {
            throw new RuntimeException("Gagal membuka berkas untuk penguncian: {$this->filePath}");
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException("Gagal memperoleh LOCK_EX pada: {$this->filePath}");
            }

            rewind($handle);
            $isi = stream_get_contents($handle);
            $data = ($isi !== false && trim($isi) !== '')
                ? json_decode($isi, true, 512, JSON_THROW_ON_ERROR)
                : [];

            $koleksi = [];
            foreach ($data as $item) {
                $p = new ItemProduk(
                    sku: (string) $item['sku'],
                    nama: (string) $item['nama'],
                    harga: (float) $item['harga'],
                    stok: (int) $item['stok'],
                    kategori: (string) ($item['kategori'] ?? 'Umum'),
                );
                $koleksi[$p->sku] = $p;
            }

            if (!isset($koleksi[$sku])) {
                throw new RuntimeException("Produk dengan SKU {$sku} tidak ditemukan.");
            }

            $produkBaru = $koleksi[$sku]->denganStok($hitungStokBaru($koleksi[$sku]));
            $koleksi[$sku] = $produkBaru;

            $payload = json_encode(
                array_values($koleksi),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            ) . PHP_EOL;

            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, $payload);
            fflush($handle);
            flock($handle, LOCK_UN);

            return $produkBaru;
        } finally {
            fclose($handle);
        }
    }

    /**
     * @param array<int, ItemProduk> $daftar
     */
    private function tulisJson(array $daftar): void
    {
        $payload = json_encode(
            $daftar,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );

        $hasil = file_put_contents($this->filePath, $payload . PHP_EOL, LOCK_EX);
        if ($hasil === false) {
            throw new RuntimeException("Gagal menulis berkas JSON: {$this->filePath}");
        }
    }
}
