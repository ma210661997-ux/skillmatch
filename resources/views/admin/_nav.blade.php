<ul class="nav nav-pills mb-4">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Resumen</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">Usuarios</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.offers*') ? 'active' : '' }}" href="{{ route('admin.offers') }}">Ofertas</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.skills*') ? 'active' : '' }}" href="{{ route('admin.skills') }}">Habilidades</a>
    </li>
</ul>