@extends('layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Laporan Keuangan - {{ ucfirst($filter) }} @if($filter == 'bulanan') {{ $month }}/{{ $year }} @elseif($filter == 'tahunan') {{ $year }} @endif</h3>

    <!-- Pilihan Filter -->
    <form method="GET" action="{{ route('admin.financial.index') }}" class="mb-4">
        <label for="filter">Filter:</label>
        <select name="filter" id="filter" onchange="this.form.submit()">
            <option value="harian" {{ $filter == 'harian' ? 'selected' : '' }}>Harian</option>
            <option value="mingguan" {{ $filter == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
            <option value="bulanan" {{ $filter == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
            <option value="tahunan" {{ $filter == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
        </select>
    </form>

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
