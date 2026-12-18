@extends('layouts.app')
@section('title', 'Pesanan Masuk | PROWEB')
@section('page-heading', 'Pesanan Masuk')
@section('sidebar') @include('partials.admin-sidebar') @endsection
@section('content')
<div class="section-head"><div><span class="eyebrow">TRANSAKSI PEMBELI</span><h2>Pesanan masuk</h2><p class="muted">Periksa dan proses pesanan pelanggan.</p></div></div>
<div class="panel table-wrap"><table><thead><tr><th>Kode</th><th>Pembeli</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@foreach($orders as $order)<tr><td><strong>{{ $order['code'] }}</strong></td><td>{{ $order['buyer'] }}</td><td>Rp {{ number_format($order['total'], 0, ',', '.') }}</td><td><span class="status">{{ $order['status'] }}</span></td><td><a class="text-link" href="#" onclick="alert('Fitur ubah status menyusul');return false">Kelola</a></td></tr>@endforeach
</tbody></table></div>
@endsection
