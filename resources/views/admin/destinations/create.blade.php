@extends('layouts.admin')
@section('title', 'Tambah Destinasi')

@section('content')
<div class="card card-jm"><div class="card-body p-4">
    <form method="POST" action="{{ route('admin.destinations.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.destinations._form')
        <div class="mt-4">
            <button class="btn btn-accent">Simpan</button>
            <a href="{{ route('admin.destinations.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
</div></div>
@endsection