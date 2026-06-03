@extends('layouts.app')
@section('title', 'Chat')
@section('content')
<div class="row g-3">
    <div class="col-md-4">@include('chat.partials.contacts')</div>
    <div class="col-md-8"><div class="card shadow-sm"><div class="card-body text-muted">Pilih kontak untuk membuka percakapan.</div></div></div>
</div>
@endsection
