@extends('layouts.admin')
@section('title', 'Tambah Artikel')

@section('content')
<div class="card card-jm"><div class="card-body p-4">
    <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.articles._form')
        <div class="mt-3">
            <button class="btn btn-accent">Simpan</button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
</div></div>
@endsection