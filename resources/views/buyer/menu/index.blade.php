@extends('layouts.app')
@section('title', 'Daftar Menu | PROWEB')
@section('page-heading', 'Daftar Menu')
@section('sidebar') @include('partials.buyer-sidebar') @endsection
@section('content')
<div class="section-head"><div><span class="eyebrow">TEMUKAN FAVORITMU</span><h2>Semua menu</h2><p class="muted">Menu makanan dan minuman yang tersedia di kantin.</p></div></div>
<div class="filter-row"><input class="search-input" id="menuSearch" placeholder="Cari nama menu..."><span class="pill">Menu tersedia</span></div>
<div class="menu-grid" id="menuGrid">
@foreach($menus as $menu)
<article class="menu-card searchable"><div class="food-art">{{ $menu['emoji'] }}</div><div class="menu-info"><span class="tag">{{ $menu['tag'] }}</span><h3>{{ $menu['name'] }}</h3><p>{{ $menu['category'] }}</p><div class="menu-foot"><strong>Rp {{ number_format($menu['price'], 0, ',', '.') }}</strong><a class="add-btn" href="{{ route('buyer.cart.index') }}">+</a></div></div></article>
@endforeach
</div>
@endsection
