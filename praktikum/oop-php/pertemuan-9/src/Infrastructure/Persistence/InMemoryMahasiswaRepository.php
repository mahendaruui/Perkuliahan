<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Model\Mahasiswa;
use App\Domain\Repository\MahasiswaRepositoryInterface;

final class InMemoryMahasiswaRepository implements MahasiswaRepositoryInterface
{
    /** @var array<string, Mahasiswa> */
    private array $penyimpanan = [];

    public function simpan(Mahasiswa $mahasiswa): void
    {
        $this->penyimpanan[$mahasiswa->nim] = $mahasiswa;
    }

    public function cariBerdasarkanNim(string $nim): ?Mahasiswa
    {
        return $this->penyimpanan[$nim] ?? null;
    }

    public function ambilSemua(): array
    {
        return array_values($this->penyimpanan);
    }
}
