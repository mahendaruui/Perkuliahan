<?php

declare(strict_types=1);

namespace App\Domain\Perangkat;

/**
 * Role interface untuk perangkat yang mendukung pengiriman faksimili (ISP).
 */
interface BisaFaksimili
{
    public function fax(string $nomorTujuan, string $dokumen): string;
}
