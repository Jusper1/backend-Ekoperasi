@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Daftar Pesanan Aktif</h3>

    <a href="{{ route('admin.orders.history') }}" class="btn btn-secondary mb-3">Lihat Riwayat Pesanan</a>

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
                <th>Aksi</th>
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
                    @php
                        $statusClass = match($order->status) {
                            'pending' => 'bg-warning text-dark',
                            'process' => 'bg-primary',
                            'completed' => 'bg-success',
                            'canceled' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $statusClass }} text-capitalize">{{ $order->status }}</span>
                </td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                <td>
                    <!-- Tombol lihat detail -->
                    <a href="{{ route('admin.orders.items', $order->id) }}" class="btn btn-sm btn-info mb-1">Lihat Detail</a>

                    <!-- Tombol aksi status -->
                    @if ($order->status === 'pending')
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="process">
                            <button type="submit" class="btn btn-sm btn-success">Terima</button>
                        </form>
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="canceled">
                            <button type="submit" class="btn btn-sm btn-danger">Batal</button>
                        </form>
                    @elseif ($order->status === 'process')
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="btn btn-sm btn-success">Selesai</button>
                        </form>
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="canceled">
                            <button type="submit" class="btn btn-sm btn-danger">Batal</button>
                        </form>
                    @endif
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada pesanan aktif.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
