@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <form method="GET" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari berdasarkan nama user...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Cari</button>
        </div>
    </div>
</form>

    <h3>Riwayat Pesanan</h3>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-primary mb-3">Kembali ke Pesanan Aktif</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama User</th>
                <th>Metode Pembayaran</th>
                <th>Pengiriman</th>
                <th>Status</th>
                <th>Total Harga</th>
                <th>Tanggal</th>
                <th>Aksi</th> <!-- Tambahan kolom aksi -->
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td>{{ $order->payment_method }}</td>
                <td>
                @if($order->delivery_method === 'Diantar' && $order->location)
                    Diantar (Rp {{ number_format($order->location->delivery_fee, 0, ',', '.') }})
                @else
                    {{ $order->delivery_method }}
                @endif
            </td>
                <td>
                    @if($order->status == 'completed')
                        <span class="badge bg-success">Selesai</span>
                    @else
                        <span class="badge bg-danger">Dibatalkan</span>
                    @endif
                </td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.orders.items', $order->id) }}" class="btn btn-sm btn-info">Lihat Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada riwayat pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $orders->links() }}
</div>
@endsection
