<?php

declare(strict_types=1);

namespace App\Domain\Exception;

use Throwable;

final class BatasHarianTerlampauiException extends DomainExceptionBase
{
    public function __construct(
        public readonly float $batasHarian,
        public readonly float $akumulasiHariIni,
        public readonly float $nominalDiminta,
        int $code = 422,
        ?Throwable $previous = null,
    ) {
        $sisaLimit = max(0.0, $batasHarian - $akumulasiHariIni);
        $pesan = sprintf(
            'Transaksi Rp %s melebihi sisa limit harian (Rp %s dari batas Rp %s).',
            number_format($nominalDiminta, 0, ',', '.'),
            number_format($sisaLimit, 0, ',', '.'),
            number_format($batasHarian, 0, ',', '.'),
        );

        parent::__construct($pesan, $code, $previous);
    }

    public function kodeError(): string
    {
        return 'BATAS_HARIAN_TERLAMPAUI';
    }
}
