@extends('layouts.app')
@section('title', 'Keranjang | PROWEB')
@section('page-heading', 'Keranjang')
@section('sidebar') @include('partials.buyer-sidebar') @endsection
@section('content')
<div class="section-head"><div><span class="eyebrow">PESANANMU</span><h2>Keranjang belanja</h2><p class="muted">Periksa kembali pesanan sebelum checkout.</p></div></div>
<div class="panel">
@php($total = 0)
@foreach($items as $item)
    @php($total += $item['price'] * $item['qty'])
    <div class="cart-line"><div class="cart-food">{{ $item['emoji'] }}</div><div class="cart-detail"><strong>{{ $item['name'] }}</strong><small>{{ $item['qty'] }} item</small></div><strong>Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</strong></div>
@endforeach
<div class="total-line"><span>Total sementara</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
<button class="btn btn-primary" type="button" onclick="alert('Contoh tampilan: fitur checkout akan dihubungkan pada tahap berikutnya.')">Lanjut Checkout →</button>
</div>
@endsection
