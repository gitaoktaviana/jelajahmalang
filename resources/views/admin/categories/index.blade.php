@extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-jm"><div class="card-body p-4">
            <h5 class="text-jm mb-3">Tambah Kategori</h5>
            <form method="POST" action="{{ route('admin.categories.store') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label mb-1">Nama Kategori</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="contoh: Oleh-oleh">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-accent w-100">Simpan</button>
            </form>
        </div></div>
    </div>

    <div class="col-lg-8">
        <div class="card card-jm"><div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Nama</th><th>Slug</th><th class="text-center">Destinasi</th><th class="text-center">Artikel</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse($categories as $c)
                    <tr>
                        <td>{{ $c->name }}</td>
                        <td class="text-muted small">{{ $c->slug }}</td>
                        <td class="text-center">{{ $c->destinations_count }}</td>
                        <td class="text-center">{{ $c->articles_count }}</td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-outline-success">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
</div>
@endsection