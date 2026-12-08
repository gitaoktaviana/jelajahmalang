@extends('layouts.admin')
@section('title', 'Pesan Masuk')

@section('content')
<h4 class="text-jm mb-3">Pesan Masuk</h4>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, email, atau subjek..."></div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua pesan</option>
            <option value="belum" @selected(request('status') == 'belum')>Belum dibaca</option>
            <option value="sudah" @selected(request('status') == 'sudah')>Sudah dibaca</option>
        </select>
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-accent flex-fill">Cari</button>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card card-jm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th>Pengirim</th><th>Subjek</th><th>Tanggal</th><th>Status</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($messages as $m)
            <tr class="{{ $m->is_read ? '' : 'fw-semibold' }}">
                <td>{{ $m->name }}<br><small class="text-muted fw-normal">{{ $m->email }}</small></td>
                <td>{{ Str::limit($m->subject, 40) }}</td>
                <td class="small text-muted fw-normal">{{ $m->created_at->format('d M Y H:i') }}</td>
                <td>@if($m->is_read)<span class="badge bg-secondary">Dibaca</span>@else<span class="badge bg-warning text-dark">Baru</span>@endif</td>
                <td class="text-end">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.messages.show', $m) }}" class="btn btn-sm btn-outline-success">Buka</a>
                        <form method="POST" action="{{ route('admin.messages.toggle', $m) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-secondary">{{ $m->is_read ? 'Tandai belum' : 'Tandai dibaca' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada pesan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>

<div class="mt-3">{{ $messages->links() }}</div>
@endsection