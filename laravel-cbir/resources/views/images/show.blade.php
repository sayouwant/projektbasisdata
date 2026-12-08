@extends('layouts.app')

@section('title', $image->name)

@section('content')
    <div class="page-wrap">
        <a href="{{ route('images.index') }}" class="btn-chip mb-3">&larr; Menu</a>

        <div class="pin-card overflow-hidden">
            <div class="row g-0">
                <div class="col-md-6 bg-light">
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" class="w-100 d-block">
                </div>
                <div class="col-md-6 p-4 p-md-5 d-flex flex-column">
                    <h2 class="page-title">{{ $image->name }}</h2>
                    <p class="fs-6">{{ $image->description ?: 'Tanpa deskripsi.' }}</p>
                    <p class="text-muted small mb-1">Lokasi file: storage/{{ $image->image_path }}</p>

                    @if ($image->features)
                        <p class="text-muted small mb-1">{{ count($image->features) }} fitur warna tersimpan</p>
                        <code class="small text-break mb-3">{{ implode(', ', array_slice($image->features, 0, 10)) }} ...</code>
                    @else
                        <p class="text-danger small">Fitur belum diekstrak. Klik "Reindex fitur" di halaman Galeri.</p>
                    @endif

                    <div class="mt-auto d-flex gap-2 flex-wrap align-items-center">
                        @include('images._heart', ['image' => $image, 'inline' => true])
                        <a href="{{ route('images.download', $image) }}" class="btn-pin">Unduh</a>
                        <a href="{{ route('images.edit', $image) }}" class="btn-chip">Edit</a>
                        <form action="{{ route('images.destroy', $image) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-chip" type="submit">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="px-3 mt-4 mb-2">
        <h4 class="text-center page-title">Gambar yang mirip</h4>
    </div>

    @if (count($similar))
        <div class="masonry">
            @foreach ($similar as $item)
                <div class="pin">
                    <div class="pin-img-wrap">
                        <a href="{{ route('images.show', $item['image']) }}">
                            <img src="{{ asset('storage/' . $item['image']->image_path) }}" alt="{{ $item['image']->name }}" loading="lazy">
                        </a>
                        @include('images._heart', ['image' => $item['image']])
                        <span class="score-chip">{{ number_format($item['score'] * 100, 1) }}%</span>
                    </div>
                    <div class="pin-title">{{ $item['image']->name }}</div>
                    <div class="pin-meta">{{ $item['label'] }}</div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty"><p>Belum ada gambar lain yang bisa dibandingkan.</p></div>
    @endif
@endsection
