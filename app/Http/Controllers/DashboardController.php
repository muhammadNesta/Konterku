<?php

namespace App\\Http\\Controllers;

use App\\Models\\Product;
use App\\Models\\Sale;
use App\\Models\\StockMovement;
use Illuminate\\Support\\Facades\\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Sale::whereDate('created_at', today())->where('status', 'paid');
        $stats = [
            'products' => Product::where('is_active', true)->count(),
            'low_stock' => Product::lowStock()->count(),
            'today_transactions' => (clone $today)->count(),
            'today_revenue' => (clone $today)->sum('total'),
        ];
        $latestSales = Sale::with('cashier')->latest()->take(6)->get();
        $lowStockProducts = Product::lowStock()->orderBy('stock')->take(8)->get();
        $recentMovements = StockMovement::with(['product','user'])->latest()->take(8)->get();
        $dailyRevenue = Sale::selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->where('status','paid')->whereDate('created_at','>=',today()->subDays(6))
            ->groupBy(DB::raw('DATE(created_at)'))->orderBy('date')->get();

        return view('dashboard', compact('stats','latestSales','lowStockProducts','recentMovements','dailyRevenue'));
    }
}
