<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --jm-primary: #2D6A4F;
            --jm-secondary: #74C69D;
            --jm-accent: #F77F00;
            --jm-bg: #FAF7F0;
            --jm-text: #1B1B1B;
        }
        body { font-family: 'Inter', sans-serif; background: var(--jm-bg); color: var(--jm-text); }
        h1, h2, h3, h4, h5, .navbar-brand { font-family: 'Poppins', sans-serif; }
        .navbar-jm { background: var(--jm-primary); }
        .navbar-jm .nav-link { color: #fff; opacity: .9; }
        .navbar-jm .nav-link:hover { opacity: 1; color: var(--jm-secondary); }
        .navbar-jm .nav-link.active {color: #fff; opacity: 1; font-weight: 600; border-bottom: 3px solid var(--jm-accent);}
        .btn-accent { background: var(--jm-accent); color: #fff; border: 0; }
        .btn-accent:hover { background: #d96f00; color: #fff; }
        .btn-outline-jm { border: 2px solid #fff; color: #fff; }
        .btn-outline-jm:hover { background: #fff; color: var(--jm-primary); }
        .hero { background: linear-gradient(135deg, rgba(45,106,79,.85), rgba(27,67,50,.85)), url('{{ asset('images/hero.jpg') }}') center/cover no-repeat; color: #fff; padding: 3rem 0 5rem;}
        .text-jm { color: var(--jm-primary); }
        .card-jm { border: 0; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.07); overflow: hidden; height: 100%; }
        .card-jm .cover { height: 180px; background: linear-gradient(135deg, var(--jm-secondary), var(--jm-primary)); object-fit: cover; width: 100%; }
        .badge-jm { background: var(--jm-secondary); color: #1B4332; }
        footer { background: #1B4332; color: #d8f3dc; }
        .card-jm .desc { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .card-jm .loc { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
        .btn-back { color: var(--jm-primary); border: 2px solid var(--jm-primary); border-radius: 50px; padding: .35rem 1rem; font-weight: 500; text-decoration: none; display: inline-block; }
        .btn-back:hover { background: var(--jm-primary); color: #fff; }
        a { color: var(--jm-primary); }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark navbar-jm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" style="height:34px">
            <span>{{ config('app.name') }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('destinations.*') ? 'active' : '' }}" href="{{ route('destinations.index') }}">Destinasi</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}" href="{{ route('galleries.index') }}">Galeri</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.index') }}">Artikel</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact*') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
                @guest
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-accent btn-sm px-3" href="{{ route('register') }}">Daftar</a></li>
                @endguest
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}"
                            href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm px-3">Logout</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    @yield('content')
</main>

<footer class="py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Portal wisata Malang Raya.</span>
        <span>Project UAS Pemrograman Web II</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@include('partials.flash')
@include('partials.password-toggle')
@stack('scripts')
</body>
</html>