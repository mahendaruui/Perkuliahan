<?php

declare(strict_types=1);

namespace App\Domain\Diskon;

final class TanpaDiskon implements DiskonStrategyInterface
{
    public function namaStrategi(): string
    {
        return 'Tanpa Diskon (0%)';
    }

    public function hitungDiskon(float $subtotal): float
    {
        return 0.0;
    }
}
