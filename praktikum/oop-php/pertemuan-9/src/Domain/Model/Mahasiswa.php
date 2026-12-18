<?php

declare(strict_types=1);

namespace App\Domain\Model;

use InvalidArgumentException;

final class Mahasiswa
{
    public function __construct(
        public readonly string $nim,
        public readonly string $nama,
        public readonly float $ipk,
        public readonly string $programStudi = 'Informatika',
    ) {
        if (trim($nim) === '' || trim($nama) === '') {
            throw new InvalidArgumentException('NIM dan nama mahasiswa wajib diisi.');
        }

        if ($ipk < 0.0 || $ipk > 4.0) {
            throw new InvalidArgumentException('IPK harus berada di rentang 0.00 hingga 4.00.');
        }
    }

    public function getRingkasan(): string
    {
        return sprintf('[%s] %s (%s, IPK %.2f)', $this->nim, $this->nama, $this->programStudi, $this->ipk);
    }
}
