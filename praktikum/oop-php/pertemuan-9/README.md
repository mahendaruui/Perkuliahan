# Praktikum 9 — Namespace, PSR-4 & Composer Autoloading (PHP 8+)

Contoh source code untuk **Minggu 9: Namespace, Standar PSR-4 & Composer Autoloading** pada mata kuliah Pemrograman Berorientasi Objek (PHP 8+).

Paket ini berisi tiga studi kasus utama:

1. **Isolasi Name Collision & Aliasing** — dua class bernama identik (`Payment\Invoice` dan `Accounting\Invoice`, serta `Payment\Transaction` dan `Accounting\Transaction`) hidup berdampingan di dalam `TagihanController` menggunakan `use ... as ...`, `use function`, dan `use const`.
2. **PSR-4 Autoloader & Lazy Loading** — `App\Core\Psr4Autoloader` yang memetakan multi-prefix (`App\`, `Payment\`, `Accounting\`), mencatat class yang benar-benar dimuat (*lazy loading*), dan menyimulasikan *classmap* `O(1)` layaknya `composer dump-autoload -o`.
3. **Arsitektur Multi-Tier** — `Mahasiswa`, `MataKuliah`, `MahasiswaRepositoryInterface`, `InMemoryMahasiswaRepository`, dan `KrsEngineService` menggunakan *Group Use Syntax*.

---

## Persyaratan

- PHP **8.1+** (disarankan 8.2 atau lebih baru).
- Tidak wajib Composer. Autoloader PSR-4 siap pakai tersedia di `src/autoload.php`.
- Composer bersifat opsional jika ingin mencoba `composer dump-autoload -o`.

Cek versi:

```bash
php -v
```

---

## Struktur Proyek

```text
pertemuan-9/
├── demo.php                                      # Demo CLI 3 studi kasus
├── composer.json                                 # Konfigurasi PSR-4 multi-prefix + files + autoload-dev
├── packages/                                     # Simulasi paket eksternal dengan nama class kembar
│   ├── payment/src/
│   │   ├── Invoice.php
│   │   └── Transaction.php
│   └── accounting/src/
│       ├── Invoice.php
│       └── Transaction.php
├── src/
│   ├── autoload.php                              # Bootstrap Psr4Autoloader + GlobalFunctions
│   ├── Core/
│   │   └── Psr4Autoloader.php                    # Implementasi PSR-4 & simulasi classmap
│   ├── Helper/
│   │   └── GlobalFunctions.php                   # formatRupiah() & MAX_SKS_SEMESTER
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
    └── run.php                                   # 25 tes perilaku PSR-4 & Namespace (tanpa PHPUnit)
```

---

## Cara Menjalankan

Dari folder ini:

```bash
# Jalankan seluruh studi kasus
php demo.php

# Per studi kasus
php demo.php isolasi
php demo.php psr4
php demo.php akademik

# Jalankan tes perilaku
php tests/run.php
```

Jika memakai Composer:

```bash
composer demo
composer test
composer dump-autoload -o
```

---

## Tantangan Lanjutan

1. Tambahkan paket baru `packages/notification/src/Invoice.php` dengan `namespace Notification;`, daftarkan prefix `Notification\` di `src/autoload.php` dan `composer.json`, lalu panggil di `TagihanController` menggunakan alias `NotificationInvoice`.
2. Ubah `demo.php` agar mendukung fallback `vendor/autoload.php` bila tersedia (`is_file(__DIR__ . '/vendor/autoload.php')`).
3. Tambahkan metode `simpanClassmap(string $targetFile)` pada `Psr4Autoloader` untuk mengekspor hasil `buildClassmap()` menjadi file PHP `return [...]` persis seperti `vendor/composer/autoload_classmap.php`.

---

## Referensi

- Modul: `docs/pemrograman-oop-php/namespace.md`
- Slide: `docs/public/presentasi/pertemuan-9-namespace-psr4-composer-php.html`
- Repositori: <https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-9>
