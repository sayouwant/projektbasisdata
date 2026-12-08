@extends('layouts.app')

@section('title', 'Hasil pencarian')

@section('content')
    <div class="page-wrap">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <img src="{{ $queryPreview }}" alt="Gambar query" style="height:96px;border-radius:16px">
            <div>
                <h4 class="mb-1">Hasil pencarian</h4>
                <small class="text-muted">{{ count($results) }} gambar paling mirip</small>
            </div>
            <a href="{{ route('images.search.form') }}" class="btn-chip ms-auto">Cari lagi</a>
        </div>
    </div>

    @if (count($results))
        <div class="masonry">
            @foreach ($results as $result)
                <div class="pin">
                    <a class="pin-img-wrap" href="{{ route('images.show', $result['image']) }}">
                        <img src="{{ asset('storage/' . $result['image']->image_path) }}" alt="{{ $result['image']->name }}" loading="lazy">
                        <span class="rank-chip">#{{ $loop->iteration }}</span>
                        <span class="score-chip">{{ number_format($result['score'] * 100, 2) }}%</span>
                    </a>
                    <div class="pin-title">{{ $result['image']->name }}</div>
                    <div class="pin-meta">{{ $result['label'] }}</div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty">
            <h4>Belum ada gambar yang bisa dibandingkan</h4>
            <p>Tambahkan gambar atau klik "Reindex fitur" di halaman Galeri.</p>
        </div>
    @endif
@endsection
