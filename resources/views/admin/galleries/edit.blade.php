@extends('layouts.admin')
@section('title', 'Edit Foto')

@section('content')
<div class="card card-jm" style="max-width:760px"><div class="card-body p-4">
    <p class="text-muted small">Diunggah oleh: {{ $gallery->user->name }}</p>
    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        @include('admin.galleries._form')
        <button class="btn btn-accent">Simpan Perubahan</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection