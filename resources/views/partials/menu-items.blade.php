<li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'menu-active' : '' }}">Avaleht</a></li>
<li><a href="{{ route('buttons') }}" class="{{ request()->routeIs('buttons') ? 'menu-active' : '' }}">Buttons</a></li>
@auth
    <li>
        <details>
            <summary class="{{ request()->routeIs('admin.posts.*') ? 'menu-active' : '' }}">Haldus</summary>
            <ul class="p-2 bg-base-100 w-40 z-1">
                <li><a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.index', 'admin.posts.show', 'admin.posts.edit') ? 'menu-active' : '' }}">Postitused</a></li>
                <li><a href="{{ route('admin.posts.create') }}" class="{{ request()->routeIs('admin.posts.create') ? 'menu-active' : '' }}">Uus postitus</a></li>
            </ul>
        </details>
    </li>
    <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}">Dashboard</a></li>
    <li><a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'menu-active' : '' }}">Profiil</a></li>
    <li><button type="submit" form="logout-form">Logi välja</button></li>
@endauth
@guest
    <li><a href="{{ route('login') }}">Logi sisse</a></li>
    <li><a href="{{ route('register') }}">Registreeru</a></li>
@endguest
