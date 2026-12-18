# Minggu 10: Penanganan Kesalahan (Exception Handling) & Robust Error Flow di PHP 8+

::: tip 🧯 Versi kanvas interaktif
Materi ini tersedia sebagai kanvas OOP PHP **9 tahap**: dari fail-fast, hierarki `Throwable`, alur `try-catch-finally`, urutan catch, `throw` expression, custom exception, chaining, hingga handler global dan studi kasus rekening bank.

[**Buka Kanvas Minggu 10 →**](/pemrograman-oop-php/canvas-minggu-10)
:::

::: tip 💻 Source code praktikum
Paket contoh **runnable** untuk minggu ini tersedia: `RekeningBank`, `ProfilPengguna`, `TransferService` (multi-catch, non-capturing catch, *exception chaining*), `GlobalExceptionHandler`, demo CLI, dan 27 tes perilaku.

[**Buka Praktikum 10 — Source Code →**](/pemrograman-oop-php/praktikum-10)
:::

## 🎯 Capaian Pembelajaran (Sub-CPMK 4)
Setelah menyelesaikan materi pada bab ini, mahasiswa diharapkan mampu:
1. Memahami filosofi **Exception Handling** dan prinsip **Fail-Fast** dibandingkan metode *error status code* (*Silent Failure*) konvensional.
2. Menguasai pohon hierarki antarmuka **`Throwable`**, serta membedakan secara tajam antara **`Error`**, **`LogicException`**, dan **`RuntimeException`**.
3. Menerapkan blok kontrol **`try-catch-finally`** (termasuk perilaku `finally` terhadap `return`), teknik **Multi-Catch Exceptions**, dan penangkapan anonim (*Non-capturing Catches* di **PHP 8.0+**).
4. Menggunakan fitur **`throw` as an Expression (PHP 8.0+)** pada *Null Coalescing*, *Ternary*, *Arrow Function*, dan ekspresi `match`.
5. Merancang hierarki **Custom Domain Exceptions** yang kaya konteks (*Rich Contextual Exceptions*) serta menerapkan **Exception Chaining / Wrapping** (`$previous`) untuk melestarikan *root cause stack trace*.
6. Mengonfigurasi penanganan kesalahan terpusat (*Global Exception Handler*) berstandar keamanan enterprise untuk mencegah *Information Disclosure* (OWASP).

> [!NOTE]
> 💡 **Standar Keamanan:** Jangan pernah mengekspos *raw exception trace* ke layar pengguna akhir di lingkungan produksi untuk mencegah kebocoran kredensial database dan struktur internal server.

---

## 1. Filosofi Exception Handling & Hierarki `Throwable`

```mermaid
flowchart TD
    Throwable["Interface: Throwable"]
    
    Throwable --> Error["Class: Error (Fatal Engine Issues)"]
    Error --> TypeError["TypeError"]
    Error --> ValueError["ValueError (PHP 8.0+)"]
    Error --> DivisionByZeroError["DivisionByZeroError"]
    Error --> UnhandledMatchError["UnhandledMatchError (PHP 8.0+)"]
    
    Throwable --> Exception["Class: Exception (Kondisi Aplikasi)"]
    Exception --> LogicException["LogicException (Bug Pengembang)"]
    LogicException --> InvalidArgumentException["InvalidArgumentException"]
    LogicException --> DomainException["DomainException"]
    
    Exception --> RuntimeException["RuntimeException (Kesalahan Runtime)"]
    RuntimeException --> CustomAppException["Custom Domain Exceptions<br>(SaldoTidakCukupException, dll)"]
```

### A. Fail-Fast Principle vs Silent Failure
Dalam pemrograman lama (*legacy*), penanganan kesalahan sering dilakukan dengan mengembalikan nilai boolean `false` atau kode `-1`. Pendekatan ini rentan memicu **Silent Failure**: ketika kode pemanggil lupa memeriksa nilai balikan tersebut, data yang tidak valid tetap diproses lebih jauh dan merusak integritas sistem:

