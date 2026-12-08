# Praktikum 11 — Object Collections & Modern Array (PHP 8+)

Contoh source code untuk **Minggu 11: Koleksi Objek & Manipulasi Array Modern** pada mata kuliah Pemrograman Berorientasi Objek (PHP 8+).

Paket ini berisi dua studi kasus:

1. **Analisis Data Yudisium** — `MahasiswaCollection` sebagai *First-Class Collection* yang mengimplementasikan `Countable`, `IteratorAggregate`, dan `JsonSerializable`.
2. **Koleksi Produk** — `ProdukCollection` dengan filter kategori, total nilai aset, stok kritis, dan pagination.

Semua transformasi koleksi bersifat **immutable**: `filter`, `sort`, dan `paginate` mengembalikan koleksi baru tanpa mengubah koleksi asli.

---

## Persyaratan

- PHP **8.1+** (disarankan 8.2 atau lebih baru).
- Tidak wajib Composer. Autoloader sederhana tersedia di `src/autoload.php`.
- Composer hanya opsional untuk PSR-4/IDE.

Cek versi:

```bash
php -v
```

---

## Struktur Proyek

```text
pertemuan-11/
├── demo.php                     # Demo CLI dua studi kasus
├── composer.json                # PSR-4 + script opsional
├── src/
│   ├── autoload.php             # Autoloader tanpa dependency
│   └── Domain/Model/
│       ├── Mahasiswa.php
│       ├── MahasiswaCollection.php
│       ├── ItemProduk.php
│       └── ProdukCollection.php
└── tests/
    └── run.php                  # Tes perilaku koleksi (tanpa PHPUnit)
```

---

## Cara Menjalankan

Dari folder ini:

```bash
# Jalankan kedua studi kasus
php demo.php

# Hanya kasus yudisium
php demo.php yudisium

# Hanya kasus produk
php demo.php produk

# Jalankan tes
php tests/run.php
```

Jika memakai Composer:

```bash
composer demo
composer test
```

---

## Ringkasan Class

### `Mahasiswa`

Model readonly dengan validasi domain:

```php
new Mahasiswa(
    nim: '240101',
    nama: 'Cut Meurah Intan',
    ipk: 3.92,
    programStudi: 'Informatika',
);
```

### `MahasiswaCollection`

| Method | Keterangan |
| :--- | :--- |
| `tambah(Mahasiswa): self` | Menambah/upsert berdasarkan NIM |
| `count(): int` | `Countable` — `count($koleksi)` |
| `getIterator(): Traversable` | `IteratorAggregate` — `foreach` |
| `jsonSerialize(): array` | `JsonSerializable` — `json_encode` |
| `cariBerdasarkanNim(string): ?Mahasiswa` | Pencarian O(1) lewat key |
| `filterCumLaude(float = 3.50): self` | Koleksi baru berisi IPK ≥ batas |
| `hitungRataRataIpk(): float` | `array_reduce` |
| `urutkanBerdasarkanIpkTertinggi(): self` | Salinan terurut, asli tetap |
| `ambilSemuaNama(): array` | `array_map` (pluck) |

### `ItemProduk`

Model readonly dengan `nilaiAset()` dan `stokKritis()`.

### `ProdukCollection`

| Method | Keterangan |
| :--- | :--- |
| `filterByKategori(string): self` | Filter case-insensitive |
| `hitungTotalNilaiAset(): float` | Σ(harga × stok) |
| `ambilStokKritis(int = 5): self` | Stok ≤ ambang |
| `paginate(int $halaman, int $perHalaman): self` | Halaman berbasis 1 |
| `urutkanBerdasarkanHarga(bool = false): self` | Termurah/termahal |
| `kategoriTersedia(): array` | Kategori unik terurut |
| `ambilSemuaSku(): array` | Daftar SKU |

---

## Contoh Output

```text
==================================================================
PRAKTIKUM 11 · OBJECT COLLECTIONS
==================================================================
Kasus 1 — Analisis Data Yudisium
Total mahasiswa : 6 orang
Rata-rata IPK   : 3.63
IPK tertinggi   : Zulfa Safira (3.95)

------------------------------------------------------------------
Mahasiswa cumlaude (IPK >= 3.50, urut tertinggi)
------------------------------------------------------------------
  240105   Zulfa Safira             3.95
  240101   Cut Meurah Intan         3.92
  240103   Siti Nurhaliza           3.88

------------------------------------------------------------------
Bukti immutable transformation
------------------------------------------------------------------
Koleksi asli    : 6 mahasiswa
Hasil filter    : 3 mahasiswa
```

Output produk memuat total aset, stok kritis, filter kategori, produk termahal, halaman 2, dan JSON.

---

## Konsep yang Diperlihatkan

- **First-Class Collection**: array internal `private`, hanya menerima tipe `Mahasiswa`/`ItemProduk`.
- **SPL**: `Countable`, `IteratorAggregate`, `JsonSerializable`.
- **Functional array**: `array_filter`, `array_map`, `array_reduce`, `array_slice`, `uasort`.
- **Arrow function** `fn () => ...` dan **named argument**.
- **Immutable transformation**: method filter/sort/paginate tidak memutasi koleksi asli.
- **PHP 8.1+**: `array_is_list()` dan string-key array unpacking.
- **Validasi domain** dengan `InvalidArgumentException` (kaitan dengan materi P10).

---

## Tantangan Lanjutan

1. Tambahkan `ArrayAccess` pada `ProdukCollection` untuk akses `$koleksi['SKU-001']` (read-only).
2. Tambahkan `filterByRentangHarga(float $min, float $max): self`.
3. Buat `Keranjang` + `ItemKeranjang` (studi kasus slide): quantity, subtotal, tambah/kurangi item, total belanja.
4. Tambahkan ekspor CSV dari koleksi tanpa mengubah class model.
5. Tambahkan tes untuk memastikan semua operasi tetap immutable.

---

## Referensi

- Modul: `docs/pemrograman-oop-php/collection.md`
- Slide: Pertemuan 11 — Object Collections & Modern Array
- Repositori: <https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-11>
