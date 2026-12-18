<?php

declare(strict_types=1);

namespace App\Domain\Model;

use InvalidArgumentException;

final class MataKuliah
{
    public function __construct(
        public readonly string $kode,
        public readonly string $nama,
        public readonly int $sks,
    ) {
        if (trim($kode) === '' || trim($nama) === '') {
            throw new InvalidArgumentException('Kode dan nama mata kuliah wajib diisi.');
        }

        if ($sks < 1 || $sks > 6) {
            throw new InvalidArgumentException('Bobot SKS mata kuliah harus antara 1 hingga 6.');
        }
    }
}
