<?php

declare(strict_types=1);

namespace App\Domain\Diskon;

/**
 * Kontrak strategi diskon (Open/Closed Principle).
 * Strategi baru dapat ditambahkan tanpa memodifikasi TransaksiPipelineService.
 */
interface DiskonStrategyInterface
{
    public function namaStrategi(): string;

    public function hitungDiskon(float $subtotal): float;
}
