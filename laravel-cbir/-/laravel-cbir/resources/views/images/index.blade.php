@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <section class="hero">
        <h2>Temukan gambar</h2>
        <p class="text-muted mb-0">Cari dengan kata kunci, atau ketuk ikon kamera untuk mencari gambar yang mirip.</p>

        <div class="bigsearch">
            <form action="{{ route('images.index') }}" method="GET" role="search">
                <svg class="ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau deskripsi gambar" aria-label="Cari gambar">
            </form>
            <button type="button" class="cam-btn" id="camBtn" title="Cari dengan gambar" aria-label="Cari dengan gambar">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            </button>
        </div>

        {{-- Form tersembunyi: memilih file langsung mengirim pencarian gambar mirip --}}
        <form id="camForm" action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data" hidden>
            @csrf
            <input type="file" name="query_image" id="camInput" accept="image/*">
        </form>
    </section>

    <div class="px-3 mb-3">
        @if (request('q'))
            <h5 class="mb-0">Hasil untuk "{{ request('q') }}"</h5>
            <small class="text-muted">{{ $images->count() }} gambar ditemukan · <a href="{{ route('images.index') }}">Hapus pencarian</a></small>
        @else
            <small class="text-muted">{{ $images->count() }} gambar</small>
        @endif
    </div>

    @if ($images->isEmpty())
        <div class="empty">
            <h4>{{ request('q') ? 'Tidak ada gambar yang cocok' : 'Belum ada gambar' }}</h4>
            <p>{{ request('q') ? 'Coba kata kunci lain.' : 'Unggah gambar pertamamu untuk mulai membangun galeri.' }}</p>
            <a class="btn-pin" href="{{ route('images.create') }}">Upload gambar</a>
        </div>
    @else
        <div class="masonry">
            @foreach ($images as $image)
                <div class="pin">
                    <div class="pin-img-wrap">
                        <a href="{{ route('images.show', $image) }}" aria-label="Lihat {{ $image->name }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" loading="lazy">
                        </a>
                        <div class="pin-overlay" style="pointer-events:none">
                            <div class="top"></div>
                            <div class="bottom">
                                <a class="pin-act" style="pointer-events:auto" href="{{ route('images.show', $image) }}">Mirip</a>
                                <a class="pin-act danger" style="pointer-events:auto" href="{{ route('images.download', $image) }}">Unduh</a>
                            </div>
                        </div>
                    </div>
                    <div class="pin-title">{{ $image->name }}</div>
                </div>
            @endforeach
        </div>
    @endif

    <script>
        const camBtn = document.getElementById('camBtn');
        const camInput = document.getElementById('camInput');
        camBtn.addEventListener('click', () => camInput.click());
        camInput.addEventListener('change', () => { if (camInput.files.length) document.getElementById('camForm').submit(); });
    </script>
@endsection
