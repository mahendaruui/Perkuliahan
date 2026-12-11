# Pertemuan 8: Proyek Akhir SIG, Tata Kelola Data Lokasi & UAS

::: info 🎓 Bacaan Teori Wajib (Kelas RPL)
Baca **[Buku Teori SIG — Bab 8](/sistem-informasi-geografis/TEORI-RPL#p8)** sebelum menyelesaikan laporan proyek akhir dan presentasi UAS.
:::

::: tip 🎯 Capaian Pembelajaran (Sub-CPMK 8)
- **CPMK Terkait:** CPMK 5
- **Indikator:** Mahasiswa mampu mengintegrasikan alur kerja SIG end-to-end dari studi kasus dunia kerja, menerapkan tata kelola & privasi data lokasi (UU PDP), dan mempertanggungjawabkan keputusan desainnya.
:::

---

## 1. Tata Kelola & Etika Privasi Data Lokasi (UU PDP)

Di dunia profesional, data lokasi sering kali menyentuh **data pribadi** (alamat rumah pelanggan, lokasi pasien, pergerakan karyawan lapangan). Sesuai prinsip perlindungan data pribadi (**UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi / UU PDP**), terapkan empat langkah pengamanan sebelum membagikan peta:

| Risiko Privasi Lokasi | Langkah Mitigasi Praktis |
| :--- | :--- |
| **Identifikasi rumah individu** dari titik koordinat presisi | Lakukan **agregasi ke tingkat desa/kecamatan** atau tampilkan sebagai *heatmap* |
| **Kebocoran atribut sensitif** di dalam *popup* WebGIS | Hapus kolom nama lengkap, NIK, nomor HP, atau nomor rekening sebelum ekspor ke GeoJSON/HTML |
| **Data peta kedaluwarsa** dipakai ulang tanpa diketahui | Cantumkan **metadata ringkas**: tanggal survei, pembuat, sumber basemap, dan kode CRS |
| **Akses publik tidak sengaja** pada peta internal perusahaan | Pisahkan peta publik (teragregasi) dari dashboard internal yang dilindungi autentikasi |

---

## 2. Alur Proyek Akhir SIG (Capstone Kelas RPL)

Proyek akhir dirancang agar **langsung bermanfaat bagi pekerjaan Anda** sekaligus memenuhi standar akademik S-1:

```mermaid
flowchart LR
    A["1. Rumusan Masalah<br/>Konteks kerja nyata"] --> B["2. Data & CRS<br/>GeoPackage bersih + UTM"]
    B --> C["3. Analisis Spasial<br/>Buffer / Overlay / SQL"]
    C --> D["4. Peta & WebGIS<br/>Kartografi rapi + aman privasi"]
    D --> E["5. Rekomendasi<br/>Keputusan untuk pimpinan"]
```

### Pilihan Tema Studi Kasus RPL (Dapat Disesuaikan Domain Kerja)
1. **Layanan Publik & Pemerintahan:** Pemetaan kesenjangan akses puskesmas, sekolah, atau titik layanan publik per kecamatan.
2. **Bisnis, Ritel & Perbankan:** Analisis radius layanan cabang/ATM dan pemetaan potensi lokasi ekspansi baru.
3. **Logistik & Utilitas:** Pemetaan titik aset lapangan (gudang, tiang, BTS, pelanggan prioritas) beserta zona jangkauan teknisi.
4. **Lingkungan & Kebencanaan:** Analisis tumpang tindih (*overlay*) fasilitas umum atau permukiman dengan area rawan banjir/longsor.

---

## 3. Panduan Deliverable & Rubrik UAS (Bobot 30%)

### Berkas yang Dikumpulkan
1. **Dataset Bersih (`.gpkg` / `.geojson`)** — sudah dianonimkan dan valid CRS-nya.
2. **Peta Hasil (1 WebGIS `.html` interaktif + 1 gambar peta ringkasan)**.
3. **Laporan Singkat & Refleksi RPL (3–5 halaman)** berisi:
   - Latar belakang masalah di tempat kerja,
   - Rancangan model data (vektor/raster, atribut, pilihan CRS),
   - Langkah analisis spasial & temuan utama,
   - Rekomendasi tindakan + catatan privasi data,
   - **Refleksi RPL:** bagaimana konsep SIG melengkapi pengalaman kerja Anda sebelumnya.

### Rubrik Penilaian UAS (60% Penalaran & Konsep · 40% Teknis)

| Aspek Penilaian | Bobot | Kriteria Kompeten |
| :--- | :---: | :--- |
| **Kejelasan Masalah & Relevansi Kerja** | 20% | Masalah berbasis lokasi dirumuskan tajam dengan pertanyaan spasial yang jelas |
| **Ketepatan Model Data, CRS & Kualitas** | 20% | Pemilihan vektor/raster, zona UTM, dan pembersihan data dapat dijelaskan alasannya |
| **Analisis Spasial & Rekomendasi** | 20% | Operasi *buffer/overlay/join/SQL* benar-benar menjawab masalah & menghasilkan rekomendasi nyata |
| **Desain Peta / WebGIS & Etika Privasi** | 20% | Peta mudah dibaca pimpinan, dilengkapi legenda/sumber, dan aman secara privasi (UU PDP) |
| **Presentasi & Tanya Jawab** | 20% | Mampu menjelaskan *mengapa* memilih rancangan tersebut saat sesi tanya jawab |
