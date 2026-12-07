<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="btn-back {{ request()->routeIs('user.dashboard') ? 'bg-success text-white' : '' }}"
        href="{{ route('user.dashboard') }}">Dashboard</a>
    <a class="btn-back {{ request()->routeIs('user.profile*') ? 'bg-success text-white' : '' }}"
        href="{{ route('user.profile') }}">Profil</a>
    <a class="btn-back {{ request()->routeIs('user.galleries*') ? 'bg-success text-white' : '' }}"
        href="{{ route('user.galleries.index') }}">Galeri Saya</a>
    <a class="btn-back {{ request()->routeIs('user.articles*') ? 'bg-success text-white' : '' }}"
        href="{{ route('user.articles.index') }}">Artikel Saya</a>
</div>