# 📘 Buku Teori Sistem Informasi Geografis (SIG) untuk Kelas RPL

**Mata Kuliah:** Sistem Informasi Geografis (SIG / GIS) · 3 SKS  
**Kelas:** RPL (Rekognisi Pembelajaran Lampau)  
**Dosen:** Mahendar Dwi Payana, S.ST., M.T.

---

## Mengapa Buku Teori Ini Dibuat Khusus untuk Kelas RPL?

Sebagai mahasiswa RPL yang sudah bekerja, Anda sebenarnya **sudah memakai SIG hampir setiap hari** — saat mengecek macet di Google Maps, memantau kurir paket, menandai alamat pelanggan di Excel, atau melihat sebaran cabang/fasilitas per kecamatan.

Buku teori ini menjembatani pengalaman kerja tersebut dengan konsep akademik SIG secara **sederhana, runtut, dan bebas jargon rumit**:

- **Tanpa rumus geodesi berat di awal** — fokus pada analogi dan logika keputusan.
- **Dekat dengan pekerjaan nyata** — cocok untuk sektor pemerintahan, bisnis/logistik, kesehatan, perbankan, properti, maupun IT.
- **Pertanyaan refleksi** di setiap bab agar Anda langsung menghubungkannya dengan kasus di kantor/lapangan.

---

## Peta Besar Cara Kerja SIG

```mermaid
flowchart LR
    A["1. Dunia Nyata<br/>alamat, aset, wilayah"] --> B["2. Data Spasial<br/>vektor, raster & tabel"]
    B --> C["3. Koordinat (CRS)<br/>letak akurat di bumi"]
    C --> D["4. Analisis Spasial<br/>buffer, overlay, query"]
    D --> E["5. Peta & WebGIS<br/>visual mudah dibaca"]
    E --> F["6. Keputusan Kerja<br/>lokasi, rute, kebijakan"]
```

---

## Bab 1 — Mengapa Lokasi Mengubah Keputusan? {#p1}

### Pertanyaan Pemandu
- Pernahkah laporan Excel di kantor Anda terlihat "normal", tetapi masalahnya baru kelihatan ketika digambar di peta?
- Apa bedanya peta biasa (gambar JPG/PDF) dengan **Sistem Informasi Geografis (SIG)**?

### Analogi: Tumpukan Kertas Mika Transparan
Bayangkan Anda punya 4 lembar plastik mika bening:
1. Lembar pertama bergambar **batas kecamatan**.
2. Lembar kedua bergambar **jalan utama**.
3. Lembar ketiga bergambar **titik lokasi pelanggan**.
4. Lembar keempat bergambar **area rawan banjir**.

Saat keempat mika itu ditumpuk sejajar, Anda langsung bisa menjawab: *"Pelanggan mana saja yang tinggal di area rawan banjir dan dekat jalan utama?"* Itulah cara kerja **Layer** di dalam SIG — bedanya, setiap objek di atas mika tersebut terhubung langsung dengan **tabel data** (seperti Excel/database).

### Lima Komponen SIG
SIG bukan sekadar aplikasi QGIS atau ArcGIS. Ia adalah gabungan 5 hal:
1. **Manusia (*People*):** pengambil keputusan dan analis yang merumuskan pertanyaan.
2. **Data (*Data*):** peta dasar + data atribut (komponen paling mahal dan paling menentukan).
3. **Perangkat Lunak (*Software*):** QGIS, PostGIS, Leaflet/Folium, ArcGIS.
4. **Perangkat Keras (*Hardware*):** laptop, server, HP/GPS lapangan.
5. **Metode (*Methods*):** SOP pemutakhiran data dan standar pembacaan peta di organisasi.

### Kesalahpahaman Umum
- **"SIG itu cuma bikin gambar peta bagus."** Salah. Nilai terbesar SIG adalah **analisis spasial** untuk menjawab pertanyaan *di mana*, *seberapa dekat*, dan *apa yang terdampak*.

### Refleksi Pengalaman Kerja
1. Data apa di tempat kerja Anda yang sebenarnya memiliki alamat, kode pos, nama kecamatan, atau koordinat?
2. Keputusan rutin apa yang akan lebih cepat diambil jika data itu tampil di peta?

---

## Bab 2 — Vektor, Raster & Tabel Atribut {#p2}