```php
// ❌ Silent Failure: pemanggil mudah lupa memeriksa return false
$hasil = tarikSaldo($rekening, 5_000_000);
cetakStruk(); // Tetap dieksekusi meski saldo tidak cukup!

// ✅ Fail-Fast: hentikan alur seketika & lempar Exception terstruktur
if ($nominal > $this->saldo) {
    throw new SaldoTidakCukupException($this->nomorRekening, $this->saldo, $nominal);
}
```

Prinsip **Fail-Fast** memaksa anomali segera menghentikan alur eksekusi normal dan memisahkan logika bisnis inti dari logika penanganan kegagalan (*Clean Code*, Robert C. Martin).

### B. Taksonomi `Throwable` di PHP Modern
Sejak PHP 7+, seluruh error internal mesin dan exception aplikasi berada di bawah satu kontrak antarmuka **`\Throwable`**:

| Cabang `Throwable` | Sifat Kesalahan | Contoh Bawaan | Kapan Digunakan / Ditangani |
| :--- | :--- | :--- | :--- |
| **`\Error`** | Kegagalan fatal level Zend Engine | `TypeError`, `ValueError`, `DivisionByZeroError`, `UnhandledMatchError` | Menunjukkan cacat tipe/ekspresi fatal; umumnya ditangkap hanya oleh *Global Exception Handler* untuk logging. |
| **`\LogicException`** | Kesalahan logika/kontrak yang **seharusnya dapat dicegah programmer** | `InvalidArgumentException`, `DomainException`, `OutOfRangeException`, `BadMethodCallException` | Validasi argumen, pelanggaran prasyarat pemanggilan API internal, atau bug kode. |
| **`\RuntimeException`** | Kondisi gagal dinamis yang **baru diketahui saat runtime** | `PDOException`, `OverflowException`, *Custom Domain Exceptions* | Kegagalan I/O, jaringan, kuota penuh, saldo kurang, atau akun terkunci. |

> [!TIP]
> **Pedoman Pewarisan:** Saat membuat *Custom Business Exception* (seperti `SaldoTidakCukupException` atau `AkunTerkunciException`), turunkan dari **`\RuntimeException`** (atau kelas dasar proyek yang mewarisi `\RuntimeException`), bukan langsung dari `\Exception` polos, agar pemanggil dapat membedakan error runtime bisnis dari error logika programmer.

---

## 2. Blok Kontrol `try-catch-finally`, Multi-Catch & Non-Capturing Catch

### A. Aturan Urutan `catch` dan Garansi `finally`
1. **Spesifik ke Generik:** Susun blok `catch` mulai dari class exception paling spesifik di atas hingga class induk (`Exception` atau `Throwable`) di bagian paling bawah. Jika `Throwable` diletakkan paling atas, blok `catch` di bawahnya tidak akan pernah tercapai.
2. **Garansi Blok `finally`:** Blok `finally` **selalu dieksekusi** baik saat blok `try` sukses, saat terjadi exception, maupun **saat ada perintah `return` di dalam `try`/`catch`**! Karena itu, `finally` adalah tempat paling aman untuk melepaskan *resource* (menutup handle berkas, melepaskan kunci `flock`, atau mengembalikan *lock guard*).

```php
<?php
declare(strict_types=1);

namespace App\Keuangan;

use InvalidArgumentException;
use DomainException;
use Exception;
use Throwable;

function kalkulasiBagiHasil(float $modal, float $rasio): float
{
    if ($modal <= 0) {
        throw new InvalidArgumentException("Modal investasi harus lebih besar dari 0!");
    }
    if ($rasio < 0.0 || $rasio > 1.0) {
        throw new DomainException("Rasio bagi hasil harus berada di antara 0.0 s.d. 1.0!");
    }
    return $modal * $rasio;
}

$lockAktif = true;
try {
    echo "Memulai kalkulasi investasi...\n";
    $hasil = kalkulasiBagiHasil(100_000_000.0, 0.25);
    echo "Hasil Bagi Hasil: Rp " . number_format($hasil, 0, ',', '.') . "\n";
} catch (InvalidArgumentException | DomainException $e) {
    // 1. Multi-Catch (|): Menangani beberapa exception berbeda dengan alur pemulihan sama
    echo "⚠️ [VALIDASI GAGAL] " . $e->getMessage() . "\n";
} catch (Exception $e) {
    // 2. Fallback Exception Aplikasi Umum
    echo "❌ [EXCEPTION UMUM] " . $e->getMessage() . "\n";
} catch (Throwable $e) {
    // 3. Fallback Tingkat Terakhir: Tangkap Error Fatal Engine
    echo "🚨 [FATAL ENGINE ERROR] " . $e->getMessage() . "\n";
} finally {
    // 4. Blok Finally: Pasti dieksekusi untuk cleanup resource
    $lockAktif = false;
    echo "ℹ️ [CLEANUP] Lock transaksi dilepas.\n";
}
```

