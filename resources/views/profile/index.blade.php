@extends('layouts.app')
@section('title', 'Profil | PROWEB')
@section('page-heading', 'Profil Saya')
@section('sidebar') @include('partials.buyer-sidebar') @endsection
@section('content')
<div class="section-head"><div><span class="eyebrow">AKUN PENGGUNA</span><h2>Profil saya</h2><p class="muted">Informasi akun pengguna E-Kantin.</p></div></div>
<div class="panel profile-panel"><div class="profile-avatar">G</div><div><h2>Ganang Pengguna</h2><p class="muted">pengguna@kampus.ac.id</p><span class="status">Pembeli</span></div></div>
<div class="panel"><h3>Informasi akun</h3><div class="profile-fields"><div><small>Nama lengkap</small><strong>Ganang Pengguna</strong></div><div><small>Email</small><strong>pengguna@kampus.ac.id</strong></div><div><small>Peran</small><strong>Pembeli</strong></div></div><p class="muted">Data profil ini masih contoh dan belum tersambung ke autentikasi.</p></div>
@endsection
