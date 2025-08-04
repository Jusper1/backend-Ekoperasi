@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Edit Stok Bahan</h3>

    <form action="{{ route('admin.stokbahan.update', $stokbahan->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Bahan</label>
            <input type="text" name="name" class="form-control" value="{{ $stokbahan->name }}" required>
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
            <label>Supplier</label>
            <input type="text" name="supplier" class="form-control" value="{{ $stokbahan->supplier }}" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.stokbahan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