### B. Non-Capturing Catches (PHP 8.0+)
Jika objek variabel `$e` tidak dibutuhkan di dalam blok `catch`, penulisan nama variabel boleh dihilangkan sepenuhnya:

```php
<?php
try {
    $layanan->jalankanUntukAkun($rekening);
} catch (\App\Domain\Exception\AkunTerkunciException) {
    // PHP 8.0+: tidak perlu menulis variabel $e jika tidak dibaca
    echo "Akun sedang dibekukan. Hubungi layanan nasabah.\n";
}
```

---

## 3. Fitur Modern PHP 8+: `throw` sebagai Expression

Di PHP 8.0+, `throw` berubah dari *statement* menjadi **expression**, sehingga dapat digunakan langsung di posisi nilai pada *Null Coalescing (`??`)*, *Ternary (`?:`)*, *Arrow Function (`fn () =>`)*, maupun lengan `match`:

### A. Null Coalescing `throw` pada Factory / DTO
```php
<?php
declare(strict_types=1);

namespace App\Domain\Model;

use InvalidArgumentException;

final class ProfilPengguna
{
    public function __construct(
        public readonly string $username,
        public readonly string $email,
        public readonly string $tier = 'UMUM',
    ) {}

    public static function dariArray(array $payload): self
    {
        return new self(
            username: $payload['username'] ?? throw new InvalidArgumentException("Username wajib diisi!"),
            email: $payload['email'] ?? throw new InvalidArgumentException("Email wajib diisi!"),
            tier: $payload['tier'] ?? 'UMUM',
        );
    }

    public function diskonTier(): float
    {
        // Throw langsung pada lengan default ekspresi match
        return match ($this->tier) {
            'VIP'    => 0.20,
            'MEMBER' => 0.10,
            'UMUM'   => 0.00,
            default  => throw new \DomainException("Tier keanggotaan '{$this->tier}' tidak dikenal."),
        };
    }
}
```

---

## 4. Custom Domain Exceptions & Exception Chaining

### A. Hierarki *Rich Contextual Custom Exception*
Menggunakan kelas dasar abstrak `DomainExceptionBase` mempermudah aplikasi mengenali seluruh kegagalan domain secara seragam sambil tetap membawa konteks kaya tipe (*typed readonly properties*):

```php
<?php
declare(strict_types=1);

namespace App\Domain\Exception;

use RuntimeException;
use Throwable;

abstract class DomainExceptionBase extends RuntimeException
{
    abstract public function kodeError(): string;
}

final class SaldoTidakCukupException extends DomainExceptionBase
{
    public function __construct(
        public readonly string $nomorRekening,
        public readonly float $saldoTersedia,
        public readonly float $nominalDiminta,
        int $code = 422,
        ?Throwable $previous = null,
    ) {
        $pesan = sprintf(
            "Penarikan gagal pada rekening [%s]. Saldo tersedia: Rp %s, nominal diminta: Rp %s.",
            $nomorRekening,
            number_format($saldoTersedia, 0, ',', '.'),
            number_format($nominalDiminta, 0, ',', '.'),
        );
        parent::__construct($pesan, $code, $previous);
    }

    public function kodeError(): string
    {
        return 'SALDO_TIDAK_CUKUP';
    }

    public function kekurangan(): float
    {
        return max(0.0, $this->nominalDiminta - $this->saldoTersedia);
    }
}
```

