@extends('layouts.admin')
@section('title', 'Edit Destinasi')

@section('content')
<div class="card card-jm"><div class="card-body p-4">
    <form method="POST" action="{{ route('admin.destinations.update', $destination) }}" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        @include('admin.destinations._form')
        <div class="mt-4">
            <button class="btn btn-accent">Simpan Perubahan</button>
            <a href="{{ route('admin.destinations.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
</div></div>
@endsection