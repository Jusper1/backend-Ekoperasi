@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Tambah User Baru</h3>

    {{-- Pesan Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Create User --}}
    <form action="{{ route('admin.user.store') }}" method="POST">
        @csrf

        <!-- Nama -->
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" name="name" id="name" class="form-control"
                   value="{{ old('name') }}" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email User</label>
            <input type="email" name="email" id="email" class="form-control"
                   value="{{ old('email') }}" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">
                Password Sementara <small class="text-muted">(Opsional, default: password123)</small>
            </label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <!-- Tombol -->
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
