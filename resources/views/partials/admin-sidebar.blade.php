<aside class="sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">P</span><span>PRO<span>WEB</span><small>Admin E-Kantin</small></span></a>
    <div class="side-label">MENU ADMIN</div>
    <nav class="side-nav">
        <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">▦ <span>Dashboard</span></a>
        <a class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">🍽 <span>Kelola Menu</span></a>
        <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">▤ <span>Pesanan</span></a>
        <a class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">▥ <span>Laporan Penjualan</span></a>
    </nav>
    <div class="sidebar-bottom"><a href="{{ route('profile') }}">⚙ <span>Profil</span></a><div class="side-note">Kelola kantin dalam satu tempat.</div></div>
</aside>