### B. Exception Chaining / Wrapping (`$previous`)
Ketika kegagalan teknis tingkat rendah terjadi (misalnya `KoneksiGatewayException` atau `PDOException`), lapisan *Application Service* **tidak boleh** membocorkan detail infrastruktur (host, port, SQL query) ke pengguna. Sebaliknya, bungkus error tersebut ke *Service Exception* berorientasi domain dan teruskan error asli ke parameter **`$previous`** agar *stack trace* akar penyebab (*root cause*) tetap terlacak lewat `$e->getPrevious()`:

```php
<?php
declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Exception\TransferDanaException;
use App\Infrastructure\Exception\KoneksiGatewayException;

final class TransferService
{
    public function kirimKeGateway(string $referensi, float $nominal): void
    {
        try {
            // Simulasi kegagalan jaringan ke payment gateway
            throw new KoneksiGatewayException('Timeout koneksi ke tcp://10.20.1.8:8443 setelah 3000ms');
        } catch (KoneksiGatewayException $e) {
            // Wrap menjadi pesan domain aman sambil melestarikan $e sebagai $previous
            throw new TransferDanaException(
                pesan: "Layanan transfer {$referensi} sedang mengalami gangguan sementara.",
                code: 503,
                previous: $e,
            );
        }
    }
}
```

---

## 5. Global Exception Handler & Keamanan Enterprise (OWASP)

Pada aplikasi produksi, menampilkan *raw stack trace* langsung ke layar publik berisiko membocorkan kredensial database, struktur path server, dan detail library (*Information Disclosure*). Standar arsitektur modern memusatkan penanganan error tak tertangkap (*uncaught exceptions*) melalui **`set_exception_handler()`**:

```php
<?php
declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Exception\DomainExceptionBase;
use Throwable;

final class GlobalExceptionHandler
{
    public function __construct(
        private readonly bool $modeProduksi = true,
    ) {}

    /** @return array{status_http: int, respon: array<string, mixed>, log_internal: string} */
    public function tangani(Throwable $e): array
    {
        $statusHttp = $e instanceof DomainExceptionBase ? 422 : 500;

        // 1. Susun jejak berantai lengkap (root cause) khusus untuk log internal server
        $rantai = [];
        $cursor = $e;
        while ($cursor !== null) {
            $rantai[] = sprintf('%s: %s (%s:%d)', $cursor::class, $cursor->getMessage(), basename($cursor->getFile()), $cursor->getLine());
            $cursor = $cursor->getPrevious();
        }
        $logInternal = '[ERROR] ' . implode(' <- CAUSED BY -> ', $rantai);

        // 2. Susun respons publik yang aman di mode produksi
        $respon = $this->modeProduksi
            ? [
                'status' => 'error',
                'kode' => $e instanceof DomainExceptionBase ? $e->kodeError() : 'INTERNAL_ERROR',
                'pesan' => $e instanceof DomainExceptionBase
                    ? $e->getMessage()
                    : 'Terjadi gangguan sistem internal. Silakan coba beberapa saat lagi.',
            ]
            : [
                'status' => 'error',
                'class' => $e::class,
                'pesan' => $e->getMessage(),
                'file' => $e->getFile(),
                'baris' => $e->getLine(),
                'caused_by' => $e->getPrevious()?->getMessage(),
            ];

        return ['status_http' => $statusHttp, 'respon' => $respon, 'log_internal' => $logInternal];
    }
}
```

---

## 💻 6. Praktikum Terbimbing: Alur Transaksi Perbankan Aman

