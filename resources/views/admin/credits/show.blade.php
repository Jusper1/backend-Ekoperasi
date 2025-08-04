@extends('layouts.admin')

@section('content')
<h2>Detail Kredit</h2>

<p><strong>User:</strong> {{ $credit->order->user->name }}</p>
<p><strong>Total Kredit:</strong> Rp {{ number_format($credit->total_credit, 0, ',', '.') }}</p>
<p><strong>Sisa Kredit:</strong> Rp {{ number_format($credit->credit_remaining, 0, ',', '.') }}</p>
<p><strong>Status:</strong> {{ ucfirst($credit->status) }}</p>
<p><strong>Jatuh Tempo:</strong> {{ $credit->due_date ?? '-' }}</p>

<h4>Riwayat Pembayaran:</h4>
<table class="table">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Catatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($credit->payments as $payment)
        <tr>
            <td>{{ $payment->paid_at }}</td>
            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
            <td>{{ $payment->note ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('admin.credits.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
