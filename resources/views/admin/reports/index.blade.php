@extends('layouts.app')
@section('title', 'Laporan Penjualan | PROWEB')
@section('page-heading', 'Laporan Penjualan')
@section('sidebar') @include('partials.admin-sidebar') @endsection
@section('content')
<div class="section-head"><div><span class="eyebrow">PERFORMA USAHA</span><h2>Laporan penjualan</h2><p class="muted">Ringkasan penjualan kantin (data contoh).</p></div><button class="btn btn-outline" onclick="window.print()">Cetak laporan</button></div>
<div class="stats-grid"><div class="stat-card"><span>Penjualan hari ini</span><strong>Rp 1.250.000</strong><small>19 Desember 2026</small></div><div class="stat-card"><span>Total transaksi</span><strong>48</strong><small>Hari ini</small></div><div class="stat-card"><span>Rata-rata transaksi</span><strong>Rp 26.041</strong><small>Hari ini</small></div></div>
<div class="panel"><h3>Ringkasan</h3><p class="muted">Komponen laporan sudah disiapkan. Grafik dan filter tanggal akan dihubungkan setelah modul transaksi selesai.</p><div class="report-placeholder"><span>▥</span><strong>Area grafik penjualan</strong><small>Menunggu data transaksi dari database</small></div></div>
@endsection
