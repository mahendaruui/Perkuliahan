# Pertemuan 6: Basis Data Spasial (PostGIS & GeoPackage)

::: info 🎓 Bacaan Teori Wajib (Kelas RPL)
Baca **[Buku Teori SIG — Bab 6](/sistem-informasi-geografis/TEORI-RPL#p6)** sebelum praktik. Pertemuan ini menghubungkan dunia SIG dengan dunia database SQL yang sering dijumpai di sistem informasi perusahaan.
:::

::: tip 🎯 Capaian Pembelajaran (Sub-CPMK 6)
- **CPMK Terkait:** CPMK 4
- **Indikator:** Mahasiswa mampu merancang tabel dengan kolom geometri, memahami peran *Spatial Index* (GiST/R-Tree), dan menulis query lokasi dasar (`ST_Distance`, `ST_DWithin`, `ST_Contains`).
:::

---

## 1. Mengapa Menyimpan Peta di Basis Data Spasial?

Untuk analisis perorangan di laptop, file **GeoPackage (`.gpkg`)** sudah sangat cukup. Namun ketika data lokasi harus diakses bersamaan oleh **aplikasi web, aplikasi mobile kurir, dashboard pimpinan, dan tim admin**, file lokal menjadi rawan bentrok versi.

**PostGIS** adalah ekstensi open-source paling populer yang mengubah **PostgreSQL** menjadi basis data spasial penuh. Artinya, data lokasi disimpan di dalam tabel SQL biasa dengan tambahan tipe data `GEOMETRY` atau `GEOGRAPHY`.

| Kebutuhan | File Lokal (`.gpkg` / `.geojson`) | Basis Data Spasial (PostGIS) |
| :--- | :--- | :--- |
| **Pengguna** | 1 orang / analisis ad-hoc | Banyak pengguna & aplikasi serentak |
| **Volume Data** | Puluhan – puluhan ribu objek | Jutaan objek dengan *Spatial Index* |
| **Integrasi Sistem** | Harus ekspor/impor manual | Langsung di-query via API backend (PHP/Python/Node) |

---

## 2. Rahasia Kecepatan Query Lokasi: Spatial Index (R-Tree / GiST)

Tanpa indeks spasial, mencari *"cabang terdekat dalam radius 2 km"* dari 1 juta titik memaksa database menghitung jarak ke **semua 1 juta baris**.

Dengan **Spatial Index (`USING GIST`)**, PostGIS membungkus objek ke dalam kotak pembatas (*Bounding Box*) bertingkat seperti daftar isi buku:
1. **Tahap 1 (Cepat):** Saring kotak wilayah yang bersentuhan dengan area pencarian.
2. **Tahap 2 (Presisi):** Hitung jarak atau irisan eksak hanya pada segelintir kandidat yang lolos Tahap 1.

---

## 3. Praktikum SQL Spasial Dasar (PostGIS)

Berikut contoh lengkap pembuatan tabel cabang, pemasangan indeks spasial, dan 3 query paling sering dipakai di dunia kerja:

```sql
-- 1. Aktifkan ekstensi PostGIS pada database PostgreSQL
CREATE EXTENSION IF NOT EXISTS postgis;

-- 2. Buat tabel lokasi fasilitas/cabang dengan kolom GEOGRAPHY (otomatis hitung dalam meter!)
CREATE TABLE cabang (
    id SERIAL PRIMARY KEY,
    kode VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(120) NOT NULL,
    kecamatan VARCHAR(80),
    lokasi GEOGRAPHY(POINT, 4326) NOT NULL
);

-- 3. Pasang Spatial Index agar pencarian radius tetap cepat meski data membesar
CREATE INDEX idx_cabang_lokasi ON cabang USING GIST (lokasi);

-- 4. Masukkan data sampel (Ingat urutan: Longitude, Latitude)
INSERT INTO cabang (kode, nama, kecamatan, lokasi) VALUES
('CB-01', 'Cabang Syiah Kuala', 'Syiah Kuala', ST_SetSRID(ST_MakePoint(95.3621, 5.5724), 4326)::geography),
('CB-02', 'Cabang Kuta Alam',   'Kuta Alam',   ST_SetSRID(ST_MakePoint(95.3280, 5.5612), 4326)::geography),
('CB-03', 'Cabang Baiturrahman','Baiturrahman',ST_SetSRID(ST_MakePoint(95.3175, 5.5536), 4326)::geography);

-- 5. QUERY A: Cari semua cabang dalam radius 4.000 meter (4 km) dari titik pengguna
SELECT
    kode,
    nama,
    ROUND(ST_Distance(lokasi, ST_MakePoint(95.3500, 5.5700)::geography)::numeric, 1) AS jarak_meter
FROM cabang
WHERE ST_DWithin(lokasi, ST_MakePoint(95.3500, 5.5700)::geography, 4000)
ORDER BY jarak_meter ASC;
```

::: tip 💡 `GEOMETRY` vs `GEOGRAPHY` di PostGIS
- **`GEOGRAPHY(POINT, 4326)`**: Praktis untuk pemula & aplikasi layanan jarak karena `ST_Distance` dan `ST_DWithin` **otomatis mengembalikan satuan meter** di atas permukaan bola bumi tanpa repot memilih zona UTM.
- **`GEOMETRY(POLYGON, 32646)`**: Lebih cepat untuk operasi poligon rumit (*overlay*, *union*, analisis peta lokal) pada proyeksi datar tertentu.
:::

---

## 📝 Milestone Proyek 1 (Persiapan Capstone)

1. Rancang struktur minimal **2 tabel spasial** (misalnya `tabel_aset` bertipe `POINT` dan `tabel_wilayah` bertipe `POLYGON`) sesuai domain proyek akhir Anda.
2. Tulis **3 pertanyaan operasional** beserta rancangan query SQL spasialnya (`ST_DWithin`, `ST_Distance`, atau `ST_Contains`).
3. Jelaskan secara ringkas mengapa kolom lokasi pada tabel tersebut perlu dipasangi indeks `GIST`.
