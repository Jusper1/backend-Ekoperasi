@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Daftar User</h3>

    <!-- Tombol Tambah User -->
    <div class="mb-3 text-end">
        <a href="{{ route('admin.user.create') }}" class="btn btn-primary">+ Tambah User</a>
    </div>

    <!-- Tabel User -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                {{-- <th>Aksi</th> --}}
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role ?? '-' }}</td>
                {{-- <td>
                    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin ingin menghapus user ini?')" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td> --}}
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada data user.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
