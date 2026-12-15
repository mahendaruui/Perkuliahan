<?php

declare(strict_types=1);

namespace App\Infrastructure\Payment;

use App\Domain\Payment\PaymentProcessorInterface;

final class TransferBankPaymentProcessor implements PaymentProcessorInterface
{
    public function namaMetode(): string
    {
        return 'Transfer Bank VA';
    }

    public function bayar(float $nominal): bool
    {
        return $nominal >= 0.0;
    }
}
