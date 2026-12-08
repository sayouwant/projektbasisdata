@extends('layouts.app')

@section('title', 'Cari mirip')

@section('content')
    <div class="page-wrap" style="max-width:640px">
        <form action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data" class="pin-card p-4 p-md-5">
            @csrf
            <h3 class="fw-bold">Cari gambar yang mirip</h3>
            <p class="text-muted">Unggah satu gambar. Sistem mencari gambar di galeri yang komposisi warnanya paling mirip.</p>

            <label class="dropzone mb-4">
                <div id="dz-hint">
                    <div style="font-size:2.5rem">&#8679;</div>
                    <strong>Pilih gambar query</strong>
                </div>
                <img id="dz-preview" alt="Pratinjau">
                <input type="file" name="query_image" accept="image/*" id="dz-input">
            </label>

            <button type="submit" class="btn-pin">Cari gambar mirip</button>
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
