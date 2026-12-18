@extends('layouts.app')
@section('title', 'Dashboard | PROWEB')
@section('page-heading', 'Dashboard')
@section('sidebar') @include('partials.buyer-sidebar') @endsection
@section('content')
<div class="panel"><span class="eyebrow">HALAMAN DASHBOARD</span><h2>Dashboard pengguna</h2><p class="muted">Halaman ini merupakan contoh dashboard umum. Navigasi profil di kanan atas terhubung ke halaman profil.</p><a class="btn btn-primary" href="{{ route('profile') }}">Buka Profil →</a></div>
@endsection
