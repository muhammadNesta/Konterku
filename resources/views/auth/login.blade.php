@extends('layouts.app')
@section('title','Masuk')
@section('content')
<div class="login-wrap"><div class="login-visual"><div class="login-visual-content"><span class="eyebrow-light">SMART STORE MANAGEMENT</span><h1>Kelola konter<br><span>lebih mudah.</span></h1><p>Pantau stok, catat transaksi, dan kelola produk konter dalam satu tempat.</p><div class="login-decoration"><i class="bi bi-phone"></i><i class="bi bi-box-seam"></i><i class="bi bi-graph-up-arrow"></i></div></div></div>
<div class="login-panel"><a class="brand login-brand" href="{{ route('catalog') }}"><span class="brand-mark"><i class="bi bi-phone-fill"></i></span><span>Konter<span class="brand-accent">Ku</span><small>STORE MANAGEMENT</small></span></a>
<div class="login-heading"><h2>Selamat datang 👋</h2><p>Masuk ke akun admin untuk melanjutkan.</p></div>
<form method="POST" action="{{ route('login.submit') }}" class="form-stack">@csrf
<div><label class="form-label">Email</label><input type="email" name="email" class="form-control form-control-lg" value="{{ old('email') }}" placeholder="admin@konterku.test" required autofocus></div>
<div><label class="form-label">Password</label><input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required></div>
<div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
<button class="btn btn-brand btn-lg w-100">Masuk ke Dashboard <i class="bi bi-arrow-right ms-2"></i></button></form><div class="login-foot">Belum punya akun? Hubungi admin utama.</div></div></div>
@endsection
