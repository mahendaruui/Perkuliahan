# 💻 Praktikum 11 — Koleksi Objek & Array Modern

Halaman ini merangkum **source code praktikum Minggu 11** untuk mata kuliah Pemrograman Berorientasi Objek (PHP 8+). Kode lengkap tersedia di repositori:

::: tip 📦 Source code praktikum
[**⬇️ Unduh ZIP praktikum**](/Perkuliahan/kode/oop-php/pertemuan-11.zip) · [Lihat folder di GitHub →](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-11)
:::

Paket praktikum ini bersifat **runnable tanpa dependency**: cukup PHP 8.1+ dan terminal.

---

## 🎯 Studi Kasus

| Kasus | Class utama | Fokus |
| :--- | :--- | :--- |
| **1. Analisis Yudisium** | `Mahasiswa`, `MahasiswaCollection` | First-Class Collection, SPL (`Countable`, `IteratorAggregate`, `JsonSerializable`), `filter`/`map`/`reduce` |
| **2. Koleksi Produk** | `ItemProduk`, `ProdukCollection` | Filter kategori, total nilai aset, stok kritis, pagination |
| **3. Tes Perilaku** | `tests/run.php` | Immutability, pencarian, JSON, validasi, exception |

Semua method transformasi (`filterCumLaude`, `filterByKategori`, `urutkan...`, `paginate`) mengembalikan **koleksi baru**; koleksi asli tidak berubah.

---

## 📁 Struktur Folder

```text
praktikum/oop-php/pertemuan-11/
├── demo.php
├── composer.json
├── README.md
├── src/
│   ├── autoload.php
│   └── Domain/Model/
│       ├── Mahasiswa.php
│       ├── MahasiswaCollection.php
│       ├── ItemProduk.php
│       └── ProdukCollection.php
└── tests/
    └── run.php
```

---

## ▶️ Cara Menjalankan

```bash
cd praktikum/oop-php/pertemuan-11

# Kedua studi kasus
php demo.php

# Hanya yudisium / produk
php demo.php yudisium
php demo.php produk

# Tes perilaku koleksi
php tests/run.php
```

Contoh output singkat:

```text
Total mahasiswa : 6 orang
Rata-rata IPK   : 3.63
IPK tertinggi   : Zulfa Safira (3.95)

Mahasiswa cumlaude (IPK >= 3.50, urut tertinggi)
  240105   Zulfa Safira             3.95
  240101   Cut Meurah Intan         3.92
  240103   Siti Nurhaliza           3.88
```

```text
Total SKU        : 8
Total nilai aset : Rp 43.100.000
Stok kritis <= 5 : 4 SKU
Pagination       : halaman 2 dari 3
```

---

## 🧠 Yang Dilatih

1. **First-Class Collection** — array internal `private`, hanya menerima tipe tertentu.
2. **SPL** — `count($koleksi)`, `foreach ($koleksi as $item)`, `json_encode($koleksi)`.
3. **Functional array** — `array_filter`, `array_map`, `array_reduce`, `array_slice`, `uasort`.
4. **Arrow function & named argument** — `fn () => ...`, `urutkanBerdasarkanHarga(termahalDulu: true)`.
5. **Immutable transformation** — hasil filter/sort/paginate adalah objek baru.
6. **PHP 8.1+** — `array_is_list()` dan string-key array unpacking.
7. **Validasi domain** — `InvalidArgumentException` untuk IPK, harga, stok, dan parameter pagination.

---

## 🧪 Hasil Tes

`php tests/run.php` memeriksa 27 perilaku:

```text
HASIL: 27 lulus, 0 gagal
```

Tes mencakup antara lain:

- `count()` dan iterasi koleksi,
- rata-rata IPK dan pencarian NIM,
- filter cumlaude tanpa mengubah koleksi asli,
- total nilai aset dan filter kategori,
- pagination halaman 2, 3, dan di luar jangkauan,
- serialisasi JSON,
- penolakan input tidak valid.

---

## 🚀 Tantangan Lanjutan

1. Tambahkan `ArrayAccess` pada `ProdukCollection` untuk akses `$koleksi['SKU-001']`.
2. Tambahkan `filterByRentangHarga(float $min, float $max): self`.
3. Bangun `Keranjang` + `ItemKeranjang` untuk studi kasus cart pada slide.
4. Tambahkan ekspor CSV dari koleksi.
5. Tambahkan tes yang memastikan semua transformasi tetap immutable.

---

## 🔗 Tautan

- [Modul Minggu 11 — Collections & Array](/pemrograman-oop-php/collection)
- [Slide Pertemuan 11](/presentasi/pertemuan-11-php)
- [Unduh ZIP praktikum](/Perkuliahan/kode/oop-php/pertemuan-11.zip)
- [Source code di GitHub](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-11)
