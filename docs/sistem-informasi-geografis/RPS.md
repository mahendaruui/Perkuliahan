# 📋 Rencana Pembelajaran Semester (RPS) — Sistem Informasi Geografis (RPL)

## 🏛️ RANCANGAN PEMBELAJARAN SEMESTER (RPS) BERBASIS OBE
### PROGRAM STUDI S-1 INFORMATIKA — FAKULTAS SAINS DAN TEKNOLOGI
### UNIVERSITAS UBUDIYAH INDONESIA

---

### A. IDENTITAS MATA KULIAH

| Komponen | Keterangan |
| :--- | :--- |
| **Mata Kuliah** | **Sistem Informasi Geografis (SIG / GIS)** |
| **Bobot SKS** | **3 SKS** (2 SKS Teori / 1 SKS Praktikum) |
| **Kelas** | **RPL (Rekognisi Pembelajaran Lampau)** |
| **Program Studi** | S-1 Informatika |
| **Rumpun MK** | Sains Data & Sistem Informasi |
| **Dosen Pengembang RPS** | **Mahendar Dwi Payana, S.ST., M.T.** |
| **Koordinator RMK** | Desita Ria Yusian TB, S.ST., M.T. |
| **Ketua Program Studi** | M. Bayu Wibawa, S.Kom., MMSI |
| **Jumlah Pertemuan** | **8 pertemuan** |
| **Beban Waktu** | TM: 2×50' + P: 1×170' per pertemuan |

---

### A.1 PENDEKATAN PEMBELAJARAN KELAS RPL

Pembelajaran **Kelas RPL** dirancang *concept-first* dan kontekstual bagi mahasiswa yang telah bekerja:

1. **Konsep sebelum tombol aplikasi:** setiap topik dimulai dari pertanyaan keputusan kerja, analogi sederhana, dan alasan pemilihan metode.
2. **Pengalaman kerja sebagai sumber kasus:** wilayah layanan, rute distribusi, aset fasilitas, atau peta operasional tempat kerja mahasiswa diangkat menjadi studi kasus.
3. **Praktik sebagai verifikasi:** latihan QGIS, GeoJSON/Python Folium, dan SQL spasial bersifat terarah dan ringan.
4. **Penilaian berimbang:** **60%** pemahaman konsep & penalaran spasial, **40%** keterampilan teknis.
5. **Etika data lokasi:** mematuhi privasi data pribadi (UU PDP) dengan anonimisasi/agregasi saat memakai data dari tempat kerja.

> **Bacaan utama:** **[Buku Teori SIG untuk Kelas RPL](/sistem-informasi-geografis/TEORI-RPL)**.

---

### B. CAPAIAN PEMBELAJARAN LULUSAN (CPL) YANG DIBEBANKAN

| Kode CPL | Rumusan Capaian Pembelajaran Lulusan |
| :--- | :--- |
| **CPL01** | **Pengetahuan:** Menguasai konsep dasar sistem informasi geografis, model data spasial, sistem koordinat, dan prinsip kartografi. |
| **CPL03** | **Problem Solving:** Mampu menerjemahkan persoalan operasional berbasis lokasi menjadi pertanyaan dan alur analisis spasial yang tepat. |
| **CPL04** | **Solusi Rekayasa Komputasi:** Mampu mengolah data spasial, mengelola basis data lokasi, dan membangun peta tematik/WebGIS interaktif. |
| **CPL05** | **Inovasi & Analitik:** Mampu menyajikan wawasan spasial untuk mendukung keputusan bisnis maupun pelayanan publik. |
| **CPL08** | **Etika & Sikap:** Menerapkan akurasi, kejujuran peta, perlindungan privasi data lokasi (UU PDP), dan integritas akademik. |

---

### C. CAPAIAN PEMBELAJARAN MATA KULIAH (CPMK) & SUB-CPMK

| Kode Sub-CPMK | Rumusan Sub-CPMK | CPMK | Pertemuan |
| :--- | :--- | :---: | :---: |
| **Sub-CPMK 1** | Menjelaskan konsep SIG, 5 komponen utama, konsep layer peta, dan nilai keputusan berbasis lokasi. | CPMK 1 | 1 |
| **Sub-CPMK 2** | Membedakan model data vektor (titik, garis, poligon), raster, tabel atribut, serta memilih format berkas spasial yang tepat. | CPMK 1 | 2 |
| **Sub-CPMK 3** | Membedakan CRS geografis (`EPSG:4326`) dan proyeksi metrik (`UTM` / `EPSG:3857`) serta menghindari kesalahan ukur jarak/luas. | CPMK 2 | 3 |
| **Sub-CPMK 4** | Mengumpulkan data lokasi (GPS, geocoding Excel, portal peta resmi) dan memverifikasi kualitas serta topologi data. | CPMK 3 | 4 |
| **Sub-CPMK 5** | Menerapkan analisis spasial dasar (*buffer*, *clip*, *intersect*, *spatial join*) untuk menjawab persoalan wilayah kerja. | CPMK 4 | 5 |
| **Sub-CPMK 6** | Merancang tabel spasial dan menulis query lokasi dasar di PostGIS / GeoPackage (`ST_Distance`, `ST_DWithin`, `ST_Contains`). | CPMK 4 | 6 |
| **Sub-CPMK 7** | Merancang peta tematik komunikatif (*choropleth*, *heatmap*) dan mempublikasikan WebGIS interaktif dengan Leaflet/Folium. | CPMK 5 | 7 |
| **Sub-CPMK 8** | Menyajikan proyek akhir SIG terpadu dari studi kasus kerja dengan memperhatikan tata kelola dan privasi data lokasi. | CPMK 5 | 8 |

---

