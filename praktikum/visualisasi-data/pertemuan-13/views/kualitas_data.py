"""Halaman 2 — Kualitas data: audit sebelum angka dipakai untuk keputusan."""

from __future__ import annotations

from datetime import datetime

import pandas as pd
import plotly.express as px
import streamlit as st

from utils import charts
from utils.data import load_raw
from utils.ui import angka, page_header

df = load_raw()

page_header(
    "Halaman 2 · audit data",
    "Kualitas Data & Catatan Audit",
    "Dashboard hanya sebaik datanya. Halaman ini memeriksa duplikat, sel kosong, outlier, dan aturan validitas.",
)

# ---------------------------------------------------------------------------
# 1. Ringkasan temuan
# ---------------------------------------------------------------------------
duplikat_mask = df.duplicated(keep=False)
sel_kosong = int(df.isna().sum().sum())
# Aturan bisnis: pesanan > 20 unit patut dicek (grosir atau salah input).
BATAS_GROSIR = 20
outlier_mask = df["jumlah"] > BATAS_GROSIR
q1, q3 = df["jumlah"].quantile([0.25, 0.75])
pagar_iqr = q3 + 1.5 * (q3 - q1)

k1, k2, k3, k4 = st.columns(4)
k1.metric("Total baris", angka(len(df)))
k2.metric("Baris duplikat", angka(int(df.duplicated().sum())), help="Duplikat persis di seluruh kolom.")
k3.metric("Sel kosong", angka(sel_kosong))
k4.metric("Pesanan > 20 unit", angka(int(outlier_mask.sum())), help="Kandidat outlier; batas domain untuk ritel, bukan sekadar pagar statistik.")

st.divider()

# ---------------------------------------------------------------------------
# 2. Missing value
# ---------------------------------------------------------------------------
kiri, kanan = st.columns([1, 1.2])
with kiri:
    kosong_per_kolom = pd.DataFrame(
        {"kolom": df.columns, "kosong": df.isna().sum().to_numpy(), "persen": (df.isna().mean() * 100).round(2).to_numpy()}
    ).sort_values("kosong", ascending=False)
    st.markdown("#### Sel kosong per kolom")
    st.dataframe(
        kosong_per_kolom,
        hide_index=True,
        width="stretch",
        column_config={
            "kolom": "Kolom",
            "kosong": st.column_config.NumberColumn("Kosong", format="%d"),
            "persen": st.column_config.NumberColumn("%", format="%.2f%%"),
        },
    )
    st.caption("Dimensi kunci (`kota`, `kanal`, `diskon_pct`) dibersihkan di `sales_only()` sebelum chart dibuat.")

with kanan:
    ada_kosong = kosong_per_kolom[kosong_per_kolom["kosong"] > 0].sort_values("kosong")
    if not ada_kosong.empty:
        fig = px.bar(ada_kosong, x="kosong", y="kolom", orientation="h", text="kosong", color_discrete_sequence=["#f59e0b"])
        fig.update_layout(
            template="plotly_white",
            height=250,
            margin=dict(l=8, r=16, t=30, b=8),
            title=dict(text="Jumlah sel kosong", x=0, font=dict(size=14)),
            showlegend=False,
            yaxis_title=None,
            xaxis_title=None,
        )
        st.plotly_chart(fig, width="stretch")
    else:
        st.success("Tidak ada sel kosong.")

# ---------------------------------------------------------------------------
# 3. Duplikat & outlier
# ---------------------------------------------------------------------------
with st.expander(f"🔁 Lihat {int(df.duplicated().sum())} baris duplikat"):
    if duplikat_mask.any():
        st.dataframe(
            df.loc[duplikat_mask, ["id_pesanan", "tanggal", "kota", "kanal", "produk", "jumlah", "pendapatan", "status"]]
            .sort_values(["id_pesanan", "tanggal"]),
            hide_index=True,
            width="stretch",
            height=280,
        )
        st.caption("Duplikat persis muncul dari ekspor ganda. Solusi: `df.drop_duplicates()` sebelum agregasi.")
    else:
        st.success("Tidak ada duplikat.")

