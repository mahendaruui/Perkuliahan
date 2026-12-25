# 📝 Paket Soal Visualisasi Data (IFR309): 5 Teori & 5 Praktik

| Komponen | Keterangan |
| :--- | :--- |
| **Mata Kuliah** | Visualisasi Data (`IFR309`) — 3 SKS (2 SKS Teori / 1 SKS Praktikum) |
| **Program Studi** | S-1 Informatika, Fakultas Sains dan Teknologi, Universitas Ubudiyah Indonesia |
| **Dosen Pengampu** | Mahendar Dwi Payana, S.ST., M.T. |
| **Cakupan Materi** | Pertemuan 1–14: persepsi visual & Gestalt, Tufte & Munzner, Pandas EDA, Matplotlib, Seaborn, multivariat, Plotly, Folium, deret waktu, AI/ML, Streamlit, dan Data Storytelling |
| **Jumlah Soal** | 10 butir: **5 soal teori (40 poin)** + **5 soal praktik (60 poin)** |
| **Total Skor** | **100 poin** |
| **Estimasi Waktu** | Teori 60 menit · Praktik 120 menit |
| **Sifat** | Teori: tutup buku · Praktik: di lab, boleh membuka dokumentasi resmi |

::: warning 📌 Petunjuk Umum
1. Tulis identitas (nama, NIM, kelas) di bagian atas lembar jawaban.
2. Jawab soal teori dengan kalimat sendiri; jawaban yang setara secara konsep tetap dinilai benar.
3. Soal praktik dikerjakan dengan Python 3.10+ (`pandas`, `numpy`, `matplotlib`, `seaborn`, `plotly`, `folium`, `streamlit`). Kumpulkan **kode, keluaran, dan interpretasi singkat** dalam notebook `.ipynb` atau skrip `.py` beserta gambar/tangkapan layar.
4. Boleh memakai data simulasi. **Jangan** memuat data pribadi, data rahasia, token API, atau kata sandi di dalam kode, grafik, maupun tangkapan layar.
5. Kunci jawaban dan pedoman penskoran berada di bagian akhir berkas ini. Dosen dapat memisahkan bagian tersebut sebelum soal dibagikan.
:::

## 🧭 Ringkasan Penilaian

| Bagian | Nomor Soal | Bentuk | Bobot |
| :---: | :---: | :--- | :---: |
| **A. Teori** | 1–5 | Analisis kasus, hitungan, dan konsep | 5 × 8 = **40 poin** |
| **B. Praktik** | 6–10 | Kode Python, grafik, peta, dashboard, dan narasi | 5 × 12 = **60 poin** |
| | | **Total** | **100 poin** |

---

## 📚 Bagian A — Soal Teori (40 Poin)

> Jawablah kelima soal berikut. Setiap soal bernilai **8 poin** dengan rincian poin pada tiap butir.

### Soal 1 — Persepsi Visual, Gestalt, dan Warna (8 poin)

Dashboard **"Kinerja Layanan Rumah Sakit"** menampilkan perbandingan rata-rata waktu tunggu enam poli sebagai **pie chart 3D**. Status capaian ditandai warna **hijau** untuk "memenuhi target" dan **merah** untuk "tidak memenuhi target". Setiap irisan diberi label angka empat desimal, garis kisi tebal, dan bayangan 3D. Legenda diletakkan di kanan bawah, jauh dari grafik.

**a. (2 poin)** Jelaskan dua alasan mengapa desain tersebut membebani memori kerja audiens. Kaitkan jawaban dengan beban kognitif *extraneous* dan atribut pra-atentif.

**b. (3 poin)** Sebutkan **tiga hukum Gestalt** yang berbeda, lalu untuk masing-masing berikan satu perbaikan konkret pada dashboard tersebut.

**c. (3 poin)** Jelaskan risiko palet merah–hijau dan colormap *jet/rainbow* dari sisi aksesibilitas. Rekomendasikan jenis palet (**kualitatif, sekuensial, atau divergen**) untuk:
- (i) enam kategori poli;
- (ii) skor kepuasan pasien 0–100;
- (iii) selisih capaian terhadap target (negatif atau positif).

---

### Soal 2 — Prinsip Tufte dan Kerangka Munzner (8 poin)

Sebuah infografis perusahaan teknologi mengklaim pertumbuhan pengguna aktif:

- **Data riil:** 250.000 pengguna (Q1) → 300.000 pengguna (Q2).
- **Representasi visual:** tinggi batang Q1 digambar **3 cm** dan batang Q2 **4,5 cm** pada sumbu yang tidak dimulai dari nol, dengan latar ikon 3D dan garis kisi tebal.

**a. (3 poin)** Hitung **Lie Factor** infografis tersebut, lalu interpretasikan hasilnya menurut kategori Tufte. Sebutkan dua perbaikan agar integritas grafis terjaga, termasuk tinggi batang Q2 yang seharusnya bila sumbu linear dan dimulai dari nol.

**b. (2 poin)** Jelaskan **Data-Ink Ratio** dan sebutkan tiga *chartjunk* yang perlu dihapus dari infografis tersebut beserta alasannya.

**c. (3 poin)** Terapkan kerangka **What–Why–How** Tamara Munzner pada skenario berikut:

> "Manajer IGD ingin menemukan jam-jam tersibuk dan membandingkan sebaran waktu tunggu pasien BPJS dengan pasien umum."

Tentukan **WHAT** (tipe data kunci), **WHY** (minimal dua *action* dan dua *target*), serta **HOW** (*marks* dan *channels* yang paling akurat untuk tugas tersebut).

---

### Soal 3 — Missing Values, Outlier, dan Tidy Data (8 poin)

Tim data menganalisis kolom `total_belanja` (dalam ribuan rupiah) dari 200 transaksi. Diketahui **Q1 = 40**, **Q3 = 80**, dan terdapat dua nilai pengamatan, yaitu **10** dan **150**.

Selain itu ditemukan tiga pola data hilang:
- Kolom `diskon` kosong pada 3% baris karena input manual terlewat, tanpa keterkaitan dengan nilai apa pun.
- Kolom `pendapatan` lebih sering kosong pada responden berstatus pekerjaan informal; status pekerjaan tercatat di data.
- Kolom `utang` justru lebih sering kosong pada nasabah yang utangnya sangat besar.

**a. (3 poin)** Hitung IQR, batas bawah, dan batas atas Tukey. Tentukan apakah nilai **10** dan **150** termasuk pencilan, sertakan perhitungannya.

**b. (3 poin)** Klasifikasikan ketiga *missing values* (`diskon`, `pendapatan`, `utang`) ke dalam **MCAR, MAR, atau MNAR**, lalu usulkan penanganan yang rasional untuk masing-masing.

**c. (2 poin)** Jelaskan mengapa format *wide* (satu kolom untuk setiap kuartal) kurang praktis untuk visualisasi Seaborn/Plotly dibanding format *long* (tidy). Sebutkan fungsi pandas untuk mengubah *wide* menjadi *long*.

---

### Soal 4 — Konsep Visualisasi Lanjut (8 poin)

