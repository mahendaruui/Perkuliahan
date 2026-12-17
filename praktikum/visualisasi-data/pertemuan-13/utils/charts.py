"""Pembangun grafik Plotly dengan gaya visual yang konsisten."""

from __future__ import annotations

import pandas as pd
import plotly.express as px
import plotly.graph_objects as go

from utils.ui import PALETTE

TEMPLATE = "plotly_white"
FONT = "Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"


def _rapikan(fig: go.Figure, judul: str | None = None, tinggi: int = 340) -> go.Figure:
    tanpa_legenda = fig.layout.showlegend is False
    fig.update_layout(
        template=TEMPLATE,
        height=tinggi,
        margin=dict(l=8, r=8, t=52 if judul else 12, b=8 if tanpa_legenda else 62),
        font=dict(family=FONT, size=12, color="#374151"),
        colorway=PALETTE,
        legend=dict(orientation="h", yanchor="top", y=-0.2, xanchor="center", x=0.5, title=None),
        hoverlabel=dict(font_family=FONT),
    )
    if judul:
        fig.update_layout(
            title=dict(text=judul, font=dict(size=14, color="#111827"), x=0, xanchor="left", y=0.97, yanchor="top")
        )
    return fig


def tren_mingguan(df: pd.DataFrame) -> go.Figure:
    seri = (
        df.set_index("tanggal")[["pendapatan", "profit"]]
        .resample("W-MON")
        .sum()
        .reset_index()
        .melt(id_vars="tanggal", var_name="Metrik", value_name="Nilai")
    )
    seri["Metrik"] = seri["Metrik"].map({"pendapatan": "Pendapatan", "profit": "Profit"})
    fig = px.line(
        seri,
        x="tanggal",
        y="Nilai",
        color="Metrik",
        markers=True,
        color_discrete_map={"Pendapatan": PALETTE[0], "Profit": PALETTE[1]},
    )
    fig.update_traces(line=dict(width=2.6), marker=dict(size=5))
    fig.update_yaxes(tickformat="~s", title=None)
    fig.update_xaxes(title=None, tickformat="%d %b")
    return _rapikan(fig, "Tren pendapatan & profit mingguan")


def tren_harian(df: pd.DataFrame) -> go.Figure:
    seri = df.groupby("tanggal", as_index=False)["pendapatan"].sum().sort_values("tanggal")
    seri["halus"] = seri["pendapatan"].rolling(7, min_periods=1).mean()

    fig = go.Figure()
    fig.add_bar(
        x=seri["tanggal"],
        y=seri["pendapatan"],
        name="Pendapatan harian",
        marker_color="#cfe0da",
    )
    fig.add_scatter(
        x=seri["tanggal"],
        y=seri["halus"],
        name="Rata-rata bergerak 7 hari",
        line=dict(color=PALETTE[0], width=3),
    )
    fig.update_yaxes(tickformat="~s", title=None)
    fig.update_xaxes(title=None, tickformat="%d %b")
    return _rapikan(fig, "Derau harian vs tren yang dihaluskan", tinggi=330)


def kategori_teratas(df: pd.DataFrame) -> go.Figure:
    data = (
        df.groupby("kategori", as_index=False)["pendapatan"]
        .sum()
        .sort_values("pendapatan")
    )
    fig = px.bar(
        data,
        x="pendapatan",
        y="kategori",
        orientation="h",
        text="pendapatan",
        color="kategori",
        color_discrete_sequence=PALETTE,
    )
    fig.update_traces(texttemplate="%{text:.3s}", textposition="outside", cliponaxis=False)
    fig.update_xaxes(tickformat="~s", title=None)
    fig.update_yaxes(title=None)
    fig.update_layout(showlegend=False)
    return _rapikan(fig, "Pendapatan per kategori")


def treemap_produk(df: pd.DataFrame) -> go.Figure:
    data = df.groupby(["kategori", "produk"], as_index=False)["pendapatan"].sum()
    fig = px.treemap(
        data,
        path=[px.Constant("Semua produk"), "kategori", "produk"],
        values="pendapatan",
        color="kategori",
        color_discrete_sequence=PALETTE,
    )
    fig.update_traces(textinfo="label+percent parent", marker=dict(line=dict(color="#ffffff", width=2)))
    return _rapikan(fig, "Komposisi pendapatan per produk", tinggi=360)


def donut_kanal(df: pd.DataFrame) -> go.Figure:
    data = df.groupby("kanal", as_index=False)["pendapatan"].sum()
    fig = px.pie(
        data,
        names="kanal",
        values="pendapatan",
        hole=0.55,
        color="kanal",
        color_discrete_sequence=PALETTE,
    )
    fig.update_traces(textinfo="label+percent", textposition="inside")
    fig.update_layout(showlegend=False)
    return _rapikan(fig, "Kontribusi kanal penjualan", tinggi=320)


def kategori_kanal(df: pd.DataFrame) -> go.Figure:
    data = df.groupby(["kategori", "kanal"], as_index=False)["pendapatan"].sum()
    fig = px.bar(
        data,
        x="kategori",
        y="pendapatan",
        color="kanal",
        barmode="stack",
        color_discrete_sequence=PALETTE,
    )
    fig.update_yaxes(tickformat="~s", title=None)
    fig.update_xaxes(title=None)
    return _rapikan(fig, "Kategori × kanal", tinggi=320)


def produk_teratas(df: pd.DataFrame, kolom: str, top_n: int, label: str) -> go.Figure:
    data = (
        df.groupby(["produk", "kategori"], as_index=False)[kolom]
        .sum()
        .sort_values(kolom, ascending=False)
        .head(top_n)
        .sort_values(kolom)
    )
    fig = px.bar(
        data,
        x=kolom,
        y="produk",
        orientation="h",
        color="kategori",
        text=kolom,
        color_discrete_sequence=PALETTE,
    )
    fig.update_traces(texttemplate="%{text:.3s}", textposition="outside", cliponaxis=False)
    fig.update_xaxes(tickformat="~s", title=None)
    fig.update_yaxes(title=None)
    return _rapikan(fig, f"{top_n} produk teratas menurut {label.lower()}", tinggi=max(320, 30 * top_n + 90))


def scatter_produk(df: pd.DataFrame) -> go.Figure:
    data = (
        df.groupby(["produk", "kategori"], as_index=False)
        .agg(unit=("jumlah", "sum"), pendapatan=("pendapatan", "sum"), profit=("profit", "sum"))
    )
    fig = px.scatter(
        data,
        x="unit",
        y="pendapatan",
        size="profit",
        color="kategori",
        hover_name="produk",
        size_max=42,
        color_discrete_sequence=PALETTE,
    )
    fig.update_xaxes(title="Unit terjual")
    fig.update_yaxes(title="Pendapatan", tickformat="~s")
    return _rapikan(fig, "Volume vs nilai: cari produk bintang", tinggi=380)


def outlier_jumlah(df: pd.DataFrame) -> go.Figure:
    fig = px.box(
        df,
        x="kategori",
        y="jumlah",
        color="kategori",
        points="outliers",
        color_discrete_sequence=PALETTE,
    )
    fig.update_layout(showlegend=False)
    fig.update_xaxes(title=None)
    fig.update_yaxes(title="Jumlah unit per pesanan")
    return _rapikan(fig, "Sebaran jumlah unit (deteksi outlier)", tinggi=360)
