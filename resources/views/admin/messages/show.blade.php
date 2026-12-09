@extends('layouts.admin')
@section('title', 'Detail Pesan')

@section('content')
<div class="card card-jm" style="max-width:760px"><div class="card-body p-4">
    <h4 class="text-jm">{{ $message->subject }}</h4>
    <p class="text-muted mb-3">
        Dari <strong>{{ $message->name }}</strong> ({{ $message->email }}) · {{ $message->created_at->format('d M Y H:i') }}
    </p>
    <div class="p-3 rounded" style="background:#F4F7F5;white-space:pre-line">{{ $message->message }}</div>

    <div class="mt-4 d-flex gap-2">
        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="btn btn-accent">Balas via Email</a>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div></div>
@endsection