> Jawab ringkas. Setiap butir bernilai **2 poin**.

**a. Distribusi dan korelasi.** Sebuah laporan menyajikan korelasi Pearson `r = 0,81` antara jumlah kunjungan dan belanja pelanggan. Mengapa nilai `r` saja belum cukup untuk menyimpulkan hubungan linear yang kuat? Hubungkan dengan *Anscombe's Quartet*, lalu sebutkan plot yang harus ditambahkan.

**b. Plotly.** Jelaskan perbedaan penggunaan **Plotly Express** dan **Graph Objects**, lalu sebutkan dua fitur interaktivitas yang dapat berjalan tanpa server backend.

**c. Deret waktu.** Grafik penjualan bulanan 24 bulan menunjukkan puncak setiap Desember yang makin tinggi seiring tren naik. Pilih model dekomposisi **aditif** atau **multiplikatif**, jelaskan alasannya, dan tuliskan nama parameter `statsmodels` yang digunakan.

**d. Evaluasi model AI/ML.** Model deteksi *fraud* (1% transaksi positif) selalu memprediksi "bukan fraud" dan mendapat *accuracy* 99%. Jelaskan mengapa metrik tersebut menyesatkan, lalu sebutkan matriks/metrik dan kurva yang lebih tepat untuk kelas tidak seimbang.

---

### Soal 5 — Streamlit dan Data Storytelling (8 poin)

**a. Streamlit (4 poin).** Perhatikan potongan kode berikut:

```python
import streamlit as st
import pandas as pd

df = pd.read_csv("data/penjualan.csv")
kanal = st.multiselect("Kanal", df["kanal"].unique())
if st.button("Simpan filter"):
    st.session_state["filter_terakhir"] = kanal
```

1. Jelaskan mengapa `pd.read_csv(...)` ikut dieksekusi ulang setiap kali pengguna mengubah `st.multiselect`.
2. Tuliskan perbaikan agar file hanya dibaca sekali: tentukan dekorator yang tepat (`@st.cache_data` atau `@st.cache_resource`), tulis ulang fungsinya, dan jelaskan alasan pemilihannya.
3. Jelaskan perbedaan kedua dekorator tersebut untuk objek koneksi database atau model *machine learning*, serta alasan `st.session_state` tidak boleh dipakai untuk menyimpan DataFrame berukuran jutaan baris.

**b. Storytelling (4 poin).** Sebuah perusahaan menghadapi data berikut: *churn* pelanggan naik dari **8% menjadi 18%** pada kuartal ini; penyebab utama adalah kegagalan pembayaran QRIS di aplikasi mobile; potensi kehilangan pendapatan **Rp 4,5 miliar**.

1. Rumuskan **The Big Idea** dalam satu kalimat yang memuat sudut pandang, risiko (*what is at stake*), dan rekomendasi tindakan.
2. Susun kerangka narasi **3 babak** (masing-masing satu kalimat) dan sebutkan dua teknik *focus attention* dengan atribut pra-atentif yang dipakai pada slide presentasi.

---

## 💻 Bagian B — Soal Praktik (60 Poin)