### D. RANCANGAN PEMBELAJARAN MINGGUAN (8 PERTEMUAN)

| **P** | **Sub-CPMK** | **Bahan Kajian (Materi Pokok)** | **Bentuk & Metode Pembelajaran** | **Estimasi Waktu** | **Kriteria & Bentuk Penilaian** | **Bobot** |
| :---: | :--- | :--- | :--- | :---: | :--- | :---: |
| **1** | Sub-CPMK 1 | **Pengantar SIG & Berpikir Spasial:** definisi SIG, 5 komponen, analogi layer transparan, contoh penerapan lintas industri, pengenalan QGIS. | Kuliah konseptual, diskusi pengalaman kerja, demo QGIS | TM: 2×50'<br>P: 1×170' | **T1**: Identifikasi 1 masalah berbasis lokasi di tempat kerja & daftar layer yang dibutuhkan | **6%** |
| **2** | Sub-CPMK 2 | **Data Spasial — Vektor, Raster & Atribut:** titik/garis/poligon, piksel/resolusi raster, relasi tabel atribut, format `GeoJSON`, `Shapefile`, `GeoPackage`, `GeoTIFF`. | Studi kasus, eksplorasi berkas peta di QGIS | TM: 2×50'<br>P: 1×170' | **T2**: Klasifikasi kebutuhan data vektor/raster & struktur tabel atribut untuk kasus kerja | **6%** |
| **3** | Sub-CPMK 3 | **Sistem Koordinat & Proyeksi (CRS):** lintang-bujur, datum WGS 84, `EPSG:4326` vs `UTM` (Zona Indonesia 46N–54S) vs `EPSG:3857`, reproyeksi, distorsi. | Simulasi visual CRS, perbandingan hitung jarak & luas | TM: 2×50'<br>P: 1×170' | **T3**: Reproyeksi data wilayah ke UTM yang tepat & analisis selisih perhitungan luas | **6%** |
| **4** | Sub-CPMK 4 | **Akuisisi Data, GPS, Geocoding & Kualitas:** ambil titik GPS lapangan, konversi alamat Excel (geocoding), unduh peta resmi (INA-Geoportal, OSM, BPS), cek topologi. | Workshop import CSV→Peta, audit kualitas data | TM: 2×50'<br>P: 1×170' | **T4**: Impor dataset CSV/GPS ke GeoPackage bersih + laporan temuan kualitas data; **UTS take-home dirilis** | **6%** |
| **5** | Sub-CPMK 5 | **Analisis Spasial Dasar:** *Buffer* (radius jangkauan), *Clip*, *Intersect*, *Union*, *Dissolve*, dan *Spatial Join* (gabung tabel berdasar lokasi). | Problem-based learning, simulasi radius layanan | TM: 2×50'<br>P: 1×170' | **T5**: Analisis jangkauan layanan (*buffer* + *spatial join*) & rekomendasi keputusan; **UTS dikumpulkan** | **6%** |
| **6** | Sub-CPMK 6 | **Basis Data Spasial (PostGIS & GeoPackage):** kolom `GEOMETRY`, indeks spasial (R-Tree/GiST), query `ST_Distance`, `ST_DWithin`, `ST_Contains`, `ST_Area`. | Demonstrasi SQL spasial, latihan query terarah | TM: 2×50'<br>P: 1×170' | Review UTS; **Milestone 1**: Skema tabel spasial + 5 query lokasi bisnis | — |
| **7** | Sub-CPMK 7 | **Kartografi & WebGIS Interaktif:** prinsip desain peta, *choropleth* vs *heatmap*, klasifikasi warna, elemen wajib peta, ekspor WebGIS interaktif (Folium / Leaflet). | Workshop desain peta & WebGIS HTML mandiri | TM: 2×50'<br>P: 1×170' | **Milestone 2**: Peta tematik cetak + 1 halaman WebGIS interaktif siap dibagikan | — |
| **8** | Sub-CPMK 8 | **Capstone SIG, Tata Kelola & UAS:** integrasi end-to-end, metadata, privasi lokasi (UU PDP / anonimisasi), pembaruan data, presentasi & tanya jawab. | Presentasi studi kasus kerja, demo WebGIS, tanya jawab | TM: 2×50'<br>P: 1×170' | **UAS**: Presentasi rancangan + demo peta/WebGIS + laporan refleksi RPL | **30%** |
| | | | **Ujian Tengah Semester (take-home)** | 120 menit | Studi kasus terstruktur: model data, CRS & rencana akuisisi | **25%** |
| | | | **Partisipasi, diskusi & refleksi** | Sepanjang semester | Kehadiran, diskusi kasus kerja, refleksi RPL | **15%** |
| | | | **TOTAL BOBOT** | | | **100%** |

---

### E. SISTEM PENILAIAN & BOBOT MUTU UUI

| Nilai Angka | Nilai Huruf | Bobot Mutu | Kualifikasi Kompetensi |
| :---: | :---: | :---: | :--- |
| **85.00 – 100.00** | **A** | **4.00** | Istimewa / Sangat Kompeten |
| **80.00 – 84.99** | **A-** | **3.75** | Sangat Baik |
| **75.00 – 79.99** | **B+** | **3.50** | Baik Sekali |
| **70.00 – 74.99** | **B** | **3.00** | Baik / Kompeten |
| **65.00 – 69.99** | **B-** | **2.75** | Cukup Baik |
| **60.00 – 64.99** | **C+** | **2.50** | Cukup |
| **55.00 – 59.99** | **C** | **2.00** | Lulus Standar Minimum |
| **45.00 – 54.99** | **D** | **1.00** | Kurang (Wajib Mengulang) |
| **0.00 – 44.99** | **E** | **0.00** | Gagal / Tidak Lulus |
