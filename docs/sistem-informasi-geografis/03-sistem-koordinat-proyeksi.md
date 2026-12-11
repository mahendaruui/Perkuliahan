# Pertemuan 3: Sistem Koordinat, Datum & Proyeksi Peta (CRS)

::: info 🎓 Bacaan Teori Wajib (Kelas RPL)
Baca **[Buku Teori SIG — Bab 3](/sistem-informasi-geografis/TEORI-RPL#p3)** sebelum praktik. Memahami CRS adalah kunci agar perhitungan luas lahan, panjang jalan, dan radius layanan tidak keliru.
:::

::: tip 🎯 Capaian Pembelajaran (Sub-CPMK 3)
- **CPMK Terkait:** CPMK 2
- **Indikator:** Mahasiswa mampu membedakan CRS geografis (`EPSG:4326`) dan CRS terproyeksi metrik (`UTM` / `EPSG:3857`), serta melakukan reproyeksi sebelum menghitung jarak atau luas.
:::

---

## 1. Mengapa Ada Sistem Koordinat (CRS)?

**CRS (*Coordinate Reference System*)** adalah "aturan baca" yang menjelaskan bagaimana angka koordinat di file peta dipetakan ke lokasi sebenarnya di permukaan bumi.

Karena bumi berbentuk mendekati bola pepat (*ellipsoid*), memindahkannya ke layar datar selalu menimbulkan kompromi (*distorsi*) — entah pada **bentuk**, **luas**, **jarak**, atau **arah**. Itulah sebabnya kita tidak memakai satu CRS saja untuk semua pekerjaan.

---

## 2. Dua Keluarga CRS yang Wajib Dibedakan

```mermaid
flowchart TD
    CRS["Coordinate Reference System (CRS)"] --> GEO["🌐 CRS Geografis (3D Bola)<br/>Satuan: Derajat (°)"]
    CRS --> PROJ["📏 CRS Terproyeksi (2D Datar)<br/>Satuan: Meter (m)"]

    GEO --> G1["EPSG:4326 (WGS 84)<br/>Standar GPS & GeoJSON<br/>❌ Jangan untuk hitung meter/luas"]
    PROJ --> P1["UTM (EPSG:32646 – 32754)<br/>✅ Akurat untuk jarak, buffer & luas"]
    PROJ --> P2["Web Mercator (EPSG:3857)<br/>✅ Standar Google Maps / OSM<br/>⚠️ Luas melar jauh dari khatulistiwa"]
```

### Zona UTM Populer di Indonesia

Indonesia terbentang dari **Zona 46 sampai Zona 54** (Utara = `N` / `EPSG:326xx`, Selatan = `S` / `EPSG:327xx`):

| Wilayah Contoh | Zona UTM | Kode EPSG |
| :--- | :---: | :---: |
| **Aceh & sebagian Sumatra Utara** | `46N` / `47N` | `EPSG:32646` / `EPSG:32647` |
| **DKI Jakarta, Jawa Barat, Lampung** | `48S` | `EPSG:32748` |
| **Jawa Tengah, DIY, Jawa Timur, Bali** | `49S` / `50S` | `EPSG:32749` / `EPSG:32750` |
| **Sulawesi Selatan, Kalimantan Timur** | `50S` | `EPSG:32750` |
| **Papua** | `53S` / `54S` | `EPSG:32753` / `EPSG:32754` |

> **Aturan Emas Praktisi:**
> - **Simpan & tukar data:** pakai `EPSG:4326`.
> - **Hitung jarak, radius buffer, atau luas lahan:** reproyeksi dulu ke **UTM zona wilayah Anda** (`to_crs("EPSG:32646")` untuk Aceh), hitung dalam meter/hektar, lalu bila perlu kembalikan ke `EPSG:4326` untuk tampil di WebGIS.

---

## 3. Kesalahan Klasik di QGIS: *Set CRS* vs *Reproject Layer*

Banyak pengguna baru salah menekan menu di QGIS sehingga petanya "hilang" ke tempat lain di bumi:

| Tindakan | Apa yang Dilakukan? | Kapan Dipakai? |
| :--- | :--- | :--- |
| **Set Layer CRS** | Mengganti *label* CRS tanpa mengubah angka koordinatnya | Hanya jika file tidak punya info CRS, lalu Anda memberi tahu CRS aslinya |
| **Reproject Layer (`to_crs`)** | Menghitung ulang koordinat secara matematis dari CRS lama ke CRS baru | **Selalu gunakan ini** saat ingin pindah dari derajat (`4326`) ke meter (`UTM`) |

---

## 4. Praktikum Ringan: Menghitung Jarak Akurat dengan Reproyeksi

```python
import geopandas as gpd
from shapely.geometry import Point

# Dua titik di Banda Aceh dalam WGS 84 (derajat)
gdf = gpd.GeoDataFrame(
    {"lokasi": ["Kampus UUI", "Masjid Raya Baiturrahman"]},
    geometry=[Point(95.3621, 5.5724), Point(95.3175, 5.5536)],
    crs="EPSG:4326"
)

# ❌ SALAH: menghitung jarak langsung di EPSG:4326 menghasilkan derajat!
jarak_derajat = gdf.geometry.iloc[0].distance(gdf.geometry.iloc[1])
print(f"Jarak di EPSG:4326 (salah satuan): {jarak_derajat:.5f} derajat")

# ✅ BENAR: reproyeksi dulu ke UTM Zone 46N (EPSG:32646) untuk Aceh
gdf_utm = gdf.to_crs("EPSG:32646")
jarak_meter = gdf_utm.geometry.iloc[0].distance(gdf_utm.geometry.iloc[1])
print(f"Jarak di UTM 46N (akurat): {jarak_meter:.1f} meter ({jarak_meter/1000:.2f} km)")
```

---

## 📝 Tugas 3 & Refleksi RPL (Bobot 6%)

1. Tentukan **kode EPSG UTM** yang tepat untuk kabupaten/kota tempat Anda bekerja saat ini.
2. Pilih 2 titik nyata di wilayah kerja Anda (misal kantor pusat dan 1 cabang/fasilitas), hitung jaraknya dalam `EPSG:4326` vs UTM menggunakan skrip di atas (atau di QGIS), lalu jelaskan mengapa perbedaannya terjadi.
3. Tuliskan 1 risiko bisnis/operasional yang bisa muncul jika tim Anda menghitung luas lahan atau radius jangkauan memakai `EPSG:4326` secara langsung.
