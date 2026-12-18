<?php

declare(strict_types=1);

namespace App\Domain\Model;

use DomainException;
use InvalidArgumentException;

final class ProfilPengguna
{
    public function __construct(
        public readonly string $username,
        public readonly string $email,
        public readonly string $tier = 'UMUM',
    ) {
        if (trim($username) === '') {
            throw new InvalidArgumentException('Username tidak boleh kosong.');
        }

        if (!str_contains($email, '@')) {
            throw new InvalidArgumentException('Format email tidak valid.');
        }
    }

    /**
     * Mendemonstrasikan `throw` sebagai Expression (PHP 8.0+) pada Null Coalescing.
     *
     * @param array<string, mixed> $payload
     */
    public static function dariArray(array $payload): self
    {
        $username = $payload['username'] ?? throw new InvalidArgumentException('Username wajib diisi!');
        $email = $payload['email'] ?? throw new InvalidArgumentException('Email wajib diisi!');
        $tier = $payload['tier'] ?? 'UMUM';

        return new self(
            username: (string) $username,
            email: (string) $email,
            tier: strtoupper((string) $tier),
        );
    }

    /**
     * Mendemonstrasikan `throw` Expression langsung pada lengan default `match`.
     */
    public function diskonTier(): float
    {
        return match ($this->tier) {
            'VIP' => 0.20,
            'MEMBER' => 0.10,
            'UMUM' => 0.00,
            default => throw new DomainException("Tier keanggotaan '{$this->tier}' tidak dikenal."),
        };
    }
}
