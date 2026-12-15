# 💻 Praktikum 12 — File Handling, I/O Streams & Repository Pattern

Halaman ini merangkum **source code praktikum Minggu 12** untuk mata kuliah Pemrograman Berorientasi Objek (PHP 8+). Kode lengkap tersedia di repositori:

::: tip 💻 Source code praktikum
[**⬇️ Unduh ZIP praktikum**](/Perkuliahan/kode/oop-php/pertemuan-12.zip) · [Lihat folder di GitHub →](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-12)
:::

Paket praktikum ini bersifat **runnable tanpa dependency**: cukup PHP 8.1+ (disarankan 8.3+ untuk `json_validate()`) dan terminal.

---

## 🎯 Studi Kasus

| Kasus | Class utama | Fokus |
| :--- | :--- | :--- |
| **1. Stream CSV & Repository Mahasiswa** | `CsvMahasiswaReader`, `JsonMahasiswaRepository`, `CsvExportService` | `SplFileObject` (`READ_CSV`), `JSON_THROW_ON_ERROR`, `json_validate()`, ekspor CSV dengan `LOCK_EX` |
| **2. Inventaris Produk & File Locking** | `ItemProduk`, `JsonProdukRepository` | Operasi `tambahStok()` & `kurangStok()` atomik dengan `flock(LOCK_EX)` |
| **3. Persistent Audit Logger** | `DailyAuditLogger` | Rotasi log harian (`audit_YYYY-MM-DD.log`) dengan `FILE_APPEND \| LOCK_EX` |
| **4. Tes Perilaku** | `tests/run.php` | Validasi I/O, upsert, stok, `JsonException` pada JSON korup, ekspor CSV, dan audit log |

---

## 📁 Struktur Folder

```text
praktikum/oop-php/pertemuan-12/
├── demo.php
├── composer.json
├── README.md
├── src/
│   ├── autoload.php
│   ├── Domain/
│   │   ├── Model/
│   │   │   ├── Mahasiswa.php
│   │   │   └── ItemProduk.php
│   │   └── Repository/
│   │       ├── MahasiswaRepositoryInterface.php
│   │       └── ProdukRepositoryInterface.php
│   └── Infrastructure/
│       ├── IO/
│       │   ├── CsvMahasiswaReader.php
│       │   └── CsvExportService.php
│       ├── Logging/
│       │   └── DailyAuditLogger.php
│       └── Persistence/
│           ├── JsonMahasiswaRepository.php
│           └── JsonProdukRepository.php
├── storage/
│   ├── data/
│   │   └── mahasiswa_import.csv
│   ├── logs/
│   └── output/
└── tests/
    └── run.php
```

---

## ▶️ Cara Menjalankan

```bash
cd praktikum/oop-php/pertemuan-12

# Seluruh studi kasus
php demo.php

# Per studi kasus
php demo.php mahasiswa
php demo.php produk
php demo.php logger

# Tes perilaku file handling & repository
php tests/run.php
```

Contoh output singkat:

```text
==================================================================
PRAKTIKUM 12 · FILE HANDLING & REPOSITORY PATTERN
==================================================================
Kasus 1 — Stream CSV (SplFileObject) & JsonMahasiswaRepository

Berkas JSON      : .../storage/data/mahasiswa.json
Laporan CSV      : .../storage/output/laporan_kelulusan.csv (7 baris)
json_validate()  : VALID (PHP 8.3+ native)
```

```text
==================================================================
KASUS 2 — JSON PRODUK REPOSITORY & FILE LOCKING (LOCK_EX)
==================================================================
SKU       NAMA                          HARGA   STOK  STATUS
SKU-001   Keyboard Mekanik         Rp 750.000      9  AMAN
SKU-002   Mouse Wireless           Rp 250.000     10  AMAN
```

---

## 🧠 Yang Dilatih

1. **Stream I/O (`SplFileObject`)** — membaca CSV baris per baris tanpa memuat seluruh berkas ke memori.
2. **File Locking (`flock(LOCK_EX)`)** — mencegah *race condition* saat membaca, mengubah, dan menulis ulang berkas.
3. **JSON Modern** — `JSON_THROW_ON_ERROR`, `JSON_UNESCAPED_UNICODE`, dan `json_validate()` (PHP 8.3+).
4. **File-Based Repository Pattern** — memisahkan kontrak `Domain\Repository` dari implementasi `Infrastructure\Persistence`.
5. **Audit Logging Persisten** — pencatatan aktivitas dengan rotasi berkas harian otomatis.

---

## 🧪 Hasil Tes

`php tests/run.php` memeriksa 27 perilaku:

```text
HASIL: 27 lulus, 0 gagal
```

Tes mencakup antara lain:

- pembacaan CSV via `SplFileObject` dan penolakan berkas tidak ditemukan,
- `JsonMahasiswaRepository` (inisialisasi, simpan, upsert, cari, hapus, serta `JsonException` pada JSON korup),
- `JsonProdukRepository` (`tambahStok`, `kurangStok` dengan `LOCK_EX`, penolakan stok tidak cukup),
- `CsvExportService` (header & isi `laporan_kelulusan.csv`),
- `DailyAuditLogger` (format `audit_YYYY-MM-DD.log`, pembacaan log, validasi pesan kosong).

---

## 🔗 Tautan

- [Modul Minggu 12 — File Handling (I/O)](/pemrograman-oop-php/file-handling)
- [Unduh ZIP praktikum](/Perkuliahan/kode/oop-php/pertemuan-12.zip)
- [Source code di GitHub](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-12)
