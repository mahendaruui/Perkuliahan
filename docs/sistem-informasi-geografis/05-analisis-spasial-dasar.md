# Pertemuan 5: Analisis Spasial — Buffer, Overlay & Spatial Join

::: info 🎓 Bacaan Teori Wajib (Kelas RPL)
Baca **[Buku Teori SIG — Bab 5](/sistem-informasi-geografis/TEORI-RPL#p5)** sebelum praktik. Di pertemuan ini data peta mulai "berbicara" untuk menjawab pertanyaan keputusan kerja.
:::

::: tip 🎯 Capaian Pembelajaran (Sub-CPMK 5)
- **CPMK Terkait:** CPMK 4
- **Indikator:** Mahasiswa mampu memilih dan menerapkan operasi *Buffer*, *Clip*, *Intersect*, *Dissolve*, dan *Spatial Join* untuk memecahkan persoalan jangkauan layanan dan keterkaitan wilayah.
:::

---

## 1. Empat Alat Analisis Spasial Paling Berguna di Dunia Kerja

Anda tidak perlu menguasai ratusan alat GIS untuk menghasilkan analisis bernilai tinggi. Empat operasi berikut sudah menjawab sebagian besar kebutuhan bisnis dan instansi:

```mermaid
flowchart LR
    B["⭕ Buffer<br/>Zona radius jarak (m/km)"]
    C["✂️ Clip<br/>Potong layer sesuai batas"]
    I["🔀 Intersect (Overlay)<br/>Cari area irisan 2 layer"]
    J["🔗 Spatial Join<br/>Gabung tabel berdasar lokasi"]

    B --> J
    C --> I
    I --> J
```

| Operasi | Input → Output | Contoh Nyata di Pekerjaan |
| :--- | :--- | :--- |
| **Buffer** | Titik/Garis/Poligon → Poligon zona jarak | Membuat zona layanan radius **2 km** di sekitar tiap kantor cabang atau **50 m** di kiri-kanan sungai |
| **Clip** | Layer besar + Poligon batas → Layer terpotong | Memotong jaringan jalan se-Provinsi Aceh agar hanya menyisakan jalan di dalam **Kota Banda Aceh** |
| **Intersect** | Poligon A + Poligon B → Area yang saling bertumpuk | Mencari persil lahan yang sekaligus masuk ke **zona rawan banjir** |
| **Dissolve** | Banyak poligon kecil → 1 poligon gabungan | Menggabungkan batas desa menjadi batas **kecamatan** berdasarkan kolom `kode_kec` |
| **Spatial Join** | Layer Titik + Layer Poligon → Titik dengan kolom baru | Menempelkan otomatis nama **kecamatan** dan **status zona** ke 500 titik pelanggan |

::: warning ⚠️ Ingat Aturan CRS Sebelum Buffer!
Operasi **Buffer** memakai satuan CRS layer-nya. Jika Anda mengetik `buffer(2000)` pada data `EPSG:4326`, program akan membuat lingkaran seluas **2.000 derajat** (lebih besar dari bumi!). Selalu **reproyeksi ke UTM** (meter) terlebih dahulu.
:::

---

## 2. Studi Kasus Kerja: Evaluasi Jangkauan Layanan Cabang

Sebuah perusahaan layanan distribusi ingin mengetahui:
1. Dari 5 titik pelanggan sampel, mana saja yang berada di dalam **radius 2 km** dari `Cabang Utama`?
2. Pelanggan mana yang berada di luar radius 2 km (kandidat perluasan cabang/agen baru)?

### Implementasi Ringan dengan GeoPandas

```python
import geopandas as gpd
from shapely.geometry import Point

# 1. Data Cabang & Pelanggan dalam WGS 84
cabang = gpd.GeoDataFrame(
    {"nama_cabang": ["Cabang Syiah Kuala"]},
    geometry=[Point(95.3621, 5.5724)],
    crs="EPSG:4326"
)

pelanggan = gpd.GeoDataFrame(
    {"pelanggan": ["Toko A", "Toko B", "Toko C", "Toko D"]},
    geometry=[
        Point(95.3650, 5.5740),  # Dekat (~0.37 km)
        Point(95.3520, 5.5680),  # Dalam 2 km (~1.22 km)
        Point(95.3175, 5.5536),  # Luar 2 km (~5.35 km)
        Point(95.3710, 5.5810),  # Dalam 2 km (~1.37 km)
    ],
    crs="EPSG:4326"
)

# 2. Reproyeksi ke UTM Zone 46N (satuan meter)
cabang_utm = cabang.to_crs("EPSG:32646")
pelanggan_utm = pelanggan.to_crs("EPSG:32646")

# 3. Buat Buffer radius 2.000 meter (2 km)
zona_2km = cabang_utm.copy()
zona_2km["geometry"] = cabang_utm.geometry.buffer(2000)

# 4. Spatial Join: cek pelanggan mana yang jatuh di dalam zona_2km
hasil = gpd.sjoin(pelanggan_utm, zona_2km[["nama_cabang", "geometry"]], how="left", predicate="within")
hasil["status_jangkauan"] = hasil["nama_cabang"].fillna("Di Luar Radius 2 km")

print(hasil[["pelanggan", "status_jangkauan"]])
```

---

## 📝 Tugas 5 & Refleksi RPL (Bobot 6% — Pengumpulan UTS)

1. Gunakan dataset dari Tugas 4 (atau kasus kerja Anda) lalu lakukan minimal **1 operasi `Buffer`** (dengan CRS UTM yang sesuai) dan **1 operasi `Spatial Join` atau `Intersect`**.
2. Sajikan hasil angka ringkasannya (misalnya *"65% titik layanan sudah masuk radius 3 km, 35% berada di zona kosong wilayah timur"*).
3. Tuliskan **1 rekomendasi keputusan operasional** yang jelas berdasarkan hasil analisis spasial tersebut.
