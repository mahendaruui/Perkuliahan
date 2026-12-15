<?php

declare(strict_types=1);

namespace App\Domain\Model;

use InvalidArgumentException;
use JsonSerializable;

/**
 * Model entitas mahasiswa.
 *
 * Properti dibuat readonly agar identitas akademik tidak berubah diam-diam
 * selama proses serialisasi dan persistensi ke berkas.
 */
final class Mahasiswa implements JsonSerializable
{
    public function __construct(
        public readonly string $nim,
        public readonly string $nama,
        public readonly float $ipk,
        public readonly string $programStudi = 'Informatika',
    ) {
        if (trim($this->nim) === '') {
            throw new InvalidArgumentException('NIM tidak boleh kosong.');
        }

        if (trim($this->nama) === '') {
            throw new InvalidArgumentException('Nama mahasiswa tidak boleh kosong.');
        }

        if ($this->ipk < 0.0 || $this->ipk > 4.0) {
            throw new InvalidArgumentException('IPK harus berada pada rentang 0.00 sampai 4.00.');
        }
    }

    public function statusKelulusan(): string
    {
        return match (true) {
            $this->ipk >= 3.50 => 'Cum Laude',
            $this->ipk >= 2.75 => 'Sangat Memuaskan',
            $this->ipk >= 2.00 => 'Memuaskan',
            default => 'Perlu Evaluasi',
        };
    }

    public function jsonSerialize(): array
    {
        return [
            'nim' => $this->nim,
            'nama' => $this->nama,
            'ipk' => $this->ipk,
            'program_studi' => $this->programStudi,
        ];
    }
}
