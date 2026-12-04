@extends('layouts.guest')
@section('title', 'Galeri Saya')

@section('content')
<div class="container mt-4">
    @include('user.partials.menu')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-jm mb-0">Galeri Saya</h4>
        <a href="{{ route('user.galleries.create') }}" class="btn btn-accent">+ Tambah Foto</a>
    </div>

    <div class="row g-4">
        @forelse($galleries as $g)
            <div class="col-md-6 col-lg-4">
                <div class="card card-jm">
                    <img class="cover" src="{{ asset($g->image) }}" alt="{{ $g->title }}">
                    <div class="card-body">
                        <h5 class="mb-1">{{ $g->title }}</h5>
                        @if($g->destination)
                            <span class="badge badge-jm mb-2">{{ $g->destination->name }}</span>
                        @endif
                        <p class="small text-muted mb-3">{{ $g->created_at->format('d M Y') }}</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('user.galleries.edit', $g) }}" class="btn btn-sm btn-outline-success">Edit</a>
                            <form method="POST" action="{{ route('user.galleries.destroy', $g) }}"
                                  onsubmit="return confirm('Hapus foto ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Kamu belum mengunggah foto. Klik "Tambah Foto" untuk memulai.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $galleries->links() }}</div>
</div>
@endsection