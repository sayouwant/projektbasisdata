@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    <div class="d-flex justify-content-between align-items-center px-3 py-3 flex-wrap gap-2">
        <div>
            <h3 class="page-title mb-0">Galeri</h3>
            <small class="text-muted">Kelola gambar yang sudah diupload &middot; {{ $images->count() }} gambar</small>
        </div>
        <form action="{{ route('images.reindex') }}" method="POST">
            @csrf
            <button type="submit" class="btn-chip">Reindex fitur</button>
        </form>
    </div>

    @if ($images->isEmpty())
        <div class="empty">
            <h4>Galeri masih kosong</h4>
            <p>Upload gambar pertamamu untuk mulai mengelola galeri.</p>
            <a class="btn-pin" href="{{ route('images.create') }}">Upload gambar</a>
        </div>
    @else
        <div class="masonry">
            @foreach ($images as $image)
                <div class="pin">
                    <div class="pin-img-wrap">
                        <a href="{{ route('images.show', $image) }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" loading="lazy">
                        </a>
                        @include('images._heart', ['image' => $image])
                    </div>
                    <div class="pin-title">{{ $image->name }}</div>
                    <div class="pin-meta mb-2">{{ $image->features ? count($image->features) . ' fitur' : 'Belum ada fitur' }}</div>
                    <div class="d-flex gap-2 px-1">
                        <a class="btn-chip btn-sm" href="{{ route('images.edit', $image) }}">Edit</a>
                        <form action="{{ route('images.destroy', $image) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-pin btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
