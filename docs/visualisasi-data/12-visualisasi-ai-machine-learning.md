# 📘 Modul 12: Visualisasi Model AI, Machine Learning & Reduksi Dimensi

::: tip 🧠 Versi kanvas 3D interaktif
Materi minggu ini tersedia sebagai **kanvas 3D isometrik 8 tahap**: dari 64 dimensi fitur, proyeksi PCA, klaster t-SNE/UMAP, empat sel confusion matrix, kurva ROC vs PR, feature importance, diagnostik residual, hingga SHAP waterfall. Kamu bisa memutar kamera, zoom, dan mengganti tahap langsung di kanvas.

[**Buka Kanvas 3D Minggu 12 →**](/visualisasi-data/canvas-minggu-12)
:::

## 🎯 Capaian Pembelajaran (Sub-CPMK 4)

Setelah mempelajari modul ini, mahasiswa diharapkan mampu:

1. Memvisualisasikan data berdimensi tinggi ke ruang 2D/3D dengan **PCA**, **t-SNE**, dan **UMAP**, serta menjelaskan perbedaan asumsi dan batas interpretasinya.
2. Mengevaluasi model klasifikasi melalui **confusion matrix**, **ROC-AUC**, **Precision-Recall**, dan **kurva kalibrasi**, termasuk pada data tidak seimbang.
3. Mendiagnosis model regresi melalui **predicted vs actual**, **residual vs fitted**, **Q-Q plot**, dan indikasi **heteroskedastisitas**.
4. Menjelaskan perilaku model dengan **feature importance**, **permutation importance**, **PDP/ICE**, **SHAP**, dan **LIME** secara tepat guna.
5. Memvisualisasikan struktur model (**decision tree**, koefisien linear) dan **kurva pembelajaran** untuk membaca overfitting/underfitting.
6. Menyajikan visualisasi model AI secara jujur: menyertakan ketidakpastian, baseline, konteks data, dan batasan interpretasi.

---

## 1. Peta Visualisasi AI/ML

Visualisasi model bukan sekadar mempercantik laporan. Setiap grafik harus menjawab satu pertanyaan: apakah data terpisah, apakah model bekerja, mengapa prediksi ini keluar, atau di mana model gagal.

```mermaid
flowchart TD
    D["📊 Data & Fitur<br>PCA · t-SNE · UMAP · pair plot"] --> M["🧠 Model<br>tree · koefisien · arsitektur"]
    M --> E["🎯 Evaluasi<br>confusion matrix · ROC · PR · residual"]
    E --> X["🔍 Penjelasan<br>importance · PDP · SHAP · LIME"]
    X --> A["✅ Keputusan<br>threshold · perbaikan · rilis"]

    style D fill:#eff6ff,stroke:#2563eb,stroke-width:2px
    style M fill:#fdf4ff,stroke:#9333ea,stroke-width:2px
    style E fill:#fef3c7,stroke:#d97706,stroke-width:2px
    style X fill:#ecfdf5,stroke:#059669,stroke-width:2px
    style A fill:#f1f5f9,stroke:#475569,stroke-width:2px
```

| Lapisan | Pertanyaan | Grafik yang lazim | Risiko utama |
| :--- | :--- | :--- | :--- |
| **Data** | Apakah kelas/klaster terpisah? | PCA, t-SNE, UMAP, pair plot | Sumbu dan jarak tidak selalu bermakna |
| **Model** | Bagaimana model mengambil keputusan? | Pohon, koefisien, arsitektur | Struktur besar sulit dibaca |
| **Evaluasi** | Seberapa baik model bekerja? | Confusion matrix, ROC, PR, residual | Akurasi menyesatkan pada data tidak seimbang |
| **Penjelasan** | Mengapa prediksi ini muncul? | Importance, PDP, SHAP, LIME | Korelasi disalahartikan sebagai kausalitas |

::: info 💡 Prinsip
Grafik evaluasi harus menyertakan **baseline**, **ukuran sampel**, dan **ketidakpastian** bila ada. Grafik penjelasan harus menyebut **model, dataset, dan versi** yang dijelaskan.
:::

---

## 2. Reduksi Dimensi: PCA vs t-SNE vs UMAP

Dataset nyata sering memiliki puluhan hingga ribuan fitur. Reduksi dimensi memproyeksikan data ke 2D/3D agar pola, klaster, dan outlier dapat dilihat — dengan konsekuensi informasi tertentu hilang.

### A. Principal Component Analysis (PCA)

PCA adalah transformasi **linear**. Ia mencari arah (komponen utama) yang memaksimalkan variansi data, dengan komponen saling ortogonal.

