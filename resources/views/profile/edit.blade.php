@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="card shadow-sm"><div class="card-body"><form method="post" action="{{ route('profile.update') }}">@csrf @method('PATCH')<div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="name" value="{{ old('name', $user->name) }}"></div><div class="mb-3"><label class="form-label">Email</label><input class="form-control" name="email" type="email" value="{{ old('email', $user->email) }}"></div><button class="btn btn-dark">Simpan</button></form></div></div>
@endsection
