@extends('layouts.guest')
@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
    @include('user.partials.menu')

    <div class="card card-jm mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            @if($user->photo)
                <img src="{{ asset($user->photo) }}" alt="{{ $user->name }}" class="rounded-circle" style="width:72px;height:72px;object-fit:cover">
            @endif
            <div>
                <h4 class="mb-0 text-jm">Halo, {{ $user->name }}!</h4>
                <small class="text-muted">NPM {{ $user->npm }} · {{ $user->email }}</small>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card card-jm"><div class="card-body text-center">
            <h2 class="text-jm mb-0">{{ $galleryCount }}</h2><small class="text-muted">Foto galeri</small></div></div></div>
        <div class="col-md-4"><div class="card card-jm"><div class="card-body text-center">
            <h2 class="text-jm mb-0">{{ $articleCount }}</h2><small class="text-muted">Artikel</small></div></div></div>
        <div class="col-md-4"><div class="card card-jm"><div class="card-body text-center">
            <h2 class="text-jm mb-0">{{ $totalViews }}</h2><small class="text-muted">Total dibaca</small></div></div></div>
    </div>

    <h5 class="text-jm">Artikel terbaru saya</h5>
    <ul class="list-group">
        @forelse($latestArticles as $a)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $a->title }} <span class="badge badge-jm">{{ $a->category->name }}</span></span>
                <small class="text-muted">{{ $a->views }}x dibaca</small>
            </li>
        @empty
            <li class="list-group-item text-muted">Belum ada artikel.</li>
        @endforelse
    </ul>
</div>
@endsection