kiri, kanan = st.columns([1.1, 1])
with kiri:
    st.plotly_chart(charts.outlier_jumlah(df), width="stretch")
with kanan:
    st.markdown("#### Pesanan di atas batas")
    st.dataframe(
        df.loc[outlier_mask, ["id_pesanan", "tanggal", "kota", "produk", "jumlah", "pendapatan"]].sort_values("jumlah", ascending=False),
        hide_index=True,
        width="stretch",
        height=260,
        column_config={
            "pendapatan": st.column_config.NumberColumn("Pendapatan", format="Rp %,d"),
        },
    )
    st.caption(
        f"Pagar IQR = Q3 + 1,5 × IQR = {pagar_iqr:.1f} unit; karena sebaran unit sangat miring, "
        f"audit memakai aturan domain > {BATAS_GROSIR} unit. Outlier belum tentu salah data — "
        "bisa jadi pembelian grosir. Periksa konteks sebelum menghapus."
    )

st.divider()

# ---------------------------------------------------------------------------
# 4. Aturan validitas
# ---------------------------------------------------------------------------
st.markdown("#### ✅ Aturan validitas")
aturan = [
    ("Kolom tanggal terisi", df["tanggal"].notna().all()),
    ("Tanggal berada di tahun 2025", df["tanggal"].dt.year.eq(2025).all()),
    ("Pendapatan tidak negatif", (df["pendapatan"] >= 0).all()),
    ("Diskon 0–100% dan tidak kosong", df["diskon_pct"].notna().all() and df["diskon_pct"].between(0, 100).all()),
    ("Jumlah unit minimal 1", (df["jumlah"] >= 1).all()),
    ("Status hanya Selesai / Dibatalkan / Refund", df["status"].isin(["Selesai", "Dibatalkan", "Refund"]).all()),
]
lulus = sum(1 for _, ok in aturan if ok)
st.progress(lulus / len(aturan), text=f"{lulus} dari {len(aturan)} aturan terpenuhi")
st.dataframe(
    pd.DataFrame(aturan, columns=["Aturan", "Lulus"]),
    hide_index=True,
    width="stretch",
)

st.divider()

# ---------------------------------------------------------------------------
# 5. Form + session state: catatan audit
# ---------------------------------------------------------------------------
st.markdown("#### 📝 Catatan audit (contoh `st.form` + `st.session_state`)")
st.caption("Isi form tidak memicu rerun di setiap ketikan; catatan baru masuk session state saat tombol diklik.")

with st.form("form_audit", clear_on_submit=True):
    kol1, kol2 = st.columns([2, 1])
    catatan = kol1.text_input("Temuan", placeholder="Contoh: 7 duplikat dari ekspor ulang 18 Des")
    tingkat = kol2.select_slider("Tingkat", options=["Info", "Perlu dicek", "Kritis"], value="Perlu dicek")
    kirim = st.form_submit_button("Simpan catatan", type="primary")

if kirim:
    if not catatan.strip():
        st.warning("Temuan tidak boleh kosong.")
    else:
        st.session_state.setdefault("audit_notes", []).append(
            {"waktu": datetime.now().strftime("%d/%m/%Y %H:%M"), "temuan": catatan.strip(), "tingkat": tingkat}
        )
        st.toast("Catatan audit ditambahkan.", icon="📝")

catatan_audit: list[dict] = st.session_state.get("audit_notes", [])
if catatan_audit:
    tabel_audit = pd.DataFrame(catatan_audit)
    st.dataframe(tabel_audit, hide_index=True, width="stretch")
    kiri, kanan = st.columns([1, 3])
    with kiri:
        st.download_button(
            "⬇️ Unduh catatan",
            data=tabel_audit.to_csv(index=False).encode("utf-8"),
            file_name="catatan_audit.csv",
            mime="text/csv",
            width="stretch",
        )
    with kanan:
        st.caption("Session state bertahan selama tab browser terbuka; refresh penuh akan mengosongkannya kecuali disimpan ke database.")
else:
    st.info("Belum ada catatan audit. Tambahkan lewat form di atas.")

st.caption("Halaman ini tidak mengubah dataset asli; semua temuan dihitung ulang dari CSV setiap aplikasi dijalankan.")
