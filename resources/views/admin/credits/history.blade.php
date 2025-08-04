@extends('layouts.admin')

@section('content')
<h2>Riwayat Kredit Lunas</h2>

<table class="table">
    <thead>
        <tr>
            <th>Nama User</th>
            <th>Total Kredit</th>
            <th>Sisa Kredit</th>
            <th>Status</th>
            <th>Tanggal Lunas</th>
            <th>Detail</th>
        </tr>
    </thead>
    <tbody>
        @forelse($credits as $credit)
        <tr>
            <td>{{ $credit->order->user->name }}</td>
            <td>Rp {{ number_format($credit->total_credit, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($credit->credit_remaining, 0, ',', '.') }}</td>
            <td>{{ ucfirst($credit->status) }}</td>
            <td>{{ $credit->updated_at->format('d M Y') }}</td>
            <td>
                <a href="{{ route('admin.credits.show', $credit->id) }}" class="btn btn-info btn-sm">Detail</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data kredit lunas</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
