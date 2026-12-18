# Minggu 9: Namespace, Standar PSR-4 & Composer Autoloading di PHP 8+

::: tip 💻 Source code praktikum
Paket contoh **runnable** untuk minggu ini tersedia: `Psr4Autoloader`, simulasi isolasi *name collision* (`Payment\Invoice` vs `Accounting\Invoice`), arsitektur multi-tier `KrsEngineService`, demo CLI, dan 25 tes perilaku.

[**Buka Praktikum 9 — Source Code →**](/pemrograman-oop-php/praktikum-9)
:::

## 🎯 Capaian Pembelajaran (Sub-CPMK 4)
Setelah menyelesaikan materi pada bab ini, mahasiswa diharapkan mampu:
1. Memahami urgensi dan filosofi **Namespace** untuk mencegah polusi ruang lingkup global (*Global Namespace Pollution*) dan tabrakan nama class (*Name Collision*).
2. Menguasai sintaks deklarasi `namespace`, konvensi penulisan **PSR-12**, aturan resolusi nama simbol (*Fully Qualified*, *Qualified*, *Unqualified*), serta aturan *fallback* untuk simbol global.
3. Menggunakan instruksi **`use`**, **aliasing (`as`)**, **Group Use**, serta impor `use function` dan `use const` untuk menjaga kode tetap ringkas dan bebas konflik.
4. Memahami evolusi mekanisme *Autoloading* di PHP dari era *Include Hell* (`require_once`), **`spl_autoload_register()`** (*Lazy Loading*), hingga standar industri modern **PSR-4 (PHP Standards Recommendation)**.
5. Mengonfigurasi berkas **`composer.json`** (`psr-4`, `files`, `classmap`, `autoload` vs `autoload-dev`) dan memahami pengelolaan dependensi modern.
6. Menguasai teknik optimasi performa *ClassLoader* pada server produksi (`composer dump-autoload -o` dan `--classmap-authoritative`) untuk memangkas latensi disk I/O dari `O(N)` menjadi `O(1)`.
7. Menyusun struktur direktori proyek PHP skala enterprise berbasis *Layered / Clean Architecture*.

> [!NOTE]
> 💡 **Standar Industri PSR-4:** Autoloading berbasis PSR-4 adalah fondasi mutlak seluruh framework PHP modern seperti Laravel, Symfony, Yii, dan Laminas.

---

## 1. Filosofi Namespace: Mengatasi Polusi Lingkup Global

```mermaid
flowchart TD
    subgraph GlobalSpace["Global Namespace (Rentan Tabrakan Nama)"]
        Old1["Class: Invoice (Pustaka Payment)"]
        Old2["Class: Invoice (Pustaka Accounting)"]
    end

    subgraph PSR4Space["Terisolasi Rapi dengan Namespace"]
        NS1["Payment\\Invoice<br>& App\\Akademik\\Mahasiswa"]
        NS2["Accounting\\Invoice<br>& App\\Penerimaan\\Mahasiswa"]
    end

    GlobalSpace -.->|Solusi Namespace Terstruktur| PSR4Space
```

### A. Latar Belakang Masalah di Era PHP Klasik (*Name Collision*)
Pada masa awal PHP (sebelum versi 5.3), seluruh *class*, *interface*, *trait*, fungsi, dan konstanta yang dideklarasikan tanpa pembungkus akan ditempatkan ke dalam satu wadah tunggal yang sama (*Global Scope*). Ketika sebuah proyek mulai mengintegrasikan beberapa pustaka pihak ketiga (*third-party libraries*), tabrakan nama (*Name Collision*) tidak terhindarkan:

```php
// Pustaka Gateway Pembayaran
class Transaction { /* ... */ }

// Pustaka Laporan Akuntansi
class Transaction { /* ... */ }
// ❌ FATAL ERROR: Cannot declare class Transaction, because the name is already in use
```

Untuk menyiasati keterbatasan tersebut, pengembang di era PHP 4/5.2 terpaksa menyematkan awalan (*pseudo-namespacing*) yang sangat panjang pada setiap nama class, misalnya `Zend_Service_Amazon_Ec2_Instance_Configuration` atau `PEAR_HTTP_Request2_Adapter_Curl`. Pendekatan ini membuat kode sulit dibaca, melelahkan untuk diketik, dan tetap tidak menjamin keamanan penuh.

