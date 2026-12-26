<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('cashier')->latest()->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('is_active',true)->orderBy('name')->get();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['nullable','string','max:120'],
            'payment_method' => ['required','in:cash,transfer,qris'],
            'paid_amount' => ['required','numeric','min:0'],
            'items' => ['required','array','min:1'],
            'items.*.product_id' => ['required','integer','exists:products,id'],
            'items.*.quantity' => ['required','integer','min:1','max:1000'],
        ]);

        $sale = DB::transaction(function () use ($data, $request) {
            $quantities = [];
            foreach ($data['items'] as $row) {
                $productId = (int) $row['product_id'];
                $quantities[$productId] = ($quantities[$productId] ?? 0) + (int) $row['quantity'];
            }

            $lines = [];
            $total = 0;
            foreach ($quantities as $productId => $quantity) {
                $product = Product::whereKey($productId)->lockForUpdate()->firstOrFail();
                if (!$product->is_active) throw ValidationException::withMessages(['items' => 'Ada produk yang sudah nonaktif.']);
                if ($product->tracks_stock && $product->stock < $quantity) {
                    throw ValidationException::withMessages(['items' => "Stok {$product->name} tidak mencukupi."]);
                }
                $subtotal = (float) $product->selling_price * $quantity;
                $total += $subtotal;
                $lines[] = ['product' => $product, 'quantity' => $quantity, 'subtotal' => $subtotal];
            }

            if ((float) $data['paid_amount'] < $total) {
                throw ValidationException::withMessages(['paid_amount' => 'Uang yang dibayarkan masih kurang dari total transaksi.']);
            }

            $sale = Sale::create([
                'invoice_number' => 'KK-'.now()->format('ymdHis').'-'.strtoupper(substr(bin2hex(random_bytes(2)),0,4)),
                'cashier_id' => $request->user()->id,
                'customer_name' => $data['customer_name'] ?? null,
                'total' => $total, 'payment_method' => $data['payment_method'],
                'paid_amount' => $data['paid_amount'], 'change_amount' => (float)$data['paid_amount'] - $total,
                'status' => 'paid',
            ]);

            foreach ($lines as $line) {
                $product = $line['product'];
                $sale->items()->create([
                    'product_id' => $product->id, 'product_name' => $product->name,
                    'quantity' => $line['quantity'], 'unit_price' => $product->selling_price,
                    'cost_price' => $product->cost_price, 'subtotal' => $line['subtotal'],
                ]);

                if ($product->tracks_stock) {
                    $before = $product->stock;
                    $after = $before - $line['quantity'];
                    $product->update(['stock' => $after]);
                    StockMovement::create([
                        'product_id' => $product->id, 'user_id' => $request->user()->id,
                        'movement_type' => 'sale', 'quantity' => $line['quantity'],
                        'stock_before' => $before, 'stock_after' => $after,
                        'reference' => $sale->invoice_number, 'note' => 'Stok keluar karena penjualan',
                    ]);
                }
            }
            return $sale;
        });

        return redirect()->route('admin.sales.index')->with('success','Transaksi '.$sale->invoice_number.' berhasil disimpan.');
    }
}