- **Wajib standarisasi** fitur sebelum PCA jika satuan berbeda (mis. usia vs pendapatan).
- `explained_variance_ratio_` menyatakan porsi variansi yang dijelaskan tiap komponen.
- `PCA(n_components=0.95)` memilih komponen yang cukup untuk menjelaskan 95% variansi.
- **Scree plot** membantu memilih jumlah komponen.
- **Biplot** (skor + loading) membantu melihat fitur mana yang mendorong arah komponen.
- PCA **tidak** dirancang untuk memisahkan kelas; ia mempertahankan variansi global, bukan label.

::: warning ⚠️ Interpretasi
PC1/PC2 bukan variabel asli. Jangan memberi nama “tinggi badan” pada sebuah komponen hanya karena loading terbesarnya adalah fitur tersebut. Jelaskan arah dan fitur dominan, bukan klaim kausal.
:::

### B. t-SNE

t-SNE memodelkan kedekatan lokal antar titik dan memproyeksikannya ke ruang rendah dengan distribusi t-Student. Ia sangat baik untuk **menampilkan klaster lokal**, tetapi:

- **Sumbu x/y tidak memiliki makna** dan tidak dapat dibandingkan antar-run.
- **Jarak antar klaster** tidak proporsional; ukuran klaster juga tidak bermakna.
- Hasil **stokastik**: `random_state` membuat reproducible, tetapi kesimpulan harus diuji pada beberapa seed.
- **Perplexity** (default 30, rentang wajar 5–50) mengatur ukuran lingkungan efektif. Nilai kecil menonjolkan detail lokal; nilai besar menonjolkan struktur global.
- t-SNE mahal untuk data besar; untuk eksplorasi awal gunakan PCA, lalu t-SNE pada subset.
- Jangan memakai koordinat t-SNE sebagai fitur untuk model produksi.

### C. UMAP

UMAP membangun graf kedekatan dan mengoptimalkan tata letak berdimensi rendah. Kelebihannya: lebih cepat daripada t-SNE pada banyak kasus, sering mempertahankan struktur global lebih baik, dan dapat digunakan untuk reduksi dimensi umum. Namun:

- Sumbu tetap **tidak bermakna**.
- `n_neighbors` dan `min_dist` memengaruhi bentuk embedding secara signifikan.
- Klaim “UMAP lebih benar” tidak tepat; pilih berdasarkan pertanyaan dan validasi.

### D. Perbandingan praktis

| Aspek | PCA | t-SNE | UMAP |
| :--- | :--- | :--- | :--- |
| Jenis | Linear | Non-linear | Non-linear (graf) |
| Menjaga | Variansi global | Kedekatan lokal | Lokal + sebagian global |
| Sumbu bermakna | Ya (kombinasi linear) | Tidak | Tidak |
| Stokastik | Tidak | Ya | Ya |
| Cepat untuk data besar | Ya | Relatif lambat | Lebih cepat |
| Untuk fitur model | Bisa (dengan validasi) | Tidak disarankan | Tidak disarankan |

**Cara membaca embedding:** cari pemisahan yang konsisten, tumpang tindih, dan outlier; verifikasi dengan metrik pada ruang asli. Jangan menyimpulkan kausalitas dari kedekatan visual.

---

## 3. Evaluasi Model Klasifikasi

### A. Confusion matrix dan metrik turunannya

Confusion matrix menampilkan empat sel: True Positive (TP), False Positive (FP), False Negative (FN), True Negative (TN).

| Metrik | Rumus | Pertanyaan |
| :--- | :--- | :--- |
| Accuracy | (TP+TN)/total | Berapa persen benar secara keseluruhan? |
| Precision | TP/(TP+FP) | Dari yang diprediksi positif, berapa yang benar? |
| Recall/Sensitivity | TP/(TP+FN) | Dari yang benar-benar positif, berapa yang tertangkap? |
| Specificity | TN/(TN+FP) | Dari yang benar-benar negatif, berapa yang benar? |
| F1-score | 2·(P·R)/(P+R) | Kompromi precision dan recall |

::: warning ⚠️ Accuracy paradox
Pada data 95% negatif, model yang selalu menebak “negatif” mendapat akurasi 95% tetapi tidak mendeteksi satu pun kasus positif. Selalu lihat **confusion matrix** dan **recall kelas minoritas**.
:::

Normalisasi matrix juga menentukan cerita: normalisasi **baris** memberi recall per kelas; normalisasi **kolom** memberi precision per kelas. Tuliskan pilihan normalisasi di caption.

### B. ROC-AUC vs Precision-Recall

- **ROC** memplot True Positive Rate terhadap False Positive Rate pada berbagai threshold. AUC mengukur kemampuan ranking secara keseluruhan.
- **PR curve** memplot precision terhadap recall. Pada kelas minoritas yang langka, PR lebih informatif karena fokus pada prediksi positif.
- Baseline PR bukan 0,5, melainkan **prevalensi kelas positif**. Baseline ROC adalah garis diagonal.
- AUC tinggi tidak menjamin kalibrasi probabilitas baik, dan tidak memilih threshold untuk Anda.

