@extends('layouts.admin')
@section('title', 'Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-jm mb-0">Data Pengguna</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-accent">+ Tambah Pengguna</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, NPM, atau email..."></div>
    <div class="col-md-2">
        <select name="role" class="form-select">
            <option value="">Semua role</option>
            <option value="user" @selected(request('role') == 'user')>User</option>
            <option value="admin" @selected(request('role') == 'admin')>Admin</option>
        </select>
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            <option value="aktif" @selected(request('status') == 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') == 'nonaktif')>Nonaktif</option>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-accent flex-fill">Cari</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card card-jm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th>Pengguna</th><th>NPM</th><th>Telepon</th><th>Role</th><th>Status</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($users as $u)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        @if($u->photo)
                            <img src="{{ asset($u->photo) }}" class="rounded-circle" style="width:38px;height:38px;object-fit:cover" alt="">
                        @else
                            <span class="rounded-circle bg-secondary-subtle d-inline-block" style="width:38px;height:38px"></span>
                        @endif
                        <div>{{ $u->name }}<br><small class="text-muted">{{ $u->email }}</small></div>
                    </div>
                </td>
                <td>{{ $u->npm }}</td>
                <td>{{ $u->phone ?? '-' }}</td>
                <td><span class="badge {{ $u->role === 'admin' ? 'bg-dark' : 'badge-jm' }}">{{ ucfirst($u->role) }}</span></td>
                <td><span class="badge {{ $u->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="text-end">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-success">Edit</a>
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-warning">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini beserta artikel dan fotonya?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Pengguna tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>

<div class="mt-3">{{ $users->links() }}</div>
@endsection