::: info 🗂️ Skema Dataset Praktik (Soal 6–10)
Gunakan dataset `penjualan_retail_2025.csv` dari proyek praktikum Pertemuan 13, atau buat data simulasi deterministik minimal 500 baris dengan skema yang sama. Kolom wajib:

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pesanan` | string | ID pesanan |
| `tanggal` | date (`YYYY-MM-DD`) | Tanggal transaksi |
| `kota` | kategorikal | Kota pengiriman |
| `kanal` | kategorikal | Offline / Partner / Online |
| `kategori` | kategorikal | Kategori produk |
| `produk` | kategorikal | Nama produk |
| `jumlah` | integer | Jumlah unit terjual |
| `unit_price` | integer | Harga satuan (Rp) |
| `diskon_pct` | float | Persentase diskon (0–100) |
| `pendapatan` | integer | Pendapatan bersih transaksi (Rp) |
| `biaya` | integer | Biaya pokok dan operasional (Rp) |
| `profit` | integer | Laba bersih transaksi (Rp) |
| `metode_bayar` | kategorikal | COD / E-Wallet / Transfer Bank / Kartu Kredit |
| `status` | kategorikal | Selesai / Refund / Dibatalkan |
:::

> **Ketentuan penilaian praktik:** setiap soal bernilai **12 poin**. Kode harus dapat dijalankan, keluaran sesuai permintaan, dan interpretasi didukung angka. Analisis penjualan hanya menghitung pesanan berstatus `Selesai`; pesanan `Refund` dan `Dibatalkan` dilaporkan terpisah.

### Soal 6 — Pembersihan Data dan EDA dengan Pandas (12 poin)

File mentah `penjualan_retail_2025.csv` memiliki **4.964 baris**. Pemeriksaan awal menemukan **7 baris duplikat penuh**, **9 `kota` kosong**, **6 `kanal` kosong**, **5 `diskon_pct` kosong**, dan **4 pesanan dengan `jumlah` 60 unit** (di atas batas wajar domain 20 unit).

**a. (3 poin)** Tulis fungsi `clean_data(df)` yang:
1. menghapus duplikat penuh;
2. mengisi `kota` dan `kanal` kosong dengan `"Tidak diketahui"` (atau strategi lain yang dapat dipertanggungjawabkan);
3. mengisi `diskon_pct` kosong dengan 0 dan menyebutkan asumsi bisnisnya;
4. menambahkan kolom boolean `outlier_domain = jumlah > 20` **tanpa** menghapus barisnya.

Tampilkan ringkasan jumlah baris dan jumlah *missing* sebelum vs sesudah pembersihan.

**b. (3 poin)** Untuk analisis penjualan, saring `status == "Selesai"` dan simpan sebagai `siap`. Hitung Q1, Q3, IQR, batas bawah, dan batas atas Tukey untuk kolom `pendapatan`; lalu hitung banyak baris yang menjadi pencilan IQR. Jelaskan mengapa IQR menandai ratusan transaksi, kemudian bandingkan dengan aturan domain `jumlah > 20` (4 baris).

**c. (3 poin)** Buat tabel ringkasan per `kota` dari `siap` yang memuat `total_pendapatan`, `total_profit`, `jumlah_transaksi`, dan `margin_pct = total_profit / total_pendapatan × 100`. Urutkan menurun berdasarkan `total_pendapatan` dan tampilkan **3 kota teratas** dengan format rupiah.

**d. (3 poin)** Tulis **2 insight berbasis angka** dari hasil (b)–(c) dan **1 rekomendasi perbaikan kualitas data** untuk proses input berikutnya.

---

### Soal 7 — Visualisasi Statis Matplotlib OO dan Seaborn (12 poin)

Gunakan DataFrame `siap` hasil Soal 6.

**a. (5 poin)** Buat satu gambar Matplotlib Object-Oriented dengan dua panel (`fig, axes = plt.subplots(1, 2, figsize=(15, 5), constrained_layout=True)`):
- **Panel kiri:** grafik garis total `pendapatan` bulanan (resample bulanan, kunci `"MS"`). Beri anotasi pada bulan puncak dengan `ax.annotate` dan panah, tampilkan nilai puncak dalam juta rupiah. Format tick sumbu Y dalam juta rupiah. Sembunyikan *spine* atas dan kanan, lalu aktifkan grid horizontal tipis di belakang data (`ax.set_axisbelow(True)`).
- **Panel kanan:** *horizontal bar chart* lima `produk` dengan `pendapatan` tertinggi, diurutkan dari terbesar di atas. Tambahkan label nilai di ujung setiap batang.

**b. (4 poin)** Dengan Seaborn, bandingkan distribusi `pendapatan` antar-`kanal` menggunakan `sns.ecdfplot` (atau `displot(kind="ecdf")`). Gunakan palet ramah buta warna, beri judul dan label sumbu yang jelas, lalu jelaskan mengapa ECDF lebih tepat daripada menumpuk tiga histogram pada satu sumbu.

**c. (3 poin)** Terapkan tiga perbaikan gaya agar panel kiri memenuhi kaidah Tufte dan *data storytelling* (misalnya judul naratif, *direct label*, sorotan, atau penghapusan *chartjunk*). Tulis satu kalimat insight dari panel kiri yang memuat angka pendukung.

---

### Soal 8 — Visualisasi Interaktif Plotly dan Peta Folium (12 poin)

Gunakan DataFrame `siap` hasil Soal 6.

**a. (5 poin)** Buat *scatter plot* interaktif dengan Plotly Express: `x="jumlah"`, `y="pendapatan"`, `color="kanal"`, `size="diskon_pct"`, `hover_data=["kota", "kategori", "produk"]`, `opacity=0.75`, dan template `"plotly_white"`. Sesuaikan `hovertemplate` agar menampilkan kanal, jumlah unit, pendapatan terformat rupiah (tanpa notasi ilmiah), dan diskon; akhiri dengan `<extra></extra>`. Jelaskan dalam satu kalimat mengapa *encoding* tersebut cocok untuk eksplorasi multivariat.

**b. (4 poin)** Buat *line chart* tren `pendapatan` bulanan per `kanal` dengan Plotly Express (marker aktif). Aktifkan `hovermode="x unified"` dan `xaxis_rangeslider_visible=True`. Sebutkan dua kondisi ketika Graph Objects (`go.Figure`) lebih tepat daripada Plotly Express.

**c. (3 poin)** Tabel ringkasan per kota memuat kolom `kota, lat, lon, pendapatan`. Tulis kerangka kode Folium untuk:
1. peta dengan marker tiap kota, popup berisi nama kota dan pendapatan terformat, serta `MarkerCluster`;
2. `folium.Choropleth` dari berkas `wilayah.geojson` dengan kunci `feature.properties.name` dan kolom `["kota", "pendapatan"]`.

Sebutkan CRS yang dipakai GeoJSON dan urutan koordinat pada `folium.Marker`.

---

### Soal 9 — Deret Waktu: Resampling, Pemulusan, Dekomposisi, dan Candlestick (12 poin)

Gunakan `siap` untuk data harian 2025. Untuk dekomposisi musiman, siapkan data bulanan **24 bulan** (2024–2025) secara simulasi deterministik atau perluasan dataset; jangan gunakan 12 bulan untuk `period=12`.

**a. (3 poin)** Tulis kode yang mengubah `tanggal` menjadi datetime, menjadikannya `DatetimeIndex`, lalu menghitung total `pendapatan` bulanan dengan `resample("MS").sum()`. Hitung `sma3 = rolling(3).mean()` dan pita `sma3 ± rolling(3).std()`. Plot garis aktual (abu-abu), SMA 3 bulan (warna tegas), dan `fill_between` pita tersebut; lengkapi dengan legenda, judul, dan label sumbu.

**b. (3 poin)** Gunakan `statsmodels.tsa.seasonal.seasonal_decompose` dengan `model="multiplicative"` dan `period=12`. Jelaskan kapan model aditif lebih tepat daripada multiplikatif, sebutkan empat panel hasil dekomposisi, dan jelaskan cara memeriksa apakah model sudah memadai dari panel residual.

**c. (3 poin)** Kanal `Online` dan `Offline` memiliki skala pendapatan yang berbeda jauh. Jelaskan mengapa dua sumbu Y (*dual axis*) dapat menyesatkan. Tulis kode untuk membandingkan keduanya memakai indeks basis 100 (`nilai / nilai_awal × 100`), lalu sebutkan satu alternatif selain indeks.

**d. (3 poin)** Untuk data harian saham berkolom `tanggal, open, high, low, close`, tulis kode `plotly.graph_objects.Candlestick`. Jelaskan makna *body* dan *wick*, serta syarat urutan nilai OHLC yang valid.

---

### Soal 10 — Dashboard Streamlit Multipage dan Narasi Eksekutif (12 poin)

Gunakan dataset hasil pembersihan Soal 6 (atau data simulasi dengan skema yang sama).

**a. (5 poin)** Tulis aplikasi Streamlit ringkas (maksimal 60 baris) yang memenuhi ketentuan berikut:
- memuat data melalui fungsi ber-`@st.cache_data`;
- sidebar berisi `st.date_input` untuk periode dan `st.multiselect` untuk `kanal`;
- `st.form` berisi `st.multiselect` untuk `kategori` dan `st.form_submit_button("Terapkan")`; nilai baru dipakai setelah tombol ditekan dan disimpan di `st.session_state`;
- menampilkan `st.warning(...)` lalu `st.stop()` bila filter tidak menghasilkan data;
- `st.metric` untuk total pendapatan dengan delta persentase terhadap periode sebelumnya yang panjangnya sama (atau `None` bila tidak tersedia);
- grafik garis Plotly pendapatan bulanan dan `st.dataframe` dengan `st.column_config.NumberColumn` untuk kolom rupiah.

Tulis juga alasan singkat mengapa `@st.cache_data` dipilih, bukan `@st.cache_resource`.

**b. (3 poin)** Tunjukkan cara mengubah aplikasi menjadi multipage menggunakan `st.navigation` dan `st.Page` untuk `views/ringkasan.py` (halaman default) dan `views/kualitas_data.py`. Jelaskan satu keuntungan struktur modular, serta cara menyimpan kredensial koneksi database dengan aman di Streamlit.

**c. (4 poin)** Tulis "ringkasan eksekutif" untuk dashboard Anda:
1. **The Big Idea** dalam satu kalimat (sudut pandang, risiko, rekomendasi);
2. kerangka **3 babak** (Status Quo → Konflik → Resolusi), masing-masing satu kalimat;
3. dua keputusan visual untuk memusatkan perhatian (misalnya warna sorotan, anotasi langsung, atau mengabu-abukan konteks) beserta alasan singkatnya.

---

## 🔑 Kunci Jawaban dan Pedoman Penskoran

::: danger 🚫 Hanya untuk Dosen/Korektor
Bagian ini memuat kunci dan contoh jawaban. Jangan membagikannya kepada mahasiswa sebelum ujian selesai. Jawaban lain yang setara secara konsep dan didukung alasan yang benar tetap diberi skor penuh.
:::

### Kunci Soal 1 — Persepsi Visual, Gestalt, dan Warna (8 poin)

**a. (2 poin)**
- **Beban kognitif *extraneous*:** pie 3D menuntut perbandingan sudut/luas yang kurang akurat, sementara perspektif 3D mendistorsi ukuran irisan. Label empat desimal dan legenda yang terpisah memaksa audiens membaca, menyimpan, lalu mencocokkan angka di memori kerja (kapasitas sekitar 4 ± 1 *chunk*). Ini adalah beban desain yang tidak perlu dan mengurangi energi untuk *germane load* (menarik wawasan).
- **Atribut pra-atentif:** warna dan bentuk seharusnya membantu deteksi cepat, tetapi pie 3D + grid tebal + bayangan justru menciptakan *visual noise*. Untuk perbandingan besaran, posisi pada sumbu bersama atau panjang batang jauh lebih akurat daripada sudut/luas.

**b. (3 poin)** Pilih tiga hukum Gestalt berbeda dan pasangkan dengan perbaikan konkret, misalnya:

| Hukum Gestalt | Perbaikan konkret pada dashboard |
| :--- | :--- |
| **Proximity** | Kelompokkan batang per poli dengan jarak antarpoli lebih lebar daripada jarak antarbatang; letakkan label tepat di dekat batang |
| **Similarity** | Gunakan rona warna yang konsisten untuk status yang sama; bentuk atau ikon juga sama untuk kelas yang sama |
| **Figure–Ground** | Gunakan latar terang netral dan data berwarna tegas; hilangkan bayangan 3D sehingga data menonjol dari latar |
| **Enclosure** | Beri kotak atau latar translusen pada poli yang tidak memenuhi target untuk menyorot wilayah analisis |
| **Continuity** | Urutkan batang berdasarkan waktu tunggu dan gunakan garis tren/target yang kontinu agar mata mengikuti arah perbandingan |
| **Connection** | Gunakan bullet chart atau garis penghubung dari target ke capaian untuk menunjukkan selisih secara langsung |
| **Closure** | Ganti pie dengan donut/bar horizontal yang bentuknya mudah dikenali tanpa detail dekoratif |

**c. (3 poin)**
- **Risiko:** sekitar **8% pria dan 0,5% wanita** mengalami defisiensi penglihatan warna (deuteranopia/protanopia), sehingga merah–hijau sulit dibedakan. Jika status hanya dibedakan oleh warna, audiens kehilangan informasi. Jangan andalkan warna saja—tambahkan teks/ikon/bentuk. Colormap **jet/rainbow** tidak seragam secara persepsi: gradasinya menciptakan batas semu yang tidak ada di data dan membuat besaran tampak tidak proporsional.
- **Rekomendasi palet:**
  - (i) enam kategori poli → **kualitatif** (Okabe–Ito, `colorblind`, Tableau 10/Set2);
  - (ii) skor kepuasan 0–100 → **sekuensial** (Viridis, Cividis, Blues);
  - (iii) selisih capaian terhadap target → **divergen** dengan titik tengah netral di 0 (RdBu atau biru–oranye, misalnya `RdBu`/`coolwarm` yang aman untuk buta warna).

---

### Kunci Soal 2 — Prinsip Tufte dan Kerangka Munzner (8 poin)

**a. (3 poin)**
- Efek data riil = `(300.000 − 250.000) / 250.000 = 20%`.
- Efek visual = `(4,5 − 3) / 3 = 50%`.
- **Lie Factor** = `50% ÷ 20% = 2,5`.
- Menurut Tufte, rentang jujur adalah **0,95–1,05**; nilai 2,5 berada di atas 1,05 sehingga termasuk **overstatement** (melebih-lebihkan pertumbuhan 2,5 kali lipat).
- Perbaikan: (1) mulai sumbu pada nol dan gunakan skala linear; (2) tinggi batang proporsional → Q1 = 3 cm, Q2 seharusnya **3,6 cm** (3 × 300.000/250.000), bukan 4,5 cm; (3) tulis nilai riil langsung pada batang; (4) hapus ikon/latar 3D dan grid tebal.

**b. (2 poin)**
- **Data-Ink Ratio** = tinta/piksel data ÷ total tinta/piksel grafik; ideal mendekati 1,0. Tinta non-data dan tinta data yang redundan dihapus.
- Tiga *chartjunk*: **perspektif 3D** (mendistorsi perbandingan), **garis kisi tebal** (mengalahkan data), **ikon/dekorasi latar** (*ducks*/cute graphics) yang tidak informatif; dapat juga menyebut bayangan atau bingkai ganda. Hapus semuanya atau ganti dengan elemen abu-abu tipis.

**c. (3 poin)**
- **WHAT:** tabel kunjungan/pasien dengan atribut kuantitatif `waktu_tunggu` (menit), kategorikal `jenis_pasien` (BPJS/Umum), kategorikal `poli`, dan temporal `jam_datang`.
- **WHY:** *actions*: *discover* (pola jam sibuk), *compare* (BPJS vs Umum), *locate* (outlier); *targets*: **trend** (pola per jam), **distribution** (sebaran waktu tunggu), **outlier** (pasien dengan waktu tunggu ekstrem).
- **HOW:** *marks* titik/garis/batang. Untuk distribusi: box/violin + strip/jitter, `x = jenis_pasien` (atau poli), `y = waktu_tunggu`; gunakan **posisi pada sumbu bersama** (paling akurat). Untuk jam sibuk: line chart atau heatmap `jam × hari`. Warna (*hue*) untuk jenis pasien (2 kategori, palet ramah buta warna). Hindari pie/area untuk perbandingan kuantitatif.

---

### Kunci Soal 3 — Missing Values, Outlier, dan Tidy Data (8 poin)

**a. (3 poin)**
- `IQR = Q3 − Q1 = 80 − 40 = 40` (ribu rupiah).
- Batas bawah = `40 − 1,5 × 40 = −20`; batas atas = `80 + 1,5 × 40 = 140`.
- Nilai **10** berada di antara −20 dan 140 → **bukan pencilan**.
- Nilai **150** lebih besar dari 140 → **pencilan atas**.

**b. (3 poin)**

| Kolom | Mekanisme | Alasan | Penanganan rasional |
| :--- | :---: | :--- | :--- |
| `diskon` | **MCAR** | Hilang karena kelalaian input, tidak terkait nilai variabel apa pun (asumsi) | Persentase kecil (3%); isi 0 jika maknanya "tanpa diskon", atau imputasi median; dokumentasikan asumsinya |
| `pendapatan` | **MAR** | Peluang hilang bergantung pada `status_pekerjaan` yang teramati | Imputasi median per kelompok `status_pekerjaan` (mis. `groupby().transform("median")`) atau model imputasi + penanda missing; jangan hapus semua baris karena bias |
| `utang` | **MNAR** | Peluang hilang bergantung pada nilai utang itu sendiri | Tidak cukup imputasi mean; buat penanda `utang_missing`, gunakan model khusus atau analisis sensitivitas, dan pertimbangkan pengumpulan ulang data |

**c. (2 poin)**
- Format *wide* menaruh nama kuartal sebagai nama kolom, padahal "kuartal" adalah variabel. Ini melanggar *tidy data*: setiap variabel satu kolom dan setiap pengamatan satu baris.
- Format *long* (`kota, kuartal, pendapatan`) memudahkan `hue`, `groupby`, `facet`, dan pemetaan kanal visual di Seaborn/Plotly.
- Fungsi pandas: **`pd.melt`**, misalnya `df.melt(id_vars="kota", var_name="kuartal", value_name="pendapatan")`.

---

### Kunci Soal 4 — Konsep Visualisasi Lanjut (8 poin)

**a. (2 poin)**
- `r` hanya mengukur kekuatan hubungan **linear** dan sangat sensitif terhadap pencilan; dua kumpulan data dapat memiliki `r` hampir sama tetapi bentuk berbeda.
- *Anscombe's Quartet* berisi empat dataset dengan statistik ringkasan hampir identik (`r ≈ 0,816`), tetapi bentuknya berbeda: linear, kurva kuadratik, linear dengan satu pencilan, dan titik *leverage* ekstrem. Karena itu, tambahkan **scatter plot** (dengan garis regresi/LOESS); periksa juga subkelompok untuk mendeteksi *Simpson's paradox*. Korelasi bukan kausalitas.

**b. (2 poin)**
- **Plotly Express** adalah API tingkat tinggi untuk grafik standar dengan satu baris kode dan langsung terintegrasi dengan DataFrame tidy. **Graph Objects** adalah API tingkat rendah untuk kendali presisi atas *traces*, *layout*, subplot, *dual axis*, dan komponen kustom.
- Dua fitur interaktif tanpa server: *hover tooltip* kustom (`hovertemplate`), zoom/pan, klik legenda untuk menyembunyikan seri, `rangeslider`, animasi/*dropdown* `updatemenus`. Semuanya dirender di browser (D3.js/WebGL) dan dapat diekspor ke HTML mandiri.

**c. (2 poin)**
- Pilih **multiplikatif** karena amplitudo musiman membesar seiring naiknya level tren (`Y = T × S × C × I`). Model aditif dipilih bila lebar ayunan musiman relatif konstan (`Y = T + S + C + I`).
- Parameter `statsmodels`: `seasonal_decompose(series, model="multiplicative", period=12)`—nilai `model="multiplicative"` dan `period=12`.

**d. (2 poin)**
- **Accuracy paradox:** data 99% negatif, sehingga model yang selalu menebak "negatif" sudah 99% benar tetapi *recall* kelas fraud = 0 dan tidak ada satu pun fraud yang tertangkap.
- Metrik yang lebih tepat: **confusion matrix** (TP, FP, FN, TN), *recall*/sensitivitas, *precision*, F1, dan **Precision–Recall curve** (baseline = prevalensi 0,01, lebih informatif daripada ROC pada kelas minoritas). Pilih *threshold* berdasarkan biaya FN vs FP; AUC tinggi tidak menjamin kalibrasi probabilitas baik.

---

### Kunci Soal 5 — Streamlit dan Data Storytelling (8 poin)

**a. Streamlit (4 poin)**

1. **(1 poin)** Streamlit menjalankan ulang **seluruh script dari atas ke bawah** setiap kali widget berubah atau tombol diklik. Karena `pd.read_csv` berada di level atas script, pembacaan file ikut terulang setiap rerun.
2. **(1,5 poin)** Gunakan `@st.cache_data`:
   ```python
   @st.cache_data(show_spinner="Memuat data penjualan...")
   def load_data(path: str = "data/penjualan.csv") -> pd.DataFrame:
       return pd.read_csv(path)

   df = load_data()
   ```
   `cache_data` tepat karena keluarannya berupa DataFrame (dapat diserialisasi). Streamlit menyimpan hasil berdasarkan argumen dan isi fungsi, lalu memberikan salinan kepada pemanggil sehingga aman bila DataFrame dimodifikasi.
3. **(1,5 poin)** `@st.cache_resource` mengembalikan **objek yang sama** (*shared*) untuk koneksi database, model ML, atau *session* HTTP yang tidak dapat diserialisasi dan mahal dibuat; objek ini tidak boleh dimutasi sembarangan. `st.session_state` adalah penyimpanan per sesi tab browser; menyimpan DataFrame jutaan baris di dalamnya akan menggandakan pemakaian RAM server untuk setiap pengguna. Simpan data berat di cache, dan gunakan `session_state` hanya untuk status UI yang kecil (inisialisasi dengan `.setdefault`).

**b. Storytelling (4 poin)**

1. **(2 poin) Contoh The Big Idea:** *"Churn pelanggan melonjak dari 8% ke 18% akibat kegagalan pembayaran QRIS di aplikasi mobile; jika tidak segera diperbaiki, perusahaan berisiko kehilangan Rp 4,5 miliar, sehingga tim produk harus merilis perbaikan gateway QRIS dan e-wallet dalam 30 hari."* (memuat sudut pandang, taruhan/risiko, dan rekomendasi terukur).
2. **(2 poin) Contoh 3 babak:**
   - **Babak 1 — Status quo:** churn stabil di kisaran 8% dan pembayaran QRIS berjalan normal.
   - **Babak 2 — Konflik:** churn melonjak ke 18% seiring kegagalan pembayaran QRIS; data menunjukkan risiko kehilangan Rp 4,5 miliar.
   - **Babak 3 — Resolusi:** rekomendasi perbaikan alur pembayaran (retry/fallback, monitoring) dengan target churn kembali di bawah 10% dalam 30 hari.
   - **Dua teknik *focus attention*:** mengabu-abukan/chartjunk dihilangkan dan menyorot satu seri (mis. QRIS gagal) dengan warna aksen; *direct labeling*/anotasi "18%" pada titik lonjakan; memakai *whitespace* dan judul yang menyampaikan pesan.

---

### Kunci Soal 6 — Pembersihan Data dan EDA (12 poin)

**a. (3 poin) Contoh kode:**

```python
import pandas as pd

