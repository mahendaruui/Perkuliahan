"""Halaman utama — Ringkasan Eksekutif (KPI + tren + kanal + tabel)."""

from __future__ import annotations

from datetime import date, datetime

import pandas as pd
import streamlit as st

from utils import charts
from utils.data import (
    apply_filters,
    load_raw,
    persen_perubahan,
    previous_period,
    ringkasan,
    sales_only,
)
from utils.ui import angka, kosong, page_header, persen, rupiah

df_raw = load_raw()

# ---------------------------------------------------------------------------
# Sidebar: satu tempat untuk semua kontrol. Nilai widget disimpan Streamlit
# di session state, jadi tetap sama saat script dieksekusi ulang.
# ---------------------------------------------------------------------------
with st.sidebar:
    st.markdown("### 🛍️ Nusantara Retail")
    st.caption("Dashboard kinerja penjualan 2025")
    st.divider()

    tanggal_min = df_raw["tanggal"].min().date()
    tanggal_max = df_raw["tanggal"].max().date()
    awal_default = date(2025, 7, 1)  # semester II agar ada periode pembanding

    periode = st.date_input(
        "Periode analisis",
        value=(awal_default, tanggal_max),
        min_value=tanggal_min,
        max_value=tanggal_max,
        format="DD/MM/YYYY",
        help="Default semester II 2025; periode pembanding otomatis dihitung dengan panjang yang sama.",
    )

    daftar_kota = sorted(df_raw["kota"].dropna().unique())
    daftar_kanal = sorted(df_raw["kanal"].dropna().unique())
    daftar_kategori = sorted(df_raw["kategori"].dropna().unique())

    kota = st.multiselect("Kota", daftar_kota, default=daftar_kota)
    kanal = st.multiselect("Kanal", daftar_kanal, default=daftar_kanal)
    kategori = st.multiselect("Kategori", daftar_kategori, default=daftar_kategori)
    hanya_selesai = st.toggle(
        "Hitung hanya pesanan selesai",
        value=True,
        help="Matikan untuk melihat dampak pesanan batal/refund.",
    )
    st.caption("Setiap perubahan filter memicu eksekusi ulang script (rerun).")

if isinstance(periode, tuple) and len(periode) == 2:
    rentang = (periode[0], periode[1])
else:
    rentang = (tanggal_min, tanggal_max)

if not (kota and kanal and kategori):
    kosong("Pilih minimal satu kota, kanal, dan kategori agar dashboard bisa dihitung.")

df = apply_filters(sales_only(df_raw, hanya_selesai), rentang, kota, kanal, kategori)
if df.empty:
    kosong("Tidak ada transaksi pada kombinasi filter ini. Coba perluas periode atau pilihan kategori.")

kpi = ringkasan(df)

# Periode pembanding memakai dimensi filter yang sama.
rentang_prev = previous_period(rentang)
df_prev = apply_filters(sales_only(df_raw, hanya_selesai), rentang_prev, kota, kanal, kategori)
kpi_prev = ringkasan(df_prev)
ada_pembanding = not df_prev.empty

# ---------------------------------------------------------------------------
# Snapshot KPI: contoh nyata penggunaan st.session_state.
# ---------------------------------------------------------------------------
with st.sidebar:
    st.divider()
    st.markdown("**📌 Snapshot KPI**")
    st.caption("Simpan angka periode ini untuk dibandingkan nanti.")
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
        st.toast("Snapshot tersimpan di session state.", icon="✅")

    riwayat = st.session_state.get("snapshots", [])
    if riwayat:
        st.dataframe(
            pd.DataFrame(riwayat),
            hide_index=True,
            width="stretch",
            column_config={
                "pendapatan": st.column_config.NumberColumn("Pendapatan", format="Rp %,d"),
                "profit": st.column_config.NumberColumn("Profit", format="Rp %,d"),
            },
        )
        if st.button("Hapus semua snapshot", width="stretch"):
            st.session_state["snapshots"] = []
            st.rerun()

# ---------------------------------------------------------------------------
# Header + KPI
# ---------------------------------------------------------------------------
page_header(
    "Ringkasan eksekutif",
    "Kinerja Penjualan Nusantara Retail",
    f"Periode {rentang[0]:%d %b %Y} – {rentang[1]:%d %b %Y} · {angka(kpi['pesanan'])} transaksi · "
    f"{len(kota)} kota · {len(kategori)} kategori",
)

d_rev = persen_perubahan(kpi["pendapatan"], kpi_prev["pendapatan"]) if ada_pembanding else None
d_profit = persen_perubahan(kpi["profit"], kpi_prev["profit"]) if ada_pembanding else None
d_order = persen_perubahan(kpi["pesanan"], kpi_prev["pesanan"]) if ada_pembanding else None
d_aov = persen_perubahan(kpi["aov"], kpi_prev["aov"]) if ada_pembanding else None
d_margin = (kpi["margin"] - kpi_prev["margin"]) if ada_pembanding else None

k1, k2, k3, k4, k5 = st.columns(5)
def _delta(nilai: float | None) -> str | None:
    return None if nilai is None else persen(nilai)


k1.metric("Pendapatan", rupiah(kpi["pendapatan"]), _delta(d_rev), help="Dibanding periode sebelumnya dengan panjang yang sama.")
k2.metric("Profit", rupiah(kpi["profit"]), _delta(d_profit))
k3.metric(
    "Margin",
    f"{kpi['margin']:.1f}%".replace(".", ","),
    None if d_margin is None else f"{d_margin:+.1f} pp".replace(".", ","),
)
k4.metric("Transaksi", angka(kpi["pesanan"]), _delta(d_order))
k5.metric("Nilai order rata-rata", rupiah(kpi["aov"]), _delta(d_aov))

