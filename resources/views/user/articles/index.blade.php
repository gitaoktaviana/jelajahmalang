@extends('layouts.guest')
@section('title', 'Artikel Saya')

@section('content')
<div class="container mt-4">
    @include('user.partials.menu')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-jm mb-0">Artikel Saya</h4>
        <a href="{{ route('user.articles.create') }}" class="btn btn-accent">+ Tulis Artikel</a>
    </div>

    <div class="card card-jm"><div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Judul</th><th>Kategori</th><th>Dibaca</th><th>Tanggal</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($articles as $a)
                <tr>
                    <td>{{ Str::limit($a->title, 50) }}</td>
                    <td><span class="badge badge-jm">{{ $a->category->name }}</span></td>
                    <td>{{ $a->views }}x</td>
                    <td>{{ $a->created_at->format('d M Y') }}</td>
                    <td class="text-end">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('articles.show', $a->slug) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Lihat</a>
                            <a href="{{ route('user.articles.edit', $a) }}" class="btn btn-sm btn-outline-success">Edit</a>
                            <form method="POST" action="{{ route('user.articles.destroy', $a) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Kamu belum menulis artikel. Klik "Tulis Artikel" untuk memulai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>

    <div class="mt-4">{{ $articles->links() }}</div>
</div>
@endsection