### C. Kalibrasi dan pemilihan threshold

Model bisa memiliki AUC tinggi tetapi probabilitas yang terlalu percaya diri. **Reliability diagram** membandingkan probabilitas prediksi dengan frekuensi aktual. **Brier score** merangkum error probabilitas.

Pemilihan threshold harus mempertimbangkan **biaya kesalahan**: false negative pada skrining kanker jauh lebih mahal daripada false positive. Gunakan matriks biaya, bukan default 0,5.

---

## 4. Evaluasi Model Regresi & Diagnostik Residual

Metrik regresi saja tidak cukup. Dua model dengan RMSE sama bisa memiliki pola kesalahan yang sangat berbeda.

| Metrik | Makna | Catatan |
| :--- | :--- | :--- |
| MAE | Rata-rata error absolut | Mudah diinterpretasi, robust terhadap outlier |
| RMSE | Akar rata-rata error kuadrat | Menghukum error besar |
| R² | Proporsi variansi target yang dijelaskan | Bisa negatif pada model buruk |
| Residual | y_actual − y_pred | Bahan diagnostik utama |

**Empat plot wajib:**

1. **Predicted vs actual** — titik ideal di diagonal; pola sistematis menandakan bias.
2. **Residual vs fitted** — harus acak di sekitar nol; bentuk corong menandakan **heteroskedastisitas**.
3. **Histogram/Q-Q residual** — memeriksa normalitas residual (untuk inferensi).
4. **Residual vs fitur penting** — mencari pola yang belum ditangkap model.

Heteroskedastisitas tidak selalu “salah”, tetapi membuat interval kepercayaan dan uji signifikansi tidak valid. Perbaikan: transformasi target (log), model yang mengakomodasi variansi, atau fitur tambahan.

---

## 5. Explainable AI (XAI)

### A. Global vs lokal

- **Global**: pola umum model — feature importance, PDP, SHAP summary.
- **Lokal**: alasan satu prediksi — SHAP waterfall/force, LIME.
- **Model-specific**: koefisien linear, impurity importance, struktur pohon.
- **Model-agnostic**: permutation importance, PDP, SHAP (dengan explainer yang sesuai), LIME.

### B. Feature importance: impurity vs permutation

**Impurity importance** (Gini/entropy) cepat, tetapi cenderung bias ke fitur kontinu dengan banyak nilai unik dan dapat menyesatkan pada fitur berkorelasi.

**Permutation importance** mengacak satu fitur pada data uji dan mengukur penurunan performa. Ia menjawab “seberapa bergantung model pada fitur ini untuk prediksi yang benar?” — tetapi:

- Fitur berkorelasi dapat saling menggantikan sehingga importance keduanya rendah.
- Harus dihitung pada data uji/validasi, bukan data latih.
- Ulangi beberapa kali untuk melihat variabilitas.

### C. Partial Dependence (PDP) dan ICE

PDP menunjukkan efek rata-rata satu/dua fitur terhadap prediksi, dengan memarginalkan fitur lain. **ICE** menampilkan kurva per observasi sehingga heterogenitas efek terlihat.

- PDP mengasumsikan fitur yang dijelaskan **independen** dari fitur lain; pada fitur berkorelasi, kurva dapat mengevaluasi kombinasi yang tidak realistis.
- PDP dapat **ekstrapolasi** di luar rentang data.
- Gunakan ICE untuk melihat apakah efek rata-rata menyembunyikan subgroups.

### D. SHAP

SHAP berasal dari teori permainan kooperatif (Shapley values): kontribusi setiap fitur terhadap prediksi dihitung sebagai rata-rata kontribusi marginal pada semua urutan fitur.

- **TreeSHAP** efisien untuk model pohon.
- **Summary plot** (beeswarm/bar) untuk global.
- **Waterfall/force** untuk satu prediksi.
- **Dependence plot** untuk bentuk efek dan interaksi.
- SHAP menjelaskan **model**, bukan dunia nyata; korelasi antarfitur tetap dapat mendistorsi atribusi.

### E. LIME

LIME membangun model surrogate lokal yang sederhana di sekitar satu prediksi. Hasilnya mudah dibaca, tetapi **tidak stabil**: sampel dan seed berbeda dapat memberi penjelasan berbeda. Gunakan sebagai alat eksplorasi, bukan bukti tunggal.

### F. Visualisasi model AI modern

