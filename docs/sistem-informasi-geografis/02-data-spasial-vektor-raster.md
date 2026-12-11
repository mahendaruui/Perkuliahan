# Pertemuan 2: Model Data Spasial — Vektor, Raster & Atribut

::: info 🎓 Bacaan Teori Wajib (Kelas RPL)
Baca **[Buku Teori SIG — Bab 2](/sistem-informasi-geografis/TEORI-RPL#p2)** sebelum melanjutkan ke modul ini.
:::

::: tip 🎙️ Slide Presentasi Interaktif
Lihat **[Slide Presentasi Pertemuan 2](/presentasi/pertemuan-2-sig)** atau buka **[Mode Fullscreen](/Perkuliahan/presentasi/pertemuan-2-data-spasial-vektor-raster.html){target="_blank"}** untuk perbandingan Vektor vs Raster, format file, dan jebakan koordinat.
:::

::: tip 🎯 Capaian Pembelajaran (Sub-CPMK 2)
- **CPMK Terkait:** CPMK 1
- **Indikator:** Mahasiswa mampu membedakan data vektor (titik, garis, poligon), data raster, serta tabel atribut, dan mampu memilih format file spasial yang paling tepat (`GeoPackage`, `GeoJSON`, `Shapefile`, `GeoTIFF`).
:::

---

## 1. Dua Dunia Data Spasial: Vektor vs Raster

Semua objek di permukaan bumi direpresentasikan dalam SIG menggunakan dua model utama:

![Perbandingan Model Data Vektor vs Raster](/images/sig/sig-vektor-raster.jpg)

```mermaid
flowchart LR
    DS["Data Spasial"] --> V["📐 Model Vektor<br/>Batas Tegas & Koordinat"]
    DS --> R["🖼️ Model Raster<br/>Grid Piksel / Kotak"]

    V --> V1["📍 Titik (Point)<br/>ATM, tiang, rumah"]
    V --> V2["🛣️ Garis (Line)<br/>Jalan, sungai, pipa"]
    V --> V3["🔷 Poligon (Polygon)<br/>Kecamatan, persil tanah"]

    R --> R1["🛰️ Citra Satelit / Drone"]
    R --> R2["⛰️ Elevasi (DEM) & Curah Hujan"]
```

### Perbandingan Praktis Kapan Memakai Vektor vs Raster

| Aspek | Data Vektor | Data Raster |
| :--- | :--- | :--- |
| **Bentuk Penyimpanan** | Pasangan koordinat `(x, y)` | Matriks piksel (baris × kolom) |
| **Tampilan saat Di-zoom** | Tetap tajam, tidak pecah | Terlihat kotak-kotak piksel jika terlalu dekat |
| **Cocok untuk** | Batas administrasi, jalan, alamat, aset diskrit | Foto udara, ketinggian tanah, suhu, tutupan lahan |
| **Ukuran Berkas** | Relatif kecil (KB–MB) | Bisa sangat besar (MB–GB) tergantung resolusi |

> **Catatan tentang Resolusi Raster:** Resolusi `10 meter` artinya 1 kotak piksel di peta mewakili area `10m × 10m` di lapangan. Makin kecil angka resolusinya (misal `0,5m` dari drone), makin tajam gambarnya, tetapi ukuran file juga makin besar.

---

## 2. Tabel Atribut: Otak di Balik Bentuk Peta

Di dalam data vektor, **geometri** (bentuk titik/garis/poligon) selalu berpasangan dengan **tabel atribut**:

![Ilustrasi Geometri Peta Terhubung ke Tabel Atribut](/images/sig/sig-atribut-join.jpg)

| `id_cabang` | `nama_cabang` | `kecamatan` | `omzet_bulanan` | `geometri (POINT)` |
| :---: | :--- | :--- | :---: | :--- |
| `CB-01` | Cabang Syiah Kuala | Syiah Kuala | Rp 185 jt | `POINT (95.3621 5.5724)` |
| `CB-02` | Cabang Kuta Alam | Kuta Alam | Rp 240 jt | `POINT (95.3280 5.5612)` |
| `CB-03` | Cabang Ulee Kareng | Ulee Kareng | Rp 130 jt | `POINT (95.3510 5.5490)` |

Karena terhubung 1-ke-1 dengan tabel, Anda bisa langsung melakukan **filter** (misal *"tampilkan hanya cabang dengan omzet > Rp 150 jt"*) atau **pewarnaan otomatis** berdasarkan nilai kolom.

---

## 3. Panduan Memilih Format Berkas Spasial

Salah satu kebingungan paling umum bagi pemula SIG adalah banyaknya ekstensi file peta. Berikut panduan singkatnya:

| Format | Ekstensi | Kelebihan | Kapan Dipakai? |
| :--- | :--- | :--- | :--- |
| **GeoPackage** | `.gpkg` | **1 file tunggal**, berbasis SQLite, modern, cepat, tanpa batas panjang nama kolom | **Standar utama** untuk kerja harian di QGIS & arsip tim |
| **GeoJSON** | `.geojson` | Berbasis teks JSON, sangat mudah dibaca manusia & browser | **WebGIS**, API backend, Python (`Folium`/`GeoPandas`) |
| **Shapefile** | `.shp` (+ `.dbf`, `.shx`, `.prj`) | Format klasik yang masih dipakai banyak instansi | Hanya saat bertukar data dengan sistem lama (wajib zip semua file pendukungnya!) |
| **GeoTIFF** | `.tif` / `.tiff` | Gambar TIFF yang menyimpan informasi koordinat bumi | Citra satelit, foto drone, peta ketinggian (DEM) |
| **KML / KMZ** | `.kml` / `.kmz` | Format Google Earth / Google My Maps | Berbagi titik cepat dengan staf non-GIS |

---

## 4. Praktikum Ringan: Membuat & Membaca GeoJSON dengan Python

```python
import geopandas as gpd
from shapely.geometry import Point

# Membuat data vektor titik + tabel atribut
data_cabang = {
    "id_cabang": ["CB-01", "CB-02", "CB-03"],
    "nama_cabang": ["Cabang Syiah Kuala", "Cabang Kuta Alam", "Cabang Ulee Kareng"],
    "omzet_juta": [185, 240, 130],
    "geometry": [
        Point(95.3621, 5.5724),  # Ingat: urutan (Longitude, Latitude)!
        Point(95.3280, 5.5612),
        Point(95.3510, 5.5490),
    ]
}

gdf = gpd.GeoDataFrame(data_cabang, crs="EPSG:4326")

# Simpan ke 2 format modern sekaligus
gdf.to_file("cabang_uui.geojson", driver="GeoJSON")
gdf.to_file("cabang_uui.gpkg", layer="cabang", driver="GPKG")

print(gdf[["id_cabang", "nama_cabang", "omzet_juta"]])
```

::: warning ⚠️ Urutan Koordinat yang Sering Tertukar
Di Google Maps dan Folium, koordinat ditulis **`(Latitude, Longitude)`** → `(5.5724, 95.3621)`.  
Di GeoJSON, Shapely, dan PostGIS, koordinat ditulis **`(X, Y)` = `(Longitude, Latitude)`** → `(95.3621, 5.5724)`. Selalu cek jika titik Anda tiba-tiba jatuh di laut!
:::

---

## 📝 Tugas 2 & Refleksi RPL (Bobot 6%)

1. Ambil kasus kerja yang Anda pilih pada Pertemuan 1.
2. Buat tabel rancangan data yang memuat minimal **3 layer**: tentukan apakah tiap layer bertipe **Titik / Garis / Poligon / Raster**, pilih **format berkasnya**, dan rancang **minimal 4 kolom atribut** untuk layer utama Anda.
3. Jelaskan secara singkat mengapa Anda memilih **GeoPackage** atau **GeoJSON** dibanding Shapefile untuk kebutuhan tim Anda.
