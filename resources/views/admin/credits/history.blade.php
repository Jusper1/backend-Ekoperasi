@extends('layouts.admin')

@section('content')
<form method="GET" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari berdasarkan nama user ...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Cari</button>
        </div>
    </div>
</form>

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
{{ $credits->links() }}

@endsection
