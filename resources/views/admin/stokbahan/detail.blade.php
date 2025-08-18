@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Detail Stok Bahan: {{ $product->name ?? '-' }}</h3>

    <div class="mb-3">
        <strong>Total Stok:</strong> {{ $product->stokbahans->sum('stock_quantity') }} {{ $product->stokbahans->first()->unit ?? '-' }}
    </div>

   {{-- Filter Jenis (Semua / Pemasukan / Pengeluaran) --}}
<form method="GET" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <select name="filter" class="form-select" onchange="this.form.submit()">
                <option value="">-- Semua --</option>
                <option value="masuk"  {{ request('filter')=='masuk'  ? 'selected' : '' }}>Pemasukan</option>
                <option value="keluar" {{ request('filter')=='keluar' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>
    </div>
</form>



     <div class="mt-3 d-flex gap-2">
        <!-- Tombol Modal Tambah Stok -->
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Stok</button>

        <!-- Tombol Modal Kurangi Stok -->
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalKurang">Kurangi Stok</button>
    </div>

    <a href="{{ route('admin.stokbahan.index') }}" class="btn btn-secondary mt-3">Kembali ke Index</a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    {{-- <th>Harga Beli</th> --}}
                    <th>Total Biaya</th>
                    {{-- <th>Kerugian</th> --}}
                    <th>Keterangan</th>
                    <th>Kadaluarsa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stokbahans as $item)
                <tr>
                    <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        @if($item->stock_quantity > 0)
                            <span class="badge bg-success">Pemasukan</span>
                        @else
                            <span class="badge bg-danger">Pengurangan</span>
                        @endif
                    </td>
                    <td>{{ abs($item->stock_quantity) }}</td>
                    <td>{{ $item->unit }}</td>
                    {{-- <td>Rp {{ number_format($item->purchase_price,0,',','.') }}</td>
                    <td>Rp {{ number_format($item->loss_price,0,',','.') }}</td> --}}
                    <td>
                    @if($item->stock_quantity > 0)
                        {{-- Pemasukan --}}
                        Rp {{ number_format($item->purchase_price * abs($item->stock_quantity), 0, ',', '.') }}
                    @else
                        {{-- Pengurangan --}}
                        Rp {{ number_format($item->loss_price * abs($item->stock_quantity), 0, ',', '.') }}
                    @endif
                </td>
                    <td>{{ $item->keterangan }}</td>

                    {{-- Tambahan hitung kadaluarsa --}}
                <td>
                    @if($item->expired_at)
                        @php
                            $selisih = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($item->expired_at), false);
                        @endphp

                        @if($selisih > 0)
                            <span class="text-warning">{{ $selisih }} hari lagi</span>
                        @elseif($selisih === 0)
                            <span class="text-danger">Hari ini kadaluarsa</span>
                        @else
                            <span class="text-danger">Sudah kadaluarsa {{ abs($selisih) }} hari</span>
                        @endif
                    @else
                        <span class="text-muted">Tidak ada tanggal</span>
                    @endif
                </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
    {{ $stokbahans->withQueryString()->links() }}
</div>
    </div>


</div>

<!-- Modal Tambah Stok -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('admin.stokbahan.tambah', $product->id) }}" method="POST">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahLabel">Tambah Stok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3">
                    <label>Jumlah Tambah</label>
                    <input type="number" name="add_stock" class="form-control" min="1" required>
                </div>

                {{-- Kalau stok masih kosong, tampilkan pilihan unit --}}
                @if($product->stokbahans->isEmpty())
                    <div class="mb-3">
                        <label>Unit</label>
                        <select name="unit" class="form-control" required>
                            <option value="">-- Pilih Unit --</option>
                            <option value="kg">Kg</option>
                            <option value="liter">Liter</option>
                            <option value="pcs">Pcs</option>
                            <option value="botol">botol</option>
                            <option value="bungkus">bungkus</option>
                        </select>
                    </div>
                @else
                    {{-- Kalau sudah ada stok, pakai unit dari stok pertama --}}
                    <input type="hidden" name="unit" value="{{ $product->stokbahans->first()->unit }}">
                @endif

                <div class="mb-3">
                    <label for="purchase_price" class="form-label">Harga Beli (unit)</label>
                    <input type="number" name="purchase_price" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Keterangan (Opsional)</label>
                    <input type="text" name="keterangan" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Tanggal Expired</label>
                    <input type="date" name="expired_at" class="form-control" required>
                </div>


                <input type="hidden" name="expired_stock" value="0">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </form>
  </div>
</div>


<!-- Modal Kurangi Stok -->
<div class="modal fade" id="modalKurang" tabindex="-1" aria-labelledby="modalKurangLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('admin.stokbahan.kurang', $product->id) }}" method="POST">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKurangLabel">Kurangi Stok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Jumlah Kurang</label>
                    <input type="number" name="expired_stock" class="form-control" min="1" required>
                </div>
                <div class="mb-3">
    <label for="loss_price" class="form-label">Harga Kerugian (unit)</label>
    <input type="number" name="loss_price" class="form-control" required>
</div>

                <div class="mb-3">
                    <label>Keterangan (Wajib)</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Misal: Expired, Rusak" required>
                </div>
                <input type="hidden" name="add_stock" value="0">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </form>
  </div>
</div>

@endsection
