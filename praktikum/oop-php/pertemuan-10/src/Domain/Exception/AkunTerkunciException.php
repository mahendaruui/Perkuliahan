<?php

declare(strict_types=1);

namespace App\Domain\Exception;

use Throwable;

final class AkunTerkunciException extends DomainExceptionBase
{
    public function __construct(
        public readonly string $nomorRekening,
        public readonly string $alasan = 'Terblokir otomatis oleh sistem keamanan.',
        int $code = 423,
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            "Rekening [{$nomorRekening}] terkunci: {$alasan}",
            $code,
            $previous,
        );
    }

    public function kodeError(): string
    {
        return 'AKUN_TERKUNCI';
    }
}
