<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\ItemProduk;

/**
 * Kontrak persistensi inventaris ItemProduk dengan jaminan operasi stok atomik.
 */
interface ProdukRepositoryInterface
{
    public function simpan(ItemProduk $produk): void;

    public function cariBerdasarkanSku(string $sku): ?ItemProduk;

    /** @return array<string, ItemProduk> */
    public function ambilSemua(): array;

    public function tambahStok(string $sku, int $jumlah): ItemProduk;

    public function kurangStok(string $sku, int $jumlah): ItemProduk;

    public function hapus(string $sku): bool;
}
