@extends('layouts.app')
@section('title', 'Beranda Pembeli | PROWEB')
@section('page-heading', 'Beranda')
@section('sidebar') @include('partials.buyer-sidebar') @endsection
@section('content')
<section class="hero">
    <div><span class="pill pill-light">E-KANTIN KAMPUS</span><h1>Lapar? Pesan dulu,<br><em>ambil tanpa antre.</em></h1><p>Pilih menu favoritmu dan pesan dengan mudah dari mana saja.</p><a class="btn btn-white" href="{{ route('buyer.menu.index') }}">Jelajahi Menu <span>→</span></a></div>
    <div class="hero-art">🍱</div>
</section>
<div class="section-head"><div><span class="eyebrow">PILIHAN HARI INI</span><h2>Menu favorit</h2></div><a class="text-link" href="{{ route('buyer.menu.index') }}">Lihat semua →</a></div>
<div class="menu-grid">
@foreach($menus as $menu)
    <article class="menu-card"><div class="food-art">{{ $menu['emoji'] }}</div><div class="menu-info"><span class="tag">{{ $menu['tag'] }}</span><h3>{{ $menu['name'] }}</h3><p>{{ $menu['category'] }}</p><div class="menu-foot"><strong>Rp {{ number_format($menu['price'], 0, ',', '.') }}</strong><a class="add-btn" href="{{ route('buyer.cart.index') }}">+</a></div></div></article>
@endforeach
</div>
@endsection
