@extends('layouts.guest')
@section('title', 'Tulis Artikel')

@section('content')
<div class="container mt-4" style="max-width:820px">
    @include('user.partials.menu')
    <div class="card card-jm"><div class="card-body p-4">
        <h4 class="text-jm mb-3">Tulis Artikel</h4>
        <form method="POST" action="{{ route('user.articles.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('user.articles._form')
            <button class="btn btn-accent">Publikasikan</button>
            <a href="{{ route('user.articles.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div></div>
</div>
@endsection