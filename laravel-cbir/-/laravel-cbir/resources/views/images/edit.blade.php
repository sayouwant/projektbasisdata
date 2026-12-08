@extends('layouts.app')

@section('title', 'Edit gambar')

@section('content')
    <div class="page-wrap">
        <form action="{{ route('images.update', $image) }}" method="POST" enctype="multipart/form-data" class="pin-card p-4 p-md-5">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" class="w-100 rounded-4 mb-2">
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                </div>
                <div class="col-md-6">
                    <h3 class="fw-bold mb-3">Edit gambar</h3>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama gambar</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $image->name) }}">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $image->description) }}</textarea>
                    </div>
                    <button type="submit" class="btn-pin">Perbarui</button>
                    <a href="{{ route('images.gallery') }}" class="btn-chip">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection
