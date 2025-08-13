@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Laporan Keuangan</h1>

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="mb-4">
        <div class="row">
            <div class="col-md-2">
                <label>Periode</label>
                <select name="periode" class="form-control">
                    <option value="harian" {{ request('periode')=='harian' ? 'selected' : '' }}>Harian</option>
                    <option value="mingguan" {{ request('periode')=='mingguan' ? 'selected' : '' }}>Mingguan</option>
                    <option value="bulanan" {{ request('periode')=='bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="tahunan" {{ request('periode')=='tahunan' ? 'selected' : '' }}>Tahunan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai', date('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai', date('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary form-control">Filter</button>
            </div>
        </div>
    </form>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Pemasukan</h5>
                    <h3>Rp {{ number_format($pemasukan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Pengeluaran</h5>
                    <h3>Rp {{ number_format($pengeluaran, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Keuntungan</h5>
                    <h3>Rp {{ number_format($keuntungan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

   {{-- Chart Data --}}
<div class="card">
    <div class="card-body">
        <h5>Grafik Pemasukan</h5>
        <canvas id="chartLaporan"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartLaporan').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($chartData, 'periode')) !!},
            datasets: [
                {
                    label: 'Pemasukan',
                    data: {!! json_encode(array_column($chartData, 'pemasukan')) !!},
                    borderColor: 'green',
                    backgroundColor: 'rgba(0, 128, 0, 0.1)',
                    fill: true
                },
                {
                    label: 'Pengeluaran',
                    data: {!! json_encode(array_column($chartData, 'pengeluaran')) !!},
                    borderColor: 'red',
                    backgroundColor: 'rgba(255, 0, 0, 0.1)',
                    fill: true
                },
                {
                    label: 'Keuntungan',
                    data: {!! json_encode(array_column($chartData, 'keuntungan')) !!},
                    borderColor: 'blue',
                    backgroundColor: 'rgba(0, 0, 255, 0.1)',
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Grafik Laporan Keuangan'
                }
            }
        }
    });
</script>

@endsection
