<?php

declare(strict_types=1);

namespace App\Domain\Diskon;

final class DiskonFlashSale implements DiskonStrategyInterface
{
    public function namaStrategi(): string
    {
        return 'Flash Sale (20%)';
    }

    public function hitungDiskon(float $subtotal): float
    {
        return max(0.0, $subtotal * 0.20);
    }
}
