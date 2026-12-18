<?php

declare(strict_types=1);

namespace Payment;

use InvalidArgumentException;

final class Invoice
{
    public function __construct(
        public readonly string $nomor,
        public readonly float $nominal,
        public readonly string $metode = 'QRIS',
    ) {
        if ($nominal <= 0) {
            throw new InvalidArgumentException('Nominal tagihan pembayaran harus lebih besar dari 0.');
        }
    }

    public function ringkasan(): string
    {
        return sprintf('[Payment\\Invoice] #%s (%s) — Rp %s', $this->nomor, $this->metode, number_format($this->nominal, 0, ',', '.'));
    }
}