- **Embedding projector**: ambil representasi lapisan terakhir, reduksi dengan PCA/UMAP, warnai berdasarkan kelas; berguna untuk melihat organisasi fitur.
- **Saliency/attention map**: menyorot area input yang memengaruhi prediksi. Perhatikan: attention bukan kausalitas, dan saliency bisa rapuh terhadap perturbasi kecil.
- **Feature maps/filter**: membantu debugging CNN, tetapi sulit ditafsirkan tanpa konteks.
- **Model card**: sertakan data, metrik per subgroup, batasan, dan penggunaan yang tidak disarankan.

### G. Batasan etis

Visualisasi XAI dapat memberi rasa percaya yang berlebihan. Selalu sertakan: dataset dan periode, metrik per subgroup, ketidakpastian, serta peringatan bahwa penjelasan model bukan penjelasan fenomena.

---

## 6. Struktur Model dan Kurva Pembelajaran

### A. Pohon keputusan

`plot_tree` menampilkan fitur, threshold, impurity, jumlah sampel, dan distribusi kelas. Batasi `max_depth` agar gambar terbaca; pohon penuh cenderung tidak dapat dibaca dan overfit.

### B. Koefisien model linear

Untuk regresi/logistik linear, plot koefisien terstandarisasi dengan interval kepercayaan. Koefisien **bukan** importance kausal; ia bergantung pada skala, korelasi, dan spesifikasi model.

### C. Learning curve dan validation curve

- **Learning curve**: performa training vs validasi terhadap jumlah data. Gap besar = overfitting; kedua kurva rendah = underfitting.
- **Validation curve**: performa terhadap satu hyperparameter (mis. `max_depth`). Pilih nilai di titik validasi terbaik, bukan training terbaik.

---

## 7. Praktikum Hands-on Python

::: tip 🧪 Persiapan
```bash
pip install numpy pandas matplotlib seaborn scipy scikit-learn plotly
# opsional untuk lab lanjutan
pip install umap-learn shap
```
Gunakan Python 3.10+ dan scikit-learn 1.2+. Semua contoh memakai `random_state=42` agar reproducible.
:::

| Lab | Topik | Output |
| :--- | :--- | :--- |
| 1 | PCA + scree plot | Ruang PC1–PC2 dan variansi terjelaskan |
| 2 | t-SNE | Embedding 2D dataset digits |
| 3 | Evaluasi klasifikasi | Confusion matrix, ROC, PR, kalibrasi |
| 4 | Regresi & residual | Predicted vs actual, residual vs fitted, Q-Q |
| 5 | Importance & PDP | Impurity vs permutation, kurva PDP |
| 6 | SHAP | Summary plot global |
| 7 | Pohon & learning curve | Struktur pohon dan kurva performa |

---

### Lab 1 — PCA dan Scree Plot

```python
import numpy as np
import pandas as pd
import matplotlib.pyplot as plt
from sklearn.datasets import load_wine
from sklearn.preprocessing import StandardScaler
from sklearn.decomposition import PCA

wine = load_wine()
X = StandardScaler().fit_transform(wine.data)
y = wine.target

pca = PCA(n_components=3)
Z = pca.fit_transform(X)
ratio = pca.explained_variance_ratio_

df = pd.DataFrame(Z, columns=["PC1", "PC2", "PC3"])
df["kelas"] = [wine.target_names[i] for i in y]

fig, axes = plt.subplots(1, 2, figsize=(12, 4.5))

for nama in wine.target_names:
    subset = df[df["kelas"] == nama]
    axes[0].scatter(subset["PC1"], subset["PC2"], s=28, alpha=0.8, label=nama)

axes[0].set(
    xlabel=f"PC1 ({ratio[0]:.1%} variansi)",
    ylabel=f"PC2 ({ratio[1]:.1%} variansi)",
    title="Ruang PCA dataset Wine",
)
axes[0].legend(frameon=False)
axes[0].grid(alpha=0.25)

axes[1].bar(np.arange(1, 4), ratio * 100, color="#0d9488", alpha=0.85)
axes[1].plot(np.arange(1, 4), np.cumsum(ratio) * 100, "o-", color="#c41e22")
axes[1].set(
    xlabel="Komponen utama",
    ylabel="Variansi terjelaskan (%)",
    title="Scree plot dan variansi kumulatif",
    xticks=[1, 2, 3],
)
axes[1].grid(axis="y", alpha=0.25)

plt.tight_layout()
plt.show()

print(f"Total variansi 2 komponen: {ratio[:2].sum():.1%}")
```

**Yang diamati:** apakah kultivar terpisah; berapa variansi yang hilang saat turun ke 2D; apakah PC1/PC2 didominasi fitur tertentu (periksa `pca.components_`).

**Opsional — 3D interaktif dengan Plotly:**

```python
import plotly.express as px

fig3d = px.scatter_3d(
    df, x="PC1", y="PC2", z="PC3", color="kelas",
    opacity=0.8, title="PCA 3D dataset Wine",
)
fig3d.write_html("pca_wine_3d.html")
```

