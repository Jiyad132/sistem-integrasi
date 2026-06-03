<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\StockOut;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function stockIns(Request $request): View
    {
        return view('reports.stock-ins', ['records' => $this->stockInQuery($request)->paginate(15)->withQueryString()]);
    }

    public function stockInsPdf(Request $request): Response
    {
        $records = $this->stockInQuery($request)->get();
        return Pdf::loadView('reports.pdf.stock-ins', compact('records'))->download('laporan-barang-masuk.pdf');
    }

    public function stockOuts(Request $request): View
    {
        return view('reports.stock-outs', ['records' => $this->stockOutQuery($request)->paginate(15)->withQueryString()]);
    }

    public function stockOutsPdf(Request $request): Response
    {
        $records = $this->stockOutQuery($request)->get();
        return Pdf::loadView('reports.pdf.stock-outs', compact('records'))->download('laporan-barang-keluar.pdf');
    }

    private function stockInQuery(Request $request)
    {
        return StockIn::with(['product', 'creator'])
            ->when($request->start_date, fn ($query, $date) => $query->whereDate('date', '>=', $date))
            ->when($request->end_date, fn ($query, $date) => $query->whereDate('date', '<=', $date))
            ->latest('date');
    }

    private function stockOutQuery(Request $request)
    {
        return StockOut::with(['product', 'creator'])
            ->when($request->start_date, fn ($query, $date) => $query->whereDate('date', '>=', $date))
            ->when($request->end_date, fn ($query, $date) => $query->whereDate('date', '<=', $date))
            ->latest('date');
    }
}
