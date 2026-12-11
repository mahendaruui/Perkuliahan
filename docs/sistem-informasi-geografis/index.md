# 🗺️ Sistem Informasi Geografis (SIG) — Kelas RPL

Selamat datang di portal pembelajaran mata kuliah **Sistem Informasi Geografis (SIG / GIS)** untuk **Kelas RPL (Rekognisi Pembelajaran Lampau)**, Program Studi S-1 Informatika, Fakultas Sains dan Teknologi, Universitas Ubudiyah Indonesia.

Mata kuliah ini dirancang khusus bagi mahasiswa profesional yang sudah bekerja dan ingin melengkapi jenjang S-1. Penekanan diberikan pada **cara berpikir spasial dan pengambilan keputusan berbasis lokasi**: mengapa peta jauh lebih tajam daripada tabel biasa, bagaimana mengubah data kerja sehari-hari (alamat pelanggan, aset lapangan, rute distribusi, wilayah layanan) menjadi peta analitis, serta bagaimana menyajikan peta yang jujur dan mudah dipahami pimpinan. Praktik QGIS, Python, dan PostGIS diposisikan sebagai **verifikasi dan pengayaan**, bukan satu-satunya bukti kompetensi.

> **"Everything is related to everything else, but near things are more related than distant things."**  
> — **Waldo Tobler** (*Hukum Pertama Geografi*)

::: info 📘 Buku Teori RPL (Bacaan Utama)
Bacaan utama kelas RPL tersedia di **[Buku Teori Sistem Informasi Geografis untuk Kelas RPL](/sistem-informasi-geografis/TEORI-RPL)** — delapan bab teori ringan dengan analogi dunia kerja, studi kasus nyata, dan pertanyaan refleksi tanpa jargon yang membingungkan.
:::

::: tip 🎙️ Slide Presentasi Interaktif
Slide presentasi sudah tersedia untuk **[Pertemuan 1: Pengantar SIG](/presentasi/pertemuan-1-sig)** dan **[Pertemuan 2: Data Spasial (Vektor, Raster & Atribut)](/presentasi/pertemuan-2-sig)** lengkap dengan catatan dosen dan narasi suara otomatis.
:::

---

## 🏛️ Identitas Mata Kuliah

| Komponen | Keterangan |
| :--- | :--- |
| **Nama Mata Kuliah** | Sistem Informasi Geografis (SIG / GIS) |
| **Bobot SKS** | **3 SKS** (2 SKS Teori / 1 SKS Praktikum) |
| **Kelas** | **RPL (Rekognisi Pembelajaran Lampau)** |
| **Program Studi** | S-1 Informatika — Fakultas Sains dan Teknologi |
| **Institusi** | Universitas Ubudiyah Indonesia (UUI) |
| **Dosen Pengampu** | **Mahendar Dwi Payana, S.ST., M.T.** |
| **Rumpun Mata Kuliah** | Sains Data & Sistem Informasi |
| **Jumlah Pertemuan** | **8 pertemuan** (masing-masing 2×50' teori + 1×170' praktikum) |

---

## 🎓 Pendekatan Pembelajaran Kelas RPL

**RPL (Rekognisi Pembelajaran Lampau)** mengakui pengalaman kerja, pelatihan nonformal/informal, maupun pendidikan sebelumnya sebagai SKS. Karena peserta RPL sudah akrab dengan permasalahan nyata di lapangan, modul ini disusun agar **mudah dicerna, langsung relevan, dan hemat waktu**:

| Prinsip | Penerapan di Mata Kuliah SIG |
| :--- | :--- |
| **Bahasa sederhana & analogi kerja** | Istilah seperti *CRS*, *vektor*, *raster*, *buffer*, dan *overlay* dijelaskan lewat analogi peta transparan, Excel, dan pekerjaan sehari-hari |
| **Pengalaman kerja sebagai studi kasus** | Data alamat pelanggan, lokasi cabang, titik aset, wilayah dinas, atau jalur distribusi Anda dapat dijadikan bahan tugas |
| **Konsep sebelum klik tombol** | Fokus pada *mengapa* memilih jenis peta atau analisis tertentu, bukan sekadar menghafal menu software |
| **Praktik sebagai verifikasi** | Latihan ringan memakai QGIS, GeoJSON/Folium (Python), dan SQL spasial untuk membuktikan pemahaman |
| **Penilaian berimbang (60/40)** | **60%** pemahaman konsep & penalaran spasial, **40%** penerapan teknis |

> **Alur belajar yang dianjurkan:** baca **[Buku Teori RPL](/sistem-informasi-geografis/TEORI-RPL)** terlebih dahulu (10–15 menit per bab) → hubungkan dengan kasus di kantor/lapangan Anda → buka modul pertemuan untuk contoh langkah demi langkah dan latihan.

---

## 🎯 Capaian Pembelajaran

### Capaian Pembelajaran Mata Kuliah (CPMK)

