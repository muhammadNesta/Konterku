@extends('layouts.app')
@section('title','Tambah Produk')
@section('page-heading','Tambah Produk')
@section('content')
<div class="page-title-row"><div><div class="eyebrow">INVENTORY</div><h1>Tambah Produk</h1><p>Masukkan data barang, pulsa, atau paket data.</p></div><a href="{{ route('admin.products.index') }}" class="btn btn-light">Kembali</a></div>
<div class="panel-card form-panel"><form method="POST" action="{{ route('admin.products.store') }}">@csrf @include('products._form')<div class="form-footer"><a href="{{ route('admin.products.index') }}" class="btn btn-light">Batal</a><button class="btn btn-brand">Simpan Produk</button></div></form></div>
@endsection
