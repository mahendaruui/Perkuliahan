# Pertemuan 4: Akuisisi Data Spasial, GPS, Geocoding & Kualitas Data

::: info 🎓 Bacaan Teori Wajib (Kelas RPL)
Baca **[Buku Teori SIG — Bab 4](/sistem-informasi-geografis/TEORI-RPL#p4)** sebelum praktik. Di dunia kerja, 60–70% waktu proyek SIG dihabiskan untuk mengumpulkan dan membersihkan data.
:::

::: tip 🎯 Capaian Pembelajaran (Sub-CPMK 4)
- **CPMK Terkait:** CPMK 3
- **Indikator:** Mahasiswa mampu memperoleh data spasial dari tabel Excel/CSV, GPS lapangan, geocoding alamat, serta portal peta resmi Indonesia, lalu memeriksa kualitas dan kebersihan topologi data.
:::

---

## 1. Sumber Data Spasial Legal & Gratis untuk Indonesia

Anda tidak perlu menggambar peta Indonesia dari nol. Manfaatkan empat sumber utama berikut:

| Sumber Data | Alamat / Platform | Jenis Data yang Tersedia |
| :--- | :--- | :--- |
| **INA-Geoportal (BIG)** | `tanahair.indonesia.go.id` | Peta Rupa Bumi Indonesia (RBI) resmi: batas desa/kecamatan, jalan, sungai, gedung |
| **OpenStreetMap (OSM)** | `openstreetmap.org` / Geofabrik | Jaringan jalan terbaru, POI (sekolah, RS, bank, SPBU), sangat aktif diperbarui |
| **BPS (Badan Pusat Statistik)** | `bps.go.id` / publikasi daerah | Data atribut demografi (penduduk, kemiskinan, PDRB) untuk di-join dengan peta |
| **Survei Internal & GPS HP** | QField, KoboToolbox, Google Forms | Titik lokasi aset, pelanggan, atau foto kondisi lapangan langsung dari tim |

---

## 2. Mengubah Tabel Excel/CSV Menjadi Peta

Data kantor umumnya tersimpan dalam file `.xlsx` atau `.csv`. Ada dua skenario:

1. **Sudah ada kolom `latitude` & `longitude`:** Langsung impor sebagai *Delimited Text Layer* di QGIS atau baca dengan `pandas` + `geopandas`.
2. **Hanya ada teks alamat (belum ada koordinat):** Lakukan **Geocoding** (menerjemahkan alamat menjadi titik `lat, lon`).

::: warning ⚠️ Kiat Geocoding Alamat Indonesia
Alamat di Indonesia sering memakai singkatan lokal (*"Jl."*, *"Gampong"*, *"Kp."*, *"No."*). Agar tingkat keberhasilan geocoding tinggi:
- Pisahkan kolom **Jalan**, **Kelurahan/Desa**, **Kecamatan**, **Kabupaten/Kota**, dan **Provinsi**.
- Selalu verifikasi titik hasil geocoding secara visual di peta dasar — mesin geocoding bisa menaruh titik ke tengah kecamatan jika nama jalan tidak dikenali.
:::

---

## 3. Daftar Periksa Kualitas Data & Topologi

Sebelum data dipakai untuk analisis atau rapat pimpinan, lakukan **audit cepat 5 poin**:

| Cek Kualitas | Gejala Masalah | Cara Memperbaiki |
| :--- | :--- | :--- |
| **Koordinat Kosong / `(0,0)`** | Titik jatuh di tengah Samudra Atlantik (*Null Island*) | Filter nilai `NULL` atau koordinat di luar *bounding box* Indonesia (`Lat: -11..6`, `Lon: 95..141`) |
| **Lat & Lon Tertukar** | Titik jatuh di sekitar kutub atau negara lain | Tukar kolom X (`lon`) dan Y (`lat`) |
| **Duplikat Lokasi** | Satu aset terhitung dua kali di laporan | Deduplikasi berdasarkan `id` atau jarak `< 2 meter` |
| **Ketidaksesuaian Nama Wilayah** | *Join* data Excel ke poligon kecamatan menghasilkan `NaN` | Standarisasi huruf kecil/besar dan pakai **kode wilayah BPS** (10 digit) |
| **Cacat Topologi Poligon** | Poligon tumpang tindih (*overlap*), ada celah (*gap*), atau *self-intersection* | Jalankan alat **Fix Geometries** di QGIS atau `gdf.geometry.make_valid()` di GeoPandas |

---

## 4. Praktikum Ringan: Impor CSV & Validasi Koordinat Indonesia

```python
import pandas as pd
import geopandas as gpd

# Simulasi data aset lapangan dari Excel/CSV (termasuk 1 data rusak)
df = pd.DataFrame([
    {"id": "A01", "nama": "Gudang Utama", "lat": 5.5612, "lon": 95.3280},
    {"id": "A02", "nama": "Pos Layanan Timur", "lat": 5.5724, "lon": 95.3621},
    {"id": "A03", "nama": "Data Rusak (Null Island)", "lat": 0.0, "lon": 0.0},
])

# Audit 1: Validasi rentang geografis Indonesia
valid_mask = df["lat"].between(-11, 6.5) & df["lon"].between(94.5, 141.5)
df_bersih = df[valid_mask].copy()
df_ditolak = df[~valid_mask].copy()

print(f"✅ Data valid: {len(df_bersih)} baris | ⚠️ Data ditolak: {len(df_ditolak)} baris")

# Konversi ke GeoDataFrame dan simpan ke GeoPackage
gdf = gpd.GeoDataFrame(
    df_bersih,
    geometry=gpd.points_from_xy(df_bersih["lon"], df_bersih["lat"]),
    crs="EPSG:4326"
)
gdf.to_file("aset_bersih.gpkg", layer="aset", driver="GPKG")
```

---

## 📝 Tugas 4 & Persiapan UTS (Bobot 6%)

1. Siapkan dataset CSV berisi **minimal 10 titik lokasi** nyata terkait pekerjaan atau wilayah Anda (boleh dari GPS HP atau koordinat Google Maps yang sudah dianonimkan).
2. Lakukan proses pembersihan & validasi (minimal cek koordinat kosong/keluar wilayah + cek duplikat), lalu simpan ke dalam berkas **GeoPackage (`.gpkg`)**.
3. Tuliskan catatan audit singkat: masalah kualitas data apa yang Anda temukan dan bagaimana standar penulisan alamat/kode wilayah sebaiknya diterapkan di instansi Anda.
