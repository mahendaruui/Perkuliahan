<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Model\Mahasiswa;
use App\Domain\Repository\MahasiswaRepositoryInterface;
use JsonException;
use RuntimeException;

/**
 * Implementasi Repository Mahasiswa berbasis berkas JSON dengan penguncian eksklusif (LOCK_EX).
 */
final class JsonMahasiswaRepository implements MahasiswaRepositoryInterface
{
    public function __construct(
        private readonly string $filePath,
    ) {
        $direktori = dirname($this->filePath);
        if (!is_dir($direktori) && !mkdir($direktori, 0755, true) && !is_dir($direktori)) {
            throw new RuntimeException("Gagal membuat direktori penyimpanan: {$direktori}");
        }

        if (!is_file($this->filePath)) {
            $this->tulisJson([]);
        }
    }

    /**
     * @return array<string, Mahasiswa>
     */
    public function ambilSemua(): array
    {
        $json = file_get_contents($this->filePath);
        if ($json === false) {
            throw new RuntimeException("Gagal membaca berkas: {$this->filePath}");
        }

        if (trim($json) === '') {
            return [];
        }

        if (function_exists('json_validate') && !json_validate($json)) {
            throw new JsonException("Format JSON tidak valid pada berkas: {$this->filePath}");
        }

        /** @var array<int, array{nim: string, nama: string, ipk: float|int|string, program_studi?: string}> $data */
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        $koleksi = [];
        foreach ($data as $item) {
            $mhs = new Mahasiswa(
                nim: (string) $item['nim'],
                nama: (string) $item['nama'],
                ipk: (float) $item['ipk'],
                programStudi: (string) ($item['program_studi'] ?? 'Informatika'),
            );
            $koleksi[$mhs->nim] = $mhs;
        }

        return $koleksi;
    }

    public function cariBerdasarkanNim(string $nim): ?Mahasiswa
    {
        $semua = $this->ambilSemua();
        return $semua[$nim] ?? null;
    }

    public function simpan(Mahasiswa $mhs): void
    {
        $semua = $this->ambilSemua();
        $semua[$mhs->nim] = $mhs;

        $this->tulisJson(array_values($semua));
    }

    public function hapus(string $nim): bool
    {
        $semua = $this->ambilSemua();
        if (!isset($semua[$nim])) {
            return false;
        }

        unset($semua[$nim]);
        $this->tulisJson(array_values($semua));

        return true;
    }

    /**
     * @param array<int, Mahasiswa> $daftar
     */
    private function tulisJson(array $daftar): void
    {
        $payload = json_encode(
            $daftar,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );

        $hasil = file_put_contents($this->filePath, $payload . PHP_EOL, LOCK_EX);
        if ($hasil === false) {
            throw new RuntimeException("Gagal menulis berkas JSON: {$this->filePath}");
        }
    }
}
