<?php

declare(strict_types=1);

namespace Payment;

final class Transaction
{
    public function __construct(
        public readonly string $kodeReferensi,
        public readonly string $kanal,
        public readonly string $status = 'LUNAS',
    ) {}

    public function deskripsi(): string
    {
        return "[Payment\\Transaction] Ref {$this->kodeReferensi} via {$this->kanal} ({$this->status})";
    }
}
