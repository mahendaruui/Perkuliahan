<?php

declare(strict_types=1);

namespace App\Domain\Exception;

use Throwable;

final class SaldoTidakCukupException extends DomainExceptionBase
{
    public function __construct(
        public readonly string $nomorRekening,
        public readonly float $saldoTersedia,
        public readonly float $nominalDiminta,
        int $code = 422,
        ?Throwable $previous = null,
    ) {
        $pesan = sprintf(
            'Penarikan gagal pada rekening [%s]. Saldo tersedia: Rp %s, nominal diminta: Rp %s.',
            $nomorRekening,
            number_format($saldoTersedia, 0, ',', '.'),
            number_format($nominalDiminta, 0, ',', '.'),
        );

        parent::__construct($pesan, $code, $previous);
    }

    public function kodeError(): string
    {
        return 'SALDO_TIDAK_CUKUP';
    }

    public function kekurangan(): float
    {
        return max(0.0, $this->nominalDiminta - $this->saldoTersedia);
    }
}
