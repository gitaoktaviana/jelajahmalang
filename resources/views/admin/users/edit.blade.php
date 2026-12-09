@extends('layouts.admin')
@section('title', 'Edit Pengguna')

@section('content')
<div class="card card-jm"><div class="card-body p-4">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        @include('admin.users._form')
        <div class="mt-4">
            <button class="btn btn-accent">Simpan Perubahan</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
</div></div>
@endsection