### Pertanyaan Pemandu
- Kapan sebuah objek cukup digambar sebagai **titik**, kapan harus **garis**, dan kapan harus **poligon**?
- Mengapa foto udara/satelit tidak bisa disimpan seperti tabel biasa?

### Analogi: Menggambar dengan Penggaris vs Foto Kamera
- **Data Vektor** seperti gambar teknik dengan penggaris: rapi, tajam meski diperbesar, dan terdiri dari 3 bentuk sederhana:
  - **Titik (*Point*):** lokasi ATM, tiang listrik, kantor cabang, rumah pelanggan.
  - **Garis (*Line*):** jalan raya, pipa air, kabel fiber optik, rute kurir.
  - **Poligon (*Polygon*):** batas desa/kecamatan, petak lahan, zona rawan banjir.
- **Data Raster** seperti foto kamera digital yang tersusun dari jutaan kotak kecil (**piksel / grid**). Setiap kotak menyimpan satu angka — misalnya warna foto satelit, ketinggian tanah (DEM), curah hujan, atau suhu permukaan.

### Kekuatan Tersembunyi: Tabel Atribut
Setiap 1 titik cabang atau 1 poligon kecamatan di data vektor memiliki **1 baris di tabel atribut** (persis seperti baris Excel: `nama_cabang`, `omzet`, `jumlah_staf`). Artinya, mengubah atau memfilter tabel langsung mengubah tampilan peta!

### Memilih Format Berkas Tanpa Bingung
- **GeoPackage (`.gpkg`)**: Pilihan modern paling rapi — 1 file tunggal bisa menyimpan banyak layer sekaligus (pengganti Shapefile yang terpecah jadi 4–6 file).
- **GeoJSON (`.geojson`)**: Format teks berbasis JSON; paling disukai developer web dan Python (`Folium`/`Leaflet`).
- **GeoTIFF (`.tif`)**: Standar untuk data raster (citra satelit, peta ketinggian).

### Refleksi Pengalaman Kerja
Jika Anda memetakan operasional kantor Anda, objek mana yang cocok menjadi **titik**, **garis**, **poligon**, dan apakah Anda memerlukan **raster**?

---

## Bab 3 — Sistem Koordinat & Proyeksi Peta (CRS) {#p3}

### Pertanyaan Pemandu
- Mengapa saat kita menghitung luas lahan di peta mentah, hasilnya kadang keluar dalam satuan aneh seperti `0.00042` derajat kuadrat, bukan meter persegi?
- Mengapa dua layer peta dari dua instansi berbeda kadang tidak mau menempel pas?

### Analogi: Mengupas Kulit Jeruk
Bumi itu bulat (seperti jeruk), sedangkan layar laptop dan kertas peta itu datar. Jika Anda mengupas kulit jeruk lalu meratakannya di atas meja, kulit itu pasti akan **robek atau melar** di beberapa bagian. Proses meratakan bumi ke bidang datar itulah **Proyeksi Peta**, dan aturan matematisnya disebut **CRS (*Coordinate Reference System*)**.

### Tiga Kode EPSG yang Wajib Dikenal Praktisi Indonesia
1. **`EPSG:4326` (WGS 84 — Geografis):** Memakai satuan **derajat** (`Latitude`, `Longitude`, contoh Banda Aceh: `5.5483, 95.3238`). Wajib untuk simpan data GPS dan GeoJSON, tetapi **JANGAN dipakai langsung untuk menghitung jarak meter atau luas hektar!**
2. **`EPSG:32646` – `EPSG:32754` (UTM — Proyeksi Metrik):** Memakai satuan **meter**. Membagi bumi menjadi zona-zona sempit agar distorsi minimal (misalnya Aceh/Sumatra Utara di **UTM Zone 46N / 47N**, Jawa Barat/DKI di **UTM Zone 48S**). Wajib dipakai saat menghitung **radius buffer (meter)** atau **luas lahan (m² / ha)**.
3. **`EPSG:3857` (Web Mercator):** Standar peta web seperti Google Maps dan OpenStreetMap. Sangat cepat untuk ditampilkan di browser, tetapi makin melar ukurannya menjauhi khatulistiwa.