---

### Lab 2 — t-SNE pada Dataset Digits

```python
import matplotlib.pyplot as plt
from sklearn.datasets import load_digits
from sklearn.manifold import TSNE
from sklearn.preprocessing import StandardScaler

digits = load_digits()
X = StandardScaler().fit_transform(digits.data)

tsne = TSNE(
    n_components=2,
    perplexity=30,
    init="pca",
    learning_rate="auto",
    random_state=42,
)
Z = tsne.fit_transform(X)

fig, ax = plt.subplots(figsize=(8, 7))
for angka in range(10):
    mask = digits.target == angka
    ax.scatter(Z[mask, 0], Z[mask, 1], s=14, alpha=0.75, label=str(angka))

ax.set_title("t-SNE dataset digits (perplexity = 30)")
ax.set_xlabel("dimensi t-SNE 1")
ax.set_ylabel("dimensi t-SNE 2")
ax.legend(title="Digit", bbox_to_anchor=(1.02, 1), loc="upper left", frameon=False)
ax.grid(alpha=0.2)
plt.tight_layout()
plt.show()
```

**Yang diamati:** klaster digit yang terpisah/tercampur; pengaruh perplexity (coba 5, 30, 50); stabilitas antar-seed. Ingat: jarak antar klaster tidak bermakna.

---

### Lab 3 — Dashboard Evaluasi Klasifikasi

```python
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns

from sklearn.datasets import load_breast_cancer
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import (
    confusion_matrix,
    roc_curve,
    auc,
    precision_recall_curve,
    average_precision_score,
)
from sklearn.calibration import CalibrationDisplay

cancer = load_breast_cancer()
X_train, X_test, y_train, y_test = train_test_split(
    cancer.data, cancer.target,
    test_size=0.3, stratify=cancer.target, random_state=42,
)

model = RandomForestClassifier(n_estimators=300, random_state=42, n_jobs=-1)
model.fit(X_train, y_train)

prob = model.predict_proba(X_test)[:, 1]
pred = (prob >= 0.5).astype(int)

fig, axes = plt.subplots(2, 2, figsize=(12, 9))

# A. Confusion matrix: jumlah + persentase per baris (recall)
cm = confusion_matrix(y_test, pred)
row_total = cm.sum(axis=1, keepdims=True)
annot = np.array([
    [f"{cm[i, j]}\n{cm[i, j] / row_total[i, 0]:.1%}" for j in range(2)]
    for i in range(2)
])
sns.heatmap(
    cm, annot=annot, fmt="", cmap="Blues", cbar=False,
    xticklabels=cancer.target_names, yticklabels=cancer.target_names,
    ax=axes[0, 0],
)
axes[0, 0].set_title("A. Confusion matrix (jumlah & recall per kelas)")
axes[0, 0].set_xlabel("Prediksi")
axes[0, 0].set_ylabel("Aktual")

# B. ROC
fpr, tpr, _ = roc_curve(y_test, prob)
roc_auc = auc(fpr, tpr)
axes[0, 1].plot(fpr, tpr, color="#0284c7", lw=2.5, label=f"RF (AUC = {roc_auc:.3f})")
axes[0, 1].plot([0, 1], [0, 1], "--", color="#94a3b8", label="Acak (AUC = 0.500)")
axes[0, 1].set(title="B. Kurva ROC", xlabel="False Positive Rate", ylabel="True Positive Rate")
axes[0, 1].legend(loc="lower right", frameon=False)
axes[0, 1].grid(alpha=0.25)

# C. Precision-Recall
precision, recall, _ = precision_recall_curve(y_test, prob)
ap = average_precision_score(y_test, prob)
prevalensi = y_test.mean()
axes[1, 0].plot(recall, precision, color="#c41e22", lw=2.5, label=f"RF (AP = {ap:.3f})")
axes[1, 0].axhline(prevalensi, ls="--", color="#94a3b8", label=f"Baseline ({prevalensi:.2f})")
axes[1, 0].set(title="C. Kurva Precision-Recall", xlabel="Recall", ylabel="Precision")
axes[1, 0].legend(frameon=False)
axes[1, 0].grid(alpha=0.25)

# D. Kalibrasi
CalibrationDisplay.from_estimator(
    model, X_test, y_test, n_bins=10, strategy="uniform",
    ax=axes[1, 1], name="Random Forest",
)
axes[1, 1].set_title("D. Kurva kalibrasi (reliability diagram)")
axes[1, 1].grid(alpha=0.25)

plt.tight_layout()
plt.show()

print(f"Accuracy: {(pred == y_test).mean():.3f} | ROC-AUC: {roc_auc:.3f} | AP: {ap:.3f}")
```

