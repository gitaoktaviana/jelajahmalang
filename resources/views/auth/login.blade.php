@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card card-jm">
                <div class="card-body p-4">
                    <div class="text-center mb-3 p-3 rounded-3" style="background:#2D6A4F">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height:90px">
                    </div>
                    <p class="text-muted">Masuk untuk mengelola galeri dan artikelmu.</p>

                    <form method="POST" action="{{ route('login.store') }}" novalidate>
                        @csrf
                        @error('login')
                            <div class="alert alert-danger py-2">{{ $message }}</div>
                        @enderror
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <button class="btn btn-accent w-100 py-2">Masuk</button>
                        <p class="text-center text-muted small mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection