@extends('layouts.admin')
@section('title', 'Tambah Foto')

@section('content')
<div class="card card-jm" style="max-width:760px"><div class="card-body p-4">
    <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.galleries._form')
        <button class="btn btn-accent">Simpan</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection