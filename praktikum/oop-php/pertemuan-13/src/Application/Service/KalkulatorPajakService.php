<?php

declare(strict_types=1);

namespace App\Application\Service;

use InvalidArgumentException;

/**
 * Layanan kalkulasi pajak terpisah dari model Pesanan (Single Responsibility Principle).
 */
final class KalkulatorPajakService
{
    public function hitungPpn(float $nominal, float $persen = 0.11): float
    {
        if ($nominal < 0.0) {
            throw new InvalidArgumentException('Nominal untuk perhitungan pajak tidak boleh negatif.');
        }

        if ($persen < 0.0 || $persen > 1.0) {
            throw new InvalidArgumentException('Persentase pajak harus berada pada rentang 0.00 sampai 1.00.');
        }

        return $nominal * $persen;
    }
}
