@extends('layouts.admin')
@section('title', 'Edit Kategori')

@section('content')
<div class="card card-jm" style="max-width:520px"><div class="card-body p-4">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" novalidate>
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label mb-1">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-accent">Simpan Perubahan</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection