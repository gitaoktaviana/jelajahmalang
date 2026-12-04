<ul class="nav nav-pills mb-4 gap-2">
    <li class="nav-item"><a class="btn-back {{ request()->routeIs('user.dashboard') ? 'bg-success text-white' : '' }}" href="{{ route('user.dashboard') }}">Dashboard</a></li>
</ul>