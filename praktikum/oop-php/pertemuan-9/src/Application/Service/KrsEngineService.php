<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Model\{Mahasiswa, MataKuliah};
use App\Domain\Repository\MahasiswaRepositoryInterface;
use DomainException;
use RuntimeException;

use const App\Helper\MAX_SKS_SEMESTER;

final class KrsEngineService
{
    public function __construct(
        private readonly MahasiswaRepositoryInterface $repository,
    ) {}

    public function hitungMaksimalSks(Mahasiswa $mahasiswa): int
    {
        return match (true) {
            $mahasiswa->ipk >= 3.50 => MAX_SKS_SEMESTER,
            $mahasiswa->ipk >= 3.00 => 22,
            $mahasiswa->ipk >= 2.50 => 20,
            default => 18,
        };
    }

    /**
     * @return array{
     *     mahasiswa: Mahasiswa,
     *     batas_sks: int,
     *     total_sks: int,
     *     mata_kuliah: list<MataKuliah>
     * }
     */
    public function daftarkanKrs(string $nim, MataKuliah ...$daftarMk): array
    {
        $mahasiswa = $this->repository->cariBerdasarkanNim($nim)
            ?? throw new RuntimeException("Mahasiswa dengan NIM {$nim} tidak ditemukan.");

        $batasSks = $this->hitungMaksimalSks($mahasiswa);
        $totalSks = array_sum(array_map(static fn (MataKuliah $mk): int => $mk->sks, $daftarMk));

        if ($totalSks > $batasSks) {
            throw new DomainException("Total {$totalSks} SKS melebihi batas maksimal ({$batasSks} SKS) untuk IPK {$mahasiswa->ipk}.");
        }

        return [
            'mahasiswa' => $mahasiswa,
            'batas_sks' => $batasSks,
            'total_sks' => $totalSks,
            'mata_kuliah' => array_values($daftarMk),
        ];
    }
}
