@extends('layouts.admin')
@section('title', 'Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-jm mb-0">Data Galeri</h4>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-accent">+ Tambah Foto</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau pengunggah..."></div>
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-accent flex-fill">Cari</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card card-jm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th>Foto</th><th>Judul</th><th>Pengunggah</th><th>Destinasi</th><th>Tanggal</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($galleries as $g)
            <tr>
                <td><img src="{{ asset($g->image) }}" style="width:70px;height:48px;object-fit:cover" class="rounded" alt=""></td>
                <td>{{ Str::limit($g->title, 35) }}</td>
                <td>{{ $g->user->name }}</td>
                <td>@if($g->destination)<span class="badge badge-jm">{{ $g->destination->name }}</span>@else<span class="text-muted">-</span>@endif</td>
                <td class="small text-muted">{{ $g->created_at->format('d M Y') }}</td>
                <td class="text-end">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.galleries.edit', $g) }}" class="btn btn-sm btn-outline-success">Edit</a>
                        <form method="POST" action="{{ route('admin.galleries.destroy', $g) }}" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada foto di galeri.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>

<div class="mt-3">{{ $galleries->links() }}</div>
@endsection