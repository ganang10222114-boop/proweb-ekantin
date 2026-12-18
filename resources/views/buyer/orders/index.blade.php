@extends('layouts.app')
@section('title', 'Pesanan Saya | PROWEB')
@section('page-heading', 'Pesanan Saya')
@section('sidebar') @include('partials.buyer-sidebar') @endsection
@section('content')
<div class="section-head"><div><span class="eyebrow">RIWAYAT TRANSAKSI</span><h2>Pesanan saya</h2></div></div>
<div class="panel table-wrap"><table><thead><tr><th>Kode pesanan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($orders as $order)<tr><td><strong>{{ $order['code'] }}</strong></td><td>{{ $order['date'] }}</td><td>Rp {{ number_format($order['total'], 0, ',', '.') }}</td><td><span class="status">{{ $order['status'] }}</span></td><td><a class="text-link" href="{{ route('buyer.orders.show', $order['code']) }}">Detail</a></td></tr>@endforeach
</tbody></table></div>
@endsection
