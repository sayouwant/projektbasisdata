# jalankan_semua.ps1
# Menjalankan bandingkan.py untuk 3 pasangan gambar sekaligus (sesuai modul Pertemuan 11).
# Cara pakai (di folder python-cbir, venv aktif):
#   powershell -ExecutionPolicy Bypass -File .\jalankan_semua.ps1

$pasangan = @(
    @{ Kategori = "MIRIP";      A = "mirip1.1.jpg";      B = "mirip2.2.jpg" },
    @{ Kategori = "AGAK MIRIP"; A = "agakmirip1.1.jpg"; B = "agakmirip1.2.jpg" },
    @{ Kategori = "BERBEDA";    A = "beda1.jpg";    B = "beda2.jpg" }
)

# Pastikan skrip perbandingan ada (modul: bandingkan.py; di folder kamu bisa bernama bandingkan3.py)
$skrip = if (Test-Path "bandingkan.py") { "bandingkan.py" } elseif (Test-Path "bandingkan3.py") { "bandingkan3.py" } else { $null }
if (-not $skrip) { Write-Host "bandingkan.py tidak ditemukan di folder ini." -ForegroundColor Red; exit }

# Cek semua gambar ada
foreach ($p in $pasangan) {
    foreach ($f in @($p.A, $p.B)) {
        if (-not (Test-Path $f)) { Write-Host "File tidak ditemukan: $f" -ForegroundColor Red; exit }
    }
}

# Simpan cadangan gambar1.jpg dan gambar2.jpg asli (kalau ada)
foreach ($n in @("gambar1.jpg", "gambar2.jpg")) {
    if (Test-Path $n) { Copy-Item $n "$n.bak" -Force }
}

foreach ($p in $pasangan) {
    Write-Host ""
    Write-Host "=== $($p.Kategori): $($p.A) vs $($p.B) ===" -ForegroundColor Cyan
    Copy-Item $p.A "gambar1.jpg" -Force
    Copy-Item $p.B "gambar2.jpg" -Force
    python $skrip
}

# Kembalikan gambar1.jpg dan gambar2.jpg asli
foreach ($n in @("gambar1.jpg", "gambar2.jpg")) {
    if (Test-Path "$n.bak") { Move-Item "$n.bak" $n -Force }
}

Write-Host ""
Write-Host "Selesai. (Di hasil di atas, gambar1 = file pertama dan gambar2 = file kedua pada judul tiap bagian.)" -ForegroundColor Green
