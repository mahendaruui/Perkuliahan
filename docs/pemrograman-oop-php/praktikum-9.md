# 💻 Praktikum 9 — Namespace, PSR-4 & Composer Autoloading

Halaman ini merangkum **source code praktikum Minggu 9** untuk mata kuliah Pemrograman Berorientasi Objek (PHP 8+). Kode lengkap tersedia di repositori:

::: tip 📦 Source code praktikum
[**⬇️ Unduh ZIP praktikum**](/Perkuliahan/kode/oop-php/pertemuan-9.zip) · [Lihat folder di GitHub →](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-9)
:::

Paket praktikum ini bersifat **runnable tanpa dependency**: cukup PHP 8.1+ dan terminal (`composer.json` juga tersedia bila ingin menguji `composer dump-autoload -o`).

---

## 🎯 Studi Kasus

| Kasus | Class / Komponen utama | Fokus |
| :--- | :--- | :--- |
| **1. Isolasi Name Collision & Aliasing** | `Payment\Invoice`, `Accounting\Invoice`, `TagihanController` | Menghindari benturan nama class kembar lewat `use ... as ...`, `use function`, `use const`, dan `DateTimeImmutable` |
| **2. PSR-4 Autoloader & Classmap** | `App\Core\Psr4Autoloader`, `src/autoload.php` | Pemetaan multi-prefix (`App\`, `Payment\`, `Accounting\`), bukti *lazy loading*, dan simulasi classmap `O(1)` |
| **3. Arsitektur Multi-Tier (KRS Engine)** | `Mahasiswa`, `MataKuliah`, `InMemoryMahasiswaRepository`, `KrsEngineService` | *Group Use Syntax*, pemisahan layer `Domain`/`Infrastructure`/`Application`, validasi batas SKS |
| **4. Tes Perilaku** | `tests/run.php` | Resolusi path PSR-4, *lazy loading*, *classmap*, isolasi FQCN, validasi domain, dan exception |

---

## 📁 Struktur Folder

```text
praktikum/oop-php/pertemuan-9/
├── demo.php
├── composer.json
├── README.md
├── packages/
│   ├── payment/src/
│   │   ├── Invoice.php
│   │   └── Transaction.php
│   └── accounting/src/
│       ├── Invoice.php
│       └── Transaction.php
├── src/
│   ├── autoload.php
│   ├── Core/
│   │   └── Psr4Autoloader.php
│   ├── Helper/
│   │   └── GlobalFunctions.php
│   ├── Domain/
│   │   ├── Model/
│   │   │   ├── Mahasiswa.php
│   │   │   └── MataKuliah.php
│   │   └── Repository/
│   │       └── MahasiswaRepositoryInterface.php
│   ├── Infrastructure/
│   │   └── Persistence/
│   │       └── InMemoryMahasiswaRepository.php
│   └── Application/
│       ├── Controller/
│       │   └── TagihanController.php
│       └── Service/
│           └── KrsEngineService.php
└── tests/
    └── run.php
```

---

## ▶️ Cara Menjalankan

```bash
cd praktikum/oop-php/pertemuan-9

# Seluruh studi kasus
php demo.php

# Per studi kasus
php demo.php isolasi
php demo.php psr4
php demo.php akademik

# Tes perilaku namespace & PSR-4
php tests/run.php
```

Contoh output singkat:

```text
==================================================================
PRAKTIKUM 9 · NAMESPACE & PSR-4 AUTOLOADING
==================================================================
Kasus 1 — Isolasi Name Collision & Aliasing (use / as)
Mahasiswa        : [240101] Cut Meurah Intan (Informatika, IPK 3.92)
Nominal UKT      : Rp 3.500.000
Waktu Proses     : 2026-09-15 09:30:00

Dua class bernama "Invoice" hidup berdampingan
------------------------------------------------------------------
Class Payment    : Payment\Invoice
  -> [Payment\Invoice] #UKT-2026-001 (Virtual Account) — Rp 3.500.000
Class Accounting : Accounting\Invoice
  -> [Accounting\Invoice] Jurnal JRN-UKT-2026-001 — D/K Rp 3.500.000 (SEIMBANG)
```

```text
Simulasi resolusi path matematis PSR-4
------------------------------------------------------------------
  App\Domain\Model\Mahasiswa         -> src/Domain/Model/Mahasiswa.php
  Payment\Invoice                    -> packages/payment/src/Invoice.php
  Accounting\Invoice                 -> packages/accounting/src/Invoice.php
  App\Core\Database\Connection       -> src/Core/Database/Connection.php (simulasi)
```

---

## 🧠 Yang Dilatih

1. **Isolasi Namespace** — dua class bernama sama (`Invoice` dan `Transaction`) dari dua paket berbeda hidup berdampingan tanpa error.
2. **Resolusi Simbol & Aliasing** — membedakan FQN (`\App\Domain\Model\Mahasiswa`), `use ... as ...`, *Group Use* (`use App\Domain\Model\{Mahasiswa, MataKuliah};`), `use function`, dan `use const`.
3. **Built-in Global Class** — penggunaan `DateTimeImmutable`, `InvalidArgumentException`, `DomainException`, dan `RuntimeException` di dalam namespace.
4. **PSR-4 Autoloader** — implementasi `spl_autoload_register()` multi-prefix tanpa `require_once` manual di setiap file, termasuk pembuktian *lazy loading*.
5. **Simulasi Optimasi Classmap** — pemindaian `buildClassmap()` untuk memahami cara kerja `composer dump-autoload -o` dari `O(N)` ke `O(1)`.
6. **Clean Multi-Tier Structure** — pemisahan `Domain`, `Infrastructure`, `Application`, `Helper`, dan `packages/`.

---

## 🧪 Hasil Tes

`php tests/run.php` memeriksa 25 perilaku:

```text
HASIL: 25 lulus, 0 gagal
```

Tes mencakup antara lain:

- pemetaan `resolveFile()` dan `mapPath()` untuk prefix `App\`, `Payment\`, `Accounting\`, dan prefix tidak terdaftar,
- pembuktian *lazy loading* (`class_exists(..., false)` sebelum instansiasi dan log loader sesudahnya),
- pembuatan classmap statis via `buildClassmap()`,
- isolasi `Payment\Invoice` dan `Accounting\Invoice` pada `TagihanController`,
- impor fungsi `formatRupiah()` dan konstanta `MAX_SKS_SEMESTER`,
- kalkulasi batas SKS pada `KrsEngineService` dan penolakan input tidak valid.

---

## 🚀 Tantangan Lanjutan

1. Tambahkan paket `packages/notification/src/Invoice.php` (`namespace Notification;`), daftarkan ke `src/autoload.php` dan `composer.json`, lalu integrasikan ke `TagihanController`.
2. Ubah `demo.php` agar otomatis memakai `vendor/autoload.php` jika folder `vendor/` sudah dibuat oleh `composer install` atau `composer dump-autoload -o`.
3. Tambahkan method `simpanClassmap(string $targetFile)` pada `Psr4Autoloader` untuk menulis file PHP array statis seperti `vendor/composer/autoload_classmap.php`.
4. Tambahkan *unit test* untuk `Notification\Invoice` di `tests/run.php`.

---

## 🔗 Tautan

- [Modul Minggu 9 — Namespace & Composer](/pemrograman-oop-php/namespace)
- [Slide Pertemuan 9](/presentasi/pertemuan-9-namespace-psr4-composer-php)
- [Unduh ZIP praktikum](/Perkuliahan/kode/oop-php/pertemuan-9.zip)
- [Source code di GitHub](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-9)
