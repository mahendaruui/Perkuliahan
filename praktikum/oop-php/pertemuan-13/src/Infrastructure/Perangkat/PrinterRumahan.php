<?php

declare(strict_types=1);

namespace App\Infrastructure\Perangkat;

use App\Domain\Perangkat\BisaCetakDokumen;

/**
 * Printer rumahan hanya mengimplementasikan kontrak cetak (ISP).
 */
final class PrinterRumahan implements BisaCetakDokumen
{
    public function cetak(string $dokumen): string
    {
        return "[PRINTER RUMAHAN] Mencetak '{$dokumen}' pada kertas A4.";
    }
}
