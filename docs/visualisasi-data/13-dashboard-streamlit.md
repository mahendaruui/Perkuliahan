# 📘 Modul 13: Pembangunan Dashboard Analitik Interaktif dengan Streamlit

Streamlit mengubah skrip Python biasa menjadi aplikasi web interaktif dalam hitungan menit — tanpa menulis HTML, CSS, atau JavaScript. Pada modul ini kita tidak berhenti pada "grafik bisa tampil", tetapi membangun **dashboard analitik yang benar**: model eksekusi reaktif dipahami, data berat di-cache, tata letak rapi, grafik punya pesan, status aplikasi dikelola, dan hasilnya bisa dibagikan.

::: tip 🛍️ Proyek Praktikum — Dashboard Nusantara Retail
Modul ini dilengkapi proyek runnable di **`praktikum/visualisasi-data/pertemuan-13`**: dashboard 3 halaman berisi filter, KPI dengan periode pembanding, Plotly, tabel terformat, unduhan CSV, *snapshot* `st.session_state`, dan halaman audit kualitas data.

[**⬇️ Unduh ZIP praktikum**](/kode/visualisasi-data/pertemuan-13.zip) · [Lihat folder di GitHub →](https://github.com/mahendaruui/Perkuliahan/tree/main/praktikum/visualisasi-data/pertemuan-13) · [🎙️ Slide Presentasi Bernarasi](/presentasi/pertemuan-13-visualisasi-data)

Semua tampilan aplikasi di bawah adalah **tangkapan layar hasil menjalankan proyek tersebut**, bukan mockup.
:::

---

## 🎯 Capaian Pembelajaran (Sub-CPMK 3)

Setelah mempelajari modul ini, mahasiswa diharapkan mampu:

1. Menjelaskan **model eksekusi top-to-bottom** dan memanfaatkan **`st.session_state`** untuk menyimpan status antar-rerun.
2. Memilih dan memakai **`@st.cache_data`** atau **`@st.cache_resource`** secara tepat untuk mempercepat aplikasi.
3. Merancang tata letak dashboard dengan `st.sidebar`, `st.columns`, `st.tabs`, `st.expander`, `st.form`, dan `st.metric`.
4. Mengintegrasikan grafik interaktif Plotly serta tabel dinamis (`st.dataframe` + `st.column_config`) ke dalam aplikasi.
5. Menyusun aplikasi **multipage** (`st.navigation`) yang terstruktur, aman, dan siap dideploy.
6. Mengevaluasi kualitas dashboard dari sisi performa, aksesibilitas, kejujuran visual, dan etika data.

---

## 🗺️ Peta Materi

```mermaid
flowchart LR
    A["1. Model Reaktif<br/>& Session State"] --> B["2. Caching<br/>cache_data / cache_resource"]
    B --> C["3. Tata Letak<br/>& Komponen UI"]
    C --> D["4. Grafik Plotly<br/>& Tabel Data"]
    D --> E["5. Aplikasi<br/>Multipage"]
    E --> F["6. Studi Kasus<br/>Nusantara Retail"]
    F --> G["7. Performa,<br/>Aksesibilitas, Etika"]
    G --> H["8. Deploy &<br/>Berbagi Aplikasi"]

    style A fill:#eff6ff,stroke:#2563eb,stroke-width:2px
    style B fill:#fef3c7,stroke:#d97706,stroke-width:1px
    style C fill:#ecfdf5,stroke:#10b981,stroke-width:1px
    style D fill:#fdf4ff,stroke:#c084fc,stroke-width:1px
    style E fill:#e0f2fe,stroke:#0284c7,stroke-width:1px
    style F fill:#f8fafc,stroke:#334155,stroke-width:2px
    style G fill:#fee2e2,stroke:#ef4444,stroke-width:1px
    style H fill:#f0fdf4,stroke:#16a34a,stroke-width:2px
```

---

## 1. Model Eksekusi Reaktif & `st.session_state`

### 1.1 Setiap Interaksi = Jalankan Ulang Seluruh Script

Berbeda dengan framework web tradisional yang memanggil *handler* untuk satu komponen, Streamlit mengeksekusi ulang **seluruh script dari baris paling atas** setiap kali pengguna mengubah widget atau memicu tombol.

```mermaid
flowchart TD
    A["👤 <b>1. Interaksi pengguna</b><br/>geser slider, pilih multiselect, klik tombol"] --> B["🔄 <b>2. Rerun otomatis</b><br/>Streamlit menjalankan ulang script dari atas ke bawah"]
    B --> C{"Fungsi dibungkus cache<br/>dan argumennya sama?"}
    C -- "YA" --> D["⚡ <b>3A. Ambil dari cache</b><br/>tanpa komputasi ulang"]
    C -- "TIDAK" --> E["⏳ <b>3B. Hitung lalu simpan ke cache</b><br/>(@st.cache_data / cache_resource)"]
    D --> F["🎨 <b>4. Render ulang UI</b><br/>grafik, tabel, metrik"]
    E --> F
    F --> G["🧠 <b>5. Pertahankan state</b><br/>nilai widget & st.session_state"]
    G -. "interaksi berikutnya" .-> A

    style A fill:#eff6ff,stroke:#2563eb,stroke-width:2px
    style B fill:#f8fafc,stroke:#475569,stroke-width:1px
    style C fill:#fef3c7,stroke:#d97706,stroke-width:1px
    style D fill:#ecfdf5,stroke:#10b981,stroke-width:2px
    style E fill:#fee2e2,stroke:#ef4444,stroke-width:1px
    style F fill:#dbeafe,stroke:#0284c7,stroke-width:2px
    style G fill:#f5f3ff,stroke:#7c3aed,stroke-width:1px
```

**Konsekuensi praktis dari model ini:**

| Hal | Bagaimana Streamlit menanganinya |
| :--- | :--- |
| Nilai widget (`st.slider`, `st.multiselect`, …) | Disimpan otomatis oleh Streamlit, bertahan antar-rerun selama `key` sama |
| Variabel Python biasa (`x = 0`) | **Dibuat ulang** setiap rerun — jangan dipakai untuk menyimpan status |
| Data yang ingin diingat antar-rerun | `st.session_state` |
| Komputasi mahal (baca CSV, query SQL) | Bungkus dengan `@st.cache_data` / `@st.cache_resource` |
| Efek samping (menulis file, memanggil API berbayar) | Jangan dijalankan di luar tombol/event — akan terpanggil setiap rerun |

### 1.2 `st.session_state`: Menyimpan Status Antar-Rerun

`st.session_state` adalah kamus per-sesi pengguna yang bertahan selama tab browser terbuka. Pola aman untuk memberi nilai awal adalah `setdefault` (bukan `=`) agar nilai lama tidak tertimpa setiap rerun:

```python
# Proyek: views/ringkasan.py — menyimpan snapshot KPI ke session state
if st.button("Simpan snapshot", width="stretch", type="primary"):
    st.session_state.setdefault("snapshots", []).append(
        {
            "waktu": datetime.now().strftime("%H:%M:%S"),
            "periode": f"{rentang[0]:%d/%m}–{rentang[1]:%d/%m}",
            "pendapatan": kpi["pendapatan"],
            "profit": kpi["profit"],
            "transaksi": kpi["pesanan"],
        }
    )

riwayat = st.session_state.get("snapshots", [])
if riwayat:
    st.dataframe(pd.DataFrame(riwayat), hide_index=True, width="stretch")
```

Tiga hal penting:

1. **Hanya ada saat ada interaksi/rerun.** Kode di atas berjalan setelah widget dirender; nilai awal dibuat lewat `.get(..., [])` atau `.setdefault(...)`.
2. **Terikat pada sesi browser.** Refresh penuh atau tab baru mengosongkan session state. Untuk data permanen, gunakan database atau file.
3. **Kunci harus konsisten.** Jika memakai `key="filter_kota"` pada widget, baca/tulis lewat `st.session_state["filter_kota"]`.

::: warning ⚠️ Kesalahan umum
- Menyimpan objek besar (misal DataFrame 1 juta baris) di `session_state` per pengguna → RAM server membengkak. Simpan data di cache, bukan di session state.
- Menginisialisasi `st.session_state["hasil"] = []` di luar event → terhapus setiap rerun. Gunakan `.setdefault()`.
:::

---

## 2. Caching: `@st.cache_data` vs `@st.cache_resource`

Komputasi yang sama tidak perlu diulang setiap kali pengguna menggeser slider. Streamlit menyediakan dua dekorator dengan peruntukan berbeda:

| Aspek | `@st.cache_data` | `@st.cache_resource` |
| :--- | :--- | :--- |
| Cocok untuk | DataFrame, array NumPy, dict/list, hasil JSON, output murni | Koneksi DB, model ML, session HTTP, objek non-serializable |
| Cara kerja | Menyalin (pickle) hasil per pemanggilan | Mengembalikan objek yang sama (shared) |
| Aman dimodifikasi? | Ya — setiap pemanggil menerima salinan | **Tidak** — objek dipakai bersama antar-sesi |
| Kunci cache | Argumen fungsi + isi fungsi | Argumen fungsi + isi fungsi |
| Opsi umum | `ttl`, `max_entries`, `show_spinner`, `hash_funcs` | `ttl`, `max_entries`, `show_spinner` |

### 2.1 Contoh Nyata di Proyek

```python
# utils/data.py
@st.cache_data(show_spinner="Memuat dataset penjualan...")
def load_raw(path: str = str(DATA_PATH)) -> pd.DataFrame:
    """Membaca CSV sekali saja; hasilnya disimpan di cache data Streamlit."""
    df = pd.read_csv(path, parse_dates=["tanggal"])
    df["margin_pct"] = (df["profit"] / df["pendapatan"].replace(0, pd.NA)) * 100
    return df
```

Karena `path` sama untuk semua pengguna, CSV hanya dibaca sekali per proses; rerun berikutnya mengambil DataFrame dari cache dalam milidetik. Untuk koneksi database, pola yang tepat adalah:

```python
@st.cache_resource
def get_koneksi():
    # contoh: kredensial dibaca dari st.secrets, tidak ditulis di kode
    return buat_koneksi(st.secrets["database"]["url"])
```

### 2.2 Aturan Caching yang Sehat

- **Argumen harus hashable** dan lengkap. Jika fungsi memakai variabel global yang berubah, hasil cache bisa basi — masukkan variabel itu sebagai argumen.
- **Jangan mutasi hasil `cache_data`** lalu berharap cache berubah; setiap pemanggil menerima salinan.
- **Jangan simpan rahasia di cache** yang dapat bocor ke log atau dropdown debug.
- **Batasi umur cache** untuk data yang sering berubah: `@st.cache_data(ttl=600)` (detik).
- **Bersihkan saat perlu:** `load_raw.clear()` atau `st.cache_data.clear()` setelah upload data baru.

::: tip 💡 Uji apakah caching bekerja
Tampilkan waktu pemuatan di sidebar (`st.caption(f"Data dimuat {waktu:.2f} dtk")`) atau nyalakan `show_spinner`. Saat filter diubah, spinner "Memuat dataset" tidak boleh muncul lagi karena data sudah di cache.
:::

---

## 3. Tata Letak & Komponen Antarmuka

Dashboard yang baik punya **hierarki**: filter di satu tempat, angka kunci di atas, detail di bawah, dan ekspor mudah ditemukan. Streamlit menyediakan blok bangunan berikut:

| Komponen | Fungsi | Catatan desain |
| :--- | :--- | :--- |
| `st.sidebar` | Area kontrol & navigasi | Kelompokkan filter dengan `st.divider()` dan `st.caption()` |
| `st.columns(n)` | Baris kartu/grafik berdampingan | Maksimal 3–5 Kolom; di layar sempit otomatis menumpuk |
| `st.metric` | Angka KPI + delta | Selalu sebutkan satuan dan periode pembanding |
| `st.tabs` | Memisahkan topik analisis | Semua tab dieksekusi; jangan taruh debug di dalam tab |
| `st.container(border=True)` | Kartu/wadah | Cocok membungkus KPI atau form |
| `st.expander` | Detail opsional | Untuk metodologi, catatan, tabel pendukung |
| `st.form` | Mengelompokkan input | Hanya kirim saat tombol submit → hemat rerun |
| `st.popover` | Menu/detail ringkas | Alternatif expander untuk aksi |
| `st.navigation` | Navigasi multipage | Lihat Bagian 5 |

### 3.1 Pola Tata Letak Dashboard

```mermaid
flowchart TD
    Config["⚙️ <b>app.py</b><br/>set_page_config(layout='wide') + st.navigation"]
    --> Sidebar["🔍 <b>Sidebar</b><br/>Periode, Kota, Kanal, Kategori, Toggle status<br/>+ tombol & riwayat Snapshot"]
    --> Header["🏷️ <b>Header</b><br/>Kicker, judul, ringkasan periode"]
    --> KPI["📊 <b>5 Kartu KPI (st.columns + st.metric)</b><br/>Pendapatan · Profit · Margin · Transaksi · AOV<br/>delta vs periode sebelumnya"]
    --> Tabs["🗂️ <b>st.tabs</b>"]
    Tabs --> T1["📈 Tren<br/>mingguan + harian halus"]
    Tabs --> T2["🏷️ Kategori & Produk<br/>bar + treemap + tabel"]
    Tabs --> T3["🧭 Kanal<br/>donut + stacked bar"]
    Tabs --> T4["📑 Data<br/>tabel + unduh CSV"]

    style Config fill:#f8fafc,stroke:#334155,stroke-width:2px
    style Sidebar fill:#eff6ff,stroke:#2563eb,stroke-width:1px
    style Header fill:#f8fafc,stroke:#475569,stroke-width:1px
    style KPI fill:#fdf4ff,stroke:#c084fc,stroke-width:1px
    style Tabs fill:#ecfdf5,stroke:#10b981,stroke-width:1px
    style T1 fill:#ffffff,stroke:#94a3b8
    style T2 fill:#ffffff,stroke:#94a3b8
    style T3 fill:#ffffff,stroke:#94a3b8
    style T4 fill:#ffffff,stroke:#94a3b8
```

### 3.2 `st.metric` dan Delta yang Jujur

Delta pada kartu KPI harus punya **pembanding yang setara**. Di proyek, periode aktif dibandingkan dengan periode sebelumnya yang panjangnya sama:

```python
# utils/data.py
def previous_period(periode: tuple) -> tuple:
    """Periode pembanding dengan panjang hari yang sama, tepat sebelum periode aktif."""
    mulai, selesai = (pd.Timestamp(x) for x in periode)
    panjang = (selesai - mulai).days + 1
    selesai_prev = mulai - pd.Timedelta(days=1)
    mulai_prev = selesai_prev - pd.Timedelta(days=panjang - 1)
    return mulai_prev.date(), selesai_prev.date()
```

```python
# views/ringkasan.py — delta dihitung, bukan di-hardcode
d_rev = persen_perubahan(kpi["pendapatan"], kpi_prev["pendapatan"]) if ada_pembanding else None
d_profit = persen_perubahan(kpi["profit"], kpi_prev["profit"]) if ada_pembanding else None
d_margin = (kpi["margin"] - kpi_prev["margin"]) if ada_pembanding else None

def _delta(nilai: float | None) -> str | None:
    return None if nilai is None else persen(nilai)

k1, k2, k3, k4, k5 = st.columns(5)
k1.metric("Pendapatan", rupiah(kpi["pendapatan"]), _delta(d_rev))
k2.metric("Profit", rupiah(kpi["profit"]), _delta(d_profit))
k3.metric(
    "Margin",
    f"{kpi['margin']:.1f}%".replace(".", ","),
    None if d_margin is None else f"{d_margin:+.1f} pp".replace(".", ","),
)
k4.metric("Transaksi", angka(kpi["pesanan"]), _delta(d_order))
k5.metric("Nilai order rata-rata", rupiah(kpi["aov"]), _delta(d_aov))
```

Perhatikan tiga detail yang sering terlewat mahasiswa:

- **Jangan menulis `delta="+14.2% YoY"` manual** — itu bukan data, melainkan kebohongan visual.
- **Margin dibandingkan dalam poin persentase (pp)**, bukan persen relatif.
- **Jika pembanding tidak ada, kirim `None`**, jangan string `"—"` (Streamlit akan menampilkan panah dengan tanda pisah yang menyesatkan).

### 3.3 `st.form`: Banyak Input, Satu Rerun

Form mengumpulkan beberapa widget dan hanya memicu rerun saat tombol submit diklik — ideal untuk input yang mahal atau berpasangan:

```python
with st.form("form_audit", clear_on_submit=True):
    kol1, kol2 = st.columns([2, 1])
    catatan = kol1.text_input("Temuan", placeholder="Contoh: 7 duplikat dari ekspor ulang 18 Des")
    tingkat = kol2.select_slider("Tingkat", options=["Info", "Perlu dicek", "Kritis"], value="Perlu dicek")
    kirim = st.form_submit_button("Simpan catatan", type="primary")

if kirim and catatan.strip():
    st.session_state.setdefault("audit_notes", []).append(
        {"waktu": datetime.now().strftime("%d/%m/%Y %H:%M"), "temuan": catatan.strip(), "tingkat": tingkat}
    )
```

::: tip 🧭 Sidebar vs Form
Filter eksploratif (multiselect, tanggal) lebih nyaman **tanpa form** karena pengguna ingin melihat grafik berubah langsung. Form cocok untuk input yang harus lengkap sebelum diproses — misalnya menambah catatan, mengirim survei, atau filter lanjutan yang berat.
:::

---

## 4. Grafik Interaktif & Tabel Data

### 4.1 Grafik Plotly yang Konsisten

Daripada menyalin `update_layout` di setiap grafik, proyek memusatkan gaya di satu helper (`utils/charts.py`):

```python
def _rapikan(fig: go.Figure, judul: str | None = None, tinggi: int = 340) -> go.Figure:
    tanpa_legenda = fig.layout.showlegend is False
    fig.update_layout(
        template="plotly_white",
        height=tinggi,
        margin=dict(l=8, r=8, t=52 if judul else 12, b=8 if tanpa_legenda else 62),
        font=dict(family=FONT, size=12, color="#374151"),
        colorway=PALETTE,
        legend=dict(orientation="h", yanchor="top", y=-0.2, xanchor="center", x=0.5, title=None),
    )
    if judul:
        fig.update_layout(title=dict(text=judul, x=0, xanchor="left", y=0.97, yanchor="top"))
    return fig
```

Prinsip yang dipakai:

1. **Satu palet untuk satu makna.** Kanal, kategori, dan metrik memakai urutan warna yang sama di semua halaman.
2. **Judul menyatakan isi, bukan "Grafik 1".** Contoh: *"Tren pendapatan & profit mingguan"*.
3. **Legenda diletakkan konsisten** agar tidak menabrak judul atau data.
4. **Format sumbu menyebut satuan** (`Rp`, `unit`, `%`) dan tick tidak penuh angka nol.
5. **`width="stretch"`** (Streamlit ≥ 1.49) atau `use_container_width=True` agar grafik mengikuti lebar kolom.

Beberapa jenis grafik yang dipakai di proyek:

| Pertanyaan analitis | Grafik | Kenapa |
| :--- | :--- | :--- |
| Bagaimana tren naik/turun? | Line + marker + rata-rata bergerak 7 hari | Tren terlihat, derau harian tetap tersedia |
| Kategori mana penyumbang terbesar? | Horizontal bar berurut | Mudah membandingkan panjang batang |
| Bagaimana komposisi sampai level SKU? | Treemap | Menunjukkan hierarki kategori → produk |
| Seberapa merata kanal? | Donut | Cocok untuk 3 kategori |
| Produk mana yang "bintang"? | Scatter volume vs pendapatan (ukuran = profit) | Menunjukkan dua dimensi sekaligus |
| Apakah ada data aneh? | Box plot jumlah unit | Titik ekstrem langsung terlihat |

### 4.2 Tabel Interaktif dengan `column_config`

`st.dataframe` menerima `column_config` untuk memformat angka, tanggal, dan bar progres — tanpa mengubah data aslinya:

```python
st.dataframe(
    produk.sort_values("pendapatan", ascending=False),
    hide_index=True,
    width="stretch",
    column_config={
        "produk": "Produk",
        "transaksi": st.column_config.NumberColumn("Trx", format="%d"),
        "pendapatan": st.column_config.NumberColumn("Pendapatan", format="Rp %,d"),
        "profit": st.column_config.NumberColumn("Profit", format="Rp %,d"),
        "margin_%": st.column_config.NumberColumn("Margin", format="%.1f%%"),
        "kontribusi_%": st.column_config.ProgressColumn(
            "Kontribusi", min_value=0, max_value=100, format="%.1f%%"
        ),
    },
)
```

Format `"Rp %,d"` memakai aturan `sprintf-js` (didukung Streamlit): awalan/sufiks bebas, `%,d` memberi pemisah ribuan. Untuk tanggal, gunakan `st.column_config.DateColumn("Tanggal", format="DD MMM YYYY")`.

### 4.3 Ekspor Data yang Sudah Terfilter

Pengguna bisnis jarang berhenti di grafik — mereka ingin mengunduh angka. Simpan DataFrame yang **sama** dengan yang sedang dilihat, lalu sediakan tombol unduh:

```python
st.download_button(
    "⬇️ Unduh CSV terfilter",
    data=df[kolom].to_csv(index=False).encode("utf-8"),
    file_name="nusantara_retail_terfilter.csv",
    mime="text/csv",
)
```

::: warning ⚠️ Jangan mengunduh data yang tidak ditampilkan
Pastikan CSV memakai `df` yang sudah difilter dan (jika itu keputusan bisnis) hanya pesanan selesai. Mengekspor data mentah berisi pesanan batal/refund yang tidak terlihat di grafik akan membingungkan penerima laporan.
:::

---

## 5. Aplikasi Multipage & Struktur Proyek

### 5.1 Dua Gaya Multipage

| Pendekatan | Cara kerja | Kapan dipilih |
| :--- | :--- | :--- |
| Folder `pages/` (klasik) | Streamlit otomatis membuat daftar halaman dari nama file | Cepat, prototipe, penamaan file sudah jelas |
| **`st.navigation` + `st.Page`** (modern) | Navigasi didefinisikan di kode; folder bebas (`views/`) | Direkomendasikan — label/ikon rapi, kontrol urutan, mudah dikembangkan |

Proyek memakai pendekatan modern. Semua konfigurasi aplikasi ada di **satu** tempat (`app.py`):

```python
import streamlit as st
from utils.ui import inject_css

st.set_page_config(
    page_title="Nusantara Retail · Dashboard",
    page_icon="🛍️",
    layout="wide",
    initial_sidebar_state="expanded",
)
inject_css()

navigasi = st.navigation(
    [
        st.Page("views/ringkasan.py", title="Ringkasan Eksekutif", icon="📊", default=True),
        st.Page("views/analitik_produk.py", title="Analitik Produk", icon="📈"),
        st.Page("views/kualitas_data.py", title="Kualitas Data", icon="🧪"),
    ],
    position="sidebar",
)
navigasi.run()
```

Fitur yang bagus dari `st.navigation`: setiap halaman menjadi **URL sendiri**, sehingga tautan langsung ke halaman tertentu bisa dibagikan.

### 5.2 Struktur Proyek yang Mudah Dirawat

```text
praktikum/visualisasi-data/pertemuan-13/
├── app.py                     # Entry point: config + st.navigation
├── views/
│   ├── ringkasan.py           # Halaman utama (KPI, tren, kategori, kanal, tabel)
│   ├── analitik_produk.py     # Produk teratas, scatter, tabel keputusan
│   └── kualitas_data.py       # Audit kualitas data + catatan
├── utils/
│   ├── data.py                # Loader @st.cache_data, filter, KPI, periode pembanding
│   ├── charts.py              # Grafik Plotly bergaya konsisten
│   └── ui.py                  # Format rupiah, header, CSS kecil
├── data/
│   └── penjualan_retail_2025.csv
├── scripts/
│   └── make_dataset.py        # Generator dataset deterministik
├── .streamlit/
│   └── config.toml            # Tema aplikasi
├── requirements.txt
└── README.md
```

Pemisahan `views/` (tampilan), `utils/data.py` (logika data murni), dan `utils/charts.py` (visual) membuat fungsi dapat diuji tanpa menjalankan Streamlit. Contohnya `apply_filters()` dan `ringkasan()` di proyek adalah fungsi biasa yang menerima DataFrame dan mengembalikan hasil — mudah dituliskan unit test-nya.

### 5.3 Konfigurasi Tema & Dependency

`.streamlit/config.toml` mengatur warna tanpa CSS:

```toml
[theme]
base = "light"
primaryColor = "#0f766e"
backgroundColor = "#fbfaf7"
secondaryBackgroundColor = "#f1efe8"
textColor = "#1f2933"
font = "sans serif"

[server]
headless = true
runOnSave = true

[browser]
gatherUsageStats = false
```

`requirements.txt` sebaiknya memakai rentang versi, bukan versi paling baru tanpa batas:

```text
streamlit>=1.40,<2
pandas>=2.2,<4
numpy>=1.26,<3
plotly>=5.20,<8
```

### 5.4 Menangani Kondisi Kosong

Dashboard harus tetap jelas saat filter menghasilkan nol baris atau pengguna mengosongkan multiselect. Proyek memakai helper `kosong()` yang menampilkan `st.warning` lalu `st.stop()`:

```python
if not (kota and kanal and kategori):
    kosong("Pilih minimal satu kota, kanal, dan kategori agar dashboard bisa dihitung.")

df = apply_filters(sales_only(df_raw, hanya_selesai), rentang, kota, kanal, kategori)
if df.empty:
    kosong("Tidak ada transaksi pada kombinasi filter ini. Coba perluas periode atau pilihan kategori.")
```

Tanpa penjagaan ini, grafik akan error atau (lebih buruk) menampilkan KPI nol yang terlihat seperti penjualan benar-benar nol.

---

## 6. Studi Kasus: Dashboard Nusantara Retail

### 6.1 Dataset Simulasi

Proyek memakai dataset simulasi **4.964 baris** transaksi ritel tahun 2025 dengan skema:

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pesanan` | teks | ID unik (ada 7 baris duplikat dari ekspor ganda) |
| `tanggal` | tanggal | 2025-01-01 s/d 2025-12-31 |
| `kota` | teks | 8 kota; 9 baris kosong |
| `kanal` | teks | Online, Offline, Partner |
| `kategori` | teks | Elektronik, Fashion, Rumah Tangga, Kesehatan, Olahraga |
| `produk` | teks | 20 SKU |
| `jumlah` | integer | Unit per pesanan; 4 baris berisi 60 unit (outlier) |
| `unit_price` | integer | Harga satuan (Rp) |
| `diskon_pct` | angka | 0–25%; 5 baris kosong |
| `pendapatan` | integer | Harga × jumlah × (1 − diskon) |
| `biaya` | integer | 58–79% dari pendapatan |
| `profit` | integer | `pendapatan − biaya` |
| `metode_bayar` | teks | Transfer Bank, E-Wallet, Kartu Kredit, COD |
| `status` | teks | Selesai, Dibatalkan, Refund |

Dataset sengaja diberi masalah terkontrol agar halaman **Kualitas Data** punya bahan nyata. Tidak ada data pelanggan asli di proyek ini — ini penting untuk etika dan keamanan praktikum.

### 6.2 Menjalankan Proyek

```bash
cd praktikum/visualisasi-data/pertemuan-13

python3 -m venv .venv
source .venv/bin/activate            # Windows: .venv\Scripts\activate

pip install -r requirements.txt
streamlit run app.py
```

Buka `http://localhost:8501`. Jika perlu membuat ulang dataset secara deterministik:

```bash
python scripts/make_dataset.py
```

### 6.3 Hasil: Halaman Ringkasan Eksekutif

![Dashboard Nusantara Retail — halaman Ringkasan Eksekutif dengan sidebar filter, lima kartu KPI, dan grafik tren](/img/visualisasi-data/p13/ringkasan.png)

*Halaman utama: sidebar berisi filter periode/kota/kanal/kategori, toggle status pesanan, dan Snapshot KPI. Kartu KPI menampilkan delta terhadap periode pembanding (29 Des 2024 – 30 Jun 2025).*

Perhatikan bahwa periode default adalah **semester II 2025 (1 Jul – 31 Des)**, sehingga periode pembanding (semester I) tersedia dan delta bermakna. Jika pengguna memilih seluruh tahun 2025, tidak ada data 2024 di dataset dan delta otomatis disembunyikan.

### 6.4 Hasil: Tab Kategori & Produk

![Tab Kategori dan Produk menampilkan bar pendapatan per kategori, treemap komposisi produk, dan tabel margin](/img/visualisasi-data/p13/kategori.png)

*Bar horizontal untuk peringkat kategori, treemap untuk komposisi kategori → produk, dan tabel dengan format rupiah serta persen margin.*

### 6.5 Hasil: Tab Kanal

![Tab Kanal menampilkan donut kontribusi kanal, stacked bar kategori × kanal, dan tabel kanal × metode pembayaran](/img/visualisasi-data/p13/kanal.png)

*Donut kontribusi kanal, stacked bar kategori × kanal, serta tabel silang kanal dan metode pembayaran.*

### 6.6 Hasil: Halaman Analitik Produk

![Halaman Analitik Produk menampilkan slider top-N, bar produk teratas, scatter volume vs pendapatan, dan tabel keputusan](/img/visualisasi-data/p13/analitik-produk.png)

*Halaman kedua: slider jumlah produk teratas dan pilihan metrik (Pendapatan/Profit/Unit) disimpan otomatis di `session_state`; scatter membantu menemukan produk bintang (volume tinggi dan nilai tinggi).*

### 6.7 Hasil: Halaman Kualitas Data

![Halaman Kualitas Data menampilkan empat kartu ringkasan temuan, tabel sel kosong per kolom, dan grafik bar sel kosong](/img/visualisasi-data/p13/kualitas-data.png)

*Halaman ketiga: ringkasan temuan (4.964 baris, 7 duplikat, 20 sel kosong, 4 pesanan > 20 unit), tabel sel kosong per kolom, dan grafik pendukung.*

![Halaman Kualitas Data bagian aturan validitas dan form catatan audit yang menampilkan catatan tersimpan di session state](/img/visualisasi-data/p13/kualitas-audit.png)

*Aturan validitas (5 dari 6 lulus — aturan diskon gagal karena 5 sel kosong) dan form catatan audit yang hasilnya tersimpan di `st.session_state`.*

### 6.8 Yang Perlu Dicoba

| Coba ini di aplikasi | Konsep yang terlihat |
| :--- | :--- |
| Geser periode ke 1 Jan – 31 Mar 2025 | Delta hilang karena tidak ada data pembanding; `ada_pembanding` bekerja |
| Matikan toggle "Hitung hanya pesanan selesai" | KPI dan tabel berubah; filter status memengaruhi semua tab |
| Kosongkan semua multiselect Kota | Pesan peringatan ramah, bukan error Python |
| Klik **Simpan snapshot** beberapa kali | Daftar snapshot tersimpan di `st.session_state` meski filter diubah |
| Klik **Unduh CSV terfilter** di tab Data | Ekspor mengikuti filter aktif, bukan seluruh dataset |
| Di Kualitas Data: isi form lalu kirim | Form tidak memicu rerun saat mengetik; catatan baru muncul setelah submit |
| Pindah halaman lewat navigasi sidebar | URL berubah dan setiap halaman memakai dataset yang sama dari cache |

---

## 7. Performa, Aksesibilitas, Etika & Keamanan

### 7.1 Checklist Dashboard yang Bertanggung Jawab

| Area | Praktik baik | Anti-pola yang harus dihindari |
| :--- | :--- | :--- |
| **Performa** | Cache data berat, filter sebelum agregasi, pilih kolom yang perlu | Membaca ulang CSV/query DB setiap rerun; memuat jutaan baris ke session state |
| **Kejujuran visual** | Sumbu Y mulai dari 0 untuk bar, sebut satuan & pembanding | Memotong sumbu Y untuk membuat tren terlihat dramatis; label "naik 200%" tanpa konteks |
| **Aksesibilitas** | Kontras cukup, jangan mengandalkan warna saja, judul bermakna | Merah/hijau tanpa label; grafik tanpa judul atau satuan |
| **Bahasa** | Istilah konsisten, satuan jelas, angka terformat | Mencampur "revenue"/"omzet"/"pendapatan" untuk hal berbeda |
| **Privasi & etika** | Data sintetis/agregat, tanpa PII, anonimkan bila perlu | Menampilkan nama, email, NIM, atau nomor HP di tabel dashboard publik |
| **Keamanan** | Rahasia di `st.secrets`/environment, `.gitignore` | Menulis API key, password DB, atau token di kode/`app.py` yang di-commit |
| **Kondisi kosong** | Pesan jelas + saran tindakan | Halaman error, grafik kosong tanpa penjelasan |

### 7.2 Etika Data di Dashboard

Dashboard memindahkan data ke layar banyak orang, sehingga keputusan kecil punya dampak:

1. **Minimalisasi data** — tampilkan hanya kolom yang dibutuhkan keputusan.
2. **Agregasi untuk data sensitif** — jika data harus dibagikan publik, pakai agregat (per kota, per kategori), bukan baris individu.
3. **Sumber & keterbatasan** — cantumkan asal data, rentang waktu, dan apakah data simulasi (seperti caption di proyek ini).
4. **Tidak ada klaim kausal** — grafik korelasi bukan bukti sebab-akibat. Tulis "berhubungan dengan", bukan "menyebabkan".
5. **Rahasia tidak boleh ikut tampil** — pesan error, log, dan tabel debug sering bocor tanpa disadari.

::: danger 🚫 Jangan pernah menampilkan di dashboard publik
Kredensial database, API key, token akses, connection string, NIK/email/nomor telepon pelanggan, atau data keuangan yang bersifat rahasia. Jika butuh akses, gunakan `st.secrets` di server dan tampilkan hasil agregat saja.
:::

---

## 8. Deployment

### 8.1 Streamlit Community Cloud (Gratis)

1. Dorong proyek ke repositori GitHub publik (pastikan `.venv/`, data rahasia, dan `.streamlit/secrets.toml` masuk `.gitignore`).
2. Pastikan `requirements.txt` lengkap dan `app.py` berada di root proyek (atau tentukan path-nya).
3. Buka [share.streamlit.io](https://share.streamlit.io), hubungkan akun GitHub, pilih repo & branch, lalu isi *Main file path* `praktikum/visualisasi-data/pertemuan-13/app.py` jika repo berisi banyak proyek.
4. Klik **Deploy** dan tunggu build selesai.

### 8.2 Rahasia & Konfigurasi

Jangan menaruh kredensial di kode. Untuk kebutuhan lokal, buat `.streamlit/secrets.toml` (tidak di-commit):

```toml
# .streamlit/secrets.toml — CONTOH STRUKTUR SAJA, jangan di-commit
[database]
url = "postgresql://user:password@host:5432/db"
```

Di kode, baca lewat `st.secrets`:

```python
@st.cache_resource
def get_koneksi():
    return buat_koneksi(st.secrets["database"]["url"])
```

Di Community Cloud, isi nilai yang sama melalui menu **Settings → Secrets**.

### 8.3 Checklist Sebelum Membagikan Tautan

- [ ] `streamlit run app.py` berjalan dari folder bersih setelah `pip install -r requirements.txt`.
- [ ] `.gitignore` memuat `.venv/`, `__pycache__/`, `.streamlit/secrets.toml`.
- [ ] Tidak ada kredensial, token, atau data pribadi di kode dan dataset.
- [ ] Filter ekstrem (kosong, satu hari, semua kota) tidak menimbulkan error.
- [ ] Nama halaman, judul grafik, dan satuan konsisten.
- [ ] Data di-cache dan aplikasi terasa responsif saat filter diubah.
- [ ] README menjelaskan cara menjalankan dan sumber data.

---

## 🧪 Lab Praktikum

### Lab 1 — Menjalankan & Membaca Proyek

Jalankan proyek sesuai Bagian 6.2, lalu jawab pertanyaan berikut:

1. Mengapa spinner "Memuat dataset penjualan..." tidak muncul lagi saat filter kota diubah?
2. Jika toggle "Hitung hanya pesanan selesai" dimatikan, apa yang berubah pada KPI dan tabel? Jelaskan baris kode yang menyebabkan perubahan itu.
3. Mengapa delta KPI hilang ketika periode dimulai 1 Januari 2025?
4. Di halaman Kualitas Data, mengapa aturan "Diskon 0–100% dan tidak kosong" gagal sementara aturan lain lulus?
5. Apa yang terjadi jika halaman di-refresh penuh setelah menyimpan snapshot? Mengapa?

::: details ✅ Kunci jawaban
1. Karena `load_raw()` dibungkus `@st.cache_data`; argumen `path` tidak berubah sehingga hasil diambil dari cache.
2. `sales_only(df_raw, hanya_selesai)` tidak lagi menyaring `status == "Selesai"`, sehingga pesanan Dibatalkan/Refund ikut dihitung di seluruh KPI, grafik, dan tabel.
3. `previous_period()` menghitung periode sebelum 1 Januari 2025, sedangkan dataset hanya berisi tahun 2025 → `df_prev.empty` → `ada_pembanding` bernilai `False`.
4. Ada 5 sel kosong di `diskon_pct`; aturan mensyaratkan `notna()` dan rentang 0–100.
5. Snapshot hilang. `st.session_state` hanya bertahan selama sesi tab browser; refresh penuh membuat sesi baru.
:::

### Lab 2 — Menambah Filter Metode Pembayaran

Tambahkan filter `metode_bayar` di sidebar Ringkasan Eksekutif.

1. Di `views/ringkasan.py`, buat multiselect baru dengan default semua metode.
2. Tambahkan parameter ke `apply_filters()` di `utils/data.py` (ingat: filter kota/kanal/kategori sudah ada di sana).
3. Pastikan `df_prev` juga ikut terfilter agar delta tetap setara.
4. Uji: pilih hanya "E-Wallet", lalu bandingkan KPI dengan sebelum perubahan.

::: details 💡 Petunjuk implementasi
```python
metode = st.multiselect("Metode bayar", daftar_metode, default=daftar_metode)
# lalu di apply_filters(...): tambahkan syarat df["metode_bayar"].isin(metode)
```
Jangan lupa memperbarui semua pemanggilan `apply_filters` di halaman lain (atau beri nilai default agar kompatibel).
:::

### Lab 3 — Halaman Baru: Sebaran per Kota

Buat halaman `views/sebaran_kota.py` dan daftarkan di `app.py`.

- Muat data dengan `load_raw()`, saring dengan `sales_only()`.
- Tampilkan KPI singkat (jumlah kota, kota pendapatan tertinggi).
- Buat grafik batang horizontal pendapatan per kota (urut menurun) memakai helper di `utils/charts.py`.
- Tambahkan tabel pendapatan per kota **dan kanal**.
- Tata letak wajib memakai `st.columns` atau `st.tabs` serta kondisi kosong yang ramah.

### Lab 4 — Form Filter Lanjutan

Di sidebar Ringkasan, buat `st.form` berisi dua multiselect (Kota dan Kategori) plus tombol "Terapkan filter". Diskusikan:

- Apa keuntungannya untuk performa?
- Kapan pendekatan form justru menurunkan pengalaman pengguna?

Tantangan: simpan pilihan form yang sudah diterapkan di `st.session_state` agar kesepakatan filter tidak hilang saat rerun lain (misalnya tombol snapshot).

### Lab 5 — Deploy & Uji

Deploy proyek ke Streamlit Community Cloud (atau jalankan di server kampus), lalu uji checklist Bagian 8.3. Catat URL hasil deploy untuk laporan tugas.

---

## 📝 Tugas Praktikum 13

### Tugas Individu/Kelompok (3–4 orang)

Bangun **dashboard analitik multipage bertema bebas** (pendidikan, kesehatan, lingkungan, transportasi, atau bisnis) menggunakan Streamlit dengan ketentuan:

1. **Sumber data**: dataset publik (misal BPS, Kaggle yang berlisensi, atau dataset simulasi buatan sendiri). Jangan memuat data pribadi yang dapat diidentifikasi. Cantumkan sumber di halaman/dashboard dan README.
2. **Minimal 3 halaman** lewat `st.navigation` (atau folder `pages/`):
   - Halaman ringkasan dengan filter, minimal 4 KPI (`st.metric`), dan minimal 2 grafik Plotly.
   - Halaman eksplorasi dengan tabel berformat (`column_config`) dan tombol unduh CSV.
   - Halaman metodologi/kualitas data.
3. **Caching wajib**: minimal satu fungsi berat dibungkus `@st.cache_data`; tunjukkan bukti di README/penjelasan.
4. **State wajib**: minimal satu penggunaan `st.session_state` (misal bookmark/bandingkan pilihan) dan satu `st.form`.
5. **Struktur rapi**: pisahkan `app.py`, `views/`, `utils/`, data, `requirements.txt`, dan README.
6. **Aman**: tidak ada kredensial/token/data pribadi di repo. Jangan sertakan `.venv` dan `secrets.toml`.
7. **Deploy**: kirim tautan aplikasi live (Streamlit Community Cloud atau server lain) + tautan repositori.

### Rubrik Penilaian (100 poin)

| Kriteria | Bobot | Indikator lulus penuh |
| :--- | :---: | :--- |
| Fungsionalitas & multipage | 25 | Semua halaman berjalan, navigasi benar, tidak ada error saat filter ekstrem |
| Pemahaman reaktif & caching | 20 | Cache tepat guna, `session_state` dipakai benar, form tidak memicu rerun berlebihan |
| Kualitas visualisasi | 20 | Grafik sesuai pertanyaan, berjudul, satuan jelas, palet konsisten, delta/pembanding jujur |
| Struktur kode & keterbacaan | 15 | Pemisahan logika/tampilan, fungsi murni, penamaan jelas, README lengkap |
| Aksesibilitas, etika & keamanan | 10 | Tanpa PII/rahasia, kontras baik, pesan kosong ramah, sumber data dicantumkan |
| Deploy & kelengkapan | 10 | Tautan live berfungsi dan persyaratan administrasi lengkap |

::: tip 📌 Pengumpulan
Kumpulkan tautan repo GitHub publik, tautan aplikasi live, dan README yang memuat: sumber data, cara menjalankan lokal, daftar halaman, serta penjelasan singkat bagian mana yang memakai caching dan `session_state`.
:::

---

## ✅ Rangkuman

::: tip 💡 Rangkuman Konsep Kunci
1. **Model top-to-bottom:** setiap interaksi menjalankan ulang script. Simpan status di `st.session_state`, komputasi berat di cache.
2. **Dua cache berbeda:** `@st.cache_data` untuk data (disalin aman), `@st.cache_resource` untuk objek bersama seperti koneksi/model.
3. **Tata letak bernavigasi:** filter di sidebar, KPI di atas dengan delta yang jujur, detail dalam `st.tabs` dan `st.expander`, input berkelompok di `st.form`.
4. **Grafik & tabel:** Plotly dengan gaya konsisten, judul yang menyampaikan pesan, `st.column_config` untuk format angka, dan `st.download_button` untuk ekspor terfilter.
5. **Multipage terstruktur:** `st.navigation` + folder `views/`, logika data dipisah dari tampilan.
6. **Tanggung jawab:** jangan tampilkan rahasia/PII, jangan memanipulasi sumbu, cantumkan sumber dan keterbatasan data.
:::

---

## 📚 Referensi

- Streamlit Docs — *Main concepts*, *Session State*, *Caching*, *st.navigation*: <https://docs.streamlit.io/>
- Streamlit Docs — *Dataframes & column configuration*: <https://docs.streamlit.io/develop/concepts/architecture/dataframes>
- Plotly Python Open Source Graphing Library: <https://plotly.com/python/>
- Pandas — *Resampling* dan *groupby*: <https://pandas.pydata.org/docs/user_guide/>
- Streamlit Community Cloud: <https://share.streamlit.io/>
- Knaflic, C. N. (2015). *Storytelling with Data*. Wiley. (pemilihan grafik & kejujuran visual)
- Tufte, E. R. (2001). *The Visual Display of Quantitative Information*. Graphics Press. (data-ink & integritas grafis)
- Proyek praktikum: `praktikum/visualisasi-data/pertemuan-13` · ZIP: [unduh](/kode/visualisasi-data/pertemuan-13.zip)
