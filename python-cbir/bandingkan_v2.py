# bandingkan_v2.py
# Membandingkan skor kemiripan (Cosine Similarity) DENGAN dan TANPA piksel latar putih.
# Gambar pertama dibandingkan dengan semua gambar berikutnya.
#
# Cara pakai (di folder python-cbir, venv aktif):
#   python bandingkan_v2.py gambar1.jpg gambar2.jpg beda1.jpg

import sys

import cv2
import numpy as np


def baca_gambar(nama_file):
    gambar = cv2.imread(nama_file)
    if gambar is None:
        print("Gagal membaca", nama_file)
        sys.exit(1)
    return cv2.resize(gambar, (256, 256))


def ekstrak_fitur(gambar_bgr, tanpa_putih):
    hsv = cv2.cvtColor(gambar_bgr, cv2.COLOR_BGR2HSV)

    mask = None
    if tanpa_putih:
        # piksel putih = saturasi rendah (pucat) dan kecerahan tinggi
        putih = (hsv[:, :, 1] < 30) & (hsv[:, :, 2] > 200)
        mask = np.where(putih, 0, 255).astype("uint8")

    hist = cv2.calcHist([hsv], [0, 1, 2], mask, [8, 8, 8], [0, 180, 0, 256, 0, 256])
    fitur = hist.flatten()
    total = fitur.sum()
    if total == 0:  # seluruh gambar putih
        return fitur
    return fitur / total


def cosine_similarity(a, b):
    penyebut = np.linalg.norm(a) * np.linalg.norm(b)
    if penyebut == 0:
        return 0.0
    return float(np.dot(a, b) / penyebut)


def main():
    if len(sys.argv) < 3:
        print("Cara pakai: python bandingkan_v2.py gambar1.jpg gambar2.jpg [gambar3.jpg ...]")
        sys.exit(1)

    acuan = sys.argv[1]
    gambar_acuan = baca_gambar(acuan)

    for nama in sys.argv[2:]:
        gambar_lain = baca_gambar(nama)

        skor_dengan = cosine_similarity(
            ekstrak_fitur(gambar_acuan, False), ekstrak_fitur(gambar_lain, False)
        )
        skor_tanpa = cosine_similarity(
            ekstrak_fitur(gambar_acuan, True), ekstrak_fitur(gambar_lain, True)
        )

        print(f"{acuan} vs {nama}")
        print(f"  {'Skor biasa':<22}: {skor_dengan:.4f} ({skor_dengan * 100:.2f}%)")
        print(f"  {'Skor tanpa latar putih':<22}: {skor_tanpa:.4f} ({skor_tanpa * 100:.2f}%)")


if __name__ == "__main__":
    main()