def clean_data(df: pd.DataFrame) -> pd.DataFrame:
    out = df.drop_duplicates().copy()
    out["kota"] = out["kota"].fillna("Tidak diketahui")
    out["kanal"] = out["kanal"].fillna("Tidak diketahui")
    out["diskon_pct"] = out["diskon_pct"].fillna(0)
    out["outlier_domain"] = out["jumlah"] > 20
    return out

bersih = clean_data(df)
print(len(df), "->", len(bersih))        # 4.964 -> 4.957
print(bersih.isna().sum())               # semua kolom kunci: 0
```

Asumsi: `diskon_pct` kosong berarti tidak ada diskon (0); menghapus baris dengan `kota`/`kanal` kosong akan membuang pendapatan yang sah, sehingga label "Tidak diketahui" lebih aman dan tetap transparan.

**b. (3 poin) Contoh kode dan hasil pada dataset resmi:**

```python
siap = bersih.loc[bersih["status"] == "Selesai"].copy()   # 4.582 baris

q1, q3 = siap["pendapatan"].quantile([0.25, 0.75])
iqr = q3 - q1
batas_bawah, batas_atas = q1 - 1.5 * iqr, q3 + 1.5 * iqr
pencilan = siap["pendapatan"].lt(batas_bawah) | siap["pendapatan"].gt(batas_atas)

