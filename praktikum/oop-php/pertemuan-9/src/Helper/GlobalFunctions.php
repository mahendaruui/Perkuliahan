<?php

declare(strict_types=1);

namespace App\Helper;

const MAX_SKS_SEMESTER = 24;

function formatRupiah(float $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}
