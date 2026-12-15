<?php

declare(strict_types=1);

namespace App\Domain\Model;

use InvalidArgumentException;

/**
 * Model murni Pesanan (Single Responsibility Principle):
 * hanya memegang state dan invariant dasar pesanan, tanpa logika pajak atau cetak PDF.
 */
final class Pesanan
{
    public function __construct(
        public readonly string $nomorPesanan,
        public readonly string $pelanggan,
        public readonly string $kontak,
        public readonly float $subtotal,
    ) {
        if (trim($this->nomorPesanan) === '') {
            throw new InvalidArgumentException('Nomor pesanan tidak boleh kosong.');
        }

        if (trim($this->pelanggan) === '') {
            throw new InvalidArgumentException('Nama pelanggan tidak boleh kosong.');
        }

        if (trim($this->kontak) === '') {
            throw new InvalidArgumentException('Kontak pelanggan tidak boleh kosong.');
        }

        if ($this->subtotal < 0.0) {
            throw new InvalidArgumentException('Subtotal pesanan tidak boleh negatif.');
        }
    }
}