print(q1, q3, iqr, batas_bawah, batas_atas, int(pencilan.sum()))
# 272000, 1080000, 808000, -940000, 2292000, 433 baris (9,45%)
```

- **Mengapa ratusan?** Distribusi `pendapatan` sangat condong ke kanan (nilai maksimum Rp 99,9 juta), sehingga batas atas IQR (Rp 2,292 juta) memotong banyak transaksi besar yang masih sah. IQR lebih cocok untuk distribusi kira-kira simetris; jadi hasil IQR di sini menjadi sinyal untuk investigasi, bukan vonis hapus.
- **Aturan domain `jumlah > 20`** menandai tepat **4 pesanan** (masing-masing 60 unit), jauh lebih spesifik untuk audit kualitas data, dan barisnya tidak langsung dihapus.

**c. (3 poin) Contoh kode:**

```python
ringkasan = (
    siap.groupby("kota")
        .agg(
            total_pendapatan=("pendapatan", "sum"),
            total_profit=("profit", "sum"),
            jumlah_transaksi=("id_pesanan", "nunique"),
        )
        .assign(margin_pct=lambda d: d["total_profit"] / d["total_pendapatan"] * 100)
        .sort_values("total_pendapatan", ascending=False)
)
ringkasan["total_pendapatan_rp"] = ringkasan["total_pendapatan"].map(lambda x: f"Rp {x:,.0f}".replace(",", "."))
print(ringkasan.head(3))
```

Pada dataset resmi: **Jakarta** (± Rp 774,1 juta), **Medan** (± Rp 667,8 juta), dan **Surabaya** (± Rp 622,2 juta) menjadi tiga kota teratas. Angka dapat berbeda bila filter/versi data berbeda asalkan logika dan format benar.

**d. (3 poin) Rubrik:**
- **2 insight (2 poin):** masing-masing harus memuat angka dan makna, misalnya "Jakarta menyumbang pendapatan tertinggi (Rp 774 juta) dengan margin sekitar 30,5%" atau "IQR menandai 433 transaksi (9,45%) karena distribusi pendapatan sangat condong ke kanan". Insight yang hanya menyebut nama kota tanpa angka maksimal 0,5 poin per butir.
- **1 rekomendasi kualitas data (1 poin):** konkret dan dapat ditindaklanjuti, misalnya validasi `diskon_pct` di rentang 0–25 saat input, dropdown baku untuk `kota`/`kanal`, cegah duplikasi lewat `id_pesanan` unik, atau minta persetujuan untuk pesanan `jumlah` di atas ambang domain.

---

### Kunci Soal 7 — Visualisasi Statis Matplotlib OO dan Seaborn (12 poin)

**a. (5 poin) Contoh kode:**

```python
import matplotlib.pyplot as plt
import seaborn as sns