### Refleksi Pengalaman Kerja
Pernahkah Anda menemukan pin lokasi di aplikasi kerja meleset beberapa puluh meter atau koordinat Lintang dan Bujur tertukar (`Lat/Lon` vs `Lon/Lat`)?

---

## Bab 4 — Akuisisi Data, GPS, Geocoding & Kualitas Data {#p4}

### Pertanyaan Pemandu
- Dari mana mendapatkan peta dasar wilayah Indonesia secara legal dan gratis?
- Bagaimana mengubah daftar 500 alamat pelanggan di Excel menjadi titik di peta?

### Empat Jalur Praktis Mendapatkan Data Spasial
1. **Data Tabel Excel dengan Kolom `lat` & `lon`:** Cara paling cepat — tinggal impor CSV ke QGIS atau Python.
2. **Geocoding (Alamat → Koordinat):** Mengubah teks alamat (*"Jl. Alue Naga, Banda Aceh"*) menjadi koordinat otomatis menggunakan layanan geocoding (Nominatim/OSM atau Google Geocoding API).
3. **Survei Lapangan (GPS HP):** Menggunakan aplikasi seperti QField, KoboToolbox, atau Avenza Maps untuk mencatat titik aset beserta foto.
4. **Portal Peta Terbuka & Resmi:** **INA-Geoportal (BIG)** untuk peta rupa bumi resmi Indonesia, **OpenStreetMap (OSM)** untuk jalan & fasilitas umum, serta **BPS** untuk batas administrasi & data demografi.

### Kualitas Data: Sampah Masuk, Peta Salah Keluar
Sebelum dianalisis, pastikan 4 hal bebas cacat (*topologi bersih*):
- Tidak ada koordinat kosong (`NULL`) atau nol (`0, 0` yang jatuh di Samudra Atlantik!).
- Tidak ada poligon yang saling tumpang tindih (*overlap*) atau menyisakan celah (*gap*) pada batas wilayah.
- Penulisan nama kecamatan/kabupaten konsisten agar *join* dengan data Excel tidak gagal.

### Refleksi Pengalaman Kerja
Di tempat kerja Anda, kendala kualitas data alamat apa yang paling sering terjadi (singkatan tidak seragam, salah ketik kecamatan, atau tidak ada kode pos)?

---

## Bab 5 — Analisis Spasial: Buffer, Overlay & Spatial Join {#p5}

### Pertanyaan Pemandu
- Bagaimana menjawab pertanyaan *"Berapa jumlah nasabah di dalam radius 2 km dari cabang kita?"* tanpa menghitung satu per satu?

### Analogi: Jangka, Gunting Kertas & Stempel Wilayah
Empat operasi analisis spasial ini sudah menyelesaikan **80% kebutuhan kerja sehari-hari**:

| Operasi | Analogi Sederhana | Contoh Pertanyaan Kerja |
| :--- | :--- | :--- |
| **Buffer** | Menggambar lingkaran dengan jangka di sekitar titik/garis | Area mana yang berada dalam radius 1 km dari puskesmas atau 50 m dari sungai? |
| **Clip** | Memotong adonan dengan cetakan kue | Potong peta jaringan jalan provinsi agar hanya menyisakan wilayah Kota Banda Aceh |
| **Intersect (Overlay)** | Mencari irisan dua lembar mika yang bertumpuk | Lahan kebun mana saja yang masuk ke zona rawan longsor? |
| **Spatial Join** | Menempelkan label wilayah ke titik berdasarkan posisi jatuh-nya | Secara otomatis mengisi kolom `kecamatan` pada 1.000 titik pelanggan dari peta batas kecamatan |

### Refleksi Pengalaman Kerja
Coba rumuskan 1 pertanyaan bisnis di unit kerja Anda menggunakan kombinasi `Buffer` dan `Spatial Join`!

---

## Bab 6 — Basis Data Spasial (PostGIS & GeoPackage) {#p6}

### Pertanyaan Pemandu
- Mengapa perusahaan yang memiliki puluhan ribu titik lokasi tidak lagi menyimpan data hanya dalam file Shapefile di laptop?

