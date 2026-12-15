<?php

declare(strict_types=1);

namespace App\Infrastructure\IO;

use App\Domain\Model\Mahasiswa;
use RuntimeException;
use SplFileObject;

/**
 * Pembaca berkas CSV hemat memori menggunakan SplFileObject (Stream I/O).
 */
final class CsvMahasiswaReader
{
    /**
     * Membaca berkas CSV baris per baris tanpa memuat seluruh file ke memori.
     *
     * Format kolom: nim,nama,ipk[,program_studi]
     *
     * @return Mahasiswa[]
     */
    public function bacaData(string $pathFile): array
    {
        if (!is_file($pathFile)) {
            throw new RuntimeException("Berkas CSV tidak ditemukan: {$pathFile}");
        }

        $file = new SplFileObject($pathFile, 'r');
        $file->setFlags(
            SplFileObject::READ_CSV
            | SplFileObject::SKIP_EMPTY
            | SplFileObject::DROP_NEW_LINE
        );

        $daftarMahasiswa = [];
        $isHeader = true;

        foreach ($file as $baris) {
            if (!is_array($baris) || $baris === [null]) {
                continue;
            }

            if ($isHeader) {
                $isHeader = false;
                continue;
            }

            if (count($baris) < 3) {
                continue;
            }

            $nim = trim((string) $baris[0]);
            $nama = trim((string) $baris[1]);
            $ipk = (float) trim((string) $baris[2]);
            $prodi = isset($baris[3]) && trim((string) $baris[3]) !== ''
                ? trim((string) $baris[3])
                : 'Informatika';

            $daftarMahasiswa[] = new Mahasiswa(
                nim: $nim,
                nama: $nama,
                ipk: $ipk,
                programStudi: $prodi,
            );
        }

        return $daftarMahasiswa;
    }
}
