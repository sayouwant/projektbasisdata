# app_dev.py
# Server pengembangan (port 5001): sama seperti app.py, ditambah:
#   GET  /info    -> versi library dan pengaturan server
#   GET  /uji     -> halaman web untuk menguji ekstraksi fitur tanpa curl
#   POST /extract -> mendukung mode "biasa" dan "tanpa_putih"
#
# Menjalankan (venv aktif):
#   python app_dev.py
# Lalu buka di browser:
#   http://127.0.0.1:5001/uji

import os
from importlib.metadata import version

import cv2
import numpy as np
from flask import Flask, jsonify, request

app = Flask(__name__)
app.json.sort_keys = False  # urutan kunci JSON sesuai urutan penulisan di kode

# Pengaturan server (juga ditampilkan oleh GET /info)
BIN_HSV = [8, 8, 8]
UKURAN_RESIZE = [256, 256]
BATAS_UPLOAD_MB = 2
FORMAT_DITERIMA = [".jpeg", ".jpg", ".png"]
MODE_DITERIMA = ["biasa", "tanpa_putih"]
app.config["MAX_CONTENT_LENGTH"] = BATAS_UPLOAD_MB * 1024 * 1024


def ekstrak_fitur(data_bytes, tanpa_putih=False):
    """Mengubah isi file gambar (bytes) menjadi 512 angka.

    Mengembalikan None jika bukan gambar, dan list kosong jika mode tanpa_putih
    dipakai pada gambar yang seluruhnya putih (tidak ada piksel yang bisa dihitung).
    """
    array = np.frombuffer(data_bytes, dtype=np.uint8)
    gambar = cv2.imdecode(array, cv2.IMREAD_COLOR)
    if gambar is None:
        return None

    gambar = cv2.resize(gambar, tuple(UKURAN_RESIZE))
    hsv = cv2.cvtColor(gambar, cv2.COLOR_BGR2HSV)

    mask = None
    if tanpa_putih:
        # piksel putih = saturasi rendah (pucat) dan kecerahan tinggi
        putih = (hsv[:, :, 1] < 30) & (hsv[:, :, 2] > 200)
        mask = np.where(putih, 0, 255).astype("uint8")

    hist = cv2.calcHist([hsv], [0, 1, 2], mask, BIN_HSV, [0, 180, 0, 256, 0, 256])
    fitur = hist.flatten()
    total = fitur.sum()
    if total == 0:
        return []
    return (fitur / total).tolist()


def cari_bin_dominan(fitur, jumlah=5):
    """Mengambil nomor bin dengan proporsi piksel terbesar."""
    array = np.array(fitur)
    urutan = np.argsort(array)[::-1][:jumlah]
    return [{"bin": int(i), "persen": round(float(array[i]) * 100, 2)} for i in urutan]


@app.route("/", methods=["GET"])
def beranda():
    return jsonify({"success": True, "message": "Server CBIR (dev) berjalan. Buka /uji, /info, atau gunakan POST /extract."})


@app.route("/info", methods=["GET"])
def info():
    return jsonify({
        "success": True,
        "versi": {
            "opencv": cv2.__version__,
            "numpy": np.__version__,
            "flask": version("flask"),
        },
        "pengaturan": {
            "jumlah_fitur": BIN_HSV[0] * BIN_HSV[1] * BIN_HSV[2],
            "bin_hsv": BIN_HSV,
            "ukuran_resize": UKURAN_RESIZE,
            "batas_upload_mb": BATAS_UPLOAD_MB,
            "format_diterima": FORMAT_DITERIMA,
            "endpoint": ["GET /", "GET /info", "GET /uji", "POST /extract"],
        },
    })


@app.errorhandler(413)
def file_terlalu_besar(error):
    return jsonify({
        "success": False,
        "message": f"Ukuran file melebihi batas {BATAS_UPLOAD_MB} MB",
    }), 413


@app.route("/extract", methods=["POST"])
def extract():
    if "image" not in request.files:
        return jsonify({"success": False, "message": "File dengan nama 'image' tidak ditemukan"}), 400

    file = request.files["image"]

    ekstensi = os.path.splitext(file.filename or "")[1].lower()
    if ekstensi not in FORMAT_DITERIMA:
        return jsonify({
            "success": False,
            "message": "Format file harus jpg, jpeg, atau png",
        }), 400

    mode = request.form.get("mode", "biasa")
    if mode not in MODE_DITERIMA:
        return jsonify({
            "success": False,
            "message": "Mode tidak dikenal. Gunakan: " + ", ".join(MODE_DITERIMA),
        }), 400

    fitur = ekstrak_fitur(file.read(), tanpa_putih=(mode == "tanpa_putih"))

    if fitur is None:
        return jsonify({"success": False, "message": "File bukan gambar yang valid"}), 400

    if len(fitur) == 0:
        return jsonify({
            "success": False,
            "message": "Gambar hanya berisi piksel putih, tidak ada fitur yang bisa dihitung",
        }), 400

    return jsonify({
        "success": True,
        "mode": mode,
        "filename": os.path.basename(file.filename),
        "dimensions": len(fitur),
        "total": round(sum(fitur), 4),
        "bin_dominan": cari_bin_dominan(fitur),
        "features": fitur,
    })