### B. Solusi Namespace sebagai Pembungkus Virtual
**Namespace** menyediakan mekanisme pengelompokan simbol secara hierarkis di dalam memori (*virtual packaging*), persis seperti direktori pada sistem operasi:
- Berkas `Invoice.php` dapat berada di folder `packages/payment/src/` dan `packages/accounting/src/` sekaligus tanpa saling menimpa.
- Dalam lingkup memori PHP, `Payment\Invoice` dan `Accounting\Invoice` adalah dua entitas yang sepenuhnya terpisah meskipun nama pendek kelasnya identik.
- Analogi sederhana: dua mahasiswa bernama "Budi" akan membingungkan sistem jika tidak memiliki identitas prodi. Dengan `Informatika\Budi` dan `Kedokteran\Budi`, identitas objek menjadi tegas dan presisi.

> [!IMPORTANT]
> **Aturan Emas PSR-12:** Satu berkas PHP hanya boleh memiliki **satu deklarasi `namespace`** dan maksimal **satu class/interface/trait/enum**. Meskipun PHP secara sintaksis mengizinkan penulisan multi-namespace menggunakan blok kurung kurawal `namespace Foo { ... }`, praktik tersebut hanya digunakan untuk kompilasi skrip tertentu dan **dilarang** dalam pengembangan aplikasi modern.

---

## 2. Anatomi Deklarasi dan Resolusi Simbol Namespace

