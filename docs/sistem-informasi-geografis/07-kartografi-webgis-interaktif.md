# Pertemuan 7: Kartografi, Desain Peta & WebGIS Interaktif

::: info 🎓 Bacaan Teori Wajib (Kelas RPL)
Baca **[Buku Teori SIG — Bab 7](/sistem-informasi-geografis/TEORI-RPL#p7)** sebelum praktik. Analisis yang hebat tidak berdampak jika petanya membingungkan saat dipresentasikan ke pimpinan atau masyarakat.
:::

::: tip 🎯 Capaian Pembelajaran (Sub-CPMK 7)
- **CPMK Terkait:** CPMK 5
- **Indikator:** Mahasiswa mampu memilih jenis peta tematik (*choropleth*, *proportional symbol*, *heatmap*), menerapkan prinsip desain kartografi yang jujur, dan mempublikasikan WebGIS interaktif mandiri berbasis HTML.
:::

---

## 1. Memilih Jenis Peta Tematik yang Tepat

| Jenis Peta | Cara Kerjanya | Cocok Untuk | Peringatan Penting |
| :--- | :--- | :--- | :--- |
| **Choropleth Map** | Mewarnai poligon wilayah (desa/kecamatan) sesuai nilai | Rasio, persentase, kepadatan (mis. *% capaian target per kecamatan*) | **Wajib pakai rasio/normalisasi**, jangan jumlah mentah jika luas/populasi wilayah timpang |
| **Proportional Symbol** | Besar-kecil lingkaran mewakili volume data | Angka absolut per lokasi (mis. *total penjualan Rp per cabang*) | Pastikan lingkaran tidak saling menutupi (*overlap*) |
| **Heatmap** | Gradasi panas menunjukkan kerapatan titik | Konsentrasi keluhan pelanggan, titik kecelakaan, hotspot permintaan | Sensitif terhadap radius; lengkapi dengan legenda yang jelas |
| **Marker Cluster** | Mengelompokkan ratusan titik berdekatan menjadi angka | Menampilkan ribuan titik aset/pelanggan di WebGIS agar tidak penuh sesak | Memecah otomatis saat pengguna melakukan *zoom-in* |

---

## 2. Daftar Periksa Peta Siap Presentasi (Kaidah Kartografi)

Sebelum mengekspor peta ke laporan atau slide rapat, periksa 6 elemen dasar berikut:
1. **Judul yang Menyampaikan Pesan:** Lebih baik *"Cakupan Layanan Cabang Syiah Kuala (Radius 2 km) — 2026"* daripada sekadar *"Peta Aceh"*.
2. **Hierarki Visual:** Data utama memakai warna tegas; peta dasar (*basemap* jalan/sungai) dibuat kalem/abu-abu muda (`CartoDB positron`) agar tidak berebut perhatian.
3. **Skala Warna Ramah Mata & Buta Warna:** Gunakan palet teruji (seperti *ColorBrewer* atau *Viridis*), hindari kombinasi merah-hijau pekat tanpa label/pola pendukung.
4. **Legenda dengan Satuan Jelas:** Sebutkan satuan (`Rp juta`, `%`, `orang/km²`).
5. **Sumber Data & Tahun:** Contoh: *"Sumber: Data Operasional Internal & BIG (2026)"*.
6. **Skala & Orientasi (Peta Cetak):** Sertakan *scale bar* dan penunjuk utara pada peta statis.

---

## 3. Praktikum: Membangun WebGIS Interaktif Mandiri dengan Folium

Hanya dengan satu skrip Python, Anda dapat menghasilkan satu file `.html` WebGIS lengkap dengan tombol pilih layer, popup informasi, dan radius layanan yang bisa langsung dikirim ke pimpinan lewat WhatsApp/Email:

```python
import folium

# 1. Buat kanvas WebGIS dengan basemap bersih agar data utama menonjol
peta = folium.Map(location=[5.5650, 95.3450], zoom_start=13, tiles="CartoDB positron")

# 2. Pisahkan ke dalam FeatureGroup agar pengguna bisa menyalakan/mematikan layer
layer_cabang = folium.FeatureGroup(name="📍 Lokasi Cabang")
layer_radius = folium.FeatureGroup(name="⭕ Radius Layanan (2 km)")

cabang_list = [
    {"nama": "Cabang Syiah Kuala", "lat": 5.5724, "lon": 95.3621, "omzet": "Rp 185 jt/bln"},
    {"nama": "Cabang Kuta Alam",   "lat": 5.5612, "lon": 95.3280, "omzet": "Rp 240 jt/bln"},
]

for c in cabang_list:
    # Marker interaktif dengan popup HTML
    folium.Marker(
        location=[c["lat"], c["lon"]],
        popup=f"<b>{c['nama']}</b><br>Omzet: {c['omzet']}",
        tooltip=c["nama"],
        icon=folium.Icon(color="red", icon="briefcase", prefix="fa")
    ).add_to(layer_cabang)

    # Lingkaran radius 2.000 meter
    folium.Circle(
        location=[c["lat"], c["lon"]],
        radius=2000,
        color="#c41e22",
        fill=True,
        fill_opacity=0.12,
        tooltip=f"Jangkauan 2 km — {c['nama']}"
    ).add_to(layer_radius)

layer_cabang.add_to(peta)
layer_radius.add_to(peta)

# 3. Tambahkan kontrol toggle layer di kanan atas
folium.LayerControl(collapsed=False).add_to(peta)

peta.save("webgis_layanan_cabang.html")
print("✅ WebGIS 'webgis_layanan_cabang.html' berhasil dibuat!")
```

---

## 📝 Milestone Proyek 2 (Persiapan Capstone)

1. Bangun **1 halaman WebGIS interaktif** (`.html` menggunakan Folium/Leaflet atau ekspor QGIS `qgis2web`) dari dataset proyek akhir Anda.
2. Pastikan peta memiliki minimal **2 layer yang bisa di-toggle**, **popup informasi yang bersih**, dan **basemap yang tidak mengganggu fokus data**.
3. Uji tampilan peta Anda di layar laptop maupun HP untuk memastikan legenda dan popup tetap terbaca nyaman.
