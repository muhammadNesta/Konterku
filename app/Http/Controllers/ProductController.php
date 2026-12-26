<?php

namespace App\\Http\\Controllers;

use App\\Models\\Product;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->input('q');
                $query->where(fn ($q) => $q->where('name','like',"%{$term}%")->orWhere('sku','like',"%{$term}%")->orWhere('operator','like',"%{$term}%"));
            })
            ->when($request->filled('type'), fn ($query) => $query->where('product_type',$request->input('type')))
            ->latest()->paginate(12)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create() { return view('products.create', ['product' => new Product()]); }
    public function store(Request $request) {
        Product::create($this->validatedData($request));
        return redirect()->route('admin.products.index')->with('success','Produk berhasil ditambahkan.');
    }
    public function edit(Product $product) { return view('products.edit', compact('product')); }
    public function update(Request $request, Product $product) {
        $product->update($this->validatedData($request, $product));
        return redirect()->route('admin.products.index')->with('success','Produk berhasil diperbarui.');
    }
    public function destroy(Product $product) {
        if ($product->saleItems()->exists() || $product->stockMovements()->exists()) {
            $product->update(['is_active' => false]);
            return back()->with('success','Produk punya riwayat, jadi dinonaktifkan agar laporan tetap aman.');
        }
        $product->delete();
        return back()->with('success','Produk berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'sku' => ['required','string','max:50',Rule::unique('products','sku')->ignore($product?->id)],
            'name' => ['required','string','max:150'],
            'product_type' => ['required',Rule::in(['physical','pulsa','data'])],
            'category' => ['nullable','string','max:100'],
            'operator' => ['nullable','string','max:80'],
            'description' => ['nullable','string','max:1000'],
            'cost_price' => ['required','numeric','min:0'],
            'selling_price' => ['required','numeric','min:0'],
            'stock' => ['nullable','integer','min:0'],
            'min_stock' => ['nullable','integer','min:0'],
        ]);
        $data['stock'] = (int) ($data['stock'] ?? 0);
        $data['min_stock'] = (int) ($data['min_stock'] ?? 0);
        $data['tracks_stock'] = $request->boolean('tracks_stock');
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }
}
