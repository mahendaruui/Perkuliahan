# Praktikum 13 — Dashboard Analitik Interaktif dengan Streamlit

Proyek contoh untuk **Minggu 13: Dashboard Interaktif Streamlit** pada mata kuliah Visualisasi Data (IFR309).

Aplikasi yang dibangun adalah **Nusantara Retail**, dashboard kinerja penjualan tahun 2025 dengan tiga halaman:

| Halaman | Berkas | Isi |
| :--- | :--- | :--- |
| 📊 Ringkasan Eksekutif | `views/ringkasan.py` | Filter sidebar, 5 kartu KPI dengan pembanding periode sebelumnya, tab Tren / Kategori & Produk / Kanal / Data, unduh CSV, snapshot KPI (`session_state`) |
| 📈 Analitik Produk | `views/analitik_produk.py` | Produk teratas (slider top-N), scatter volume vs nilai, tabel dengan `ProgressColumn` |
| 🧪 Kualitas Data | `views/kualitas_data.py` | Duplikat, sel kosong, outlier (aturan domain), aturan validitas, form catatan audit (`st.form` + `session_state`) |

Seluruh data adalah **simulasi** (tanpa data pelanggan nyata). Dataset sengaja diberi masalah terkontrol: 7 duplikat, 9 kota kosong, 6 kanal kosong, 5 diskon kosong, dan 4 pesanan 60 unit.

---

## Persyaratan

- Python **3.10+** (diuji dengan Python 3.14 dan Streamlit 1.68, pandas 3.1, Plotly 7.2).
- Koneksi internet tidak diperlukan untuk menjalankan aplikasi (semua grafik dirender lokal oleh Plotly).

---

## Menjalankan

```bash
cd praktikum/visualisasi-data/pertemuan-13

python3 -m venv .venv
source .venv/bin/activate            # Windows: .venv\Scripts\activate

pip install -r requirements.txt
streamlit run app.py
```

Browser akan terbuka ke `http://localhost:8501`. Jika berjalan di server/VM:

```bash
streamlit run app.py --server.address 0.0.0.0 --server.port 8501
```

### (Opsional) Membuat ulang dataset

Dataset sudah disertakan di `data/penjualan_retail_2025.csv`. Untuk membuat ulang secara deterministik:

```bash
python scripts/make_dataset.py
```

---

## Struktur Folder

```text
pertemuan-13/
├── app.py                     # Entry point: set_page_config + st.navigation
├── views/
│   ├── ringkasan.py           # Halaman utama (KPI, tren, kategori, kanal, tabel)
│   ├── analitik_produk.py     # Halaman 2: produk teratas & tabel keputusan
│   └── kualitas_data.py       # Halaman 3: audit data & catatan
├── utils/
│   ├── data.py                # Loader @st.cache_data, filter, KPI, periode pembanding
│   ├── charts.py              # Grafik Plotly dengan gaya konsisten
│   └── ui.py                  # Format rupiah, header, CSS kecil, empty state
├── data/
│   └── penjualan_retail_2025.csv
├── scripts/
│   └── make_dataset.py        # Generator dataset deterministik (seed 2025)
├── .streamlit/
│   └── config.toml            # Tema aplikasi
├── requirements.txt
└── README.md
```

---

## Konsep Streamlit yang Dipakai

1. **Eksekusi top-to-bottom & rerun** — setiap interaksi widget menjalankan ulang script. Nilai widget bertahan di `st.session_state`.
2. **`@st.cache_data`** — `load_raw()` di `utils/data.py` membaca CSV sekali per proses; hasil tersimpan selama parameter sama.
3. **`st.session_state`** — daftar snapshot KPI di sidebar dan catatan audit di halaman Kualitas Data.
4. **`st.form`** — catatan audit baru diproses saat tombol diklik, bukan di setiap ketikan.
5. **Layout** — `st.sidebar`, `st.columns`, `st.tabs`, `st.expander`, `st.metric`.
6. **Visualisasi** — Plotly Express dengan template `plotly_white` dan palet konsisten.
7. **Tabel** — `st.dataframe` + `st.column_config` (`NumberColumn`, `DateColumn`, `ProgressColumn`).
8. **Multipage** — `st.navigation` dengan folder `views/`.
9. **Unduhan** — `st.download_button` untuk CSV terfilter dan catatan audit.

---

## Skema Dataset

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pesanan` | teks | ID unik (kecuali baris duplikat) |
| `tanggal` | tanggal | Rentang 2025-01-01 s/d 2025-12-31 |
| `kota` | teks | 8 kota; beberapa kosong (training pembersihan) |
| `kanal` | teks | Online / Offline / Partner |
| `kategori` | teks | Elektronik, Fashion, Rumah Tangga, Kesehatan, Olahraga |
| `produk` | teks | 20 SKU |
| `jumlah` | integer | Unit per pesanan (4 baris berisi 60 unit sebagai outlier) |
| `unit_price` | integer | Harga satuan (Rp) |
| `diskon_pct` | angka | 0–25; beberapa kosong |
| `pendapatan` | integer | Harga × jumlah × (1 − diskon) |
| `biaya` | integer | 58–79% dari pendapatan |
| `profit` | integer | `pendapatan − biaya` |
| `metode_bayar` | teks | Transfer Bank, E-Wallet, Kartu Kredit, COD |
| `status` | teks | Selesai, Dibatalkan, Refund |

---

## Ide Pengembangan Lanjutan

- Tambah filter `metode_bayar` di sidebar Ringkasan.
- Tambah halaman keempat berisi tabel `st.data_editor` untuk anotasi.
- Ganti CSV dengan query SQLite/PostgreSQL yang dibungkus `@st.cache_resource`.
- Tambah grafik peta (Folium/Plotly Mapbox) untuk sebaran kota.
- Tambah pengujian fungsi murni (`apply_filters`, `ringkasan`, `previous_period`) dengan pytest.

---

## Catatan

- Proyek ini tidak memuat kredensial apa pun. Untuk deploy dengan rahasia, gunakan `.streamlit/secrets.toml` yang **tidak di-commit** (lihat `.gitignore`).
- Materi lengkap: halaman modul **Minggu 13 — Dashboard Interaktif Streamlit** di portal perkuliahan.