### Analogi: Lemari Arsip Bersama vs File di Flashdisk
Jika 5 staf memakai file peta di laptop masing-masing, versi data cepat berantakan. **PostGIS** (ekstensi spasial untuk PostgreSQL) menambahkan tipe kolom khusus `GEOMETRY` ke dalam database biasa. Hasilnya:
- Banyak pengguna & aplikasi web bisa mengakses peta yang sama secara *real-time*.
- Bisa mencari *"5 cabang terdekat dari lokasi pengguna"* dalam hitungan milidetik berkat **Spatial Index (R-Tree / GiST)** — ibarat daftar isi yang mengelompokkan kotak wilayah agar database tidak perlu memeriksa seluruh baris satu per satu.

### Fungsi SQL Spasial Paling Berguna
- `ST_Distance(a, b)`: menghitung jarak antar dua objek.
- `ST_DWithin(a, b, 1000)`: menyaring semua objek dalam radius 1.000 meter (memanfaatkan indeks, jauh lebih cepat!).
- `ST_Contains(wilayah, titik)`: memeriksa apakah suatu titik berada di dalam poligon wilayah tertentu.

### Refleksi Pengalaman Kerja
Apakah sistem IT di tempat kerja Anda saat ini sudah menyimpan koordinat `latitude`/`longitude` di database? Bayangkan manfaatnya jika bisa langsung di-query secara spasial!

---

## Bab 7 — Kartografi, Desain Peta & WebGIS Interaktif {#p7}

### Pertanyaan Pemandu
- Mengapa sebuah peta yang datanya benar tetap bisa menyesatkan pimpinan?

### Tiga Aturan Emas Desain Peta yang Jujur
1. **Jangan memetakan angka mentah di Choropleth tanpa normalisasi:** Wilayah berpenduduk padat hampir selalu terlihat paling gelap jika memakai jumlah mentah. Gunakan **rasio/persentase** (misalnya *kasus per 10.000 penduduk* atau *pertumbuhan penjualan %*).
2. **Pilih skema warna yang sesuai tipe data:**
   - *Sequential* (terang → gelap) untuk angka rendah ke tinggi.
   - *Diverging* (dua warna kontras lewat netral) untuk angka minus vs plus (misal rugi vs untung).
   - *Qualitative* (warna berbeda jelas) untuk kategori (jenis lahan/cabang).
3. **Sertakan konteks wajib:** judul informatif (kesimpulan utama), legenda jelas, sumber data + tahun, dan skala.

### Dari Peta Statis ke WebGIS Interaktif
Pimpinan modern jarang mencetak peta A1; mereka ingin membuka tautan di browser atau HP, melakukan *zoom*, dan mengklik titik untuk melihat detail. Dengan **Leaflet** atau **Python Folium**, satu file `.html` interaktif sudah cukup untuk dibagikan via grup kerja atau dipasang di dashboard internal.

### Refleksi Pengalaman Kerja
Jika Anda harus mempresentasikan kinerja wilayah ke atasan dalam 3 menit, informasi apa saja yang cukup tampil saat *popup* peta diklik?

---

## Bab 8 — Tata Kelola Data Lokasi, Privasi & Proyek Akhir {#p8}

### Pertanyaan Pemandu
- Apakah aman mempublikasikan titik GPS rumah pelanggan atau pasien secara terbuka di WebGIS?

### Etika & Privasi Data Lokasi (UU PDP)
Koordinat rumah seseorang adalah **data pribadi sensitif** yang dapat melacak identitas dan kebiasaan pemiliknya. Saat mempublikasikan peta atau membuat proyek akhir:
- Gunakan **agregasi wilayah** (tingkat desa/kecamatan atau grid heksagonal) alih-alih titik rumah individu.
- Jika harus menampilkan titik, lakukan **anonimisasi** (hapus nama/NIK/nomor HP) atau *jittering* (geser acak terbatas).
- Catat **metadata** ringkas: siapa pembuat data, tanggal survei, sumber, dan CRS yang dipakai agar data tidak kedaluwarsa tanpa disadari.

### Kunci Sukses Proyek Akhir RPL
Proyek akhir SIG tidak dinilai dari seberapa rumit aplikasinya, melainkan dari kejelasan 4 hal:
1. **Masalah nyata** yang relevan dengan dunia kerja.
2. **Pilihan model data & CRS** yang masuk akal.
3. **Analisis spasial** yang benar-benar menjawab masalah.
4. **Peta/WebGIS yang bersih** disertai rekomendasi tindakan bagi pengambil keputusan.
