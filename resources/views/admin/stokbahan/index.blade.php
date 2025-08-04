@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Data Stok Bahan</h3>

    <a href="{{ route('admin.stokbahan.create') }}" class="btn btn-primary mb-3">+ Tambah Stok</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Harga Beli</th>
                <th>Supplier</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stokbahans as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->stock_quantity }}</td>
                    <td>{{ $item->unit }}</td>
                    <td>Rp {{ number_format($item->purchase_price, 0, ',', '.') }}</td>
                    <td>{{ $item->supplier }}</td>
                    <td>
                        <a href="{{ route('admin.stokbahan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.stokbahan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
