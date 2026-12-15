<?php

declare(strict_types=1);

namespace App\Domain\Perangkat;

/**
 * Role interface untuk perangkat yang mendukung pemindaian dokumen (ISP).
 */
interface BisaPindaiDokumen
{
    public function scan(string $dokumen): string;
}
