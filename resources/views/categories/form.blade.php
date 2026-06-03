@extends('layouts.app')
@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
<div class="card shadow-sm"><div class="card-body"><form method="post" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">@csrf @if($category->exists) @method('PUT') @endif <div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="name" value="{{ old('name', $category->name) }}" required></div><div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description">{{ old('description', $category->description) }}</textarea></div><button class="btn btn-dark">Simpan</button></form></div></div>
@endsection
