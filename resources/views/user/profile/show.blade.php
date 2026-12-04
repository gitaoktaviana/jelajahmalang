@extends('layouts.guest')
@section('title', 'Profil Saya')

@section('content')
<div class="container mt-4">
    @include('user.partials.menu')

    <div class="card card-jm">
        <div class="card-body p-4">
            <div class="row g-4 align-items-center">
                <div class="col-md-3 text-center">
                    @if($user->photo)
                        <img src="{{ asset($user->photo) }}" alt="{{ $user->name }}" class="rounded-circle" style="width:150px;height:150px;object-fit:cover">
                    @endif
                </div>
                <div class="col-md-9">
                    <h3 class="text-jm">{{ $user->name }}</h3>
                    <table class="table table-borderless w-auto mb-3">
                        <tr><td class="fw-bold pe-2">NPM</td><td class="pe-2">:</td><td>{{ $user->npm }}</td></tr>
                        <tr><td class="fw-bold pe-2">Email</td><td class="pe-2">:</td><td>{{ $user->email }}</td></tr>
                        <tr><td class="fw-bold pe-2">Telepon</td><td class="pe-2">:</td><td>{{ $user->phone }}</td></tr>
                        <tr><td class="fw-bold pe-2">Alamat</td><td class="pe-2">:</td><td>{{ $user->address }}</td></tr>
                        <tr><td class="fw-bold pe-2">Bergabung</td><td class="pe-2">:</td><td>{{ $user->created_at->format('d M Y') }}</td></tr>
                    </table>
                    <a href="{{ route('user.profile.edit') }}" class="btn btn-accent">Edit Profil</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection