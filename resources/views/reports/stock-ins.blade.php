@extends('layouts.app')
@section('title', 'Laporan Barang Masuk')
@section('content')
@include('reports.partials.filter', ['pdfRoute' => route('reports.stock-ins.pdf'), 'outRoute' => route('reports.stock-outs'), 'inRoute' => route('reports.stock-ins')])
@include('reports.partials.table', ['records' => $records])
@endsection
