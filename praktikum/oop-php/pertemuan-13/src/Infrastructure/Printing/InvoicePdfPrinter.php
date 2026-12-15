<?php

declare(strict_types=1);

namespace App\Infrastructure\Printing;

use App\Domain\Model\Pesanan;

/**
 * Layanan pencetakan dokumen invoice terpisah (Single Responsibility Principle).
 */
final class InvoicePdfPrinter
{
    public function render(Pesanan $pesanan, float $pajak, float $diskon = 0.0): string
    {
        $totalAkhir = max(0.0, $pesanan->subtotal - $diskon) + $pajak;

        return sprintf(
            '[PDF INVOICE] %s | Pelanggan: %s | Total: Rp %s',
            $pesanan->nomorPesanan,
            $pesanan->pelanggan,
            number_format($totalAkhir, 0, ',', '.'),
        );
    }
}
