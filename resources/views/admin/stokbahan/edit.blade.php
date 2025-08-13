@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Edit Stok Bahan</h3>

    <form action="{{ route('admin.stokbahan.update', $stokbahan->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Produk</label>
            <select name="product_id" class="form-control" required>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ $stokbahan->product_id == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="stock_quantity" class="form-control" value="{{ $stokbahan->stock_quantity }}" required>
        </div>

        <div class="mb-3">
            <label>Satuan</label>
            <select name="unit" class="form-control" required>
                <option value="kg" {{ $stokbahan->unit == 'kg' ? 'selected' : '' }}>Kg</option>
                <option value="liter" {{ $stokbahan->unit == 'liter' ? 'selected' : '' }}>Liter</option>
                <option value="pcs" {{ $stokbahan->unit == 'pcs' ? 'selected' : '' }}>Pcs</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="purchase_price" class="form-control" value="{{ $stokbahan->purchase_price }}" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control" value="{{ $stokbahan->keterangan }}">
        </div>

        <div class="mb-3">
            <label>Tambah Stok (Opsional)</label>
            <input type="number" name="add_stock" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label>Stok Expired / Rusak (Opsional)</label>
            <input type="number" name="expired_stock" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label>Loss Price</label>
            <input type="number" name="loss_price" class="form-control" value="{{ $stokbahan->loss_price }}" readonly>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.stokbahan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
