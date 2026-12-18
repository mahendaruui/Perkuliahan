<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\Mahasiswa;

interface MahasiswaRepositoryInterface
{
    public function simpan(Mahasiswa $mahasiswa): void;

    public function cariBerdasarkanNim(string $nim): ?Mahasiswa;

    /**
     * @return list<Mahasiswa>
     */
    public function ambilSemua(): array;
}
