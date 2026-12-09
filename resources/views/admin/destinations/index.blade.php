@extends('layouts.admin')
@section('title', 'Destinasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-jm mb-0">Data Destinasi</h4>
    <a href="{{ route('admin.destinations.create') }}" class="btn btn-accent">+ Tambah Destinasi</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau lokasi..."></div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-accent flex-fill">Cari</button>
        <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card card-jm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th>Cover</th><th>Nama</th><th>Kategori</th><th>Lokasi</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($destinations as $d)
            <tr>
                <td>
                    @if($d->cover)
                        <img src="{{ asset($d->cover) }}" style="width:70px;height:48px;object-fit:cover" class="rounded" alt="">
                    @else
                        <span class="d-inline-block rounded" style="width:70px;height:48px;background:linear-gradient(135deg,#74C69D,#2D6A4F)"></span>
                    @endif
                </td>
                <td>{{ $d->name }}</td>
                <td><span class="badge badge-jm">{{ $d->category->name }}</span></td>
                <td class="small text-muted">{{ Str::limit($d->location, 40) }}</td>
                <td class="text-end">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('destinations.show', $d->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat</a>
                        <a href="{{ route('admin.destinations.edit', $d) }}" class="btn btn-sm btn-outline-success">Edit</a>
                        <form method="POST" action="{{ route('admin.destinations.destroy', $d) }}" onsubmit="return confirm('Hapus destinasi ini? Artikel dan foto terkait tidak ikut terhapus, hanya tidak lagi terkait destinasi.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Destinasi tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>

<div class="mt-3">{{ $destinations->links() }}</div>
@endsection