### A. Aturan Sintaks Deklarasi Namespace
1. **Posisi Wajib:** Pernyataan `namespace` harus ditulis di bagian paling atas berkas setelah tag pembuka `<?php` (satu-satunya pernyataan yang boleh mendahuluinya adalah `declare(strict_types=1);`).
2. **Pemisah Hierarki:** Gunakan *backslash* (`\`), bukan garis miring (`/`) atau titik (`.`).
3. **Konvensi Penamaan:** Gunakan **PascalCase** pada setiap segmen dengan pola umum `VendorName\PackageName\SubNamespace` (contoh: `App\Domain\Model`).

```php
<?php
declare(strict_types=1);

namespace App\Domain\Model;

use InvalidArgumentException;

class Mahasiswa
{
    public function __construct(
        public readonly string $nim,
        public readonly string $nama,
        public readonly float $ipk = 0.0
    ) {
        if ($ipk < 0.0 || $ipk > 4.0) {
            throw new InvalidArgumentException("IPK harus berada pada rentang 0.00–4.00.");
        }
    }

    public function getRingkasan(): string
    {
        return "[{$this->nim}] {$this->nama} (IPK: " . number_format($this->ipk, 2) . ")";
    }
}
```

### B. Tiga Tingkatan Resolusi Nama Simbol
Saat Zend Engine mengompilasi pemanggilan *class*, fungsi, atau konstanta, PHP membedakan tiga cara penulisan nama:

| Jenis Nama | Contoh Penulisan | Perilaku Resolusi (Jika aktif di `namespace App\Controller;`) | Analogi Path Sistem Berkas |
| :--- | :--- | :--- | :--- |
| **Unqualified Name** | `new Mahasiswa()` | Dicari di namespace aktif → `App\Controller\Mahasiswa` (kecuali ada `use`) | `Mahasiswa.php` (folder saat ini) |
| **Qualified Name** | `new Model\Mahasiswa()` | Digabung relatif ke namespace aktif → `App\Controller\Model\Mahasiswa` | `Model/Mahasiswa.php` (sub-folder relatif) |
| **Fully Qualified Name (FQN)** | `new \App\Domain\Model\Mahasiswa()` | Menunjuk absolut dari *root/global namespace* → `App\Domain\Model\Mahasiswa` | `/App/Domain/Model/Mahasiswa.php` (path absolut) |

### C. Jebakan Umum: Class vs Fungsi/Konstanta Global di Dalam Namespace
Ketika kode berada di dalam sebuah `namespace` (misalnya `namespace App\Controller;`), perilaku pencarian simbol bawaan PHP berbeda antara **class** dan **fungsi/konstanta**:
1. **Class TIDAK PERNAH *fallback* ke Global Scope:** Menulis `new DateTimeImmutable()` di dalam `namespace App\Controller;` tanpa `use DateTimeImmutable;` atau awalan `\` akan dianggap mencari `App\Controller\DateTimeImmutable` dan berujung **Fatal Error**.
2. **Fungsi & Konstanta AKAN *fallback* ke Global Scope:** Jika Anda memanggil `count($data)` atau `PHP_EOL` di dalam `namespace App\Controller;`, PHP akan mencari `App\Controller\count()` terlebih dahulu; jika tidak ditemukan, PHP otomatis jatuh (*fallback*) ke `\count()` global.
3. **Optimasi Compiler OPcache:** Mengimpor fungsi/konstanta bawaan yang sering dipanggil di dalam *loop* dengan `use function count;` atau awalan `\count()` membantu OPcache menghindari pencarian dua tahap dan memungkinkan optimasi *opcode* langsung.

### D. Penggunaan `use`, Aliasing (`as`), dan Group Use Statements
Instruksi `use` selalu dibaca sebagai path absolut dari root namespace (tidak perlu diawali `\` di depan `use`):

```php
<?php
declare(strict_types=1);

namespace App\Application\Controller;

// 1. Aliasing untuk menyelesaikan tabrakan nama class yang identik
use Payment\Invoice as PaymentInvoice;
use Accounting\Invoice as AccountingInvoice;

// 2. Group Use Statement (mengimpor banyak simbol dari prefix yang sama)
use App\Domain\Model\{
    Mahasiswa,
    MataKuliah
};

// 3. Mengimpor Fungsi dan Konstanta dari namespace lain
use function App\Helper\formatRupiah;
use const App\Helper\MAX_SKS_SEMESTER;

// 4. Mengimpor Built-in Global Classes PHP
use DateTimeImmutable;

class TagihanController
{
    public function proses(Mahasiswa $mhs, float $nominal): array
    {
        $payment = new PaymentInvoice('PAY-001', $nominal, 'QRIS');
        $jurnal  = new AccountingInvoice('JRN-001', $nominal, $nominal);
        $waktu   = new DateTimeImmutable();

        return [
            'mahasiswa' => $mhs->nama,
            'nominal'   => formatRupiah($nominal),
            'batas_sks' => MAX_SKS_SEMESTER,
            'payment'   => $payment->ringkasan(),
            'jurnal'    => $jurnal->ringkasan(),
            'waktu'     => $waktu->format('Y-m-d H:i:s'),
        ];
    }
}
```

---

## 3. Standar Autoloading: Dari `require` ke Standar PSR-4

```mermaid
flowchart LR
    Caller["Kode Pemanggil:<br>new App\\Application\\Service\\KrsEngineService()"]
    SPL["Zend Engine:<br>spl_autoload_register()"]
    Loader["PSR-4 Autoloader<br>(Memetakan 'App\\' ke 'src/')"]
    File["src/Application/Service/KrsEngineService.php"]

    Caller -->|"1. Class belum ada di memori"| SPL
    SPL -->|"2. Panggil callback loader"| Loader
    Loader -->|"3. require_once otomatis (Lazy Load)"| File
```

### A. Masalah *Spaghetti Includes* (*Include Hell*)
Sebelum mengenal autoloading, pengembang harus mendaftarkan seluruh berkas class secara manual di setiap titik masuk skrip:

```php
require_once __DIR__ . '/Domain/Model/Mahasiswa.php';
require_once __DIR__ . '/Domain/Model/MataKuliah.php';
require_once __DIR__ . '/Domain/Repository/MahasiswaRepositoryInterface.php';
require_once __DIR__ . '/Application/Service/KrsEngineService.php';
// ❌ Rentan lupa urutan require, membebani disk I/O dan RAM meski class belum dipakai
```

### B. Mekanisme `spl_autoload_register()` dan *Lazy Loading*
PHP menyediakan fungsi **`spl_autoload_register()`** untuk mendaftarkan satu atau lebih *callback* autoloader ke dalam antrean internal (*autoload stack*). Ketika sebuah class, interface, trait, atau enum pertama kali direferensikan (`new`, `extends`, `implements`, `::`, `instanceof`) namun belum didefinisikan di memori, Zend Engine memanggil callback tersebut secara otomatis:

```php
<?php
declare(strict_types=1);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';

    // Abaikan jika class bukan berasal dari prefix ini (teruskan ke autoloader berikutnya)
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    // Potong prefix lalu ubah backslash namespace menjadi separator direktori
    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});
