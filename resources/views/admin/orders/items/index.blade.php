@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Detail Pesanan #{{ $order->id }}</h4>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->orderItems as $item)
            <tr>
                <td>{{ $item->product->name ?? '-' }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach

            {{-- Baris Ongkir --}}
            @if($order->delivery_method === 'Diantar' && $order->location)
            <tr>
                <td colspan="3" class="text-end"><strong>Ongkir:</strong></td>
                <td><strong>Rp {{ number_format($order->location->delivery_fee, 0, ',', '.') }}</strong></td>
            </tr>
            @endif

            {{-- Total Harga --}}
            <tr>
                <td colspan="3" class="text-end"><strong>Total Harga:</strong></td>
                <td><strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">← Kembali</a>
</div>
@endsection
