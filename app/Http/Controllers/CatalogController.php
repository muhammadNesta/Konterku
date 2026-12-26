<?php

namespace App\\Http\\Controllers;

use App\\Models\\Product;
use Illuminate\\Http\\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('is_active', true)
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->input('q');
                $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%")->orWhere('operator', 'like', "%{$term}%"));
            })
            ->when($request->filled('type'), fn ($query) => $query->where('product_type', $request->input('type')))
            ->orderBy('name')->paginate(12)->withQueryString();

        return view('catalog', compact('products'));
    }
}
