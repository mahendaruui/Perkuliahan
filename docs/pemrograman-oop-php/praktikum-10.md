# 💻 Praktikum 10 — Exception Handling & Robust Error Flow

Halaman ini merangkum **source code praktikum Minggu 10** untuk mata kuliah Pemrograman Berorientasi Objek (PHP 8+). Kode lengkap tersedia di repositori:

::: tip 📦 Source code praktikum
[**⬇️ Unduh ZIP praktikum**](/Perkuliahan/kode/oop-php/pertemuan-10.zip) · [Lihat folder di GitHub →](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-10)
:::

Paket praktikum ini bersifat **runnable tanpa dependency**: cukup PHP 8.1+ dan terminal.

---

## 🎯 Studi Kasus

| Kasus | Class utama | Fokus |
| :--- | :--- | :--- |
| **1. Perbankan Fail-Fast** | `RekeningBank`, `DomainExceptionBase`, `SaldoTidakCukupException`, `BatasHarianTerlampauiException`, `AkunTerkunciException` | Pemisahan `InvalidArgumentException` (*LogicException*) vs *Custom Domain Exceptions* (*RuntimeException*) |
| **2. Fitur Modern PHP 8.0+** | `ProfilPengguna` | `throw` sebagai *Expression* pada `?? throw` dan lengan `default => throw` di `match` |
| **3. Alur & Exception Chaining** | `TransferService`, `KoneksiGatewayException`, `TransferDanaException` | `try-catch-finally` (cleanup saat `return`/`throw`), *Multi-Catch*, *Non-Capturing Catch*, dan `$previous` |
| **4. Global Exception Handler** | `GlobalExceptionHandler` | Penanganan terpusat OWASP-safe (mode produksi vs debug) & log rantai *root cause* |

---

## 📁 Struktur Folder

```text
praktikum/oop-php/pertemuan-10/
├── demo.php
├── composer.json
├── README.md
├── src/
│   ├── autoload.php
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
    └── run.php
```

---

## ▶️ Cara Menjalankan

```bash
cd praktikum/oop-php/pertemuan-10

# Seluruh studi kasus
php demo.php

# Per studi kasus
php demo.php perbankan
php demo.php ekspresi
php demo.php chaining
php demo.php handler

# Tes perilaku exception handling
php tests/run.php
```

Contoh output singkat:

```text
==================================================================
PRAKTIKUM 10 · EXCEPTION HANDLING & ROBUST ERROR FLOW
==================================================================
Kasus 1 — Fail-Fast & Custom Domain Exceptions (RekeningBank)
Saldo awal      : Rp 2.000.000
Tarik Rp 500rb  : OK (sisa saldo Rp 1.500.000)
Limit harian    : [BATAS_HARIAN_TERLAMPAUI] Transaksi Rp 1.200.000 melebihi sisa limit harian (Rp 1.000.000 dari batas Rp 1.500.000).
Saldo kurang    : [SALDO_TIDAK_CUKUP] Penarikan gagal pada rekening [UUI-ACC-2048]. Saldo tersedia: Rp 1.000.000, nominal diminta: Rp 1.500.000.
  Kekurangan    : Rp 500.000
```

```text
Respons JSON Mode Produksi (Aman, tanpa kebocoran token/IP)
------------------------------------------------------------------
HTTP Status: 503
{
    "status": "error",
    "kode": "TRANSFER_GAGAL",
    "pesan": "Layanan transfer ke bank MANDIRI sedang gangguan sementara."
}
```

---

## 🧠 Yang Dilatih

1. **Prinsip Fail-Fast** — menghentikan alur abnormal segera dengan exception terstruktur alih-alih mengembalikan `false`/`-1`.
2. **Hierarki `Throwable`** — membedakan error logika programmer (`InvalidArgumentException`/`DomainException`) dari kondisi bisnis runtime (`RuntimeException`).
3. **`try-catch-finally`** — menjamin pelepasan *lock* di blok `finally` meskipun `try` atau `catch` langsung melakukan `return`.
4. **Multi-Catch & Non-Capturing Catch** — menggabungkan penanganan `SaldoTidakCukupException | BatasHarianTerlampauiException` dan menangkap `AkunTerkunciException` tanpa variabel `$e`.
5. **`throw` Expression (PHP 8.0+)** — validasi ringkas di operator `??` dan `match`.
6. **Exception Chaining & OWASP Handler** — membungkus error infrastruktur dengan `$previous` agar jejak teknis tersimpan di log internal tanpa bocor ke respons publik.

---

## 🧪 Hasil Tes

`php tests/run.php` memeriksa 27 perilaku:

```text
HASIL: 27 lulus, 0 gagal
```

Tes mencakup antara lain:

- validasi saldo, limit harian, dan status akun terkunci pada `RekeningBank`,
- `?? throw` dan `match ... throw` pada `ProfilPengguna`,
- eksekusi `finally` pada `return` maupun `throw`, *multi-catch*, dan *non-capturing catch* di `TransferService`,
- *exception chaining* (`getPrevious()`) dan rollback saldo saat `KoneksiGatewayException`,
- masking respons mode produksi vs mode debug pada `GlobalExceptionHandler`.

---

## 🚀 Tantangan Lanjutan

1. Tambahkan `BatasKreditTerlampauiException` turunan `DomainExceptionBase` dan terapkan pada metode `bayarKartuKredit()` di `RekeningBank`.
2. Buat `ValidasiRegistrasi` dengan `nik`, `nama`, dan `tanggalLahir` menggunakan `?? throw` dan `match` expression.
3. Buat skrip demo baru yang mendaftarkan `GlobalExceptionHandler` langsung ke `set_exception_handler()`.

---

## 🔗 Tautan

- [Modul Minggu 10 — Exception Handling](/pemrograman-oop-php/exception-handling)
- [Kanvas Minggu 10 — Visualisasi Interaktif](/pemrograman-oop-php/canvas-minggu-10)
- [Slide Pertemuan 10](/presentasi/pertemuan-10-exception-handling-php)
- [Unduh ZIP praktikum](/Perkuliahan/kode/oop-php/pertemuan-10.zip)
- [Source code di GitHub](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-10)