bulanan = (
    siap.set_index("tanggal")
        .resample("MS")["pendapatan"]
        .sum()
)

fig, (ax1, ax2) = plt.subplots(1, 2, figsize=(15, 5), constrained_layout=True)

# Panel kiri: tren bulanan + anotasi puncak
ax1.plot(bulanan.index, bulanan.values, color="#0f766e", lw=2.2)
puncak_tgl, puncak_nilai = bulanan.idxmax(), bulanan.max()
ax1.annotate(
    f"Puncak: Rp {puncak_nilai/1e6:.1f} jt\n({puncak_tgl:%b %Y})",
    xy=(puncak_tgl, puncak_nilai),
    xytext=(-120, -55),
    textcoords="offset points",
    fontsize=9,
    arrowprops=dict(arrowstyle="->", color="#475569"),
)
ax1.yaxis.set_major_formatter(lambda x, pos: f"Rp {x/1e6:.0f} jt")
ax1.set_title("Pendapatan memuncak pada Desember 2025", loc="left", fontweight="bold")
ax1.set_xlabel("Bulan")
ax1.set_ylabel("Pendapatan")
ax1.grid(axis="y", alpha=0.25)
ax1.set_axisbelow(True)

# Panel kanan: lima produk teratas
top5 = siap.groupby("produk")["pendapatan"].sum().nlargest(5).sort_values()
ax2.barh(top5.index, top5.values, color="#0284c7")
for y, v in enumerate(top5.values):
    ax2.text(v, y, f" Rp {v/1e6:.1f} jt", va="center", fontsize=9)
ax2.set_title("Lima produk dengan pendapatan tertinggi", loc="left", fontweight="bold")
ax2.set_xlabel("Pendapatan")

for ax in (ax1, ax2):
    ax.spines["top"].set_visible(False)
    ax.spines["right"].set_visible(False)

fig.savefig("praktik_7.png", dpi=300, bbox_inches="tight")
```

Hasil resmi: puncak **Desember 2025** (Rp 554,7 juta); lima produk teratas: Sepeda Lipat, Smartwatch Fit 3, Audio Pro X1, Air Fryer 4L, Sneakers Urban. Poin diberikan untuk: dua panel benar, sumbu/tanggal terbaca, anotasi berfungsi, label batang tampil, dan elemen Tufte diterapkan.

**b. (4 poin) Contoh kode:**

```python
sns.set_theme(style="whitegrid", palette="colorblind")
ax = sns.ecdfplot(data=siap, x="pendapatan", hue="kanal", lw=2)
ax.set_title("Distribusi pendapatan per kanal (ECDF)", loc="left", fontweight="bold")
ax.set_xlabel("Pendapatan (Rp)")
ax.set_ylabel("Proporsi kumulatif")
# Opsional: ax.set_xscale("log") agar ekor kanan lebih terbaca
```

- **ECDF** menampilkan proporsi kumulatif semua observasi sehingga bebas dari pemilihan lebar *bin*; tidak ada seri yang saling menutupi seperti saat tiga histogram ditumpuk. Median, persentil, dan ekor distribusi langsung dapat dibandingkan.
- Palet `colorblind`/Okabe–Ito, label sumbu jelas, dan judul yang menyampaikan isi.

**c. (3 poin) Rubrik:** tiga perbaikan yang diterapkan dan dijelaskan (masing-masing 0,5 poin), misalnya judul naratif, anotasi langsung pada puncak, penghapusan spine/grid berlebih, satu warna aksen untuk data utama. **1 poin** untuk insight berbasis angka, misalnya: *"Pendapatan bulanan memuncak pada Desember 2025 (Rp 554,7 juta), sekitar 2,1 kali lipat titik terendah pada Juni (Rp 259,3 juta)."*

---

### Kunci Soal 8 — Visualisasi Interaktif Plotly dan Peta Folium (12 poin)

**a. (5 poin) Contoh kode:**

```python
import plotly.express as px