```php
<?php
declare(strict_types=1);

namespace App\Domain\Model;

use App\Domain\Exception\{AkunTerkunciException, BatasHarianTerlampauiException, SaldoTidakCukupException};
use InvalidArgumentException;

final class RekeningBank
{
    public function __construct(
        public readonly string $nomorRekening,
        public readonly string $pemilik,
        private float $saldo,
        public readonly float $batasHarian = 5_000_000.0,
        private float $akumulasiHariIni = 0.0,
        private bool $terkunci = false,
    ) {
        if ($saldo < 0) {
            throw new InvalidArgumentException('Saldo awal rekening tidak boleh negatif.');
        }
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function tarik(float $nominal): void
    {
        if ($this->terkunci) {
            throw new AkunTerkunciException($this->nomorRekening, 'Terindikasi 3x salah PIN.');
        }
        if ($nominal <= 0) {
            throw new InvalidArgumentException('Nominal penarikan harus bernilai positif.');
        }
        if ($this->akumulasiHariIni + $nominal > $this->batasHarian) {
            throw new BatasHarianTerlampauiException($this->batasHarian, $this->akumulasiHariIni, $nominal);
        }
        if ($nominal > $this->saldo) {
            throw new SaldoTidakCukupException($this->nomorRekening, $this->saldo, $nominal);
        }

        $this->saldo -= $nominal;
        $this->akumulasiHariIni += $nominal;
    }
}
```

---

## 📁 Struktur Folder Project Praktikum

Agar seluruh mekanisme **Fail-Fast**, **Custom Exception Hierarchy**, **Multi-Catch & Non-Capturing Catch**, **`throw` Expression**, **Exception Chaining**, dan **Global Exception Handler** dapat dieksplorasi secara interaktif, project praktikum disusun sebagai berikut:

```text
praktikum/oop-php/pertemuan-10/
├── demo.php                                      # Demo CLI 4 studi kasus (perbankan, ekspresi, chaining, handler)
├── composer.json                                 # Konfigurasi PSR-4 + script opsional
├── README.md
├── src/
│   ├── autoload.php                              # Autoloader PSR-4 ringan tanpa dependency
│   ├── Domain/
│   │   ├── Exception/
│   │   │   ├── DomainExceptionBase.php           # Kelas dasar abstract custom domain exception
│   │   │   ├── SaldoTidakCukupException.php      # Rich context: saldo tersedia vs nominal diminta
│   │   │   ├── AkunTerkunciException.php         # Status rekening terblokir + alasan
│   │   │   ├── BatasHarianTerlampauiException.php# Limit harian penarikan/transfer
│   │   │   └── TransferDanaException.php         # Wrapper exception untuk chaining ($previous)
│   │   └── Model/
│   │       ├── RekeningBank.php                  # Fail-fast transaksi perbankan
│   │       └── ProfilPengguna.php                # PHP 8.0+ throw expression (?? throw & match)
│   ├── Infrastructure/
│   │   └── Exception/
│   │       └── KoneksiGatewayException.php       # Simulasi error infrastruktur tingkat rendah
│   └── Application/
│       └── Service/
│           ├── TransferService.php               # try-catch-finally, multi-catch, non-capturing, chaining
│           └── GlobalExceptionHandler.php        # Mode produksi (OWASP-safe) vs debug + log berantai
└── tests/
    └── run.php                                   # 27 tes perilaku exception handling
```

Jalankan dari direktori project:

```bash
cd praktikum/oop-php/pertemuan-10
php demo.php
php tests/run.php
```

---

## 📝 Evaluasi & Tugas Praktikum Mandiri

1. **Rancang Custom Exception Hierarki:**
   - Tambahkan subclass baru `BatasKreditTerlampauiException` yang mewarisi `DomainExceptionBase` beserta properti `readonly` limit kredit dan nominal transaksi.
2. **Implementasi Throw Expression:**
   - Buat class `ValidasiRegistrasi` yang memvalidasi `nik`, `nama`, dan `tanggalLahir` langsung menggunakan `?? throw` dan `match` dengan `throw` expression pada *static factory method*.
3. **Analisis Reflektif:**
   - Mengapa blok `finally` tetap dieksekusi meskipun di dalam blok `try` terdapat pernyataan `return` atau terjadi exception baru?
   - Apa perbedaan mendasar antara mewarisi `\LogicException` vs `\RuntimeException` saat membuat *Custom Exception* baru?
   - Mengapa *Exception Chaining* (`$previous`) sangat penting dalam investigasi *debugging* di log server produksi tanpa mengorbankan keamanan antarmuka pengguna?
