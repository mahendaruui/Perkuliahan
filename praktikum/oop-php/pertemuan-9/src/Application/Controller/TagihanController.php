<?php

declare(strict_types=1);

namespace App\Application\Controller;

use Accounting\Invoice as AccountingInvoice;
use Accounting\Transaction as AccountingTransaction;
use App\Domain\Model\Mahasiswa;
use DateTimeImmutable;
use Payment\Invoice as PaymentInvoice;
use Payment\Transaction as PaymentTransaction;

use function App\Helper\formatRupiah;

final class TagihanController
{
    /**
     * Memproses tagihan UKT dengan dua class bernama identik (`Invoice` dan `Transaction`)
     * dari namespace `Payment` dan `Accounting` sekaligus via aliasing (`use ... as ...`).
     *
     * @return array{
     *     mahasiswa: string,
     *     nominal: string,
     *     waktu: string,
     *     payment_class: class-string,
     *     accounting_class: class-string,
     *     payment_invoice: string,
     *     accounting_invoice: string,
     *     payment_tx: string,
     *     accounting_tx: string
     * }
     */
    public function prosesPembayaranUkt(Mahasiswa $mahasiswa, string $nomorTagihan, float $nominal): array
    {
        $paymentInvoice = new PaymentInvoice($nomorTagihan, $nominal, 'Virtual Account');
        $accountingInvoice = new AccountingInvoice('JRN-' . $nomorTagihan, $nominal, $nominal);

        $paymentTx = new PaymentTransaction('REF-' . $nomorTagihan, 'Bank Syariah');
        $accountingTx = new AccountingTransaction('1101-KAS', 'Pembayaran UKT ' . $mahasiswa->nim);

        $waktu = new DateTimeImmutable('2026-09-15 09:30:00');

        return [
            'mahasiswa' => $mahasiswa->getRingkasan(),
            'nominal' => formatRupiah($nominal),
            'waktu' => $waktu->format('Y-m-d H:i:s'),
            'payment_class' => $paymentInvoice::class,
            'accounting_class' => $accountingInvoice::class,
            'payment_invoice' => $paymentInvoice->ringkasan(),
            'accounting_invoice' => $accountingInvoice->ringkasan(),
            'payment_tx' => $paymentTx->deskripsi(),
            'accounting_tx' => $accountingTx->deskripsi(),
        ];
    }
}