**Yang diamati:** Trade-off recall/precision; apakah probabilitas model mendekati diagonal kalibrasi; apakah PR lebih relevan daripada ROC pada data tidak seimbang.

---

### Lab 4 — Regresi dan Diagnostik Residual

```python
import numpy as np
import matplotlib.pyplot as plt
from scipy import stats

from sklearn.datasets import load_diabetes
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score

diabetes = load_diabetes()
X_train, X_test, y_train, y_test = train_test_split(
    diabetes.data, diabetes.target, test_size=0.25, random_state=42,
)

reg = RandomForestRegressor(n_estimators=300, random_state=42, n_jobs=-1)
reg.fit(X_train, y_train)
pred = reg.predict(X_test)
resid = y_test - pred

mae = mean_absolute_error(y_test, pred)
rmse = np.sqrt(mean_squared_error(y_test, pred))
r2 = r2_score(y_test, pred)

fig, axes = plt.subplots(1, 3, figsize=(15, 4.2))

# A. Predicted vs actual
axes[0].scatter(y_test, pred, s=20, alpha=0.7, color="#0284c7")
batas = [min(y_test.min(), pred.min()), max(y_test.max(), pred.max())]
axes[0].plot(batas, batas, "--", color="#111111", lw=1.2)
axes[0].set(title="A. Predicted vs actual", xlabel="Aktual", ylabel="Prediksi")
axes[0].grid(alpha=0.25)

# B. Residual vs fitted
axes[1].scatter(pred, resid, s=20, alpha=0.7, color="#c41e22")
axes[1].axhline(0, color="#111111", lw=1.2)
axes[1].set(title="B. Residual vs fitted", xlabel="Nilai fitted", ylabel="Residual")
axes[1].grid(alpha=0.25)

# C. Q-Q plot
stats.probplot(resid, dist="norm", plot=axes[2])
axes[2].set_title("C. Q-Q plot residual")

plt.tight_layout()
plt.show()
print(f"MAE: {mae:.1f} | RMSE: {rmse:.1f} | R²: {r2:.3f}")
```

**Yang diamati:** Pola corong pada residual vs fitted (heteroskedastisitas), outlier, dan penyimpangan ekor pada Q-Q. Coba transformasi `log1p(y)` dan bandingkan.

---


::: info 🔗 Kelanjutan Lab 3
Lab 5, 6, dan 7 menggunakan `model`, `cancer`, `X_test`, dan `y_test` yang dibuat pada **Lab 3**. Jalankan Lab 3 terlebih dahulu dalam notebook yang sama.
:::
### Lab 5 — Impurity vs Permutation Importance + PDP

```python
import numpy as np
import pandas as pd
import matplotlib.pyplot as plt

from sklearn.inspection import permutation_importance, PartialDependenceDisplay

# Gunakan model dan data uji dari Lab 3
fitur = cancer.feature_names

# A. Impurity importance
impurity = (
    pd.Series(model.feature_importances_, index=fitur)
    .sort_values(ascending=False)
    .head(10)
)

# B. Permutation importance pada data uji
perm = permutation_importance(
    model, X_test, y_test,
    n_repeats=20, random_state=42, scoring="accuracy",
)
urutan = perm.importances_mean.argsort()[-10:]

fig, axes = plt.subplots(1, 2, figsize=(14, 5))
impurity.sort_values().plot.barh(ax=axes[0], color="#0d9488")
axes[0].set_title("A. Impurity importance (bias ke fitur kontinu)")
axes[0].set_xlabel("Gini importance")

axes[1].boxplot(perm.importances[urutan].T, orientation="horizontal")
axes[1].set_yticks(range(1, len(urutan) + 1))
axes[1].set_yticklabels([fitur[i] for i in urutan], fontsize=9)
axes[1].set_title("B. Permutation importance (data uji, 20 ulangan)")
axes[1].set_xlabel("Penurunan accuracy")

plt.tight_layout()
plt.show()

# C. PDP dua fitur teratas
fig, axes = plt.subplots(1, 2, figsize=(12, 4.2))
for ax, idx in zip(axes, [0, 3]):
    PartialDependenceDisplay.from_estimator(model, X_test, [idx], ax=ax)
    ax.set_title(f"PDP: {fitur[idx]}")
plt.tight_layout()
plt.show()
```

**Yang diamati:** Apakah urutan importance berbeda; lebar kotak permutation (ketidakpastian); bentuk PDP (monoton, jenuh, atau berubah arah).

---

### Lab 6 — SHAP Summary (Opsional)

```python
import shap

explainer = shap.TreeExplainer(model)
shap_values = explainer.shap_values(X_test)

# Kompatibilitas versi SHAP: list [kelas 0, kelas 1] atau array 3D
if isinstance(shap_values, list):
    shap_values = shap_values[1]
elif getattr(shap_values, "ndim", 2) == 3:
    shap_values = shap_values[:, :, 1]

shap.summary_plot(
    shap_values, X_test,
    feature_names=cancer.feature_names,
    plot_type="dot",
    show=True,
)
```

