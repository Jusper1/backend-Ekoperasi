@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Laporan Keuangan Toko</h1>

    {{-- Filter Periode --}}
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="mb-4">
        <div class="row">
            {{-- <div class="col-md-2">
                <label>Periode</label>
                <select name="periode" class="form-control">
                    <option value="harian" {{ request('periode')=='harian' ? 'selected' : '' }}>Harian</option>
                    <option value="mingguan" {{ request('periode')=='mingguan' ? 'selected' : '' }}>Mingguan</option>
                    <option value="bulanan" {{ request('periode')=='bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="tahunan" {{ request('periode')=='tahunan' ? 'selected' : '' }}>Tahunan</option>
                </select>
            </div> --}}
            <div class="col-md-3">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai', date('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai', date('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Produk</label>
                <select name="product_id" class="form-control">
                    <option value="">-- Semua Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary form-control">Filter</button>
            </div>



            <div class="col-md-2">
                <label>&nbsp;</label>
                <a href="{{ route('admin.laporan.pdf', [
                        'tanggal_mulai' => request('tanggal_mulai', date('Y-m-d')),
                        'tanggal_selesai' => request('tanggal_selesai', date('Y-m-d'))
                    ]) }}" class="btn btn-danger form-control">
                        <i class="bi bi-file-earmark-pdf"></i> Download PDF
                    </a>
                </div>
            </div>
        </div>
    </form>

    {{-- Ringkasan Keuangan --}}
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
            <div class="card {{ $keuntungan >= 0 ? 'bg-info' : 'bg-danger' }} text-white">
                <div class="card-body">
                    <h5>{{ $totalLabaRugi >= 0 ? 'Keuntungan' : 'Kerugian' }}</h5>
                    <h3>Rp {{ number_format(abs($totalLabaRugi), 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        {{-- <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Saldo Berjalan</h5>
                    <h3>Rp {{ number_format($saldoTerakhir, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div> --}}
    </div>

    {{-- Tabel Detail Laporan --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5>Detail Laporan {{ ucfirst(request('periode', 'harian')) }}</h5>

            @if(empty($chartData))
                <p class="text-center">Tidak ada data untuk periode ini.</p>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th>Pemasukan</th>
                            <th>Pengeluaran</th>
                            <th>Laba/Rugi</th>
                            {{-- <th>Saldo Berjalan</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($chartData as $data)
                            <tr>
                                <td>{{ $data['periode'] }}</td>
                                <td>Rp {{ number_format($data['pemasukan'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($data['pengeluaran'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($data['laba_rugi'], 0, ',', '.') }}</td>
                                {{-- <td>Rp {{ number_format($data['saldo_berjalan'], 0, ',', '.') }}</td> --}}
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Grafik --}}
    <div class="card">
        <div class="card-body">
            <h5>Grafik Keuangan</h5>

            @if(empty($chartData))
                <p class="text-center">Tidak ada data untuk ditampilkan pada grafik.</p>
            @else
                <canvas id="chartLaporan"></canvas>
            @endif
        </div>
    </div>
</div>

@if(!empty($chartData))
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
                    label: 'Laba/Rugi',
                    data: {!! json_encode(array_column($chartData, 'laba_rugi')) !!},
                    borderColor: 'blue',
                    backgroundColor: 'rgba(0, 0, 255, 0.1)',
                    fill: true
                },
                // {
                //     label: 'Saldo Berjalan',
                //     data: {!! json_encode(array_column($chartData, 'saldo_berjalan')) !!},
                //     borderColor: 'orange',
                //     backgroundColor: 'rgba(255, 165, 0, 0.1)',
                //     fill: true
                // }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Grafik Laporan Keuangan Toko' }
            }
        }
    });
</script>
@endif
@endsection
