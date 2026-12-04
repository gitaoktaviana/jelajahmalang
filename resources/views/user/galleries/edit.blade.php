@extends('layouts.guest')
@section('title', 'Edit Foto')

@section('content')
<div class="container mt-4" style="max-width:720px">
    @include('user.partials.menu')
    <div class="card card-jm"><div class="card-body p-4">
        <h4 class="text-jm mb-3">Edit Foto</h4>
        <form method="POST" action="{{ route('user.galleries.update', $gallery) }}" enctype="multipart/form-data" novalidate>
            @csrf @method('PUT')
            @include('user.galleries._form')
            <button class="btn btn-accent">Simpan Perubahan</button>
            <a href="{{ route('user.galleries.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div></div>
</div>
@endsection