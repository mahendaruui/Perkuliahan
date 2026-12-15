<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\Mahasiswa;

/**
 * Kontrak persistensi entitas Mahasiswa (File-Based Repository Pattern).
 */
interface MahasiswaRepositoryInterface
{
    public function simpan(Mahasiswa $mhs): void;

    public function cariBerdasarkanNim(string $nim): ?Mahasiswa;

    /** @return array<string, Mahasiswa> */
    public function ambilSemua(): array;

    public function hapus(string $nim): bool;
}
