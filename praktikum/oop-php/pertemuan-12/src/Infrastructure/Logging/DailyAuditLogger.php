<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use InvalidArgumentException;
use RuntimeException;

/**
 * Audit logger persisten berbasis berkas harian dengan penguncian LOCK_EX.
 */
final class DailyAuditLogger
{
    public function __construct(
        private readonly string $logDirectory,
    ) {
        if (trim($this->logDirectory) === '') {
            throw new InvalidArgumentException('Direktori log tidak boleh kosong.');
        }

        if (!is_dir($this->logDirectory) && !mkdir($this->logDirectory, 0755, true) && !is_dir($this->logDirectory)) {
            throw new RuntimeException("Gagal membuat direktori log: {$this->logDirectory}");
        }
    }

    public function log(string $tingkat, string $pesan, ?string $tanggal = null): string
    {
        if (trim($pesan) === '') {
            throw new InvalidArgumentException('Pesan audit log tidak boleh kosong.');
        }

        $tanggalFile = $tanggal ?? date('Y-m-d');
        $namaFile = sprintf('%s/audit_%s.log', rtrim($this->logDirectory, '/'), $tanggalFile);
        $timestamp = date('Y-m-d H:i:s');
        $barisLog = sprintf("[%s] [%s] %s\n", $timestamp, strtoupper(trim($tingkat)), $pesan);

        $hasil = file_put_contents($namaFile, $barisLog, FILE_APPEND | LOCK_EX);
        if ($hasil === false) {
            throw new RuntimeException("Gagal menulis audit log ke berkas: {$namaFile}");
        }

        return $namaFile;
    }

    /**
     * Membaca seluruh baris log pada tanggal tertentu (default: hari ini).
     *
     * @return string[]
     */
    public function bacaLog(?string $tanggal = null): array
    {
        $tanggalFile = $tanggal ?? date('Y-m-d');
        $namaFile = sprintf('%s/audit_%s.log', rtrim($this->logDirectory, '/'), $tanggalFile);

        if (!is_file($namaFile)) {
            return [];
        }

        $baris = file($namaFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        return $baris === false ? [] : $baris;
    }
}
