<aside class="sidebar">
    <a class="brand" href="{{ route('buyer.home') }}"><span class="brand-mark">P</span><span>PRO<span>WEB</span><small>E-Kantin</small></span></a>
    <div class="side-label">MENU PEMBELI</div>
    <nav class="side-nav">
        <a class="{{ request()->routeIs('buyer.home') ? 'active' : '' }}" href="{{ route('buyer.home') }}">⌂ <span>Beranda</span></a>
        <a class="{{ request()->routeIs('buyer.menu.*') ? 'active' : '' }}" href="{{ route('buyer.menu.index') }}">▦ <span>Daftar Menu</span></a>
        <a class="{{ request()->routeIs('buyer.cart.*') ? 'active' : '' }}" href="{{ route('buyer.cart.index') }}">🛒 <span>Keranjang</span></a>
        <a class="{{ request()->routeIs('buyer.orders.*') ? 'active' : '' }}" href="{{ route('buyer.orders.index') }}">▤ <span>Pesanan Saya</span></a>
    </nav>
    <div class="sidebar-bottom"><a href="{{ route('profile') }}">⚙ <span>Profil Saya</span></a><div class="side-note">Pesan makanan lebih mudah, tanpa antre panjang.</div></div>
</aside>
