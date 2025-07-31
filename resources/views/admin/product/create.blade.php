@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Tambah Produk Baru</h3>

    <form action="{{ route('admin.product.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Harga</label>
            <input type="number" name="price" class="form-control" value="{{ old('price') }}" required>
        </div>

        <div class="mb-3">
            <label for="image_url" class="form-label">URL Gambar</label>
            <input type="url" name="image_url" class="form-control" value="{{ old('image_url') }}" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
