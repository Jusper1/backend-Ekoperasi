@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Tambah Stok Bahan</h3>

    <form action="{{ route('admin.stokbahan.store') }}" method="POST">
        @csrf
        <div class="mb-3">
    <label>Produk</label>
    <select name="product_id" class="form-control" required>
        @foreach($products as $product)
            <option value="{{ $product->id }}">{{ $product->name }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Jumlah</label>
    <input type="number" name="stock_quantity" class="form-control" required>
</div>

<div class="mb-3">
    <label>Satuan</label>
    <select name="unit" class="form-control" required>
        <option value="kg">Kg</option>
        <option value="liter">Liter</option>
        <option value="pcs">Pcs</option>
    </select>
</div>

<div class="mb-3">
    <label>Harga Beli</label>
    <input type="number" name="purchase_price" class="form-control" required>
</div>

<div class="mb-3">
    <label>Keterangan</label>
    <input type="text" name="keterangan" class="form-control">
</div>

<div class="mb-3">
    <label>Tanggal Expired</label>
    <input type="date" name="expired_at" class="form-control" required>
</div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.stokbahan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
