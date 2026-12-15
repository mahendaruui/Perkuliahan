<?php

declare(strict_types=1);

namespace App\Infrastructure\Notification;

use App\Domain\Notification\NotifierInterface;

final class WhatsAppNotifier implements NotifierInterface
{
    /** @var array<int, array{tujuan: string, pesan: string}> */
    private array $riwayat = [];

    public function kanal(): string
    {
        return 'WhatsApp';
    }

    public function kirimNotifikasi(string $tujuan, string $pesan): bool
    {
        if (trim($tujuan) === '' || trim($pesan) === '') {
            return false;
        }

        $this->riwayat[] = [
            'tujuan' => $tujuan,
            'pesan' => $pesan,
        ];

        return true;
    }

    /** @return array<int, array{tujuan: string, pesan: string}> */
    public function riwayatTerkirim(): array
    {
        return $this->riwayat;
    }
}