**Yang diamati:** Fitur dengan kontribusi besar, arah kontribusi (positif/negatif), dan sebaran nilai fitur. Ingat: SHAP menjelaskan model, bukan sebab-akibat biologis.

---

### Lab 7 — Pohon Keputusan dan Learning Curve

```python
import numpy as np
import matplotlib.pyplot as plt

from sklearn.tree import DecisionTreeClassifier, plot_tree
from sklearn.model_selection import learning_curve, StratifiedKFold

# A. Pohon dangkal agar terbaca
pohon = DecisionTreeClassifier(max_depth=2, random_state=42)
pohon.fit(X_train, y_train)

fig, ax = plt.subplots(figsize=(12, 5))
plot_tree(
    pohon,
    feature_names=cancer.feature_names,
    class_names=cancer.target_names,
    filled=True,
    rounded=True,
    fontsize=8,
    ax=ax,
)
ax.set_title("Pohon keputusan (max_depth = 2)")
plt.tight_layout()
plt.show()

# B. Learning curve
ukuran, skor_train, skor_valid = learning_curve(
    model, cancer.data, cancer.target,
    cv=StratifiedKFold(5, shuffle=True, random_state=42),
    train_sizes=np.linspace(0.1, 1.0, 5),
    scoring="accuracy",
    n_jobs=-1,
)

fig, ax = plt.subplots(figsize=(8, 4.5))
ax.plot(ukuran, skor_train.mean(axis=1), "o-", label="Training")
ax.fill_between(ukuran, skor_train.mean(1) - skor_train.std(1), skor_train.mean(1) + skor_train.std(1), alpha=0.15)
ax.plot(ukuran, skor_valid.mean(axis=1), "o-", label="Validasi")
ax.fill_between(ukuran, skor_valid.mean(1) - skor_valid.std(1), skor_valid.mean(1) + skor_valid.std(1), alpha=0.15)
ax.set(title="Learning curve Random Forest", xlabel="Jumlah sampel training", ylabel="Accuracy")
ax.legend(frameon=False)
ax.grid(alpha=0.25)
plt.tight_layout()
plt.show()
```

**Yang diamati:** Gap training–validasi (overfitting), apakah kurva validasi masih naik (tambah data), dan kompleksitas pohon yang masih terbaca.

---

## 8. Kesalahan Umum & Checklist

| Kesalahan | Mengapa berbahaya | Perbaikan |
| :--- | :--- | :--- |
| PCA tanpa standarisasi | Fitur berskala besar mendominasi | `StandardScaler` sebelum PCA |
| Menafsirkan jarak/ukuran klaster t-SNE | Distorsi geometri | Gunakan hanya untuk pola lokal; verifikasi metrik |
| Memakai koordinat t-SNE sebagai fitur | Tidak stabil dan tidak bermakna | Gunakan fitur asli/PCA dengan validasi |
| Akurasi pada data tidak seimbang | Kelas minoritas diabaikan | Confusion matrix, recall, PR, biaya |
| ROC untuk kelas sangat langka | Terlihat terlalu optimistis | Precision-Recall + baseline prevalensi |
| Threshold default 0,5 | Tidak sesuai biaya kesalahan | Optimasi threshold dengan matriks biaya |
| Importance dari data training | Overfit dan tidak general | Permutation importance di data uji |
| PDP pada fitur berkorelasi | Mengevaluasi kombinasi tidak realistis | ICE, subgroup, atau hati-hati |
| SHAP dianggap kausalitas | Atribusi model ≠ sebab-akibat | Nyatakan batasan dan uji tambahan |
| R² tinggi tanpa residual plot | Pola error tersembunyi | Empat plot diagnostik |
| Grafik 3D tanpa alasan | Sulit dibaca dan membandingkan | 2D small multiples |

**Checklist sebelum publikasi grafik model:**

- [ ] Pertanyaan yang dijawab jelas dan grafiknya sesuai.
- [ ] Dataset, jumlah sampel, dan periode disebutkan.
- [ ] Baseline dan metrik pembanding ada.
- [ ] Sumbu, satuan, dan normalisasi dijelaskan.
- [ ] Ketidakpastian (CI/std/seed) ditampilkan bila relevan.
- [ ] Metrik dilaporkan per subgroup bila menyangkut orang.
- [ ] Tidak ada data pribadi/kredensial dalam contoh.
- [ ] Kode dan `random_state` tersedia untuk reproduksi.
- [ ] Batasan interpretasi dan risiko penyalahgunaan ditulis.

---

## 9. Rangkuman

