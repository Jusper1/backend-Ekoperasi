@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Stok Bahan</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Total Jumlah</th>
                <th>Satuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->stokbahans->sum('stock_quantity') - $product->stokbahans->sum('expired_stock') }}</td>
                    <td>{{ $product->stokbahans->first()->unit ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.stokbahan.detail', $product->id) }}" class="btn btn-sm btn-info">Detail</a>
                        {{-- <form action="{{ route('admin.stokbahan.destroyProduct', $product->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus semua stok produk ini?')">Hapus</button>
                        </form> --}}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
