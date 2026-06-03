<div class="card shadow-sm mb-3"><div class="card-body">
    <div class="mb-3"><a class="btn btn-outline-primary" href="{{ $inRoute }}">Barang Masuk</a><a class="btn btn-outline-danger" href="{{ $outRoute }}">Barang Keluar</a></div>
    <form class="row g-2"><div class="col-md-3"><input class="form-control" type="date" name="start_date" value="{{ request('start_date') }}"></div><div class="col-md-3"><input class="form-control" type="date" name="end_date" value="{{ request('end_date') }}"></div><div class="col-md-2"><button class="btn btn-dark w-100">Filter</button></div><div class="col-md-2"><a class="btn btn-success w-100" href="{{ $pdfRoute }}?{{ http_build_query(request()->only(['start_date','end_date'])) }}">Export PDF</a></div></form>
</div></div>
