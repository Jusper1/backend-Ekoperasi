@extends('layouts.admin')

@section('content')
<form method="GET" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <input name="q"
                   value="{{ request('q') }}"
                   class="form-control"
                   placeholder="Cari berdasarkan nama produk...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Cari</button>
        </div>
    </div>
</form>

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
    {{ $products->links() }}

</div>
@endsection
