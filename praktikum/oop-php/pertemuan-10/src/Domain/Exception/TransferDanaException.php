<?php

declare(strict_types=1);

namespace App\Domain\Exception;

use Throwable;

final class TransferDanaException extends DomainExceptionBase
{
    public function __construct(
        string $pesan,
        int $code = 503,
        ?Throwable $previous = null,
    ) {
        parent::__construct($pesan, $code, $previous);
    }

    public function kodeError(): string
    {
        return 'TRANSFER_GAGAL';
    }
}
