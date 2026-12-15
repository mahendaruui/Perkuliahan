# Praktikum 13 — Prinsip Desain SOLID (PHP 8+)

Contoh source code untuk **Minggu 13: Prinsip Desain Perangkat Lunak SOLID** pada mata kuliah Pemrograman Berorientasi Objek (PHP 8+).

Paket ini mendemonstrasikan kelima prinsip SOLID secara terintegrasi:

1. **SRP (Single Responsibility Principle)** — pemisahan `Pesanan`, `KalkulatorPajakService`, dan `InvoicePdfPrinter`.
2. **OCP (Open/Closed Principle)** — strategi diskon (`DiskonStrategyInterface`, `TanpaDiskon`, `DiskonMemberReguler`, `DiskonFlashSale`).
3. **LSP & ISP (Liskov Substitution & Interface Segregation)** — role interface ramping (`BisaCetakDokumen`, `BisaPindaiDokumen`, `BisaFaksimili`).
4. **DIP (Dependency Inversion Principle)** — `TransaksiPipelineService` bergantung pada abstraksi `PaymentProcessorInterface` dan `NotifierInterface` melalui Constructor Injection.

---

## Persyaratan

- PHP **8.1+** (disarankan 8.2 atau lebih baru).
- Tidak wajib Composer. Autoloader tersedia di `src/autoload.php`.

---

## Struktur Proyek

```text
pertemuan-13/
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

## Cara Menjalankan

```bash
cd praktikum/oop-php/pertemuan-13

# Jalankan seluruh studi kasus
php demo.php

# Per studi kasus
php demo.php srp
php demo.php isp
php demo.php pipeline

# Jalankan tes perilaku & mock/stub DIP
php tests/run.php
```
