@extends('layouts.guest')
@section('title', 'Edit Artikel')

@section('content')
<div class="container mt-4" style="max-width:820px">
    @include('user.partials.menu')
    <div class="card card-jm"><div class="card-body p-4">
        <h4 class="text-jm mb-3">Edit Artikel</h4>
        <form method="POST" action="{{ route('user.articles.update', $article) }}" enctype="multipart/form-data" novalidate>
            @csrf @method('PUT')
            @include('user.articles._form')
            <button class="btn btn-accent">Simpan Perubahan</button>
            <a href="{{ route('user.articles.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div></div>
</div>
@endsection