# Halaman uji (HTML + JavaScript). Memakai raw string supaya "\n" dibaca oleh JavaScript.
HALAMAN_UJI = r"""<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Uji API Ekstraksi Fitur (CBIR)</title>
<style>
  body { font-family: Arial, sans-serif; color: #222; margin: 0; }
  .kotak { max-width: 480px; margin: 28px auto; padding: 0 16px; }
  h1 { font-size: 18px; color: #1f3a5f; margin: 0 0 12px; }
  .kontrol { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; font-size: 13px; }
  button { background: #0d6efd; color: #fff; border: 0; border-radius: 4px; padding: 6px 12px; font-size: 13px; cursor: pointer; }
  button:hover { background: #0b5ed7; }
  #pratinjau { display: none; max-width: 220px; max-height: 200px; margin: 14px 0 4px; }
  #hasil { background: #f4f6f8; padding: 10px 12px; border-radius: 4px; font-family: Consolas, monospace; font-size: 12px; white-space: pre-wrap; margin: 12px 0; }
  canvas { width: 100%; background: #fff; border: 1px solid #ccc; border-radius: 4px; }
</style>
</head>
<body>
<div class="kotak">
  <h1>Uji API Ekstraksi Fitur (CBIR)</h1>

  <div class="kontrol">
    <input type="file" id="berkas" accept=".jpg,.jpeg,.png">
    <label><input type="checkbox" id="abaikan"> Abaikan latar putih</label>
    <button id="tombol">Ekstrak Fitur</button>
  </div>

  <img id="pratinjau" alt="pratinjau gambar">
  <pre id="hasil">Belum ada hasil.</pre>
  <canvas id="grafik" width="800" height="240"></canvas>
</div>

<script>
  var berkas = document.getElementById('berkas');
  var abaikan = document.getElementById('abaikan');
  var tombol = document.getElementById('tombol');
  var hasil = document.getElementById('hasil');
  var pratinjau = document.getElementById('pratinjau');
  var grafik = document.getElementById('grafik');

  berkas.addEventListener('change', function () {
    if (berkas.files.length > 0) {
      pratinjau.src = URL.createObjectURL(berkas.files[0]);
      pratinjau.style.display = 'block';
    }
  });

  function bersihkanGrafik() {
    grafik.getContext('2d').clearRect(0, 0, grafik.width, grafik.height);
  }

  function gambarGrafik(fitur) {
    var ctx = grafik.getContext('2d');
    var w = grafik.width, h = grafik.height;
    var kiri = 44, atas = 12, bawah = 28, kanan = 10;
    ctx.clearRect(0, 0, w, h);

    var maks = Math.max.apply(null, fitur);
    if (maks === 0) { maks = 1; }
    var lebarPlot = w - kiri - kanan;
    var tinggiPlot = h - atas - bawah;
    var lebarBatang = lebarPlot / fitur.length;

    ctx.strokeStyle = '#888';
    ctx.beginPath();
    ctx.moveTo(kiri, atas);
    ctx.lineTo(kiri, h - bawah);
    ctx.lineTo(w - kanan, h - bawah);
    ctx.stroke();

    ctx.fillStyle = '#e57373';
    fitur.forEach(function (nilai, i) {
      var tinggi = (nilai / maks) * tinggiPlot;
      ctx.fillRect(kiri + i * lebarBatang, h - bawah - tinggi, Math.max(lebarBatang, 1), tinggi);
    });

    ctx.fillStyle = '#333';
    ctx.font = '12px Arial';
    ctx.fillText('0', kiri, h - 10);
    ctx.fillText('511', w - kanan - 24, h - 10);
    ctx.fillText('nomor bin (0 - 511)', w / 2 - 55, h - 10);
    ctx.fillText(maks.toFixed(2), 4, atas + 10);
  }

  tombol.addEventListener('click', async function () {
    if (berkas.files.length === 0) {
      hasil.textContent = 'Pilih gambar dulu.';
      return;
    }
    var file = berkas.files[0];
    var mode = abaikan.checked ? 'tanpa_putih' : 'biasa';

    var data = new FormData();
    data.append('image', file);
    data.append('mode', mode);
    hasil.textContent = 'Memproses...';

    try {
      var respons = await fetch('/extract', { method: 'POST', body: data });
      var json = await respons.json();

      if (!json.success) {
        hasil.textContent = 'Gagal (status ' + respons.status + ')\n' +
                            'File      : ' + file.name + '\n' +
                            'Pesan     : ' + json.message;
        bersihkanGrafik();
        return;
      }

      var teks = 'Berhasil (status ' + respons.status + ')\n';
      teks += 'File      : ' + file.name + ' (' + file.size + ' byte)\n';
      teks += 'Mode      : ' + json.mode + '\n';
      teks += 'Dimensi   : ' + json.dimensions + ' fitur\n';
      teks += '5 bin warna paling dominan:\n';
      json.bin_dominan.forEach(function (b) {
        teks += '  bin ke-' + b.bin + ': ' + b.persen + '% piksel\n';
      });
      hasil.textContent = teks;
      gambarGrafik(json.features);
    } catch (err) {
      hasil.textContent = 'Tidak bisa menghubungi server.';
      bersihkanGrafik();
    }
  });
</script>
</body>
</html>"""


@app.route("/uji", methods=["GET"])
def halaman_uji():
    return HALAMAN_UJI


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5001, debug=True)