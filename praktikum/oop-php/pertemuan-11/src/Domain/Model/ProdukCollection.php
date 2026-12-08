<?php

declare(strict_types=1);

namespace App\Domain\Model;

use ArrayIterator;
use Countable;
use InvalidArgumentException;
use IteratorAggregate;
use JsonSerializable;
use Traversable;

/**
 * First-Class Collection untuk ItemProduk.
 *
 * Implementasi ini melengkapi tugas mandiri Minggu 11:
 * filter kategori, total nilai aset, stok kritis, dan pagination.
 */
final class ProdukCollection implements Countable, IteratorAggregate, JsonSerializable
{
    /** @var array<string, ItemProduk> */
    private array $items = [];

    public function __construct(ItemProduk ...$produk)
    {
        foreach ($produk as $item) {
            $this->tambah($item);
        }
    }

    public function tambah(ItemProduk $produk): self
    {
        $this->items[$produk->sku] = $produk;

        return $this;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }

    public function jsonSerialize(): array
    {
        return array_values($this->items);
    }

    public function cariBerdasarkanSku(string $sku): ?ItemProduk
    {
        return $this->items[$sku] ?? null;
    }

    public function filterByKategori(string $kategori): self
    {
        $hasil = array_filter(
            $this->items,
            static fn (ItemProduk $produk): bool => strcasecmp($produk->kategori, $kategori) === 0,
        );

        return self::fromItems($hasil);
    }

    public function hitungTotalNilaiAset(): float
    {
        return array_reduce(
            $this->items,
            static fn (float $total, ItemProduk $produk): float => $total + $produk->nilaiAset(),
            0.0,
        );
    }

    public function ambilStokKritis(int $ambang = 5): self
    {
        if ($ambang < 0) {
            throw new InvalidArgumentException('Ambang stok tidak boleh negatif.');
        }

        $hasil = array_filter(
            $this->items,
            static fn (ItemProduk $produk): bool => $produk->stokKritis($ambang),
        );

        return self::fromItems($hasil);
    }

    /**
     * Pagination menggunakan halaman berbasis 1.
     * Halaman di luar jangkauan menghasilkan koleksi kosong.
     */
    public function paginate(int $halaman, int $perHalaman): self
    {
        if ($halaman < 1) {
            throw new InvalidArgumentException('Halaman harus dimulai dari 1.');
        }

        if ($perHalaman < 1) {
            throw new InvalidArgumentException('Jumlah item per halaman harus lebih dari 0.');
        }

        $offset = ($halaman - 1) * $perHalaman;
        $potongan = array_slice($this->items, $offset, $perHalaman, true);

        return self::fromItems($potongan);
    }

    public function urutkanBerdasarkanHarga(bool $termahalDulu = false): self
    {
        $salinan = $this->items;

        uasort(
            $salinan,
            static fn (ItemProduk $a, ItemProduk $b): int => $termahalDulu
                ? $b->harga <=> $a->harga
                : $a->harga <=> $b->harga,
        );

        return self::fromItems($salinan);
    }

    /** @return string[] */
    public function ambilSemuaSku(): array
    {
        return array_map(
            static fn (ItemProduk $produk): string => $produk->sku,
            array_values($this->items),
        );
    }

    /** @return string[] */
    public function kategoriTersedia(): array
    {
        $kategori = array_map(
            static fn (ItemProduk $produk): string => $produk->kategori,
            array_values($this->items),
        );

        $unik = array_values(array_unique($kategori));
        sort($unik);

        return $unik;
    }

    public function pertama(): ?ItemProduk
    {
        $key = array_key_first($this->items);

        return $key === null ? null : $this->items[$key];
    }

    /** @param array<string, ItemProduk> $items */
    private static function fromItems(array $items): self
    {
        $collection = new self();
        $collection->items = $items;

        return $collection;
    }
}
