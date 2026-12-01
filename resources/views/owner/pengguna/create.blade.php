@extends('layouts.panel')
@section('title', 'Tambah pengguna')
@section('content')
<div class="formpage wide">
  <a class="back" href="{{ route('owner.pengguna.index') }}">← Kembali</a>
  <h1>Tambah pengguna</h1>
  <form method="POST" action="{{ route('owner.pengguna.store') }}">
    @include('owner.pengguna._form')
    <div class="row"><button class="primary">Simpan</button><a class="btn" href="{{ route('owner.pengguna.index') }}">Batal</a></div>
  </form>
</div>
@endsection
