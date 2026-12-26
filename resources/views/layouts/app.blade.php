<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title','Dashboard') · KonterKu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet"></head><body>
<div class="app-shell">
@auth
<aside class="sidebar">
<a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark"><i class="bi bi-phone-fill"></i></span><span>Konter<span class="brand-accent">Ku</span><small>STORE MANAGEMENT</small></span></a>
<div class="nav-caption">MENU UTAMA</div>
<a class="side-link {{ request()->routeIs('admin.dashboard')?'active':'' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2"></i>Dashboard</a>
<a class="side-link {{ request()->routeIs('admin.products.*')?'active':'' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i>Produk & Stok</a>
<a class="side-link {{ request()->routeIs('admin.sales.*')?'active':'' }}" href="{{ route('admin.sales.index') }}"><i class="bi bi-receipt"></i>Transaksi</a>
<a class="side-link" href="{{ route('catalog') }}" target="_blank"><i class="bi bi-shop"></i>Lihat Katalog</a>
<div class="sidebar-bottom"><div class="profile-mini"><span class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></span></div>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button"><i class="bi bi-box-arrow-right"></i>Keluar</button></form></div></aside>
@endauth
<main class="main-area {{ auth()->check()?'':'main-public' }}">
@auth<header class="topbar"><div><span class="topbar-eyebrow">MANAJEMEN KONTER</span><strong>@yield('page-heading','Dashboard')</strong></div><div class="topbar-right"><span class="today-label"><i class="bi bi-calendar3"></i>{{ now()->translatedFormat('l, d F Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span></div></header>@endauth
<div class="page-content">
@if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali data yang dimasukkan.</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')</div></main></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>@stack('scripts')
</body></html>
