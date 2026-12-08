<?php

declare(strict_types=1);

namespace App\Domain\Model;

use ArrayIterator;
use Countable;
use InvalidArgumentException;
use IteratorAggregate;
use JsonSerializable;
use Traversable;

/**
 * First-Class Collection untuk entitas Mahasiswa.
 *
 * Tanggung jawab class ini hanya satu: menjadi wadah bertipe untuk Mahasiswa.
 * Transformasi seperti filter dan sort selalu mengembalikan koleksi baru
 * sehingga koleksi asli tidak berubah (immutable transformation).
 */
final class MahasiswaCollection implements Countable, IteratorAggregate, JsonSerializable
{
    /** @var array<string, Mahasiswa> */
    private array $items = [];

    public function __construct(Mahasiswa ...$mahasiswa)
    {
        foreach ($mahasiswa as $mhs) {
            $this->tambah($mhs);
        }
    }

    /**
     * Menambahkan mahasiswa dengan NIM sebagai key.
     * NIM yang sama akan menggantikan data sebelumnya (upsert).
     */
    public function tambah(Mahasiswa $mahasiswa): self
    {
        $this->items[$mahasiswa->nim] = $mahasiswa;

        return $this;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }

    public function jsonSerialize(): array
    {
        return array_values($this->items);
    }

    public function cariBerdasarkanNim(string $nim): ?Mahasiswa
    {
        return $this->items[$nim] ?? null;
    }

    /** @return string[] */
    public function ambilSemuaNama(): array
    {
        return array_map(
            static fn (Mahasiswa $mahasiswa): string => $mahasiswa->nama,
            array_values($this->items),
        );
    }

    /**
     * Filter dilakukan pada salinan koleksi, bukan pada $this->items.
     */
    public function filterCumLaude(float $batasIpk = 3.50): self
    {
        if ($batasIpk < 0.0 || $batasIpk > 4.0) {
            throw new InvalidArgumentException('Batas IPK harus berada pada rentang 0.00 sampai 4.00.');
        }

        $hasil = array_filter(
            $this->items,
            static fn (Mahasiswa $mahasiswa): bool => $mahasiswa->ipk >= $batasIpk,
        );

        return self::fromItems($hasil);
    }

    public function hitungRataRataIpk(): float
    {
        if ($this->items === []) {
            return 0.0;
        }

        $total = array_reduce(
            $this->items,
            static fn (float $total, Mahasiswa $mahasiswa): float => $total + $mahasiswa->ipk,
            0.0,
        );

        return $total / count($this->items);
    }

    public function urutkanBerdasarkanIpkTertinggi(): self
    {
        $salinan = $this->items;

        uasort(
            $salinan,
            static fn (Mahasiswa $a, Mahasiswa $b): int => $b->ipk <=> $a->ipk,
        );

        return self::fromItems($salinan);
    }

    public function pertama(): ?Mahasiswa
    {
        $key = array_key_first($this->items);

        return $key === null ? null : $this->items[$key];
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    /** @param array<string, Mahasiswa> $items */
    private static function fromItems(array $items): self
    {
        $collection = new self();
        $collection->items = $items;

        return $collection;
    }
}
