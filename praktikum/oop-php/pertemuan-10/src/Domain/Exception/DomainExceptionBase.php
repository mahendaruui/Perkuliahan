<?php

declare(strict_types=1);

namespace App\Domain\Exception;

use RuntimeException;

abstract class DomainExceptionBase extends RuntimeException
{
    abstract public function kodeError(): string;
}
