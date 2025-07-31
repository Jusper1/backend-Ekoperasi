@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Daftar Pesanan Aktif</h3>

    <a href="{{ route('admin.orders.history') }}" class="btn btn-secondary mb-3">Lihat Riwayat Pesanan</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Metode Pembayaran</th>
                <th>Pengiriman</th>
                <th>Status</th>
                <th>Total Harga</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user_id }}</td>
                <td>{{ $order->payment_method }}</td>
                <td>{{ $order->delivery_method }}</td>
                <td><span class="badge bg-warning text-dark">{{ $order->status }}</span></td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada pesanan aktif.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
