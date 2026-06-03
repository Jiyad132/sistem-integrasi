@extends('layouts.app')
@section('title', 'Laporan Barang Keluar')
@section('content')
@include('reports.partials.filter', ['pdfRoute' => route('reports.stock-outs.pdf'), 'outRoute' => route('reports.stock-outs'), 'inRoute' => route('reports.stock-ins')])
@include('reports.partials.table', ['records' => $records])
@endsection
