<?php

declare(strict_types=1);

namespace App\Infrastructure\Perangkat;

use App\Domain\Perangkat\BisaCetakDokumen;
use App\Domain\Perangkat\BisaFaksimili;
use App\Domain\Perangkat\BisaPindaiDokumen;

/**
 * Mesin multifungsi mengimplementasikan seluruh role interface yang relevan (ISP).
 */
final class MesinFotokopiMultifungsi implements BisaCetakDokumen, BisaPindaiDokumen, BisaFaksimili
{
    public function cetak(string $dokumen): string
    {
        return "[MESIN MULTIFUNGSI] Mencetak cepat laser '{$dokumen}'.";
    }

    public function scan(string $dokumen): string
    {
        return "[MESIN MULTIFUNGSI] Memindai '{$dokumen}' ke PDF.";
    }

    public function fax(string $nomorTujuan, string $dokumen): string
    {
        return "[MESIN MULTIFUNGSI] Mengirim fax '{$dokumen}' ke {$nomorTujuan}.";
    }
}
