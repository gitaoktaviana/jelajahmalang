@extends('layouts.guest')
@section('title', 'Tambah Foto')

@section('content')
<div class="container mt-4" style="max-width:720px">
    @include('user.partials.menu')
    <div class="card card-jm"><div class="card-body p-4">
        <h4 class="text-jm mb-3">Tambah Foto</h4>
        <form method="POST" action="{{ route('user.galleries.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('user.galleries._form')
            <button class="btn btn-accent">Simpan</button>
            <a href="{{ route('user.galleries.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div></div>
</div>
@endsection