```

Keunggulan utama mekanisme ini adalah **Lazy Loading**: berkas PHP hanya dibaca dan dikompilasi ke memori saat class tersebut benar-benar dibutuhkan pada skenario request tertentu. Jika dalam satu halaman hanya 5 dari 200 class yang dipakai, 195 berkas lainnya tidak pernah menyentuh disk atau RAM.

### C. Formula Resmi Standar PSR-4 (PHP-FIG)
**PSR-4** (*Autoloader*) yang dirumuskan oleh PHP-FIG menggantikan standar lama PSR-0 (yang dahulu masih memperlakukan karakter `_` di nama class sebagai pemisah direktori). Rumus pemetaan matematis PSR-4 adalah:

```text
\<NamespaceName>(\<SubNamespaceNames>)*\<ClassName>
    → <BaseDirectory>/<SubNamespaceNames>/<ClassName>.php
```

Contoh pemetaan konkret PSR-4:

| Prefix Namespace | Base Directory | Fully Qualified Class Name (FQCN) | Lokasi Berkas Fisik |
| :--- | :--- | :--- | :--- |
| `App\` | `src/` | `App\Domain\Model\Mahasiswa` | `src/Domain/Model/Mahasiswa.php` |
| `App\` | `src/` | `App\Core\Database\Connection` | `src/Core/Database/Connection.php` |
| `Payment\` | `packages/payment/src/` | `Payment\Invoice` | `packages/payment/src/Invoice.php` |
| `Tests\` | `tests/` | `Tests\Unit\KrsServiceTest` | `tests/Unit/KrsServiceTest.php` |

> [!WARNING]
> **Jebakan *Case-Sensitivity*:** Sistem operasi Linux (server produksi) bersifat *case-sensitive*, berbeda dengan macOS/Windows default yang kerap *case-insensitive*. Jika nama class adalah `Mahasiswa` tetapi berkas dinamai `mahasiswa.php`, kode mungkin berjalan di laptop lokal namun langsung gagal (`Class not found`) saat dideploy ke server produksi! Nama berkas, nama folder sub-namespace, dan deklarasi class **harus sama persis**.

---

## 4. Konfigurasi Autoloading Menggunakan Composer

**Composer** adalah *Dependency & Package Manager* standar ekosistem PHP yang menyediakan implementasi PSR-4 paling tangguh beserta mekanisme *classmap caching* dan manajemen versi paket eksternal (`packagist.org`).

### A. Jenis-Jenis Mekanisme Autoload di `composer.json`
Selain `psr-4`, Composer mendukung beberapa strategi pemuatan berkas sekaligus:

```json
{
    "name": "uui/sistem-informasi-akademik",
    "description": "Sistem Informasi Akademik Berbasis OOP PHP 8+",
    "type": "project",
    "license": "MIT",
    "require": {
        "php": "^8.1"
    },
    "require-dev": {
        "phpunit/phpunit": "^10.0"
    },
    "autoload": {
        "psr-4": {
            "App\\": "src/",
            "Payment\\": "packages/payment/src/",
            "Accounting\\": "packages/accounting/src/"
        },
        "files": [
            "src/Helper/GlobalFunctions.php"
        ],
        "classmap": [
            "legacy/"
        ]
    },
    "autoload-dev": {
        "psr-4": {
            "Tests\\": "tests/"
        }
    }
}
```

Penjelasan masing-masing bagian:
1. **`autoload.psr-4`:** Memetakan namespace aplikasi utama dan paket internal ke direktorinya.
2. **`autoload.files`:** Memuat berkas berisi fungsi global atau konstanta di setiap awal request (karena *autoloading* PHP hanya memicu fungsi spl untuk *class/interface/trait/enum*, **bukan** untuk fungsi atau konstanta berdiri sendiri).
3. **`autoload.classmap`:** Memindai seluruh class di dalam folder lama (*legacy*) yang belum memakai aturan penamaan PSR-4.
4. **`autoload-dev`:** Hanya dimuat saat pengembangan/pengujian lokal. Saat server produksi menjalankan `composer install --no-dev`, pemetaan di bagian ini dilewati demi keamanan dan kecepatan.

### B. Perintah Kunci Composer dalam Siklus Pengembangan
```bash
# 1. Inisialisasi composer.json baru secara interaktif
composer init

# 2. Menambah paket pihak ketiga (otomatis mengunduh ke vendor/ & mencatat versi di composer.lock)
composer require monolog/monolog

# 3. Menginstal dependensi secara deterministik sesuai composer.lock (untuk tim & CI/CD)
composer install

# 4. Memperbarui peta autoload setelah mengubah konfigurasi "autoload" di composer.json
composer dump-autoload
```

> [!TIP]
> **Aturan Git untuk Proyek Composer:** Selalu *commit* berkas `composer.json` dan `composer.lock` ke repositori agar seluruh tim dan server produksi mendapat versi pustaka yang identik. Sebaliknya, masukkan direktori **`vendor/`** ke dalam `.gitignore`.

### C. Optimasi Autoloader untuk Lingkungan Produksi
Secara bawaan (*development mode*), Composer memeriksa keberadaan berkas class secara dinamis di sistem berkas (*filesystem `is_file()` / `stat` calls*) setiap kali class baru dipanggil. Pada aplikasi besar dengan ratusan class, pengecekan disk I/O berulang ini menambah latensi.

| Perintah | Cara Kerja | Kompleksitas Pencarian | Kapan Digunakan |
| :--- | :--- | :--- | :--- |
| `composer dump-autoload` | Pemetaan dinamis PSR-4 ke disk | `O(N)` cek prefix & disk `stat` | Pengembangan lokal (sering tambah/pindah file) |
| `composer dump-autoload -o` (`--optimize`) | Mengonversi aturan PSR-4 menjadi *static array hash map* di `vendor/composer/autoload_classmap.php`, tetap fallback ke PSR-4 jika belum terdaftar | `O(1)` lookup RAM | Server staging & produksi standar |
| `composer dump-autoload --classmap-authoritative` | Hanya percaya pada classmap statis; **menonaktifkan** pencarian disk PSR-4 secara total | `O(1)` murni tanpa disk check | Server produksi bertrafik tinggi (deploy image/CI) |
| `composer install --no-dev --optimize-autoloader` | Menghapus paket dev (`require-dev`, `autoload-dev`) sekaligus membangun classmap produksi | `O(1)` + jejak RAM minimal | Pipeline *deployment* produksi resmi |

> [!CAUTION]
> Jangan gunakan `--classmap-authoritative` jika aplikasi Anda men-*generate* file class PHP baru secara dinamis saat runtime setelah proses *deploy*, karena class baru tersebut tidak akan pernah dicari di disk.

---

## 5. Struktur Standar Proyek PHP Skala Enterprise

Dengan menggabungkan **Namespace**, **PSR-4**, dan **Composer**, proyek PHP modern dipisahkan menjadi lapisan tanggung jawab (*Layered Architecture*):

```text
sistem-akademik/
├── composer.json
├── composer.lock
├── vendor/                               # Pustaka pihak ketiga & vendor/autoload.php
│   └── autoload.php
├── packages/                             # Paket/modul terisolasi (simulasi vendor eksternal)
│   ├── payment/src/
│   │   ├── Invoice.php                   # Payment\Invoice
│   │   └── Transaction.php               # Payment\Transaction
│   └── accounting/src/
│       ├── Invoice.php                   # Accounting\Invoice
│       └── Transaction.php               # Accounting\Transaction
├── src/                                  # Kode inti aplikasi (Prefix: App\)
│   ├── Core/
│   │   └── Psr4Autoloader.php            # App\Core\Psr4Autoloader
│   ├── Domain/
│   │   ├── Model/
│   │   │   ├── Mahasiswa.php             # App\Domain\Model\Mahasiswa
│   │   │   └── MataKuliah.php            # App\Domain\Model\MataKuliah
│   │   └── Repository/
│   │       └── MahasiswaRepositoryInterface.php
│   ├── Infrastructure/
│   │   └── Persistence/
│   │       └── InMemoryMahasiswaRepository.php
│   ├── Application/
│   │   ├── Controller/
│   │   │   └── TagihanController.php
│   │   └── Service/
│   │       └── KrsEngineService.php
│   └── Helper/
│       └── GlobalFunctions.php           # App\Helper\formatRupiah(), MAX_SKS_SEMESTER
├── tests/                                # Unit & Behavior Test (Prefix: Tests\)
│   └── run.php
└── public/
    └── index.php                         # Single Entry Point aplikasi
