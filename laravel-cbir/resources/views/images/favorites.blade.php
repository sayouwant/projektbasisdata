@extends('layouts.app')

@section('title', 'Favorit')

@section('content')
    <section class="hero">
        <h2>Gambar <span class="grad">favoritku</span> &#128150;</h2>
        <p class="text-muted mb-0">
            @if ($images->isEmpty())
                Belum ada gambar yang disimpan.
            @else
                {{ $images->count() }} gambar yang kamu simpan. Ketuk hati lagi untuk menghapusnya dari sini.
            @endif
        </p>
    </section>

    @if ($images->isEmpty())
        <div class="empty">
            <h4>Belum ada favorit</h4>
            <p>Ketuk ikon hati di pojok gambar untuk menyimpannya di sini.</p>
            <a class="btn-pin" href="{{ route('images.index') }}">Lihat semua gambar</a>
        </div>
    @else
        <div class="masonry" data-unfav-remove>
            @foreach ($images as $image)
                <div class="pin">
                    <div class="pin-img-wrap">
                        <a href="{{ route('images.show', $image) }}" aria-label="Lihat {{ $image->name }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" loading="lazy">
                        </a>
                        @include('images._heart', ['image' => $image])
                        <div class="pin-overlay">
                            <div class="bottom">
                                <a class="pin-act" href="{{ route('images.show', $image) }}">Mirip</a>
                                <a class="pin-act primary" href="{{ route('images.download', $image) }}">Unduh</a>
                            </div>
                        </div>
                    </div>
                    <div class="pin-title">{{ $image->name }}</div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
