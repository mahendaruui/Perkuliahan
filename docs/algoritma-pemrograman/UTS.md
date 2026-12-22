# 📝 Minggu 08: Evaluasi Tengah Semester (UTS) — Soal Simpel Pemula

<div style="display: flex; gap: 12px; margin-bottom: 18px; flex-wrap: wrap;">
  <a href="/Perkuliahan/pdf/UTS_Algoritma_Pemrograman_Pertemuan_8.pdf" target="_blank" download style="background: #c41e22; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: bold;">
    📄 Download Soal UTS (PDF)
  </a>
</div>

**Mata Kuliah:** Algoritma dan Pemrograman (**IFR206**) · **Bobot:** 30% dari Nilai Akhir · **Durasi:** 90 Menit · **Sifat:** Ujian Mandiri

::: info 📌 Ringkasan Evaluasi UTS
Ujian Tengah Semester ini dirancang ramah untuk pemula dan menguji materi dasar **Minggu 1 s.d. Minggu 7** (**Sub-CPMK 1 – Sub-CPMK 4**): logika *flowchart*, variabel & operator dasar, percabangan `if-else`, serta perulangan `for`/`while` sederhana menggunakan **Python 3** atau **C++**.
:::

---

## 🎯 Materi Dasar yang Diujikan

| Minggu | Topik Inti | Fokus Pemula |
| :---: | :--- | :--- |
| **1** | Flowchart & Pseudocode | Membaca dan menggambar alur input → proses → output |
| **2–3** | Variabel, Tipe Data & Operator | Membedakan `int`, `float`, `string`, operator `+ - * / %`, serta `and`/`or` |
| **4–5** | Percabangan (`if-else`) | Menentukan kondisi lulus/gagal atau kategori nilai |
| **6–7** | Perulangan & Array Dasar | Mengulang proses dengan `for` / `while` dan menjumlahkan data |

---

## 🧪 Bagian A: Soal Teori & Logika Dasar (40%)

Kerjakan langsung di lembar jawaban (tanpa bantuan komputer/IDE):

### Soal 1 — Flowchart Kelulusan (15 Poin)
Buatlah **Flowchart** atau **Pseudocode** sederhana untuk program cek kelulusan:
1. Input sebuah bilangan `nilai`.
2. Jika `nilai >= 60`, tampilkan `"LULUS"`.
3. Jika `nilai < 60`, tampilkan `"TIDAK LULUS"`.

### Soal 2 — Menebak Output Operator Dasar (15 Poin)
Tentukan hasil output dari potongan kode Python berikut:
```python
a = 10
b = 3
print(a // b)   # 1. Pembagian bulat
print(a % b)    # 2. Sisa bagi (modulus)
print(a > 5 and b < 2)  # 3. Logika AND
```

### Soal 3 — Menelusuri Perulangan Sederhana (10 Poin)
Tuliskan nilai akhir variabel `total` setelah perulangan berikut selesai dijalankan:
```python
total = 0
for i in range(1, 5):  # i bernilai 1, 2, 3, 4
    total = total + i
print(total)
```

---

## 💻 Bagian B: Praktik Coding Simpel Pemula (60%)

### Studi Kasus: Program Cek Nilai & Grade Mahasiswa
Buatlah program sederhana menggunakan **Python 3** (atau **C++**) dengan ketentuan berikut:

1. Gunakan perulangan **`for`** untuk memproses **3 orang mahasiswa**.
2. Pada setiap perulangan, program meminta input:
   - **Nama Mahasiswa** (teks/`string`)
   - **Nilai Tugas** (`0–100`)
   - **Nilai Ujian** (`0–100`)
3. Hitung **Nilai Akhir** dengan rumus:
   $$\text{Nilai Akhir} = (0.4 \times \text{Tugas}) + (0.6 \times \text{Ujian})$$
4. Tentukan **Grade** menggunakan percabangan `if - elif - else`:
   - `Nilai Akhir >= 80` → Grade **`A`**
   - `Nilai Akhir >= 70` → Grade **`B`**
   - `Nilai Akhir >= 60` → Grade **`C`**
   - `Nilai Akhir < 60`  → Grade **`D`**
5. Tampilkan hasil Nama, Nilai Akhir, dan Grade ke layar.

---

### 🧩 Kerangka Awal (*Starter Code* — Python 3)

Jika Anda masih bingung memulai, salin kerangka berikut dan lengkapi bagian `# TODO`:

```python
print("=== PROGRAM CEK GRADE MAHASISWA ===")

for i in range(1, 4):
    print(f"\nData Mahasiswa ke-{i}")
    nama = input("Masukkan Nama  : ")
    tugas = float(input("Nilai Tugas    : "))
    ujian = float(input("Nilai Ujian    : "))

    # TODO 1: Hitung nilai_akhir = (0.4 * tugas) + (0.6 * ujian)
    nilai_akhir = 0

    # TODO 2: Tentukan grade ('A', 'B', 'C', atau 'D') dengan if-elif-else
    grade = ""

    print(f"Hasil -> {nama} | Nilai Akhir: {nilai_akhir:.1f} | Grade: {grade}")
```

### 💻 Contoh Output yang Diharapkan

```text
=== PROGRAM CEK GRADE MAHASISWA ===

Data Mahasiswa ke-1
Masukkan Nama  : Budi
Nilai Tugas    : 85
Nilai Ujian    : 80
Hasil -> Budi | Nilai Akhir: 82.0 | Grade: A

Data Mahasiswa ke-2
Masukkan Nama  : Siti
Nilai Tugas    : 70
Nilai Ujian    : 75
Hasil -> Siti | Nilai Akhir: 73.0 | Grade: B

Data Mahasiswa ke-3
Masukkan Nama  : Andi
Nilai Tugas    : 50
Nilai Ujian    : 55
Hasil -> Andi | Nilai Akhir: 53.0 | Grade: D
```

---

## 📊 Rubrik Penilaian UTS (Skala 100 — Bobot 30%)

| Bagian & Kriteria | Bobot | Indikator |
| :--- | :---: | :--- |
| **Bagian A: Soal 1 (Flowchart/Pseudocode)** | 15% | Alur input, kondisi `>= 60`, dan output benar. |
| **Bagian A: Soal 2 & 3 (Operator & Loop)** | 25% | Jawaban output operator (`3`, `1`, `False`) dan hasil `total = 10` tepat. |
| **Bagian B: Input, Variabel & Rumus** | 20% | Tipe data `float`/`int` tepat dan rumus nilai akhir akurat. |
| **Bagian B: Percabangan Grade (`A/B/C/D`)** | 25% | Kondisi `if-elif-else` sesuai batas nilai (`80`, `70`, `60`). |
| **Bagian B: Perulangan & Kerapian Output** | 15% | Program berjalan untuk 3 mahasiswa tanpa error sintaks. |

---

## 📦 Ketentuan Pengumpulan (EdLink)

1. **Platform & Sifat:** Dikumpulkan secara **Individu** melalui **EdLink** pada menu **"Tugas - UTS"**.
2. **Batas Pengumpulan:** Paling lambat **31 Desember 2026, pukul 23:59 WIB** (tidak mengizinkan pengumpulan setelah batas waktu; maksimal ukuran file **20 MB**).
3. **Berkas yang Diunggah:** Jawaban Bagian A (PDF/foto jelas) serta kode program Bagian B (`.py`/`.cpp`) dan **screenshot output terminal** dalam 1 arsip `UTS_Alpro_NIM_Nama.zip` (atau `.pdf`).
