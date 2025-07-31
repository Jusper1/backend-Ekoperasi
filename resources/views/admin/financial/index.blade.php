@extends('layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Laporan Keuangan - Bulan {{ $month }}/{{ $year }}</h3>

    <h5>Pemasukan</h5>
    <ul>
        @foreach ($incomeData as $income)
            <li>{{ $income->created_at->toDateString() }} - Rp{{ number_format($income->total_price) }}</li>
        @endforeach
    </ul>

    <h5>Pengeluaran (Stok Bahan)</h5>
    <ul>
        @foreach ($expenseData as $expense)
            <li>{{ $expense->created_at->toDateString() }} - Rp{{ number_format($expense->purchase_price) }} ({{ $expense->name }})</li>
        @endforeach
    </ul>

    <h5>Pengeluaran Lain-lain</h5>
    <ul>
        @foreach ($unexpectedExpenses as $other)
            <li>{{ $other->created_at->toDateString() }} - Rp{{ number_format($other->amount) }} ({{ $other->description }})</li>
        @endforeach
    </ul>
</div>
@endsection
