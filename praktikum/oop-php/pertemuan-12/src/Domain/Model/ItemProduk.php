<?php

declare(strict_types=1);

namespace App\Domain\Model;

use InvalidArgumentException;
use JsonSerializable;

/**
 * Model item produk untuk persistensi inventaris berbasis berkas JSON.
 */
final class ItemProduk implements JsonSerializable
{
    public function __construct(
        public readonly string $sku,
        public readonly string $nama,
        public readonly float $harga,
        public readonly int $stok,
        public readonly string $kategori = 'Umum',
    ) {
        if (trim($this->sku) === '') {
            throw new InvalidArgumentException('SKU tidak boleh kosong.');
        }

        if (trim($this->nama) === '') {
            throw new InvalidArgumentException('Nama produk tidak boleh kosong.');
        }

        if ($this->harga < 0.0) {
            throw new InvalidArgumentException('Harga tidak boleh negatif.');
        }

        if ($this->stok < 0) {
            throw new InvalidArgumentException('Stok tidak boleh negatif.');
        }

        if (trim($this->kategori) === '') {
            throw new InvalidArgumentException('Kategori tidak boleh kosong.');
        }
    }

    public function denganStok(int $stokBaru): self
    {
        return new self(
            sku: $this->sku,
            nama: $this->nama,
            harga: $this->harga,
            stok: $stokBaru,
            kategori: $this->kategori,
        );
    }

    public function nilaiAset(): float
    {
        return $this->harga * $this->stok;
    }

    public function stokKritis(int $ambang = 5): bool
    {
        return $this->stok <= $ambang;
    }

    public function jsonSerialize(): array
    {
        return [
            'sku' => $this->sku,
            'nama' => $this->nama,
            'harga' => $this->harga,
            'stok' => $this->stok,
            'kategori' => $this->kategori,
        ];
    }
}
