<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockInRequest;
use App\Models\Product;
use App\Models\StockIn;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockInController extends Controller
{
    public function index(): View
    {
        return view('stock-ins.index', ['stockIns' => StockIn::with(['product', 'creator'])->latest('date')->paginate(10)]);
    }

    public function create(): View
    {
        return view('stock-ins.form', ['products' => Product::orderBy('name')->get()]);
    }

    public function store(StockInRequest $request, InventoryService $service): RedirectResponse
    {
        $service->stockIn($request->validated() + ['created_by' => $request->user()->id]);
        return redirect()->route('stock-ins.index')->with('success', 'Barang masuk berhasil dicatat.');
    }

    public function show(StockIn $stockIn): View
    {
        return view('stock-ins.show', ['stockIn' => $stockIn->load(['product', 'creator'])]);
    }
}
