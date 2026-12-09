@extends('layouts.admin')
@section('title', 'Edit Artikel')

@section('content')
<div class="card card-jm"><div class="card-body p-4">
    <p class="text-muted small">Penulis: {{ $article->user->name }}</p>
    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        @include('admin.articles._form')
        <div class="mt-3">
            <button class="btn btn-accent">Simpan Perubahan</button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
</div></div>
@endsection