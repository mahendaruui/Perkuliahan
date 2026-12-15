<?php

declare(strict_types=1);

namespace App\Domain\Notification;

/**
 * Abstraksi kanal notifikasi (Dependency Inversion Principle).
 */
interface NotifierInterface
{
    public function kanal(): string;

    public function kirimNotifikasi(string $tujuan, string $pesan): bool;
}
