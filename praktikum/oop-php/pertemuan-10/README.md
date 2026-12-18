# Praktikum 10 — Exception Handling & Robust Error Flow (PHP 8+)

Contoh source code untuk **Minggu 10: Penanganan Kesalahan (Exception Handling) & Robust Error Flow** pada mata kuliah Pemrograman Berorientasi Objek (PHP 8+).

Paket ini berisi empat studi kasus utama:

1. **Fail-Fast & Custom Domain Exceptions** — `RekeningBank` dengan validasi `InvalidArgumentException` (*LogicException*) vs `SaldoTidakCukupException`, `BatasHarianTerlampauiException`, dan `AkunTerkunciException` (*RuntimeException*).
2. **Fitur Modern PHP 8.0+** — `ProfilPengguna` yang menerapkan `throw` sebagai *Expression* pada *Null Coalescing* (`?? throw`) dan `match`.
3. **Kontrol Alur & Exception Chaining** — `TransferService` dengan `try-catch-finally` (termasuk bukti `finally` tetap berjalan saat `return` maupun `throw`), *Multi-Catch* (`|`), *Non-Capturing Catch*, dan *Exception Chaining* (`$previous`).
4. **Global Exception Handler (OWASP)** — `GlobalExceptionHandler` memisahkan respons publik yang aman di mode produksi dari *root cause chain* pada log internal server.

---

## Persyaratan

- PHP **8.1+** (disarankan 8.2 atau lebih baru).
- Tidak wajib Composer. Autoloader tersedia di `src/autoload.php`.

Cek versi:

```bash
php -v
```

---

## Struktur Proyek

```text
pertemuan-10/
├── demo.php                                      # Demo CLI 4 studi kasus
├── composer.json                                 # Konfigurasi PSR-4 + script opsional
├── src/
│   ├── autoload.php                              # Autoloader tanpa dependency
│   ├── Domain/
│   │   ├── Exception/
│   │   │   ├── DomainExceptionBase.php
│   │   │   ├── SaldoTidakCukupException.php
│   │   │   ├── AkunTerkunciException.php
│   │   │   ├── BatasHarianTerlampauiException.php
│   │   │   └── TransferDanaException.php
│   │   └── Model/
│   │       ├── RekeningBank.php
│   │       └── ProfilPengguna.php
│   ├── Infrastructure/
│   │   └── Exception/
│   │       └── KoneksiGatewayException.php
│   └── Application/
│       └── Service/
│           ├── TransferService.php
│           └── GlobalExceptionHandler.php
└── tests/
    └── run.php                                   # 27 tes perilaku (tanpa PHPUnit)
```

---

## Cara Menjalankan

Dari folder ini:

```bash
# Jalankan seluruh studi kasus
php demo.php

# Per studi kasus
php demo.php perbankan
php demo.php ekspresi
php demo.php chaining
php demo.php handler

# Jalankan tes perilaku
php tests/run.php
```

Jika memakai Composer:

```bash
composer demo
composer test
```

---

## Tantangan Lanjutan

1. Tambahkan `BatasKreditTerlampauiException` yang mewarisi `DomainExceptionBase` dan terapkan pada metode baru `bayarKartuKredit()` di `RekeningBank`.
2. Buat class `ValidasiRegistrasi` dengan `nik`, `nama`, dan `tanggalLahir` yang memvalidasi seluruh field menggunakan `?? throw` dan `match`.
3. Hubungkan `GlobalExceptionHandler::tangani()` dengan `set_exception_handler(...)` dalam skrip CLI terpisah untuk menangkap uncaught exception secara global.

---

## Referensi

- Modul: `docs/pemrograman-oop-php/exception-handling.md`
- Kanvas: `docs/pemrograman-oop-php/canvas-minggu-10.md`
- Slide: `docs/public/presentasi/pertemuan-10-exception-handling-php.html`
- Repositori: <https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-10>
