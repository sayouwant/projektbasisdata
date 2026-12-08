@extends('layouts.app')

@section('title', 'Buat gambar')

@section('content')
    <div class="page-wrap">
        <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data" class="pin-card p-4 p-md-5">
            @csrf
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="dropzone" id="dz">
                        <div id="dz-hint">
                            <div style="font-size:2.5rem">&#8679;</div>
                            <strong>Pilih file</strong>
                            <div class="text-muted small mt-1">jpg, jpeg, png · maks. 2 MB</div>
                        </div>
                        <img id="dz-preview" alt="Pratinjau">
                        <input type="file" name="image" accept="image/*" id="dz-input">
                    </label>
                </div>
                <div class="col-md-6">
                    <h3 class="fw-bold mb-3">Buat gambar baru</h3>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama gambar</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Senja di pantai">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Ceritakan tentang gambar ini">{{ old('description') }}</textarea>
                    </div>
                    <button type="submit" class="btn-pin">Simpan</button>
                    <a href="{{ route('images.index') }}" class="btn-chip">Batal</a>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('dz-input').addEventListener('change', function () {
            const f = this.files[0];
            if (!f) return;
            const img = document.getElementById('dz-preview');
            img.src = URL.createObjectURL(f);
            img.style.display = 'block';
            document.getElementById('dz-hint').style.display = 'none';
        });
    </script>
@endsection