if ada_pembanding:
    st.caption(
        f"Pembanding: {rentang_prev[0]:%d %b %Y} – {rentang_prev[1]:%d %b %Y} "
        f"(pendapatan {rupiah(kpi_prev['pendapatan'])})."
    )
else:
    st.caption("ℹ️ Tidak ada data pembanding sebelum periode ini, sehingga delta tidak ditampilkan.")

st.divider()

# ---------------------------------------------------------------------------
# Tab visualisasi
# ---------------------------------------------------------------------------
tab_tren, tab_kategori, tab_kanal, tab_data = st.tabs(
    ["📈 Tren", "🏷️ Kategori & Produk", "🧭 Kanal", "📑 Data"]
)

with tab_tren:
    st.plotly_chart(charts.tren_mingguan(df), width="stretch")
    st.plotly_chart(charts.tren_harian(df), width="stretch")
    with st.expander("Apa yang perlu dibaca dari grafik ini?"):
        st.markdown(
            "- **Garis mingguan** menunjukkan arah pendapatan dan profit; jarak antar-garis adalah margin.\n"
            "- **Batang harian** memperlihatkan lonjakan (promo, akhir pekan) yang hilang saat diagregasi.\n"
            "- **Garis halus** adalah rata-rata bergerak 7 hari: alat bantu membaca tren, bukan data baru."
        )

with tab_kategori:
    kolom_kiri, kolom_kanan = st.columns([1, 1.15])
    with kolom_kiri:
        st.plotly_chart(charts.kategori_teratas(df), width="stretch")
    with kolom_kanan:
        st.plotly_chart(charts.treemap_produk(df), width="stretch")

    tabel_kategori = (
        df.groupby("kategori", as_index=False)
        .agg(transaksi=("id_pesanan", "count"), unit=("jumlah", "sum"), pendapatan=("pendapatan", "sum"), profit=("profit", "sum"))
        .sort_values("pendapatan", ascending=False)
    )
    tabel_kategori["margin_%"] = (tabel_kategori["profit"] / tabel_kategori["pendapatan"] * 100).round(1)
    st.dataframe(
        tabel_kategori,
        hide_index=True,
        width="stretch",
        column_config={
            "kategori": "Kategori",
            "transaksi": st.column_config.NumberColumn("Transaksi", format="%d"),
            "unit": st.column_config.NumberColumn("Unit", format="%d"),
            "pendapatan": st.column_config.NumberColumn("Pendapatan", format="Rp %,d"),
            "profit": st.column_config.NumberColumn("Profit", format="Rp %,d"),
            "margin_%": st.column_config.NumberColumn("Margin", format="%.1f%%"),
        },
    )

with tab_kanal:
    kolom_kiri, kolom_kanan = st.columns([1, 1.3])
    with kolom_kiri:
        st.plotly_chart(charts.donut_kanal(df), width="stretch")
    with kolom_kanan:
        st.plotly_chart(charts.kategori_kanal(df), width="stretch")

    kanal_metode = (
        df.groupby(["kanal", "metode_bayar"], as_index=False)["pendapatan"].sum()
        .pivot(index="kanal", columns="metode_bayar", values="pendapatan")
        .fillna(0)
    )
    st.caption("Pendapatan per kanal dan metode pembayaran (Rp)")
    st.dataframe(
        kanal_metode,
        width="stretch",
        column_config={kolom: st.column_config.NumberColumn(kolom, format="Rp %,d") for kolom in kanal_metode.columns},
    )

with tab_data:
    kolom = [
        "tanggal", "id_pesanan", "kota", "kanal", "kategori", "produk",
        "jumlah", "unit_price", "diskon_pct", "pendapatan", "profit", "metode_bayar", "status",
    ]
    st.dataframe(
        df[kolom].sort_values("tanggal", ascending=False),
        hide_index=True,
        width="stretch",
        height=360,
        column_config={
            "tanggal": st.column_config.DateColumn("Tanggal", format="DD MMM YYYY"),
            "jumlah": st.column_config.NumberColumn("Unit", format="%d"),
            "unit_price": st.column_config.NumberColumn("Harga", format="Rp %,d"),
            "diskon_pct": st.column_config.NumberColumn("Diskon", format="%.0f%%"),
            "pendapatan": st.column_config.NumberColumn("Pendapatan", format="Rp %,d"),
            "profit": st.column_config.NumberColumn("Profit", format="Rp %,d"),
        },
    )

    kiri, kanan = st.columns([1, 3])
    with kiri:
        st.download_button(
            "⬇️ Unduh CSV terfilter",
            data=df[kolom].to_csv(index=False).encode("utf-8"),
            file_name="nusantara_retail_terfilter.csv",
            mime="text/csv",
            width="stretch",
        )
    with kanan:
        st.caption(
            "Kolom `pendapatan` dan `profit` sudah dihitung di dataset. "
            "Di aplikasi nyata, keduanya biasanya berasal dari query SQL yang di-cache."
        )

st.divider()
st.caption(
    "Sumber: dataset simulasi `data/penjualan_retail_2025.csv` (4.964 baris, termasuk 7 duplikat dan sel kosong "
    "untuk latihan kualitas data). Tidak ada data pelanggan nyata di dalam proyek ini."
)
