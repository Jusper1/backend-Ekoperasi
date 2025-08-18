@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <form method="GET" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <input name="q"
                   value="{{ request('q') }}"
                   class="form-control"
                   placeholder="Cari berdasarkan nama atau email...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Cari</button>
        </div>
    </div>
</form>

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
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role ?? '-' }}</td>
                <td>
                    @if($user->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </td>
                <td>
                    {{-- <!-- Tombol Edit -->
                    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin ingin menghapus user ini?')" class="btn btn-sm btn-danger">Hapus</button>
                    </form> --}}

                    <!-- Tombol Aktif/Nonaktif -->
                    <form action="{{ route('admin.user.toggleStatus', $user->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-danger' : 'btn-success' }}">
                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data user.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $users->links() }}

</div>
@endsection
