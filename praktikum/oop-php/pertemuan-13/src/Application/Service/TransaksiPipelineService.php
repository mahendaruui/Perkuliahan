<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Diskon\DiskonStrategyInterface;
use App\Domain\Model\Pesanan;
use App\Domain\Notification\NotifierInterface;
use App\Domain\Payment\PaymentProcessorInterface;
use App\Infrastructure\Printing\InvoicePdfPrinter;
use RuntimeException;

/**
 * Pipeline transaksi E-Commerce berstandar SOLID:
 * - SRP: mendelegasikan pajak ke KalkulatorPajakService & cetak ke InvoicePdfPrinter
 * - OCP: strategi diskon disuntikkan melalui DiskonStrategyInterface
 * - DIP: bergantung pada abstraksi PaymentProcessorInterface & NotifierInterface
 */
final class TransaksiPipelineService
{
    public function __construct(
        private readonly DiskonStrategyInterface $diskonStrategy,
        private readonly PaymentProcessorInterface $paymentProcessor,
        private readonly NotifierInterface $notifier,
        private readonly KalkulatorPajakService $kalkulatorPajak = new KalkulatorPajakService(),
        private readonly InvoicePdfPrinter $invoicePrinter = new InvoicePdfPrinter(),
    ) {}

    /**
     * @return array{
     *   nomor_pesanan: string,
     *   pelanggan: string,
     *   strategi_diskon: string,
     *   metode_pembayaran: string,
     *   kanal_notifikasi: string,
     *   subtotal: float,
     *   diskon: float,
     *   pajak: float,
     *   total_bayar: float,
     *   pembayaran_sukses: bool,
     *   notifikasi_terkirim: bool,
     *   invoice: string
     * }
     */
    public function selesaikanTransaksi(Pesanan $pesanan): array
    {
        $diskon = min($pesanan->subtotal, $this->diskonStrategy->hitungDiskon($pesanan->subtotal));
        $setelahDiskon = max(0.0, $pesanan->subtotal - $diskon);
        $pajak = $this->kalkulatorPajak->hitungPpn($setelahDiskon);
        $totalBayar = $setelahDiskon + $pajak;

        $pembayaranSukses = $this->paymentProcessor->bayar($totalBayar);
        if (!$pembayaranSukses) {
            throw new RuntimeException(
                "Pembayaran gagal diproses melalui {$this->paymentProcessor->namaMetode()}."
            );
        }

        $pesanNotifikasi = sprintf(
            'Pesanan %s sebesar Rp %s telah lunas via %s.',
            $pesanan->nomorPesanan,
            number_format($totalBayar, 0, ',', '.'),
            $this->paymentProcessor->namaMetode(),
        );

        $notifikasiTerkirim = $this->notifier->kirimNotifikasi($pesanan->kontak, $pesanNotifikasi);
        $invoice = $this->invoicePrinter->render($pesanan, $pajak, $diskon);

        return [
            'nomor_pesanan' => $pesanan->nomorPesanan,
            'pelanggan' => $pesanan->pelanggan,
            'strategi_diskon' => $this->diskonStrategy->namaStrategi(),
            'metode_pembayaran' => $this->paymentProcessor->namaMetode(),
            'kanal_notifikasi' => $this->notifier->kanal(),
            'subtotal' => $pesanan->subtotal,
            'diskon' => $diskon,
            'pajak' => $pajak,
            'total_bayar' => $totalBayar,
            'pembayaran_sukses' => $pembayaranSukses,
            'notifikasi_terkirim' => $notifikasiTerkirim,
            'invoice' => $invoice,
        ];
    }
}
