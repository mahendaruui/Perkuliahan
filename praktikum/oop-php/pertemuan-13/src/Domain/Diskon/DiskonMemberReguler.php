<?php

declare(strict_types=1);

namespace App\Domain\Diskon;

final class DiskonMemberReguler implements DiskonStrategyInterface
{
    public function namaStrategi(): string
    {
        return 'Member Reguler (5%)';
    }

    public function hitungDiskon(float $subtotal): float
    {
        return max(0.0, $subtotal * 0.05);
    }
}
