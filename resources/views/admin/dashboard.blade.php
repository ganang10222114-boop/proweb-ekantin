@extends('layouts.app')
@section('title', 'Dashboard Admin | PROWEB')
@section('page-heading', 'Dashboard Admin')
@section('sidebar') @include('partials.admin-sidebar') @endsection
@section('content')
<div class="section-head"><div><span class="eyebrow">RINGKASAN KANTIN</span><h2>Dashboard</h2><p class="muted">Pantau aktivitas kantin hari ini.</p></div><span class="date-chip">19 Desember 2026</span></div>
<div class="stats-grid"><div class="stat-card"><span>Total penjualan</span><strong>Rp 1.250.000</strong><small>Hari ini</small></div><div class="stat-card"><span>Pesanan masuk</span><strong>48</strong><small>Hari ini</small></div><div class="stat-card"><span>Menu tersedia</span><strong>26</strong><small>Aktif dijual</small></div><div class="stat-card"><span>Perlu diproses</span><strong>7</strong><small>Pesanan baru</small></div></div>
<div class="panel welcome-panel"><div><span class="eyebrow">PANEL PENGELOLAAN</span><h2>Semua aktivitas kantin, lebih teratur.</h2><p class="muted">Kelola menu, pantau pesanan, dan lihat laporan penjualan dari satu halaman.</p></div><div class="quick-links"><a href="{{ route('admin.menus.index') }}">Kelola Menu →</a><a href="{{ route('admin.orders.index') }}">Lihat Pesanan →</a><a href="{{ route('admin.reports.index') }}">Buka Laporan →</a></div></div>
@endsection
