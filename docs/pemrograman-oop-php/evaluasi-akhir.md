# Minggu 16: Ujian Akhir Semester (UAS) — Studi Kasus Simpel OOP PHP

<div style="display: flex; gap: 12px; margin-bottom: 18px; flex-wrap: wrap;">
  <a href="/Perkuliahan/pdf/UAS_OOP_PHP_Pertemuan_16.pdf" target="_blank" download style="background: #c41e22; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: bold;">
    📄 Download Soal UAS (PDF)
  </a>
</div>

::: info 🎯 Informasi Evaluasi (Sub-CPMK 6)
- **Mata Kuliah:** Pemrograman Berorientasi Objek (PHP 8+) — IFR 214
- **Bobot Nilai:** 25% (UAS)
- **Sifat Ujian:** Praktik Mandiri (*Open Book / Open Documentation*)
- **Target Kemampuan:** Mahasiswa mampu membangun program OOP PHP sederhana secara utuh menggunakan `Class`, `Object`, `Constructor`, `Encapsulation`, `Inheritance`, `Polymorphism`, dan `Exception Handling` dasar.
:::

---

## 📌 Studi Kasus: Sistem Kasir Mini "Kopi Kampus"

Anda diminta membuat program terminal (**CLI**) sederhana menggunakan **OOP PHP** untuk mencatat pesanan di kedai kecil **"Kopi Kampus"**.

Program ini menjual dua jenis produk:
1. **Minuman** (punya atribut tambahan: `ukuran` — misalnya `"Regular"` atau `"Large"`, jika `"Large"` ada tambahan biaya **Rp 5.000**).
2. **Makanan** (punya atribut tambahan: `isPedas` — `true` atau `false`, tanpa tambahan biaya, tetapi menampilkan label `[Pedas]` jika `true`).

Semua produk mewarisi class induk **`Produk`**, lalu dimasukkan ke dalam class **`Keranjang`** untuk menghitung total harga dan mencetak struk sederhana ke layar.

---

## 🗺️ Gambaran Struktur Class (UML Sederhana)

```mermaid
classDiagram
    class Produk {
        -string nama
        -int hargaDasar
        +__construct(nama, hargaDasar)
        +getNama() string
        +hitungHarga() int
        +getInfo() string
    }

    class Minuman {
        -string ukuran
        +__construct(nama, hargaDasar, ukuran)
        +hitungHarga() int
        +getInfo() string
    }

    class Makanan {
        -bool isPedas
        +__construct(nama, hargaDasar, isPedas)
        +getInfo() string
    }

    class Keranjang {
        -array items
        +tambah(Produk item) void
        +hitungTotal() int
        +cetakStruk() void
    }

    Produk <|-- Minuman
    Produk <|-- Makanan
    Keranjang o-- Produk : menyimpan
```

---

## 📋 Spesifikasi Tugas (Yang Harus Dikerjakan)

Buatlah 1 folder proyek bernama `uas-oop-php/` dengan file `index.php` (boleh digabung dalam 1 file agar mudah dijalankan, atau dipisah per class sesuai preferensi Anda).

### 1. Class Induk `Produk` (Encapsulation & Constructor)
- Memiliki properti `private` atau `protected`:
  - `nama` (`string`)
  - `hargaDasar` (`int`)
- Memiliki `__construct(string $nama, int $hargaDasar)`:
  - **Validasi (Exception Handling):** Jika `$hargaDasar <= 0`, lempar `InvalidArgumentException("Harga produk harus lebih dari 0!")`.
- Memiliki method:
  - `getNama(): string` → mengembalikan nama produk.
  - `hitungHarga(): int` → mengembalikan `$this->hargaDasar`.
  - `getInfo(): string` → mengembalikan teks ringkas, misalnya: `"Nama Produk - Rp 15.000"`.

### 2. Class Turunan `Minuman` (`extends Produk` — Inheritance & Polymorphism)
- Memiliki properti tambahan `private string $ukuran` (`"Regular"` atau `"Large"`).
- **Override** method `hitungHarga()`:
  - Jika `$this->ukuran === "Large"`, kembalikan `$this->hargaDasar + 5000`.
  - Selain itu, kembalikan `$this->hargaDasar`.
- **Override** method `getInfo()`:
  - Menampilkan ukuran dan harga akhir, misalnya: `"Kopi Susu (Large) - Rp 23.000"`.

### 3. Class Turunan `Makanan` (`extends Produk`)
- Memiliki properti tambahan `private bool $isPedas`.
- **Override** method `getInfo()`:
  - Jika `$this->isPedas === true`, tambahkan label `[Pedas]`, misalnya: `"Nasi Goreng [Pedas] - Rp 20.000"`.
  - Jika `false`, tampilkan biasa: `"Roti Bakar - Rp 15.000"`.

### 4. Class `Keranjang` (Collection & Type Hinting)
- Memiliki properti `private array $items = []`.
- Method `tambah(Produk $item): void` → memasukkan objek `Minuman` atau `Makanan` ke array `$items`.
- Method `hitungTotal(): int` → menjumlahkan seluruh `hitungHarga()` dari item yang ada di keranjang.
- Method `cetakStruk(): void` → menampilkan daftar item menggunakan `getInfo()` beserta **Total Bayar**.

