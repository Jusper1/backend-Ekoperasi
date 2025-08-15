@extends('layouts.admin')

@section('content')
@if($expiredStok->count() > 0)
    <div class="alert alert-danger">
        ⚠ {{ $expiredStok->count() }} stok sudah <b>kadaluarsa</b>.
        <a href="{{ route('admin.stokbahan.index') }}" class="text-white text-decoration-underline">
            Lihat detail
        </a>
    </div>
@endif

@if($hampirExpired->count() > 0)
    <div class="alert alert-warning">
        ⚠ {{ $hampirExpired->count() }} stok akan expired dalam <b>3 hari</b>.
        <a href="{{ route('admin.stokbahan.index') }}" class="text-dark text-decoration-underline">
            Lihat detail
        </a>
    </div>
@endif
<div class="container mt-4">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang di dashboard admin. Gunakan menu di samping kiri untuk navigasi.</p>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">Statistik Stok Bahan</div>
                <div class="card-body">
                    <p>Total Stok Bahan: {{ $totalStokBahan }}</p>
                    <p>Total Produk: {{ $totalProduk }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-success text-white">Aktivitas Terbaru</div>
                <div class="card-body">
                    @if($recentActivities->isEmpty())
                        <p>Tidak ada aktivitas terbaru.</p>
                    @else
                        <ul>
                            @foreach($recentActivities as $activity)
                                <li>{{ $activity->description }} pada {{ $activity->created_at->format('d-m-Y H:i') }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
{{-- <h2>Selamat Datang di Dashboard Admin!</h2>
    <p>Gunakan menu di samping kiri untuk navigasi.</p> --}}
@endsection
