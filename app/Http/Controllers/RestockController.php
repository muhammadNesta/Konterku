<?php

namespace App\\Http\\Controllers;

use App\\Models\\Product;
use App\\Models\\StockMovement;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;

class RestockController extends Controller
{
    public function create(Product $product)
    {
        abort_unless($product->tracks_stock, 422, 'Produk ini tidak menggunakan pengelolaan stok fisik.');
        return view('restock.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        abort_unless($product->tracks_stock, 422, 'Produk ini tidak menggunakan pengelolaan stok fisik.');
        $data = $request->validate([
            'quantity' => ['required','integer','min:1','max:100000'],
            'reference' => ['nullable','string','max:100'],
            'note' => ['nullable','string','max:500'],
        ]);

        DB::transaction(function () use ($data, $product, $request) {
            $item = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $before = $item->stock;
            $after = $before + (int) $data['quantity'];
            $item->update(['stock' => $after]);
            StockMovement::create([
                'product_id' => $item->id, 'user_id' => $request->user()->id,
                'movement_type' => 'restock', 'quantity' => $data['quantity'],
                'stock_before' => $before, 'stock_after' => $after,
                'reference' => $data['reference'] ?? null, 'note' => $data['note'] ?? 'Restock barang',
            ]);
        });

        return redirect()->route('admin.products.index')->with('success','Stok berhasil ditambahkan dan riwayat restock dicatat.');
    }
}
