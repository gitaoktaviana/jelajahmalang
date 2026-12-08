<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Admin {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --jm-primary:#2D6A4F; --jm-secondary:#74C69D; --jm-accent:#F77F00; --jm-bg:#F4F7F5; --jm-text:#1B1B1B; }
        body { font-family:'Inter',sans-serif; background:var(--jm-bg); color:var(--jm-text); }
        h1,h2,h3,h4,h5,.brand { font-family:'Poppins',sans-serif; }
        .admin-side { width:240px; min-height:100vh; background:#1B4332; color:#d8f3dc; flex-shrink:0; }
        .admin-side .brand { color:#fff; font-size:1.15rem; padding:1.25rem 1.25rem 1rem; display:block; text-decoration:none; }
        .side-link { display:block; padding:.65rem 1.25rem; color:#d8f3dc; text-decoration:none; border-left:4px solid transparent; }
        .side-link:hover { background:rgba(255,255,255,.08); color:#fff; }
        .side-link.active { background:rgba(255,255,255,.12); color:#fff; border-left-color:var(--jm-accent); font-weight:600; }
        .side-link.disabled { opacity:.4; cursor:not-allowed; }
        .topbar { background:#fff; border-bottom:1px solid #e3e8e5; }
        .text-jm { color:var(--jm-primary); }
        .btn-accent { background:var(--jm-accent); color:#fff; border:0; }
        .btn-accent:hover { background:#d96f00; color:#fff; }
        .card-jm { border:0; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,.07); }
        .badge-jm { background:var(--jm-secondary); color:#1B4332; }
        .stat-num { font-family:'Poppins',sans-serif; font-size:2rem; font-weight:700; color:var(--jm-primary); line-height:1; }
        a { color:var(--jm-primary); }
        @media (max-width:767px){ .admin-side{ width:100%; min-height:auto; } }
    </style>
    @stack('styles')
</head>
<body>
@php
    $menu = [
        ['Dashboard',   'admin.dashboard',            'admin.dashboard'],
        ['Pengguna',    'admin.users.index',          'admin.users.*'],
        ['Destinasi',   'admin.destinations.index',   'admin.destinations.*'],
        ['Kategori',    'admin.categories.index',     'admin.categories.*'],
        ['Artikel',     'admin.articles.index',       'admin.articles.*'],
        ['Galeri',      'admin.galleries.index',      'admin.galleries.*'],
        ['Pesan Masuk', 'admin.messages.index',       'admin.messages.*'],
    ];
@endphp
<div class="d-flex flex-column flex-md-row">
    <aside class="admin-side">
        <a href="{{ route('admin.dashboard') }}" class="brand d-flex align-items-center gap-2">
            <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" style="height:38px">
            <span>{{ config('app.name') }}<br><small class="text-white-50">Panel Admin</small></span>
        </a>
        <nav>
            @foreach($menu as [$label, $route, $pattern])
                @if(Route::has($route))
                    <a class="side-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">
                        {{ $label }}
                        @if($route === 'admin.messages.index')
                            @php $unread = \App\Models\Message::where('is_read', false)->count(); @endphp
                            @if($unread > 0)<span class="badge bg-warning text-dark ms-1">{{ $unread }}</span>@endif
                        @endif
                    </a>
                @else
                    <span class="side-link disabled">{{ $label }}</span>
                @endif
            @endforeach
        </nav>
    </aside>

    <div class="flex-grow-1" style="min-width:0">
        <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
            <strong class="text-jm">@yield('title', 'Dashboard')</strong>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="small">Lihat Website</a>
                <span class="small text-muted">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary">Logout</button>
                </form>
            </div>
        </header>

        <main class="p-4">
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@include('partials.flash')
@include('partials.password-toggle')
@stack('scripts')
</body>
</html>