fig = px.scatter(
    siap,
    x="jumlah",
    y="pendapatan",
    color="kanal",
    size="diskon_pct",
    hover_data=["kota", "kategori", "produk"],
    opacity=0.75,
    title="Transaksi bernilai besar tersebar di ketiga kanal",
    template="plotly_white",
)
fig.update_traces(
    hovertemplate=(
        "<b>%{fullData.name}</b><br>"
        "Jumlah: %{x:,} unit<br>"
        "Pendapatan: Rp %{y:,.0f}<br>"
        "Diskon: %{marker.size:.0f}%<extra></extra>"
    )
)
fig.show()
```

*Encoding* ini memetakan empat dimensi sekaligus: `jumlah` (posisi X), `pendapatan` (posisi Y), `kanal` (rona warna), dan `diskon_pct` (ukuran marker); *hover* menambahkan atribut identitas (`kota`, `kategori`, `produk`). Posisi adalah kanal paling akurat untuk besaran kuantitatif, sedangkan warna untuk kategori.

**b. (4 poin) Contoh kode:**

```python
bulanan_kanal = (
    siap.set_index("tanggal")
        .groupby("kanal")["pendapatan"]
        .resample("MS").sum()
        .reset_index()
)
fig = px.line(
    bulanan_kanal, x="tanggal", y="pendapatan", color="kanal", markers=True,
    title="Tren pendapatan bulanan per kanal", template="plotly_white",
)
fig.update_layout(hovermode="x unified", xaxis_rangeslider_visible=True)
fig.show()
```

- Dua kondisi `go.Figure` lebih tepat: (1) butuh **kombinasi trace/kontrol kustom** yang tidak disediakan Express, misalnya *dual axis* (`secondary_y`), beberapa subplot dengan tipe berbeda, shapes/annotations kompleks; (2) butuh kendali presisi atas `layout`/`updatemenus`/animasi, atau atribut trace yang tidak diekspos oleh fungsi Express.

**c. (3 poin) Contoh kerangka kode:**

```python
import folium
from folium.plugins import MarkerCluster

peta = folium.Map(location=[-2.5, 118.0], zoom_start=5, tiles="cartodbpositron")

cluster = MarkerCluster().add_to(peta)
for r in ringkasan_kota.itertuples():
    folium.Marker(
        location=[r.lat, r.lon],                # urutan: [latitude, longitude]
        popup=f"{r.kota} — Rp {r.pendapatan:,.0f}".replace(",", "."),
        tooltip=r.kota,
    ).add_to(cluster)

folium.Choropleth(
    geo_data="wilayah.geojson",
    data=ringkasan_kota,
    columns=["kota", "pendapatan"],
    key_on="feature.properties.name",
    fill_color="YlGnBu",
    legend_name="Pendapatan (Rp)",
).add_to(peta)

folium.LayerControl().add_to(peta)
peta.save("peta_pendapatan.html")
```

- **CRS:** GeoJSON memakai **WGS84 / EPSG:4326** (derajat desimal); tile peta web memakai Web Mercator **EPSG:3857**. Folium menulis instruksi Python menjadi JavaScript Leaflet.js sehingga peta interaktif berjalan di browser tanpa server aplikasi.
- Kunci `feature.properties.name` harus cocok dengan nilai kolom `kota` (samakan huruf besar/kecil dan spasi). Marker memakai urutan `[lat, lon]`; choropleth membutuhkan geometri poligon pada GeoJSON, bukan sekadar titik.

---

### Kunci Soal 9 — Deret Waktu (12 poin)

**a. (3 poin) Contoh kode:**

```python
import matplotlib.pyplot as plt
import pandas as pd

siap["tanggal"] = pd.to_datetime(siap["tanggal"])
bulanan = siap.set_index("tanggal")["pendapatan"].resample("MS").sum()
sma3 = bulanan.rolling(3).mean()
std3 = bulanan.rolling(3).std()

fig, ax = plt.subplots(figsize=(11, 4.5))
ax.plot(bulanan.index, bulanan.values, color="#94a3b8", lw=1.6, label="Aktual")
ax.plot(sma3.index, sma3.values, color="#0f766e", lw=2.5, label="SMA 3 bulan")
ax.fill_between(sma3.index, sma3 - std3, sma3 + std3, color="#0f766e", alpha=0.15, label="Pita ±1σ")
ax.set_title("Pendapatan bulanan dan pemulusan SMA 3 bulan", loc="left")
ax.set_xlabel("Bulan")
ax.set_ylabel("Pendapatan (Rp)")
ax.legend(frameon=False)
for s in ("top", "right"):
    ax.spines[s].set_visible(False)
```

`resample` membutuhkan `DatetimeIndex`; dua nilai pertama `sma3` dan `std3` bernilai `NaN` karena jendela 3 bulan belum lengkap, dan itu wajar.

**b. (3 poin)** Contoh kode: `hasil = seasonal_decompose(bulanan_24, model="multiplicative", period=12); hasil.plot()`.

- **Aditif** jika lebar ayunan musiman relatif konstan; **multiplikatif** jika amplitudo musiman membesar/mengecil proporsional dengan level tren (pita berbentuk kipas).
- Empat panel: **observed** (data asli), **trend** (arah jangka panjang), **seasonal** (pola berulang), dan **resid** (sisa acak).
- Model memadai bila residual tidak menyisakan pola tren/musiman dan tersebar di sekitar 1 untuk model multiplikatif (atau 0 untuk aditif) tanpa autokorelasi yang kuat. Jika residual masih berpola, pertimbangkan komponen/model lain atau periksa kembali pilihan model.

**c. (3 poin)**
- **Dual axis berisiko** karena skala tiap sumbu dapat diatur sesuka hati: tinggi relatif, titik perpotongan, dan kesan seri mana yang "memimpin" berubah hanya karena pilihan batas sumbu, bukan karena data. Slope antarser tidak sebanding (melanggar integritas grafis/Lie Factor).
- Kode indeks basis 100:
  ```python
  pivot = (
      siap.pivot_table(index="tanggal", columns="kanal",
                       values="pendapatan", aggfunc="sum")
          .resample("MS").sum()
  )
  indeks = pivot / pivot.iloc[0] * 100
  indeks.plot(title="Pertumbuhan pendapatan per kanal (Jan 2025 = 100)")
  ```
- Alternatif: **small multiples** (satu panel per kanal dengan sumbu X sama), grafik pertumbuhan persentase, atau grafik batang selisih.

**d. (3 poin) Contoh kode:**

```python
import plotly.graph_objects as go

fig = go.Figure(data=[go.Candlestick(
    x=ohlc["tanggal"],
    open=ohlc["open"], high=ohlc["high"],
    low=ohlc["low"], close=ohlc["close"],
)])
fig.update_layout(
    title="Harga saham harian (OHLC)", template="plotly_white",
    xaxis_rangeslider_visible=False, yaxis_title="Harga (Rp)",
)
```

- **Body** menunjukkan rentang open–close (hijau/naik bila close > open, merah/turun bila close < open); **wick** (sumbu lilin) menunjukkan rentang high–low dalam periode tersebut.
- Syarat valid: `low ≤ min(open, close) ≤ max(open, close) ≤ high`. Candlestick memberi informasi rentang intraday yang tidak terlihat pada line chart harga penutupan saja.

---

### Kunci Soal 10 — Dashboard Streamlit dan Narasi Eksekutif (12 poin)

**a. (5 poin) Contoh kode:**

```python
from datetime import date
import pandas as pd
import plotly.express as px
import streamlit as st

st.set_page_config(page_title="Nusantara Retail", layout="wide")

@st.cache_data(show_spinner="Memuat data...")
def load_data(path: str = "data/penjualan_retail_2025.csv") -> pd.DataFrame:
    return pd.read_csv(path, parse_dates=["tanggal"])

df = load_data()
tgl_min, tgl_max = df["tanggal"].min().date(), df["tanggal"].max().date()

with st.sidebar:
    periode = st.date_input("Periode", value=(date(2025, 7, 1), tgl_max),
                            min_value=tgl_min, max_value=tgl_max)
    kanal = st.multiselect("Kanal", sorted(df["kanal"].dropna().unique()),
                           default=sorted(df["kanal"].dropna().unique()))
    with st.form("filter_lanjut"):
        kategori = st.multiselect("Kategori (opsional)", sorted(df["kategori"].dropna().unique()))
        if st.form_submit_button("Terapkan"):
            st.session_state["kategori_aktif"] = kategori

if not (isinstance(periode, tuple) and len(periode) == 2 and kanal):
    st.warning("Pilih rentang tanggal dan minimal satu kanal.")
    st.stop()

awal, akhir = pd.Timestamp(periode[0]), pd.Timestamp(periode[1])
kategori_aktif = st.session_state.get("kategori_aktif", [])

def potong(d: pd.DataFrame, a: pd.Timestamp, b: pd.Timestamp) -> pd.DataFrame:
    m = d["tanggal"].between(a, b) & d["kanal"].isin(kanal) & (d["status"] == "Selesai")
    if kategori_aktif:
        m &= d["kategori"].isin(kategori_aktif)
    return d[m]

data = potong(df, awal, akhir)
if data.empty:
    st.warning("Tidak ada transaksi pada kombinasi filter ini.")
    st.stop()

panjang = akhir - awal + pd.Timedelta(days=1)
lalu = potong(df, awal - panjang, awal - pd.Timedelta(days=1))
now, prev = data["pendapatan"].sum(), lalu["pendapatan"].sum()
delta = None if prev == 0 else f"{(now - prev) / prev:+.1%}"

st.title("Ringkasan Eksekutif Nusantara Retail")
st.metric("Total Pendapatan", f"Rp {now:,.0f}".replace(",", "."), delta)

bulanan = data.set_index("tanggal")["pendapatan"].resample("MS").sum().reset_index()
st.plotly_chart(
    px.line(bulanan, x="tanggal", y="pendapatan", markers=True, title="Pendapatan bulanan"),
    width="stretch",
)

rekap = data.groupby("kota", as_index=False)["pendapatan"].sum().sort_values("pendapatan", ascending=False)
st.dataframe(
    rekap, hide_index=True, width="stretch",
    column_config={"pendapatan": st.column_config.NumberColumn("Pendapatan", format="Rp %,d")},
)
```

- `@st.cache_data` dipilih karena keluarannya DataFrame yang dapat diserialisasi; setiap pemanggil mendapatkan salinan sehingga aman dimodifikasi. `cache_resource` untuk objek bersama seperti koneksi database/model ML.
- `st.form` menunda semua input di dalamnya sampai tombol ditekan → hanya satu rerun untuk beberapa input. Nilai `kategori` disimpan ke `st.session_state` agar bertahan setelah rerun.

**b. (3 poin) Contoh kode:**

```python
# app.py
import streamlit as st

pg = st.navigation([
    st.Page("views/ringkasan.py", title="Ringkasan", icon="📊", default=True),
    st.Page("views/kualitas_data.py", title="Kualitas Data", icon="🧪"),
])
pg.run()
```

- Setiap halaman di `views/` menjadi skrip terpisah; kode lebih pendek, mudah diuji, dan dapat dikembangkan paralel oleh anggota tim.
- Kredensial disimpan di `.streamlit/secrets.toml` (masukkan ke `.gitignore`) atau menu *Secrets* di Streamlit Community Cloud, lalu dibaca via `st.secrets["database"]["url"]`; jangan pernah menuliskan URL/API key di kode atau repositori.

**c. (4 poin) Rubrik:**
- **The Big Idea (1,5 poin):** satu kalimat yang memuat sudut pandang, taruhan/risiko, dan rekomendasi terukur, berbasis angka hasil dashboard.
- **3 babak (1,5 poin):** status quo → konflik/anomali → resolusi. Setiap babak memuat angka yang relevan (mis. pertumbuhan pendapatan semester II, margin kanal, atau kontribusi kota).
- **Dua keputusan visual (1 poin):** konkret dan beralasan, misalnya "satu warna aksen untuk kanal dengan margin terendah, kanal lain abu-abu" atau "anotasi langsung pada bulan puncak"; bukan sekadar "agar bagus".

Contoh kalimat (angka menyesuaikan hasil mahasiswa): *"Pendapatan Nusantara Retail semester II 2025 tumbuh sekitar 19,7% dibanding semester I, tetapi ketergantungan pada kanal Online dan konsentrasi diskon pada transaksi bernilai besar menuntut pengendalian diskon agar margin tetap sehat."*

---

## 📋 Rubrik Ringkas Penilaian

| Komponen | Indikator Utama | Poin Maksimum |
| :--- | :--- | :---: |
| **Teori 1** | Persepsi, beban kognitif, Gestalt, aksesibilitas warna | 8 |
| **Teori 2** | Hitungan Lie Factor, Data-Ink Ratio, triad Munzner | 8 |
| **Teori 3** | IQR, klasifikasi missing values, tidy data | 8 |
| **Teori 4** | Anscombe/korelasi, Plotly, dekomposisi, metrik ML | 8 |
| **Teori 5** | Model rerun/caching Streamlit, The Big Idea & 3 babak | 8 |
| **Praktik 6** | Kode pembersihan benar, IQR & groupby, insight berbasis angka | 12 |
| **Praktik 7** | Matplotlib OO & Seaborn, anotasi, prinsip Tufte/storytelling | 12 |
| **Praktik 8** | Plotly interaktif, hovertemplate, peta Folium & CRS | 12 |
| **Praktik 9** | Resampling, SMA/pita ±1σ, dekomposisi, indeks 100, candlestick | 12 |
| **Praktik 10** | Streamlit caching/form/session_state/multipage, narasi eksekutif | 12 |
| | **Total** | **100** |

> **Catatan koreksi praktik:** utamakan kode yang berjalan dan logika yang benar. Bila angka berbeda karena data simulasi berbeda, nilai tetap penuh selama metode, format, dan interpretasi konsisten dengan data yang digunakan mahasiswa.
