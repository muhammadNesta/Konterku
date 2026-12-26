@extends('layouts.app')
@section('title','Edit Produk')
@section('page-heading','Edit Produk')
@section('content')
<div class="page-title-row"><div><div class="eyebrow">INVENTORY</div><h1>Edit Produk</h1><p>Perbarui informasi {{ $product->name }}.</p></div><a href="{{ route('admin.products.index') }}" class="btn btn-light">Kembali</a></div>
<div class="panel-card form-panel"><form method="POST" action="{{ route('admin.products.update',$product) }}">@csrf @method('PUT') @include('products._form')<div class="form-footer"><a href="{{ route('admin.products.index') }}" class="btn btn-light">Batal</a><button class="btn btn-brand">Simpan Perubahan</button></div></form></div>
@endsection
