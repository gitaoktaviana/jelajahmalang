@extends('layouts.admin')
@section('title', 'Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-jm mb-0">Data Artikel</h4>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-accent">+ Tambah Artikel</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau penulis..."></div>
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
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card card-jm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Dibaca</th><th>Tanggal</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($articles as $a)
            <tr>
                <td>{{ Str::limit($a->title, 40) }}</td>
                <td>{{ $a->user->name }}</td>
                <td><span class="badge badge-jm">{{ $a->category->name }}</span></td>
                <td>{{ $a->views }}x</td>
                <td class="small text-muted">{{ $a->created_at->format('d M Y') }}</td>
                <td class="text-end">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('articles.show', $a->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat</a>
                        <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-sm btn-outline-success">Edit</a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $a) }}" onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Artikel tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>

<div class="mt-3">{{ $articles->links() }}</div>
@endsection