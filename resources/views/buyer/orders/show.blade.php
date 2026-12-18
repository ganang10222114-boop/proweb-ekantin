@extends('layouts.app')
@section('title', 'Detail Pesanan | PROWEB')
@section('page-heading', 'Detail Pesanan')
@section('sidebar') @include('partials.buyer-sidebar') @endsection
@section('content')
<div class="panel"><span class="eyebrow">DETAIL TRANSAKSI</span><h2>{{ $orderCode }}</h2><p class="muted">Ini adalah halaman contoh detail pesanan. Nantinya data akan diambil dari database.</p><span class="status">Sedang diproses</span><p><a class="btn btn-outline" href="{{ route('buyer.orders.index') }}">← Kembali ke pesanan</a></p></div>
@endsection
