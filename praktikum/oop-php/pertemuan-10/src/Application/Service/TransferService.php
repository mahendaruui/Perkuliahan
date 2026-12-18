<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Exception\AkunTerkunciException;
use App\Domain\Exception\BatasHarianTerlampauiException;
use App\Domain\Exception\SaldoTidakCukupException;
use App\Domain\Exception\TransferDanaException;
use App\Domain\Model\RekeningBank;
use App\Infrastructure\Exception\KoneksiGatewayException;

final class TransferService
{
    private bool $lockAktif = false;

    /** @var list<string> */
    private array $riwayatCleanup = [];

    public function isLockAktif(): bool
    {
        return $this->lockAktif;
    }

    /**
     * @return list<string>
     */
    public function riwayatCleanup(): array
    {
        return $this->riwayatCleanup;
    }

    /**
     * Mendemonstrasikan `try-catch-finally`, Multi-Catch, Non-Capturing Catch,
     * dan `finally` yang tetap dieksekusi meskipun ada `return` di dalam `try`/`catch`.
     *
     * @return array{status: string, kode: string, pesan: string, saldo_sumber: float}
     */
    public function prosesTransferLokal(RekeningBank $sumber, RekeningBank $tujuan, float $nominal): array
    {
        $this->lockAktif = true;

        try {
            $sumber->tarik($nominal);
            $tujuan->setor($nominal);

            return [
                'status' => 'SUKSES',
                'kode' => 'OK',
                'pesan' => sprintf(
                    'Transfer Rp %s dari %s ke %s berhasil.',
                    number_format($nominal, 0, ',', '.'),
                    $sumber->nomorRekening,
                    $tujuan->nomorRekening,
                ),
                'saldo_sumber' => $sumber->getSaldo(),
            ];
        } catch (SaldoTidakCukupException | BatasHarianTerlampauiException $e) {
            // Multi-Catch: menangani pelanggaran saldo maupun limit harian dengan alur sama
            return [
                'status' => 'DITOLAK',
                'kode' => $e->kodeError(),
                'pesan' => $e->getMessage(),
                'saldo_sumber' => $sumber->getSaldo(),
            ];
        } catch (AkunTerkunciException) {
            // Non-Capturing Catch (PHP 8.0+): variabel $e diabaikan
            return [
                'status' => 'TERKUNCI',
                'kode' => 'AKUN_TERKUNCI',
                'pesan' => 'Akun sumber atau tujuan sedang dibekukan. Hubungi layanan nasabah.',
                'saldo_sumber' => $sumber->getSaldo(),
            ];
        } finally {
            // Blok finally PASTI dieksekusi meskipun try/catch sudah mengeksekusi `return`!
            $this->lockAktif = false;
            $this->riwayatCleanup[] = 'Lock transaksi dilepas oleh finally.';
        }
    }

    /**
     * Mendemonstrasikan Exception Chaining (`$previous`): membungkus error infrastruktur
     * rendah ke domain exception aman tanpa menghilangkan akar penyebabnya.
     */
    public function transferAntarBank(RekeningBank $sumber, string $kodeBankTujuan, float $nominal, bool $simulasiGatewayDown = false): string
    {
        $this->lockAktif = true;

        try {
            $sumber->tarik($nominal);

            if ($simulasiGatewayDown) {
                throw new KoneksiGatewayException(
                    "Timeout koneksi ke tcp://gateway-{$kodeBankTujuan}.internal:8443 setelah 3000ms (secret_token=XYZ-991)",
                );
            }

            return sprintf(
                'Transfer antar-bank [%s] senilai Rp %s sukses.',
                $kodeBankTujuan,
                number_format($nominal, 0, ',', '.'),
            );
        } catch (KoneksiGatewayException $e) {
            // Rollback saldo sebelum melempar wrapped exception
            $sumber->setor($nominal);

            throw new TransferDanaException(
                pesan: "Layanan transfer ke bank {$kodeBankTujuan} sedang gangguan sementara.",
                code: 503,
                previous: $e,
            );
        } finally {
            $this->lockAktif = false;
            $this->riwayatCleanup[] = 'Lock transfer antar-bank dilepas oleh finally.';
        }
    }
}
