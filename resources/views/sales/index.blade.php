@extends('layouts.app')
@section('title','Transaksi')
@section('page-heading','Transaksi Penjualan')
@section('content')
<div class="page-title-row"><div><div class="eyebrow">POINT OF SALE</div><h1>Transaksi Penjualan</h1><p>Daftar transaksi yang tercatat di konter.</p></div><a href="{{ route('admin.sales.create') }}" class="btn btn-brand">Transaksi Baru</a></div>
<div class="panel-card"><div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>Invoice</th><th>Pelanggan</th><th>Kasir</th><th>Tanggal</th><th>Pembayaran</th><th class="text-end">Total</th></tr></thead><tbody>
@forelse($sales as $sale)<tr><td><strong>{{ $sale->invoice_number }}</strong></td><td>{{ $sale->customer_name ?: 'Pelanggan umum' }}</td><td>{{ $sale->cashier->name }}</td><td>{{ $sale->created_at->format('d/m/Y H:i') }}</td><td><span class="soft-badge">{{ strtoupper($sale->payment_method) }}</span></td><td class="text-end fw-semibold">Rp{{ number_format($sale->total,0,',','.') }}</td></tr>
@empty<tr><td colspan="6"><div class="empty-state"><i class="bi bi-receipt"></i><strong>Belum ada transaksi</strong><span>Transaksi penjualan akan muncul di sini.</span></div></td></tr>@endforelse</tbody></table></div><div class="pagination-wrap">{{ $sales->links() }}</div></div>
@endsection
