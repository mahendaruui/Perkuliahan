<?php

declare(strict_types=1);

namespace App\Infrastructure\Payment;

use App\Domain\Payment\PaymentProcessorInterface;

final class QrisPaymentProcessor implements PaymentProcessorInterface
{
    public function namaMetode(): string
    {
        return 'QRIS';
    }

    public function bayar(float $nominal): bool
    {
        return $nominal >= 0.0;
    }
}
