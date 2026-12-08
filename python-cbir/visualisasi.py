# visualisasi.py
# Menggambar histogram HSV 512 bin dari satu atau beberapa gambar.
# Gambar di sisi kiri, grafik batang 512 fitur di sisi kanan.
# Hasil disimpan sebagai hasil_histogram.png
#
# Cara pakai (di folder python-cbir, venv aktif):
#   python visualisasi.py pink.1.jpg pink.2.jpg foto.1.jpg

import sys

import cv2
import numpy as np
import matplotlib

matplotlib.use("Agg")  # simpan ke file, tidak membuka jendela
import matplotlib.pyplot as plt


def ekstrak_fitur(gambar_bgr):
    gambar = cv2.resize(gambar_bgr, (256, 256))
    hsv = cv2.cvtColor(gambar, cv2.COLOR_BGR2HSV)
    hist = cv2.calcHist([hsv], [0, 1, 2], None, [8, 8, 8], [0, 180, 0, 256, 0, 256])
    fitur = hist.flatten()
    return fitur / fitur.sum()


def main():
    daftar_file = sys.argv[1:]
    if not daftar_file:
        print("Cara pakai: python visualisasi.py gambar1.jpg [gambar2.jpg ...]")
        sys.exit(1)

    # baca semua gambar dulu, kalau ada yang gagal langsung berhenti
    data = []
    for nama in daftar_file:
        gambar = cv2.imread(nama)
        if gambar is None:
            print("Gagal membaca", nama)
            sys.exit(1)
        data.append((nama, gambar))

    n = len(data)
    fig, axes = plt.subplots(
        n, 2, figsize=(10, 2.6 * n), gridspec_kw={"width_ratios": [1, 4]}
    )
    axes = np.atleast_2d(axes)  # supaya tetap benar jika hanya 1 gambar

    for i, (nama, gambar) in enumerate(data):
        fitur = ekstrak_fitur(gambar)

        # kiri: gambar (OpenCV BGR -> RGB agar warna tampil benar)
        ax_img = axes[i, 0]
        ax_img.imshow(cv2.cvtColor(gambar, cv2.COLOR_BGR2RGB))
        ax_img.set_title(nama, fontsize=8)
        ax_img.axis("off")

        # kanan: histogram 512 bin
        ax_hist = axes[i, 1]
        ax_hist.bar(range(512), fitur, width=1.0, color="red")
        ax_hist.set_xlim(0, 512)
        ax_hist.set_title(f"Histogram HSV {nama} (512 bin)", fontsize=9)
        ax_hist.set_ylabel("proporsi piksel", fontsize=8)
        if i == n - 1:
            ax_hist.set_xlabel("nomor bin (0 - 511)", fontsize=8)

    plt.tight_layout()
    plt.savefig("hasil_histogram.png", dpi=150)
    print("Tersimpan: hasil_histogram.png")


if __name__ == "__main__":
    main()
