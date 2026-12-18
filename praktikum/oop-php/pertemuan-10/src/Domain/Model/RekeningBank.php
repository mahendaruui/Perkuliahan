<?php

declare(strict_types=1);

namespace App\Domain\Model;

use App\Domain\Exception\AkunTerkunciException;
use App\Domain\Exception\BatasHarianTerlampauiException;
use App\Domain\Exception\SaldoTidakCukupException;
use InvalidArgumentException;

final class RekeningBank
{
    public function __construct(
        public readonly string $nomorRekening,
        public readonly string $pemilik,
        private float $saldo,
        public readonly float $batasHarian = 5_000_000.0,
        private float $akumulasiHariIni = 0.0,
        private bool $terkunci = false,
    ) {
        if (trim($nomorRekening) === '' || trim($pemilik) === '') {
            throw new InvalidArgumentException('Nomor rekening dan nama pemilik wajib diisi.');
        }

        if ($saldo < 0) {
            throw new InvalidArgumentException('Saldo awal rekening tidak boleh negatif.');
        }

        if ($batasHarian <= 0) {
            throw new InvalidArgumentException('Batas harian harus lebih besar dari 0.');
        }
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getAkumulasiHariIni(): float
    {
        return $this->akumulasiHariIni;
    }

    public function isTerkunci(): bool
    {
        return $this->terkunci;
    }

    public function kunci(): void
    {
        $this->terkunci = true;
    }

    public function bukaKunci(): void
    {
        $this->terkunci = false;
    }

    public function setor(float $nominal): void
    {
        if ($this->terkunci) {
            throw new AkunTerkunciException($this->nomorRekening, 'Setoran ditolak karena akun terkunci.');
        }

        if ($nominal <= 0) {
            throw new InvalidArgumentException('Nominal setoran harus lebih besar dari 0.');
        }

        $this->saldo += $nominal;
    }

    public function tarik(float $nominal): void
    {
        if ($this->terkunci) {
            throw new AkunTerkunciException($this->nomorRekening, 'Terindikasi 3x salah PIN.');
        }

        if ($nominal <= 0) {
            throw new InvalidArgumentException('Nominal penarikan harus bernilai positif.');
        }

        if ($this->akumulasiHariIni + $nominal > $this->batasHarian) {
            throw new BatasHarianTerlampauiException(
                batasHarian: $this->batasHarian,
                akumulasiHariIni: $this->akumulasiHariIni,
                nominalDiminta: $nominal,
            );
        }

        if ($nominal > $this->saldo) {
            throw new SaldoTidakCukupException(
                nomorRekening: $this->nomorRekening,
                saldoTersedia: $this->saldo,
                nominalDiminta: $nominal,
            );
        }

        $this->saldo -= $nominal;
        $this->akumulasiHariIni += $nominal;
    }
}
