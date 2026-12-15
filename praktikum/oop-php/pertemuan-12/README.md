# Praktikum 12 — File Handling, I/O Streams & Repository Pattern (PHP 8+)

Contoh source code untuk **Minggu 12: Manajemen Berkas (File Handling & I/O Streams)** pada mata kuliah Pemrograman Berorientasi Objek (PHP 8+).

Paket ini berisi implementasi lengkap dari materi modul:

1. **Stream CSV Reader (`SplFileObject`)** — membaca berkas CSV baris per baris secara hemat memori.
2. **File-Based Repository Pattern (`JsonMahasiswaRepository`, `JsonProdukRepository`)** — memisahkan logika bisnis dari penyimpanan JSON dengan `JSON_THROW_ON_ERROR`, `json_validate()` (PHP 8.3+), dan penguncian eksklusif `flock(LOCK_EX)`.
3. **CSV Export Service & Persistent Audit Logger** — mengekspor laporan kelulusan ke CSV serta mencatat log harian (`audit_YYYY-MM-DD.log`) secara aman dari *race condition*.

---

## Persyaratan

- PHP **8.1+** (disarankan **8.3+** untuk dukungan native `json_validate()`).
- Tidak wajib Composer. Autoloader sederhana tersedia di `src/autoload.php`.
- Composer hanya opsional untuk PSR-4/IDE.

Cek versi:

```bash
php -v
```

---

## Struktur Proyek

```text
pertemuan-12/
├── demo.php                                      # Demo CLI tiga studi kasus
├── composer.json                                 # PSR-4 + script opsional
├── README.md
├── src/
│   ├── autoload.php                              # Autoloader tanpa dependency
│   ├── Domain/
│   │   ├── Model/
│   │   │   ├── Mahasiswa.php                     # Entitas readonly Mahasiswa + statusKelulusan()
│   │   │   └── ItemProduk.php                    # Entitas readonly ItemProduk + denganStok()
│   │   └── Repository/
│   │       ├── MahasiswaRepositoryInterface.php  # Kontrak repository Mahasiswa
│   │       └── ProdukRepositoryInterface.php     # Kontrak repository Produk
│   └── Infrastructure/
│       ├── IO/
│       │   ├── CsvMahasiswaReader.php            # Stream reader CSV via SplFileObject
│       │   └── CsvExportService.php              # Exporter laporan kelulusan ke CSV (LOCK_EX)
│       ├── Logging/
│       │   └── DailyAuditLogger.php              # Audit logger harian (FILE_APPEND | LOCK_EX)
│       └── Persistence/
│           ├── JsonMahasiswaRepository.php       # Repository JSON Mahasiswa
│           └── JsonProdukRepository.php          # Repository JSON Produk + stok atomik
├── storage/
│   ├── data/
│   │   └── mahasiswa_import.csv                  # Data CSV contoh untuk impor awal
│   ├── logs/                                     # Output audit_YYYY-MM-DD.log (dibuat saat runtime)
│   └── output/                                   # Output laporan_kelulusan.csv (dibuat saat runtime)
└── tests/
    └── run.php                                   # Tes perilaku I/O, locking, & repository (tanpa PHPUnit)
```

---

## Cara Menjalankan

Dari folder ini:

```bash
# Jalankan seluruh studi kasus
php demo.php

# Jalankan studi kasus tertentu
php demo.php mahasiswa
php demo.php produk
php demo.php logger

# Jalankan tes perilaku
php tests/run.php
```

Jika memakai Composer:

```bash
composer demo
composer test
```

---

## Konsep yang Diperlihatkan

- **Stream-based I/O (`SplFileObject`)**: `READ_CSV | SKIP_EMPTY | DROP_NEW_LINE` agar pembacaan CSV tetap hemat memori.
- **File Locking (`flock(LOCK_EX)`)**: mencegah *race condition* pada operasi tulis JSON, ekspor CSV, dan penulisan log harian.
- **JSON Modern PHP 8+**: `JSON_THROW_ON_ERROR`, `JSON_UNESCAPED_UNICODE`, dan `json_validate()` pada PHP 8.3+.
- **File-Based Repository Pattern**: pemisahan kontrak `Domain\Repository\*Interface` dari implementasi `Infrastructure\Persistence\*`.
- **Audit Logging Persisten**: rotasi berkas harian otomatis `audit_YYYY-MM-DD.log`.

---

## Referensi

- Modul: `docs/pemrograman-oop-php/file-handling.md`
- Halaman Praktikum: `docs/pemrograman-oop-php/praktikum-12.md`
- Slide: Pertemuan 12 — File Handling & I/O Streams PHP
