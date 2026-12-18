<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Exception\DomainExceptionBase;
use Throwable;

final class GlobalExceptionHandler
{
    public function __construct(
        private readonly bool $modeProduksi = true,
    ) {}

    /**
     * Mengubah Throwable apa pun menjadi respons terstruktur aman (OWASP) + log berantai.
     *
     * @return array{
     *     status_http: int,
     *     respon: array<string, mixed>,
     *     log_internal: string,
     *     rantai: list<string>
     * }
     */
    public function tangani(Throwable $e): array
    {
        $statusHttp = match (true) {
            $e instanceof DomainExceptionBase => $e->getCode() >= 400 ? $e->getCode() : 422,
            $e instanceof \InvalidArgumentException, $e instanceof \DomainException => 400,
            default => 500,
        };

        $rantai = [];
        $cursor = $e;
        while ($cursor !== null) {
            $rantai[] = sprintf(
                '%s: %s (%s:%d)',
                $cursor::class,
                $cursor->getMessage(),
                basename($cursor->getFile()),
                $cursor->getLine(),
            );
            $cursor = $cursor->getPrevious();
        }

        $logInternal = '[CRITICAL] ' . implode(' <- CAUSED BY -> ', $rantai);

        if ($this->modeProduksi) {
            $kode = $e instanceof DomainExceptionBase ? $e->kodeError() : 'INTERNAL_ERROR';
            $pesan = $e instanceof DomainExceptionBase
                ? $e->getMessage()
                : 'Terjadi gangguan sistem internal. Silakan coba beberapa saat lagi.';

            $respon = [
                'status' => 'error',
                'kode' => $kode,
                'pesan' => $pesan,
            ];
        } else {
            $respon = [
                'status' => 'error',
                'class' => $e::class,
                'pesan' => $e->getMessage(),
                'file' => basename($e->getFile()),
                'baris' => $e->getLine(),
                'caused_by' => $e->getPrevious()?->getMessage(),
            ];
        }

        return [
            'status_http' => $statusHttp,
            'respon' => $respon,
            'log_internal' => $logInternal,
            'rantai' => $rantai,
        ];
    }
}
