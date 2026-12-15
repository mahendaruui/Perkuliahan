<?php

declare(strict_types=1);

namespace App\Domain\Payment;

/**
 * Abstraksi pemroses pembayaran (Dependency Inversion Principle).
 */
interface PaymentProcessorInterface
{
    public function namaMetode(): string;

    public function bayar(float $nominal): bool;
}
