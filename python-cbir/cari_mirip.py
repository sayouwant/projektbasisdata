# cari_mirip.py
# Mencari 5 gambar paling mirip dengan sebuah gambar dari satu folder
# (Cosine Similarity pada histogram HSV 512 bin).
#
# Cara pakai (di folder python-cbir, venv aktif):
#   python cari_mirip.py pink.1.jpg
#   python cari_mirip.py pink.1.jpg --tanpa-putih
#   python cari_mirip.py pink.1.jpg --folder gambar_uji
#
# Cari untuk SEMUA gambar di folder (tiap gambar bergantian jadi gambar yang dicari):
#   python cari_mirip.py --semua --folder .
#   python cari_mirip.py --semua --folder . --tanpa-putih

import argparse
import os
import sys

import cv2
import numpy as np

EKSTENSI = (".jpg", ".jpeg", ".png", ".bmp", ".webp")
JUMLAH_HASIL = 5


def baca_gambar(path):
    # np.fromfile + imdecode supaya nama file berspasi/karakter khusus tetap terbaca
    try:
        data = np.fromfile(path, dtype=np.uint8)
        gambar = cv2.imdecode(data, cv2.IMREAD_COLOR)
    except OSError:
        return None
    if gambar is None:
        return None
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


def muat_folder(folder, tanpa_putih):
    """Membaca semua gambar di folder dan menghitung fiturnya sekali saja."""
    data = []
    for nama in sorted(os.listdir(folder)):
        if not nama.lower().endswith(EKSTENSI):
            continue
        if nama.lower().startswith("hasil_"):
            continue  # lewati gambar hasil visualisasi (hasil_histogram.png, dll.)
        gambar = baca_gambar(os.path.join(folder, nama))
        if gambar is None:
            print("Dilewati (gagal dibaca):", nama)
            continue
        data.append((nama, ekstrak_fitur(gambar, tanpa_putih)))
    return data


def tampilkan(nama_cari, fitur_cari, data, folder, tanpa_putih):
    hasil = [(nama, cosine_similarity(fitur_cari, fitur)) for nama, fitur in data]
    hasil.sort(key=lambda x: x[1], reverse=True)

    mode = "mode TANPA latar putih" if tanpa_putih else "mode biasa"
    print(f"Gambar yang dicari : {nama_cari} ({mode})")
    print(f"Dibandingkan dengan {len(hasil)} gambar di folder {folder}")
    print()
    print(f"{JUMLAH_HASIL} gambar paling mirip:")
    for urutan, (nama, skor) in enumerate(hasil[:JUMLAH_HASIL], start=1):
        print(f"  {urutan}. {nama:<25}{skor * 100:>8.2f}%")


def main():
    parser = argparse.ArgumentParser(description="Cari 5 gambar paling mirip dari sebuah folder.")
    parser.add_argument("gambar", nargs="?", help="gambar yang dicari, contoh: pink.1.jpg")
    parser.add_argument("--semua", action="store_true", help="cari untuk semua gambar di folder")
    parser.add_argument("--folder", default="gambar_uji", help="folder gambar pembanding (default: gambar_uji)")
    parser.add_argument("--tanpa-putih", action="store_true", help="abaikan piksel latar putih")
    args = parser.parse_args()

    if not args.gambar and not args.semua:
        parser.print_usage()
        print("Isi nama gambar, atau pakai --semua.")
        sys.exit(1)

    if not os.path.isdir(args.folder):
        print("Folder tidak ditemukan:", args.folder)
        sys.exit(1)

    data = muat_folder(args.folder, args.tanpa_putih)
    if not data:
        print("Tidak ada gambar di folder", args.folder)
        sys.exit(1)

    if args.semua:
        for i, (nama, fitur) in enumerate(data):
            if i > 0:
                print()
                print("-" * 45)
                print()
            tampilkan(nama, fitur, data, args.folder, args.tanpa_putih)
        return

    # gambar yang dicari: cek di folder sekarang, kalau tidak ada cek di dalam folder pembanding
    path_cari = args.gambar
    if not os.path.isfile(path_cari):
        path_cari = os.path.join(args.folder, args.gambar)
    gambar_cari = baca_gambar(path_cari)
    if gambar_cari is None:
        print("Gagal membaca", args.gambar)
        sys.exit(1)

    fitur_cari = ekstrak_fitur(gambar_cari, args.tanpa_putih)
    tampilkan(args.gambar, fitur_cari, data, args.folder, args.tanpa_putih)


if __name__ == "__main__":
    main()