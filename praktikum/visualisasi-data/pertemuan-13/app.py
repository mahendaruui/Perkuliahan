"""Nusantara Retail — Dashboard Ringkasan Eksekutif.

Entry point aplikasi multipage. Navigasi memakai `st.navigation` (Streamlit 1.36+)
dengan berkas halaman di folder `views/`.

Jalankan dari folder pertemuan-13:
    streamlit run app.py
"""

from __future__ import annotations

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
