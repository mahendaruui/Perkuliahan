<?php

declare(strict_types=1);

namespace Accounting;

final class Transaction
{
    public function __construct(
        public readonly string $kodeAkun,
        public readonly string $keterangan,
    ) {}

    public function deskripsi(): string
    {
        return "[Accounting\\Transaction] Akun {$this->kodeAkun} — {$this->keterangan}";
    }
}
