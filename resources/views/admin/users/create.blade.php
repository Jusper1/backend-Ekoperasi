@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Tambah User Baru</h3>

    <form action="{{ route('admin.user.store') }}" method="POST">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email User</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password Sementara</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <!-- Tombol Simpan -->
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
