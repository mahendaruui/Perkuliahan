<?php

declare(strict_types=1);

namespace App\Infrastructure\IO;

use App\Domain\Model\Mahasiswa;
use RuntimeException;

/**
 * Layanan ekspor daftar Mahasiswa ke berkas CSV dengan penguncian eksklusif (LOCK_EX).
 */
final class CsvExportService
{
    /**
     * Mengekspor koleksi Mahasiswa ke berkas CSV laporan kelulusan.
     *
     * @param iterable<Mahasiswa> $daftarMahasiswa
     */
    public function eksporLaporanKelulusan(iterable $daftarMahasiswa, string $targetPath): int
    {
        $direktori = dirname($targetPath);
        if (!is_dir($direktori) && !mkdir($direktori, 0755, true) && !is_dir($direktori)) {
            throw new RuntimeException("Gagal membuat direktori tujuan: {$direktori}");
        }

        $handle = fopen($targetPath, 'wb');
        if ($handle === false) {
            throw new RuntimeException("Gagal membuka berkas tujuan untuk ditulis: {$targetPath}");
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException("Gagal memperoleh kunci eksklusif untuk: {$targetPath}");
            }

            fputcsv($handle, ['NIM', 'Nama', 'Program Studi', 'IPK', 'Predikat'], ',', '"', '');

            $jumlah = 0;
            foreach ($daftarMahasiswa as $mhs) {
                fputcsv($handle, [
                    $mhs->nim,
                    $mhs->nama,
                    $mhs->programStudi,
                    number_format($mhs->ipk, 2, '.', ''),
                    $mhs->statusKelulusan(),
                ], ',', '"', '');
                $jumlah++;
            }

            fflush($handle);
            flock($handle, LOCK_UN);

            return $jumlah;
        } finally {
            fclose($handle);
        }
    }
}