```

### Berkas Titik Masuk Tunggal (*Single Entry Point* — `public/index.php`)
Seluruh aplikasi hanya membutuhkan **satu baris** pemuatan autoloader di titik masuk utama:

```php
<?php
declare(strict_types=1);

// 1. Cukup SATU baris ini untuk memuat seluruh class di proyek & vendor:
require_once __DIR__ . '/../vendor/autoload.php';

use App\Application\Service\KrsEngineService;
use App\Domain\Model\{Mahasiswa, MataKuliah};
use App\Infrastructure\Persistence\InMemoryMahasiswaRepository;

$repo = new InMemoryMahasiswaRepository();
$repo->simpan(new Mahasiswa('240101', 'Cut Nyak Dhien', 3.95));

$service = new KrsEngineService($repo);
$hasil = $service->daftarkanKrs(
    '240101',
    new MataKuliah('IFR214', 'Pemrograman Berorientasi Objek', 3),
    new MataKuliah('IFR216', 'Basis Data Lanjut', 3),
);

echo "SKS terdaftar: {$hasil['total_sks']} / {$hasil['batas_sks']} SKS\n";
```

---

## 💻 6. Praktikum Terbimbing: Isolasi Konflik & Multi-Tier Service

Pada contoh berikut, `KrsEngineService` memanfaatkan **Group Use Syntax**, **Constant Import**, dan pemisahan layer antara `Domain` dan `Application`:

```php
<?php
// File: src/Domain/Model/MataKuliah.php
declare(strict_types=1);

namespace App\Domain\Model;

use InvalidArgumentException;

class MataKuliah
{
    public function __construct(
        public readonly string $kode,
        public readonly string $nama,
        public readonly int $sks
    ) {
        if ($sks < 1 || $sks > 6) {
            throw new InvalidArgumentException("Bobot SKS harus antara 1 sampai 6.");
        }
    }
}
```

```php
<?php
// File: src/Application/Service/KrsEngineService.php
declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Model\{Mahasiswa, MataKuliah};
use App\Domain\Repository\MahasiswaRepositoryInterface;
use DomainException;
use RuntimeException;
use const App\Helper\MAX_SKS_SEMESTER;

class KrsEngineService
{
    public function __construct(
        private readonly MahasiswaRepositoryInterface $repository
    ) {}

    public function hitungMaksimalSks(Mahasiswa $mhs): int
    {
        return match (true) {
            $mhs->ipk >= 3.50 => MAX_SKS_SEMESTER,
            $mhs->ipk >= 3.00 => 22,
            $mhs->ipk >= 2.50 => 20,
            default           => 18,
        };
    }

