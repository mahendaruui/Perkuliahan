"""Utilitas bersama: pemuatan data, filter, dan validasi.

Semua fungsi di sini murni (kecuali loader yang memakai cache Streamlit),
sehingga mudah diuji dan dipakai ulang oleh halaman mana pun.
"""

from __future__ import annotations

from pathlib import Path

import pandas as pd
import streamlit as st

DATA_PATH = Path(__file__).resolve().parent.parent / "data" / "penjualan_retail_2025.csv"

DIMENSI = ["kota", "kanal", "kategori", "produk"]
METRIK = ["pendapatan", "biaya", "profit"]


@st.cache_data(show_spinner="Memuat dataset penjualan...")
def load_raw(path: str = str(DATA_PATH)) -> pd.DataFrame:
    """Membaca CSV sekali saja; hasilnya disimpan di cache data Streamlit."""
    df = pd.read_csv(path, parse_dates=["tanggal"])
    df["margin_pct"] = (df["profit"] / df["pendapatan"].replace(0, pd.NA)) * 100
    return df


def sales_only(df: pd.DataFrame, hanya_selesai: bool = True) -> pd.DataFrame:
    """Membuang baris tanpa dimensi kunci dan (opsional) transaksi non-selesai."""
    out = df.dropna(subset=["kota", "kanal", "kategori", "pendapatan"]).copy()
    if hanya_selesai:
        out = out[out["status"] == "Selesai"]
    return out


def apply_filters(
    df: pd.DataFrame,
    periode: tuple,
    kota: list[str],
    kanal: list[str],
    kategori: list[str],
) -> pd.DataFrame:
    """Filter deklaratif: satu tempat untuk semua kontrol sidebar."""
    mulai, selesai = periode
    mask = (
        df["kota"].isin(kota)
        & df["kanal"].isin(kanal)
        & df["kategori"].isin(kategori)
        & (df["tanggal"].dt.date >= mulai)
        & (df["tanggal"].dt.date <= selesai)
    )
    return df.loc[mask].copy()


def previous_period(periode: tuple) -> tuple:
    """Periode pembanding dengan panjang hari yang sama, tepat sebelum periode aktif."""
    mulai, selesai = (pd.Timestamp(x) for x in periode)
    panjang = (selesai - mulai).days + 1
    selesai_prev = mulai - pd.Timedelta(days=1)
    mulai_prev = selesai_prev - pd.Timedelta(days=panjang - 1)
    return mulai_prev.date(), selesai_prev.date()


def ringkasan(df: pd.DataFrame) -> dict[str, float]:
    """KPI utama dalam satu kamus agar konsisten antar halaman."""
    pendapatan = float(df["pendapatan"].sum())
    profit = float(df["profit"].sum())
    pesanan = int(len(df))
    unit = int(df["jumlah"].sum())
    return {
        "pendapatan": pendapatan,
        "profit": profit,
        "margin": (profit / pendapatan * 100) if pendapatan else 0.0,
        "pesanan": pesanan,
        "unit": unit,
        "aov": (pendapatan / pesanan) if pesanan else 0.0,
    }


def persen_perubahan(sekarang: float, sebelumnya: float) -> float | None:
    if not sebelumnya:
        return None
    return (sekarang - sebelumnya) / sebelumnya * 100
