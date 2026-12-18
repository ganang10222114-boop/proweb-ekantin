@extends('layouts.app')
@section('title', 'Kelola Menu | PROWEB')
@section('page-heading', 'Kelola Menu')
@section('sidebar') @include('partials.admin-sidebar') @endsection
@section('content')
<div class="section-head"><div><span class="eyebrow">KATALOG KANTIN</span><h2>Kelola menu</h2><p class="muted">Atur nama, harga, kategori, dan stok produk.</p></div><button class="btn btn-primary" onclick="alert('Form tambah menu akan dibuat pada tahap CRUD.')">+ Tambah Menu</button></div>
<div class="panel table-wrap"><table><thead><tr><th>Nama menu</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@foreach($menus as $menu)<tr><td><strong>{{ $menu['name'] }}</strong></td><td>{{ $menu['category'] }}</td><td>Rp {{ number_format($menu['price'], 0, ',', '.') }}</td><td>{{ $menu['stock'] }}</td><td><span class="status {{ $menu['stock'] === 0 ? 'status-off' : '' }}">{{ $menu['status'] }}</span></td><td><a class="text-link" href="#" onclick="alert('Fitur edit menyusul');return false">Edit</a></td></tr>@endforeach
</tbody></table></div>
@endsection
