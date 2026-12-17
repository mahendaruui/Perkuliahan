"""Halaman 1 — Analitik produk: mencari SKU bintang dan ekor panjang."""

from __future__ import annotations

import pandas as pd
import streamlit as st

from utils import charts
from utils.data import load_raw, sales_only
from utils.ui import angka, kosong, page_header, rupiah

df = sales_only(load_raw())

with st.sidebar:
    st.markdown("### 📈 Analitik Produk")
    st.caption("Halaman kedua pada aplikasi multipage.")
    st.divider()
    kategori = st.multiselect("Kategori", sorted(df["kategori"].unique()), default=sorted(df["kategori"].unique()))
    top_n = st.slider("Jumlah produk teratas", min_value=5, max_value=20, value=10, step=1)
    metrik = st.radio("Urutkan berdasarkan", ["Pendapatan", "Profit", "Unit"], horizontal=False)
    st.divider()
    st.caption("Nilai slider dan pilihan disimpan otomatis di `st.session_state`.")

if not kategori:
    kosong("Pilih minimal satu kategori untuk melihat produk.")

data = df[df["kategori"].isin(kategori)]
kolom_metrik = {"Pendapatan": "pendapatan", "Profit": "profit", "Unit": "jumlah"}[metrik]

page_header(
    "Halaman 1 · produk",
    "Produk mana yang benar-benar menghasilkan uang?",
    f"{angka(len(data))} transaksi · {data['produk'].nunique()} SKU · {len(kategori)} kategori",
)

produk = (
    data.groupby(["produk", "kategori"], as_index=False)
    .agg(
        transaksi=("id_pesanan", "count"),
        unit=("jumlah", "sum"),
        pendapatan=("pendapatan", "sum"),
        profit=("profit", "sum"),
    )
)
produk["margin_%"] = (produk["profit"] / produk["pendapatan"] * 100).round(1)
produk["kontribusi_%"] = (produk["pendapatan"] / produk["pendapatan"].sum() * 100).round(1)

k1, k2, k3, k4 = st.columns(4)
k1.metric("SKU aktif", f"{produk['produk'].nunique()}")
k2.metric("Unit terjual", angka(produk["unit"].sum()))
k3.metric("Pendapatan", rupiah(produk["pendapatan"].sum()))
k4.metric("Profit", rupiah(produk["profit"].sum()))

st.divider()

st.plotly_chart(charts.produk_teratas(data, kolom_metrik, top_n, metrik), width="stretch")

kiri, kanan = st.columns([1.15, 1])
with kiri:
    st.plotly_chart(charts.scatter_produk(data), width="stretch")
with kanan:
    st.markdown("#### Tabel keputusan")
    st.dataframe(
        produk.sort_values("pendapatan", ascending=False),
        hide_index=True,
        width="stretch",
        height=380,
        column_config={
            "produk": "Produk",
            "kategori": "Kategori",
            "transaksi": st.column_config.NumberColumn("Trx", format="%d"),
            "unit": st.column_config.NumberColumn("Unit", format="%d"),
            "pendapatan": st.column_config.NumberColumn("Pendapatan", format="Rp %,d"),
            "profit": st.column_config.NumberColumn("Profit", format="Rp %,d"),
            "margin_%": st.column_config.NumberColumn("Margin", format="%.1f%%"),
            "kontribusi_%": st.column_config.ProgressColumn(
                "Kontribusi", min_value=0, max_value=float(max(20, produk["kontribusi_%"].max())), format="%.1f%%"
            ),
        },
    )

margin_portofolio = produk["profit"].sum() / produk["pendapatan"].sum() * 100
with st.expander("🧠 Cara membaca halaman ini"):
    st.markdown(
        "- **Volume ≠ nilai.** Produk dengan unit terbanyak belum tentu penyumbang pendapatan terbesar.\n"
        "- **Margin lebih penting daripada omzet.** Produk murah dengan margin tipis bisa menghabiskan biaya operasional.\n"
        "- **Ekor panjang** terlihat di tabel: sebagian besar SKU menyumbang kontribusi kecil, jadi fokus promosi pada sedikit produk bintang.\n"
        f"- Margin rata-rata portofolio saat ini **{margin_portofolio:.1f}%**: artinya setiap Rp 100 penjualan menyisakan Rp {margin_portofolio:.0f} profit."
    )

st.caption("Halaman ini membaca dataset yang sama dengan `app.py`; tidak ada query tambahan ke database.")
