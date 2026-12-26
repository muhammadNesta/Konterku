@extends('layouts.app')
@section('title','Restock Produk')
@section('page-heading','Restock Produk')
@section('content')
<div class="page-title-row"><div><div class="eyebrow">INVENTORY / RESTOCK</div><h1>Tambah Stok</h1><p>Catat barang masuk agar riwayat stok tetap rapi.</p></div><a href="{{ route('admin.products.index') }}" class="btn btn-light">Kembali</a></div>
<div class="row g-3"><div class="col-lg-5"><div class="panel-card product-summary"><div class="product-symbol large"><i class="bi bi-box-seam"></i></div><div class="eyebrow mt-3">PRODUK DIPILIH</div><h3>{{ $product->name }}</h3><p class="text-muted">{{ $product->sku }} · {{ $product->category }}</p><div class="current-stock"><span>Stok saat ini</span><strong>{{ $product->stock }} unit</strong></div><div class="current-stock"><span>Batas minimum</span><strong>{{ $product->min_stock }} unit</strong></div></div></div>
<div class="col-lg-7"><div class="panel-card form-panel"><h5>Detail barang masuk</h5><p class="text-muted small mb-4">Stok otomatis bertambah setelah disimpan.</p><form method="POST" action="{{ route('admin.products.restock.store',$product) }}">@csrf
<div class="mb-3"><label class="form-label">Jumlah barang masuk *</label><input type="number" name="quantity" min="1" max="100000" class="form-control form-control-lg" value="{{ old('quantity',1) }}" required></div>
<div class="mb-3"><label class="form-label">Nomor nota / referensi pembelian</label><input name="reference" class="form-control" value="{{ old('reference') }}" placeholder="INV-SUP-001"></div>
<div class="mb-4"><label class="form-label">Catatan</label><textarea name="note" rows="3" class="form-control" placeholder="Nama supplier atau keterangan pembelian">{{ old('note') }}</textarea></div>
<div class="form-footer"><a href="{{ route('admin.products.index') }}" class="btn btn-light">Batal</a><button class="btn btn-brand"><i class="bi bi-box-arrow-in-down me-2"></i>Simpan Restock</button></div></form></div></div></div>
@endsection
