"""Komponen antarmuka dan format angka yang dipakai lintas halaman."""

from __future__ import annotations

import streamlit as st

PALETTE = ["#0f766e", "#f59e0b", "#2563eb", "#db2777", "#65a30d", "#7c3aed", "#dc2626", "#0891b2"]
INK = "#1f2933"
MUTED = "#6b7280"


def rupiah(nilai: float, singkat: bool = True) -> str:
    """Format rupiah gaya Indonesia: Rp 4,51 M / Rp 12,4 Jt / Rp 850 rb."""
    if nilai is None:
        return "—"
    tanda = "-" if nilai < 0 else ""
    n = abs(float(nilai))
    if singkat and n >= 1_000_000_000:
        return f"{tanda}Rp {n / 1_000_000_000:.2f}".replace(".", ",") + " M"
    if singkat and n >= 1_000_000:
        return f"{tanda}Rp {n / 1_000_000:.1f}".replace(".", ",") + " Jt"
    if singkat and n >= 1_000:
        return f"{tanda}Rp {n / 1_000:.0f} rb"
    return f"{tanda}Rp {n:,.0f}".replace(",", ".")


def angka(nilai: float) -> str:
    return f"{nilai:,.0f}".replace(",", ".")


def persen(nilai: float | None, desimal: int = 1) -> str:
    if nilai is None:
        return "—"
    return f"{nilai:+.{desimal}f}%".replace(".", ",")


def page_header(kicker: str, judul: str, subjudul: str) -> None:
    st.caption(kicker.upper())
    st.title(judul)
    st.caption(subjudul)
    st.write("")


def inject_css() -> None:
    """Sentuhan tipografi kecil; sengaja minim agar tidak rapuh saat versi naik."""
    st.markdown(
        """
        <style>
          .block-container { padding-top: 2.2rem; padding-bottom: 3rem; }
          [data-testid="stMetricValue"] { font-size: 1.65rem; letter-spacing: -0.02em; }
          [data-testid="stMetricLabel"] { color: #6b7280; }
          [data-testid="stSidebar"] hr { margin: 0.9rem 0; }
          .nr-catatan { color: #6b7280; font-size: 0.85rem; }
        </style>
        """,
        unsafe_allow_html=True,
    )


def kosong(pesan: str) -> None:
    st.warning(pesan, icon="⚠️")
    st.stop()