| Kode | Rumusan CPMK | CPL |
| :--- | :--- | :--- |
| **CPMK 1** | Menjelaskan hakikat SIG, lima komponen sistem, serta membedakan model data spasial vektor, raster, dan atribut. | CPL01 |
| **CPMK 2** | Memilih sistem koordinat dan proyeksi peta (CRS) yang tepat agar pengukuran jarak dan luas tidak meleset. | CPL01, CPL03 |
| **CPMK 3** | Melakukan akuisisi data lokasi (GPS, geocoding dari Excel, portal peta resmi) serta memeriksa kualitas dan topologi data. | CPL03, CPL04 |
| **CPMK 4** | Menerapkan analisis spasial dasar (*buffer*, *overlay*, *spatial join*) dan query basis data spasial untuk menjawab pertanyaan kerja. | CPL03, CPL04 |
| **CPMK 5** | Merancang peta tematik/WebGIS interaktif yang komunikatif, patuh etika privasi lokasi (UU PDP), dan menyusun proyek akhir SIG. | CPL05, CPL08 |

---

## 🗺️ Peta Materi 8 Pertemuan

```mermaid
flowchart TD
    subgraph F["🧭 Fondasi Spasial"]
        P1["P1 · Pengantar SIG & Berpikir Spasial"]
        P2["P2 · Data Spasial: Vektor, Raster & Atribut"]
    end

    subgraph D["📐 Koordinat & Akuisisi"]
        P3["P3 · Sistem Koordinat & Proyeksi (CRS)"]
        P4["P4 · Akuisisi Data, GPS, Geocoding & Kualitas"]
    end

    subgraph A["⚙️ Analisis & Basis Data"]
        P5["P5 · Analisis Spasial: Buffer, Overlay & Join"]
        P6["P6 · Basis Data Spasial (PostGIS & GeoPackage)"]
    end

    subgraph W["🌐 Kartografi & Capstone"]
        P7["P7 · Kartografi, Desain Peta & WebGIS"]
        P8["P8 · Proyek Akhir SIG, Tata Kelola & UAS"]
    end

    P1 --> P2 --> P3 --> P4 --> P5 --> P6 --> P7 --> P8

    style F fill:#e0f2fe,stroke:#0284c7
    style D fill:#dcfce7,stroke:#16a34a
    style A fill:#fef9c3,stroke:#ca8a04
    style W fill:#fee2e2,stroke:#dc2626
```

| Pertemuan | Topik | Contoh Manfaat Langsung di Dunia Kerja |
| :---: | :--- | :--- |
| **1** | [Pengantar SIG & Berpikir Spasial](/sistem-informasi-geografis/01-pengantar-sig) | Mengubah laporan tabel per kecamatan menjadi peta keputusan |
| **2** | [Data Spasial: Vektor, Raster & Atribut](/sistem-informasi-geografis/02-data-spasial-vektor-raster) | Memilih format `GeoJSON` / `GeoPackage` vs citra satelit `GeoTIFF` |
| **3** | [Sistem Koordinat & Proyeksi Peta (CRS)](/sistem-informasi-geografis/03-sistem-koordinat-proyeksi) | Menghindari kesalahan hitung luas lahan atau radius layanan |
| **4** | [Akuisisi Data, GPS, Geocoding & Kualitas](/sistem-informasi-geografis/04-akuisisi-digitasi-kualitas-data) | Memetakan daftar alamat pelanggan dari Excel ke peta digital |
| **5** | [Analisis Spasial: Buffer, Overlay & Join](/sistem-informasi-geografis/05-analisis-spasial-dasar) | Menghitung jumlah pelanggan dalam radius 3 km dari cabang baru |
| **6** | [Basis Data Spasial (PostGIS & GeoPackage)](/sistem-informasi-geografis/06-basis-data-spasial-postgis) | Menyimpan & men-query titik aset langsung dari database |
| **7** | [Kartografi, Desain Peta & WebGIS](/sistem-informasi-geografis/07-kartografi-webgis-interaktif) | Menerbitkan peta interaktif HTML/WebGIS untuk laporan pimpinan |
| **8** | [Proyek Akhir SIG, Tata Kelola & UAS](/sistem-informasi-geografis/08-capstone-tata-kelola-sig) | Menyajikan studi kasus peta dari instansi/perusahaan masing-masing |

---

## 📚 Daftar Dokumen & Modul

- [📋 Rencana Pembelajaran Semester (RPS OBE)](/sistem-informasi-geografis/RPS)
- [📘 Buku Teori SIG untuk Kelas RPL](/sistem-informasi-geografis/TEORI-RPL)
- [Pertemuan 1: Pengantar SIG & Cara Berpikir Spasial](/sistem-informasi-geografis/01-pengantar-sig)
- [Pertemuan 2: Model Data Spasial — Vektor, Raster & Atribut](/sistem-informasi-geografis/02-data-spasial-vektor-raster)
- [Pertemuan 3: Sistem Koordinat, Datum & Proyeksi Peta (CRS)](/sistem-informasi-geografis/03-sistem-koordinat-proyeksi)
- [Pertemuan 4: Akuisisi Data, GPS, Geocoding & Kualitas Data](/sistem-informasi-geografis/04-akuisisi-digitasi-kualitas-data)
- [Pertemuan 5: Analisis Spasial — Buffer, Overlay & Spatial Join](/sistem-informasi-geografis/05-analisis-spasial-dasar)
- [Pertemuan 6: Basis Data Spasial (PostGIS & GeoPackage)](/sistem-informasi-geografis/06-basis-data-spasial-postgis)
- [Pertemuan 7: Kartografi, Desain Peta & WebGIS Interaktif](/sistem-informasi-geografis/07-kartografi-webgis-interaktif)
- [Pertemuan 8: Proyek Akhir SIG, Tata Kelola Data Lokasi & UAS](/sistem-informasi-geografis/08-capstone-tata-kelola-sig)