::: tip 💡 Lima hal yang perlu diingat
1. **PCA** linear dan menjaga variansi global; **t-SNE/UMAP** menjaga kedekatan lokal, tetapi sumbu dan jaraknya tidak bermakna.
2. **Akurasi bukan segalanya**: gunakan confusion matrix, recall kelas minoritas, PR curve, dan kalibrasi.
3. **Residual adalah cerita**: predicted vs actual, residual vs fitted, dan Q-Q mengungkap pola yang tidak terlihat dari RMSE.
4. **XAI menjelaskan model, bukan dunia**: bandingkan impurity vs permutation, gunakan PDP/ICE dengan asumsi yang disadari, dan SHAP untuk atribusi.
5. **Visualisasi yang baik jujur**: sertakan baseline, ketidakpastian, konteks data, dan batasan.
:::

---

## 10. Tugas Praktikum 12 (Mandiri)

Kerjakan minimal **empat** dari lima tugas berikut. Kumpulkan notebook/script, 5–7 gambar, dan interpretasi singkat 1 halaman.

1. **Perbandingan reduksi dimensi**
   - Gunakan `load_digits()`.
   - Bandingkan PCA (2 komponen), t-SNE (perplexity 5, 30, 50), dan UMAP (opsional).
   - Laporkan klaster yang terpisah/tercampur, pengaruh perplexity, dan stabilitas 3 seed.
   - Jelaskan mengapa jarak antar klaster tidak boleh ditafsirkan secara literal.

2. **Klasifikasi data tidak seimbang**
   - Buat data sintetis dengan `make_classification(weights=[0.95, 0.05])` atau gunakan dataset fraud.
   - Latih model, tampilkan confusion matrix, ROC, dan PR.
   - Pilih threshold berdasarkan matriks biaya (mis. FN 10× lebih mahal daripada FP).
   - Bandingkan kesimpulan ROC vs PR.

3. **Diagnostik regresi**
   - Gunakan `load_diabetes` atau data sintetis.
   - Tampilkan predicted vs actual, residual vs fitted, dan Q-Q.
   - Identifikasi heteroskedastisitas/outlier; coba transformasi target dan bandingkan metrik.

4. **XAI terapan**
   - Bandingkan impurity importance dan permutation importance pada data uji.
   - Tampilkan PDP/ICE untuk dua fitur teratas.
   - Tampilkan SHAP summary dan jelaskan satu prediksi lokal.
   - Sebutkan batasan penjelasan yang Anda buat.

5. **Pohon dan kurva pembelajaran**
   - Latih decision tree dengan `max_depth` 2–10.
   - Plot pohon depth 2 dan learning/validation curve.
   - Tentukan kedalaman yang wajar dan jelaskan indikasi overfitting.

**Format laporan:** tujuan → data → metode → grafik → interpretasi → batasan → kesimpulan. Sertakan kode yang dapat dijalankan dan sebutkan versi library.

---

## 📚 Referensi

- scikit-learn — *Principal Component Analysis*: <https://scikit-learn.org/stable/modules/decomposition.html#principal-component-analysis-pca>
- scikit-learn — *t-SNE*: <https://scikit-learn.org/stable/modules/manifold.html#t-distributed-stochastic-neighbor-embedding-t-sne>
- scikit-learn — *Metrics and scoring*: <https://scikit-learn.org/stable/modules/model_evaluation.html>
- scikit-learn — *Probability calibration*: <https://scikit-learn.org/stable/modules/calibration.html>
- scikit-learn — *Permutation feature importance*: <https://scikit-learn.org/stable/modules/permutation_importance.html>
- scikit-learn — *Partial dependence and ICE*: <https://scikit-learn.org/stable/modules/partial_dependence.html>
- SHAP documentation: <https://shap.readthedocs.io/>
- UMAP documentation: <https://umap-learn.readthedocs.io/>
- Molnar, C. — *Interpretable Machine Learning*: <https://christophm.github.io/interpretable-ml-book/>
- van der Maaten, L. & Hinton, G. (2008) — *Visualizing Data using t-SNE*: <https://www.jmlr.org/papers/v9/vandermaaten08a.html>
- McInnes, L., Healy, J., & Melville, J. (2018) — *UMAP*: <https://arxiv.org/abs/1802.03426>
- Lundberg, S. & Lee, S.-I. (2017) — *A Unified Approach to Interpreting Model Predictions*: <https://arxiv.org/abs/1705.07874>
- Saito, T. & Rehmsmeier, M. (2015) — *The Precision-Recall Plot Is More Informative than the ROC Plot...*: <https://journals.plos.org/plosone/article?id=10.1371/journal.pone.0118432>
- Distill — *How to Use t-SNE Effectively*: <https://distill.pub/2016/misread-tsne/>
