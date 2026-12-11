# Pertemuan 1: Pengantar SIG & Cara Berpikir Spasial

::: info 🎓 Bacaan Teori Wajib (Kelas RPL)
Baca **[Buku Teori SIG — Bab 1](/sistem-informasi-geografis/TEORI-RPL#p1)** sebelum praktik. Fokus pertemuan ini adalah memahami mengapa sudut pandang lokasi mengubah kualitas keputusan kerja.
:::

::: tip 🎙️ Slide Presentasi Interaktif
Lihat **[Slide Presentasi Pertemuan 1](/presentasi/pertemuan-1-sig)** atau buka **[Mode Fullscreen](/Perkuliahan/presentasi/pertemuan-1-pengantar-sig.html){target="_blank"}** untuk materi visual, kuis refleksi, dan narasi suara otomatis.
:::

::: tip 🎯 Capaian Pembelajaran (Sub-CPMK 1)
- **CPMK Terkait:** CPMK 1
- **Indikator:** Mahasiswa mampu menjelaskan definisi SIG, lima komponen penyusun SIG, konsep *layer* peta, dan memetakan satu masalah operasional di tempat kerja menjadi pertanyaan spasial.
:::

---

## 1. Apa Itu Sistem Informasi Geografis (SIG)?

**Sistem Informasi Geografis (SIG / GIS)** adalah sistem komputer yang digunakan untuk **menyimpan, mengelola, menganalisis, dan menampilkan data yang terhubung dengan lokasi di permukaan bumi**.

Berbeda dari gambar peta biasa (seperti file `.jpg` atau `.pdf` yang hanya bisa dilihat), setiap objek pada SIG terhubung langsung dengan **tabel data**. Saat Anda mengklik sebuah kecamatan atau titik cabang di peta, seluruh angkanya (jumlah pelanggan, omzet, kapasitas gudang, atau status perawatan aset) langsung muncul dan bisa dihitung.

| Laporan Tabel Biasa (Excel) | Laporan Berbasis SIG (Peta Analitis) |
| :--- | :--- |
| "Kecamatan A punya 120 pelanggan, Kecamatan B 15 pelanggan" | Langsung terlihat bahwa Kecamatan B kosong karena jauh dari jalan utama & belum ada agen |
| Sulit melihat kedekatan antar-lokasi | Langsung terlihat area tumpang tindih antar-cabang (*overlap*) |
| Baik untuk rekap angka akuntansi | Sangat kuat untuk melihat pola wilayah, rute, dan jangkauan layanan |

---

## 2. Konsep Layer (Lapisan Peta)

Cara termudah memahami SIG adalah membayangkan **tumpukan lembar plastik transparan** (*layer*) yang sejajar pada koordinat yang sama:

![Ilustrasi Konsep Layer Tumpukan Mika SIG](/images/sig/sig-layer-mika.jpg)

```mermaid
flowchart TB
    L4["📍 Layer 4: Titik Aset / Pelanggan (Vektor Titik)"]
    L3["🛣️ Layer 3: Jaringan Jalan Utama (Vektor Garis)"]
    L2["🗺️ Layer 2: Batas Kecamatan / Zona Layanan (Vektor Poligon)"]
    L1["🛰️ Layer 1: Citra Satelit / Peta Dasar (Raster)"]

    L4 --> L3 --> L2 --> L1

    style L4 fill:#fee2e2,stroke:#c41e22
    style L3 fill:#fef3c7,stroke:#d97706
    style L2 fill:#dcfce7,stroke:#16a34a
    style L1 fill:#e0f2fe,stroke:#0284c7
```

Dengan konsep *layer*, Anda dapat menyalakan atau mematikan lapisan sesuai audiens: pimpinan cukup melihat *layer* zona dan capaian target, sementara tim teknis lapangan menyalakan *layer* jalan dan titik kerusakan aset.

---

## 3. Lima Komponen Utama SIG

![Diagram Lima Komponen Utama SIG](/images/sig/sig-5-komponen.jpg)

1. **Manusia (*People*):** Pihak yang merumuskan pertanyaan bisnis dan membaca peta untuk mengambil tindakan.
2. **Data (*Data*):** Peta dasar dan data atribut dari instansi/perusahaan (komponen terpenting sekaligus termahal).
3. **Perangkat Lunak (*Software*):** Aplikasi pengolah peta seperti **QGIS** (gratis & standar industri), **PostGIS**, **Python (GeoPandas/Folium)**, atau **ArcGIS**.
4. **Perangkat Keras (*Hardware*):** Laptop/PC, server penyimpanan, serta smartphone/GPS lapangan.
5. **Metode (*Methods*):** Prosedur kerja (*SOP*) bagaimana data dikumpulkan, diperbarui, dan dijaga kualitasnya.

---

## 4. Contoh Penerapan SIG di Dunia Kerja (Konteks RPL)

| Sektor Kerja | Contoh Pertanyaan Spasial Sehari-hari |
| :--- | :--- |
| **Pemerintahan & Dinas** | Desa mana yang belum terjangkau layanan puskesmas dalam radius 5 km? |
| **Logistik & Distribusi** | Di mana lokasi gudang transit paling efisien untuk memangkas biaya BBM? |
| **Perbankan & Ritel** | Cabang atau ATM mana yang potensial dibuka karena dekat pusat keramaian? |
| **Utilitas & Telekomunikasi** | Tiang/ODP mana yang terdampak saat ada galian jalan di koridor X? |
| **Kebencanaan & Lingkungan** | Berapa banyak rumah warga di zona sempadan sungai rawan banjir? |

---

## 5. Praktikum Ringan: Eksplorasi Pertama di QGIS / Python

Untuk kelas RPL, Anda bebas menggunakan **QGIS** (tanpa koding) maupun **Python (`folium`)** sebagai verifikasi. Berikut contoh 10 baris Python untuk menghasilkan peta interaktif pertama yang langsung bisa dibuka di browser:

```python
import folium

# Pusatkan peta di Kota Banda Aceh (Universitas Ubudiyah Indonesia)
peta = folium.Map(location=[5.5724, 95.3621], zoom_start=13, tiles="OpenStreetMap")

# Tambahkan 1 penanda lokasi (Marker)
folium.Marker(
    location=[5.5724, 95.3621],
    popup="<b>Kampus UUI</b><br>Fakultas Sains & Teknologi",
    tooltip="Klik untuk detail lokasi",
    icon=folium.Icon(color="red", icon="info-sign")
).add_to(peta)

peta.save("peta_pertama_sig.html")
print("✅ File 'peta_pertama_sig.html' siap dibuka di browser!")
```

---

## 📝 Tugas 1 & Refleksi RPL (Bobot 6%)

1. **Identifikasi Kasus Kerja:** Pilih **1 masalah nyata** di tempat kerja (atau lingkungan sekitar) Anda yang berkaitan dengan lokasi/wilayah.
2. **Rumuskan 2 Pertanyaan Spasial:** Tuliskan pertanyaan yang sulit dijawab hanya dengan Excel, tetapi jelas jika dipetakan.
3. **Daftar Layer:** Sebutkan minimal **3 layer peta** yang dibutuhkan untuk menjawab pertanyaan tersebut beserta sumber datanya.
