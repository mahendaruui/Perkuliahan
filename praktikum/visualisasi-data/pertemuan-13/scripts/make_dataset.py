"""Membuat dataset simulasi penjualan ritel Nusantara Retail (tahun 2025).

Dataset sengaja dibuat deterministik (seed tetap) agar hasil dashboard selalu
sama saat dijalankan ulang. Beberapa baris dirusak secara terkontrol
(missing value, duplikat, outlier) supaya halaman "Kualitas Data" punya bahan.

Jalankan dari folder pertemuan-13:
    python scripts/make_dataset.py
"""

from __future__ import annotations

from pathlib import Path

import numpy as np
import pandas as pd

SEED = 2025
OUT_PATH = Path(__file__).resolve().parent.parent / "data" / "penjualan_retail_2025.csv"

KOTA = {
    "Banda Aceh": 1.00,
    "Medan": 1.35,
    "Padang": 1.10,
    "Pekanbaru": 1.15,
    "Batam": 1.25,
    "Jakarta": 1.60,
    "Surabaya": 1.45,
    "Makassar": 1.20,
}

KANAL = {"Online": 0.46, "Offline": 0.34, "Partner": 0.20}

KATALOG = {
    "Elektronik": [
        ("Audio Pro X1", 1_250_000),
        ("Smartwatch Fit 3", 1_850_000),
        ("Powerbank 20K", 420_000),
        ("Speaker Mini", 690_000),
    ],
    "Fashion": [
        ("Jaket Kanvas", 385_000),
        ("Sneakers Urban", 720_000),
        ("Tas Selempang", 265_000),
        ("Kemeja Linen", 310_000),
    ],
    "Rumah Tangga": [
        ("Air Fryer 4L", 1_150_000),
        ("Lampu Meja LED", 185_000),
        ("Rak Serbaguna", 340_000),
        ("Set Dapur Keramik", 540_000),
    ],
    "Kesehatan": [
        ("Vitamin C 1000mg", 145_000),
        ("Tensimeter Digital", 465_000),
        ("Masker N95 (10pcs)", 95_000),
        ("Timbangan Badan", 230_000),
    ],
    "Olahraga": [
        ("Matras Yoga", 275_000),
        ("Dumbbell 5kg", 320_000),
        ("Sepeda Lipat", 3_450_000),
        ("Botol Sport 1L", 120_000),
    ],
}

# Pengali musiman per bulan: Ramadan/Lebaran, 11.11, dan 12.12.
MUSIMAN = [0.90, 0.86, 1.24, 1.36, 0.94, 0.98, 1.04, 1.00, 0.95, 1.00, 1.18, 1.42]

METODE = {"Transfer Bank": 0.34, "E-Wallet": 0.38, "Kartu Kredit": 0.16, "COD": 0.12}


def build_rows(rng: np.random.Generator) -> list[dict]:
    rows: list[dict] = []
    kategori_names = list(KATALOG)
    metode_names = list(METODE)

    for bulan in range(1, 13):
        days = pd.date_range(f"2025-{bulan:02d}-01", periods=31, freq="D")
        days = days[days.month == bulan]
        for tanggal in days:
            weekday = tanggal.weekday()
            weekend = 1.28 if weekday >= 5 else 1.0
            for kota, bobot in KOTA.items():
                lam = 1.15 * bobot * MUSIMAN[bulan - 1] * weekend
                for _ in range(rng.poisson(lam)):
                    kategori = str(rng.choice(kategori_names))
                    produk, harga = KATALOG[kategori][int(rng.integers(0, 4))]
                    jumlah = int(rng.choice([1, 1, 1, 2, 2, 3, 4, 6], p=[.30, .22, .14, .14, .08, .06, .04, .02]))
                    diskon = float(rng.choice([0, 0, 0, 5, 10, 15, 20, 25], p=[.26, .18, .12, .12, .12, .10, .06, .04]))
                    kanal = str(rng.choice(list(KANAL), p=list(KANAL.values())))
                    metode = str(rng.choice(metode_names, p=list(METODE.values())))

                    bruto = harga * jumlah
                    pendapatan = round(bruto * (1 - diskon / 100), -2)
                    rasio_biaya = rng.uniform(0.58, 0.79)
                    biaya = round(pendapatan * rasio_biaya, -2)
                    status = str(rng.choice(["Selesai", "Dibatalkan", "Refund"], p=[.925, .055, .020]))

                    rows.append(
                        {
                            "id_pesanan": f"NR-{tanggal:%y%m}-{len(rows) + 1:05d}",
                            "tanggal": tanggal,
                            "kota": kota,
                            "kanal": kanal,
                            "kategori": kategori,
                            "produk": produk,
                            "jumlah": jumlah,
                            "unit_price": harga,
                            "diskon_pct": diskon,
                            "pendapatan": pendapatan,
                            "biaya": biaya,
                            "profit": pendapatan - biaya,
                            "metode_bayar": metode,
                            "status": status,
                        }
                    )
    return rows


def inject_issues(df: pd.DataFrame, rng: np.random.Generator) -> pd.DataFrame:
    """Menambahkan masalah data yang realistis dan terkontrol."""
    df = df.copy()

    # 1) Missing value pada dimensi dan diskon.
    idx_kota = rng.choice(df.index, size=9, replace=False)
    df.loc[idx_kota, "kota"] = np.nan
    idx_kanal = rng.choice(df.index.difference(idx_kota), size=6, replace=False)
    df.loc[idx_kanal, "kanal"] = np.nan
    idx_diskon = rng.choice(df.index.difference(idx_kota).difference(idx_kanal), size=5, replace=False)
    df.loc[idx_diskon, "diskon_pct"] = np.nan

    # 2) Duplikat persis (kesalahan ekspor ganda).
    dups = df.sample(n=7, random_state=SEED)
    df = pd.concat([df, dups], ignore_index=True)

    # 3) Outlier jumlah unit (salah input: 60 unit untuk produk ritel).
    idx_out = rng.choice(df.index, size=4, replace=False)
    for i in idx_out:
        df.loc[i, "jumlah"] = 60
        df.loc[i, "pendapatan"] = round(df.loc[i, "unit_price"] * 60 * (1 - 0.1), -2)
        df.loc[i, "biaya"] = round(df.loc[i, "pendapatan"] * 0.72, -2)
        df.loc[i, "profit"] = df.loc[i, "pendapatan"] - df.loc[i, "biaya"]

    return df.sample(frac=1, random_state=SEED).reset_index(drop=True)


def main() -> None:
    rng = np.random.default_rng(SEED)
    df = pd.DataFrame(build_rows(rng))
    df = inject_issues(df, rng)
    df["tanggal"] = pd.to_datetime(df["tanggal"]).dt.strftime("%Y-%m-%d")

    OUT_PATH.parent.mkdir(parents=True, exist_ok=True)
    df.to_csv(OUT_PATH, index=False, float_format="%.0f")
    print(f"OK  {OUT_PATH.relative_to(OUT_PATH.parent.parent.parent)}")
    print(f"    {len(df):,} baris · {df['tanggal'].min()} s/d {df['tanggal'].max()}")
    print(f"    Pendapatan selesai: Rp {df.loc[df.status == 'Selesai', 'pendapatan'].sum():,.0f}")


if __name__ == "__main__":
    main()
