@extends('layouts.admin')

@section('content')
<h2>Daftar Kredit Aktif</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table">
    <thead>
        <tr>
            <th>Nama User</th>
            <th>Total Kredit</th>
            <th>Sisa Kredit</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($credits as $credit)
        <tr>
            <td>{{ $credit->order->user->name }}</td>
            <td>Rp {{ number_format($credit->total_credit, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($credit->credit_remaining, 0, ',', '.') }}</td>
            <td>{{ ucfirst($credit->status) }}</td>
            <td>
                <a href="{{ route('admin.credits.show', $credit->id) }}" class="btn btn-info btn-sm">Detail</a>
                @if($credit->status != 'paid')
                <form action="{{ route('admin.credits.markPaid', $credit->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Tandai kredit ini lunas?')">Tandai Lunas</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