    public function daftarkanKrs(string $nim, MataKuliah ...$daftarMk): array
    {
        $mhs = $this->repository->cariBerdasarkanNim($nim)
            ?? throw new RuntimeException("Mahasiswa NIM {$nim} tidak ditemukan.");

        $batasSks = $this->hitungMaksimalSks($mhs);
        $totalSks = array_sum(array_map(static fn (MataKuliah $mk): int => $mk->sks, $daftarMk));

        if ($totalSks > $batasSks) {
            throw new DomainException("Total {$totalSks} SKS melebihi batas maksimal ({$batasSks} SKS).");
        }

        return [
            'mahasiswa' => $mhs,
            'batas_sks' => $batasSks,
            'total_sks' => $totalSks,
            'mata_kuliah' => $daftarMk,
        ];
    }
}
```

---

## 📁 Struktur Folder Project Praktikum

Agar seluruh konsep **isolasi *name collision***, **pemetaan multi-prefix PSR-4**, **lazy loading**, **simulasi classmap**, dan **arsitektur multi-tier** dapat dijalankan langsung tanpa ketergantungan jaringan, project praktikum disusun dengan struktur berikut:

```text
praktikum/oop-php/pertemuan-9/
├── demo.php                                      # Demo CLI 3 studi kasus (isolasi, psr4, akademik)
├── composer.json                                 # Pemetaan PSR-4 multi-prefix + files + autoload-dev
├── README.md
├── packages/                                     # Simulasi dua pustaka pihak ketiga dengan nama class kembar
│   ├── payment/src/
│   │   ├── Invoice.php                           # Payment\Invoice
│   │   └── Transaction.php                       # Payment\Transaction
│   └── accounting/src/
│       ├── Invoice.php                           # Accounting\Invoice
│       └── Transaction.php                       # Accounting\Transaction
├── src/
│   ├── autoload.php                              # Bootstrap Psr4Autoloader + GlobalFunctions
│   ├── Core/
│   │   └── Psr4Autoloader.php                    # Implementasi PSR-4 + tracker lazy-load & classmap
│   ├── Helper/
│   │   └── GlobalFunctions.php                   # Fungsi formatRupiah() & konstanta MAX_SKS_SEMESTER
│   ├── Domain/
│   │   ├── Model/
│   │   │   ├── Mahasiswa.php                     # Entitas readonly Mahasiswa + validasi IPK
│   │   │   └── MataKuliah.php                    # Entitas readonly MataKuliah + validasi SKS
│   │   └── Repository/
│   │       └── MahasiswaRepositoryInterface.php  # Kontrak repository Mahasiswa
│   ├── Infrastructure/
│   │   └── Persistence/
│   │       └── InMemoryMahasiswaRepository.php   # Implementasi repository di memori
│   └── Application/
│       ├── Controller/
│       │   └── TagihanController.php             # Aliasing (use/as) Payment\Invoice vs Accounting\Invoice
│       └── Service/
│           └── KrsEngineService.php              # Group Use + use const + kalkulasi batas SKS
└── tests/
    └── run.php                                   # 25 tes perilaku PSR-4, lazy loading, aliasing, & KRS
```

Jalankan dari direktori project:

```bash
cd praktikum/oop-php/pertemuan-9
php demo.php
php tests/run.php
```

---

## 📝 Evaluasi & Tugas Praktikum Mandiri

1. **Pemetaan Path PSR-4:**
   - Jika sebuah proyek menetapkan `"App\\": "app/"` di `composer.json`, di mana lokasi berkas fisik untuk class `App\Core\Database\Connection`? Bagaimana jika sistem operasi server produksi adalah Linux?
2. **Inisialisasi Proyek Composer Mandiri:**
   - Buat proyek baru atau gunakan struktur `praktikum/oop-php/pertemuan-9`, lalu jalankan `composer dump-autoload -o` (jika Composer terpasang) dan amati berkas `vendor/composer/autoload_classmap.php` yang dihasilkan.
3. **Ekstensi Multi-Prefix & Isolasi Nama:**
   - Tambahkan paket baru `packages/notification/src/Invoice.php` (`namespace Notification;`) yang memformat ringkasan tagihan untuk dikirim via email, lalu integrasikan bersama `Payment\Invoice` dan `Accounting\Invoice` di dalam `TagihanController`.
4. **Analisis Reflektif:**
   - Mengapa pemanggilan `new DateTimeImmutable()` di dalam `namespace App\Controller;` tanpa `use` atau `\` memicu *Fatal Error*, sedangkan pemanggilan `strlen("UUI")` tetap berhasil?
   - Mengapa perintah `composer dump-autoload --classmap-authoritative` sangat direkomendasikan pada proses *deployment* ke server produksi, dan kapan opsi ini tidak boleh dipakai?