### 5. Program Utama (`try-catch`)
- Gunakan blok `try { ... } catch (InvalidArgumentException $e) { ... }` saat membuat objek produk agar program tidak *crash* jika ada input harga negatif atau nol.
- Masukkan minimal **3 item** (kombinasi `Minuman` dan `Makanan`) ke dalam `Keranjang`, lalu panggil `cetakStruk()`.

---

## 🧩 Kerangka Awal (*Starter Code*)

Salin kode kerangka berikut ke `index.php`, lalu lengkapi bagian `// TODO` agar berjalan sesuai spesifikasi:

```php
<?php

class Produk {
    protected string $nama;
    protected int $hargaDasar;

    public function __construct(string $nama, int $hargaDasar) {
        // TODO 1: Lempar InvalidArgumentException jika $hargaDasar <= 0
        $this->nama = $nama;
        $this->hargaDasar = $hargaDasar;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function hitungHarga(): int {
        return $this->hargaDasar;
    }

    public function getInfo(): string {
        return "{$this->nama} - Rp " . number_format($this->hitungHarga(), 0, ',', '.');
    }
}

class Minuman extends Produk {
    private string $ukuran;

    public function __construct(string $nama, int $hargaDasar, string $ukuran = "Regular") {
        // TODO 2: Panggil parent::__construct dan simpan $ukuran
    }

    // TODO 3: Override hitungHarga() (+5000 jika ukuran "Large")

    // TODO 4: Override getInfo() agar menampilkan ukuran
}

class Makanan extends Produk {
    private bool $isPedas;

    public function __construct(string $nama, int $hargaDasar, bool $isPedas = false) {
        // TODO 5: Panggil parent::__construct dan simpan $isPedas
    }

    // TODO 6: Override getInfo() agar menampilkan "[Pedas]" jika $isPedas true
}

class Keranjang {
    private array $items = [];

    public function tambah(Produk $item): void {
        // TODO 7: Tambahkan $item ke $this->items
    }

    public function hitungTotal(): int {
        // TODO 8: Hitung total harga semua item di keranjang
        return 0;
    }

    public function cetakStruk(): void {
        echo "=== STRUK KOPI KAMPUS ===\n";
        // TODO 9: Loop $this->items dan tampilkan $item->getInfo()
        echo "-------------------------\n";
        echo "Total Bayar: Rp " . number_format($this->hitungTotal(), 0, ',', '.') . "\n";
    }
}

// === PROGRAM UTAMA ===
try {
    $keranjang = new Keranjang();
    $keranjang->tambah(new Minuman("Kopi Susu Gula Aren", 18000, "Large"));
    $keranjang->tambah(new Minuman("Teh Tarik", 12000, "Regular"));
    $keranjang->tambah(new Makanan("Nasi Goreng Kampung", 20000, true));

    $keranjang->cetakStruk();
} catch (InvalidArgumentException $e) {
    echo "Error Input: " . $e->getMessage() . "\n";
}
```

---

## 💻 Contoh Output Terminal yang Diharapkan

Jalankan di terminal dengan perintah `php index.php`:

```text
=== STRUK KOPI KAMPUS ===
1. Kopi Susu Gula Aren (Large) - Rp 23.000
2. Teh Tarik (Regular) - Rp 12.000
3. Nasi Goreng Kampung [Pedas] - Rp 20.000
-------------------------
Total Bayar: Rp 55.000
```

> [!TIP]
> **Tantangan Bonus (+10 Poin Opsional):** Simpan hasil struk di atas ke dalam file `struk.txt` menggunakan `file_put_contents()` serta uji 1 skenario error dengan memasukkan harga `-5000` untuk membuktikan `try-catch` berjalan!

---

## 📊 Rubrik Penilaian UAS (Skala 100 — Bobot 25%)

| Aspek Penilaian | Bobot | Indikator Keberhasilan |
| :--- | :---: | :--- |
| **1. Class, Object & Constructor** | **20%** | Seluruh class terbuat benar, `__construct()` mengisi properti dengan tepat. |
| **2. Encapsulation & Validasi** | **20%** | Properti menggunakan `private`/`protected`, validasi harga `<= 0` melempar `InvalidArgumentException`. |
| **3. Inheritance & Polymorphism** | **30%** | `Minuman` & `Makanan` mewarisi `Produk`, `hitungHarga()` dan `getInfo()` berhasil di-*override*. |
| **4. Keranjang & Output Program** | **20%** | `Keranjang::tambah(Produk $item)` menerima objek turunan dan `cetakStruk()` menghasilkan total yang akurat. |
| **5. Kerapian Kode & Penjelasan** | **10%** | Kode rapi, mudah dibaca, dan mahasiswa mampu menjelaskan alur program saat demo singkat. |

---

## 📦 Ketentuan Pengumpulan

1. **Source Code:** Kumpulkan file `index.php` (atau link repository GitHub / arsip `.zip` bernama `UAS_OOP_NIM_Nama.zip`).
2. **Screenshot Output:** Sertakan tangkapan layar terminal saat menjalankan `php index.php` (kondisi normal & kondisi error `try-catch`).
3. **Demo Singkat (Opsional sesuai jadwal dosen):** Mahasiswa menjelaskan fungsi `extends`, `parent::__construct`, dan mengapa `Keranjang::tambah(Produk $item)` bisa menerima `Minuman` maupun `Makanan`.
