<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalSuppliers' => Supplier::count(),
            'stockInsThisMonth' => StockIn::whereMonth('date', now()->month)->whereYear('date', now()->year)->sum('quantity'),
            'stockOutsThisMonth' => StockOut::whereMonth('date', now()->month)->whereYear('date', now()->year)->sum('quantity'),
            'lowStockProducts' => Product::with(['category', 'supplier'])->whereColumn('stock', '<=', 'minimum_stock')->latest()->get(),
        ]);
    }
}
