<?php

declare(strict_types=1);

namespace Accounting;

use InvalidArgumentException;

final class Invoice
{
    public function __construct(
        public readonly string $nomorJurnal,
        public readonly float $debit,
        public readonly float $kredit,
    ) {
        if ($debit < 0 || $kredit < 0) {
            throw new InvalidArgumentException('Nilai debit dan kredit tidak boleh negatif.');
        }
    }

    public function seimbang(): bool
    {
        return abs($this->debit - $this->kredit) < 0.01;
    }

    public function ringkasan(): string
    {
        $status = $this->seimbang() ? 'SEIMBANG' : 'TIDAK SEIMBANG';
        return sprintf('[Accounting\\Invoice] Jurnal %s — D/K Rp %s (%s)', $this->nomorJurnal, number_format($this->debit, 0, ',', '.'), $status);
    }
}
