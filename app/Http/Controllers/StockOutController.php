<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockOutRequest;
use App\Models\Product;
use App\Models\StockOut;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class StockOutController extends Controller
{
    public function index(): View
    {
        return view('stock-outs.index', ['stockOuts' => StockOut::with(['product', 'creator'])->latest('date')->paginate(10)]);
    }

    public function create(): View
    {
        return view('stock-outs.form', ['products' => Product::orderBy('name')->get()]);
    }

    public function store(StockOutRequest $request, InventoryService $service): RedirectResponse
    {
        try {
            $service->stockOut($request->validated() + ['created_by' => $request->user()->id]);
        } catch (InvalidArgumentException $exception) {
            return back()->withInput()->withErrors(['quantity' => $exception->getMessage()]);
        }

        return redirect()->route('stock-outs.index')->with('success', 'Barang keluar berhasil dicatat.');
    }

    public function show(StockOut $stockOut): View
    {
        return view('stock-outs.show', ['stockOut' => $stockOut->load(['product', 'creator'])]);
    }
}
