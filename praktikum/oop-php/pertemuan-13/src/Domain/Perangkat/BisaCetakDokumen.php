<?php

declare(strict_types=1);

namespace App\Domain\Perangkat;

/**
 * Role interface untuk perangkat yang mendukung pencetakan dokumen (ISP).
 */
interface BisaCetakDokumen
{
    public function cetak(string $dokumen): string;
}
