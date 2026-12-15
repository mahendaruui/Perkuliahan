# 💻 Praktikum 13 — Prinsip Desain SOLID

Halaman ini merangkum **source code praktikum Minggu 13** untuk mata kuliah Pemrograman Berorientasi Objek (PHP 8+). Kode lengkap tersedia di repositori:

::: tip 💻 Source code praktikum
[**⬇️ Unduh ZIP praktikum**](/Perkuliahan/kode/oop-php/pertemuan-13.zip) · [Lihat folder di GitHub →](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-13)
:::

Paket praktikum ini bersifat **runnable tanpa dependency**: cukup PHP 8.1+ dan terminal.

---

## 🎯 Studi Kasus

| Kasus | Class / Interface utama | Fokus |
| :--- | :--- | :--- |
| **1. Pemisahan Tanggung Jawab (SRP)** | `Pesanan`, `KalkulatorPajakService`, `InvoicePdfPrinter` | Memisahkan model, kalkulasi PPN 11%, dan pencetakan invoice |
| **2. Strategi Diskon (OCP)** | `DiskonStrategyInterface`, `TanpaDiskon`, `DiskonMemberReguler`, `DiskonFlashSale` | Menambah strategi diskon baru tanpa memodifikasi service |
| **3. Perangkat Kantor (ISP & LSP)** | `BisaCetakDokumen`, `BisaPindaiDokumen`, `BisaFaksimili`, `PrinterRumahan`, `MesinFotokopiMultifungsi` | Role interface ramping dan substitusi `BisaCetakDokumen` |
| **4. Checkout Pipeline (DIP)** | `TransaksiPipelineService`, `PaymentProcessorInterface`, `NotifierInterface` | Constructor Dependency Injection & pengujian dengan mock/stub |

---

## 📁 Struktur Folder

```text
praktikum/oop-php/pertemuan-13/
├── demo.php
├── composer.json
├── README.md
├── src/
│   ├── autoload.php
│   ├── Application/
│   │   └── Service/
│   │       ├── KalkulatorPajakService.php
│   │       └── TransaksiPipelineService.php
│   ├── Domain/
│   │   ├── Diskon/
│   │   │   ├── DiskonStrategyInterface.php
│   │   │   ├── TanpaDiskon.php
│   │   │   ├── DiskonMemberReguler.php
│   │   │   └── DiskonFlashSale.php
│   │   ├── Model/
│   │   │   └── Pesanan.php
│   │   ├── Notification/
│   │   │   └── NotifierInterface.php
│   │   ├── Payment/
│   │   │   └── PaymentProcessorInterface.php
│   │   └── Perangkat/
│   │       ├── BisaCetakDokumen.php
│   │       ├── BisaPindaiDokumen.php
│   │       └── BisaFaksimili.php
│   └── Infrastructure/
│       ├── Notification/
│       │   ├── WhatsAppNotifier.php
│       │   └── EmailNotifier.php
│       ├── Payment/
│       │   ├── QrisPaymentProcessor.php
│       │   └── TransferBankPaymentProcessor.php
│       ├── Perangkat/
│       │   ├── PrinterRumahan.php
│       │   └── MesinFotokopiMultifungsi.php
│       └── Printing/
│           └── InvoicePdfPrinter.php
└── tests/
    └── run.php
```

---

## ▶️ Cara Menjalankan

```bash
cd praktikum/oop-php/pertemuan-13

# Seluruh studi kasus
php demo.php

# Per studi kasus
php demo.php srp
php demo.php isp
php demo.php pipeline

# Tes perilaku SOLID & mock/stub DIP
php tests/run.php
```

Contoh output singkat:

```text
==================================================================
KASUS 3 — CHECKOUT PIPELINE (OCP & DIP)
==================================================================

Skenario A: Flash Sale (20%) + QRIS + WhatsApp
------------------------------------------------------------------
Pelanggan     : Teuku Iskandar
Strategi      : Flash Sale (20%)
Subtotal      : Rp 500.000
Diskon        : Rp 100.000
PPN (11%)     : Rp 44.000
Total Bayar   : Rp 444.000
Pembayaran    : QRIS (SUKSES)
```

---

## 🧠 Yang Dilatih

1. **Single Responsibility Principle (SRP)** — menghindari *God Object* dengan memisahkan entitas, kalkulator pajak, dan printer invoice.
2. **Open/Closed Principle (OCP)** — *Strategy Pattern* agar varian diskon baru tidak mengubah `TransaksiPipelineService`.
3. **Liskov Substitution Principle (LSP)** — semua implementor `BisaCetakDokumen` dapat saling menggantikan tanpa kejutan.
4. **Interface Segregation Principle (ISP)** — memecah kontrak perangkat menjadi interface kecil yang spesifik.
5. **Dependency Inversion Principle (DIP)** — *Constructor Property Promotion* dengan type-hint interface sehingga mudah diganti maupun diuji dengan *mock/stub*.

---

## 🧪 Hasil Tes

`php tests/run.php` memeriksa 19 perilaku:

```text
HASIL: 19 lulus, 0 gagal
```

Tes mencakup validasi SRP, perhitungan strategi diskon OCP, substitusi ISP/LSP, alur checkout pipeline, serta simulasi kegagalan pembayaran menggunakan *mock* `PaymentProcessorInterface` dan *spy* `NotifierInterface`.

---

## 🔗 Tautan

- [Modul Minggu 13 — Dasar SOLID Principle](/pemrograman-oop-php/solid-principle)
- [Unduh ZIP praktikum](/Perkuliahan/kode/oop-php/pertemuan-13.zip)
- [Source code di GitHub](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/oop-php/pertemuan-13)
