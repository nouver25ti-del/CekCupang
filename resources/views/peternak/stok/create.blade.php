@extends('layouts.panel')
@section('title', 'Tambah stok')
@section('content')
<div class="formpage wide">
  <a class="back" href="{{ route('peternak.stok.index') }}">← Kembali</a>
  <h1>Tambah stok ikan</h1>
  <form method="POST" action="{{ route('peternak.stok.store') }}" enctype="multipart/form-data">
    @include('peternak.stok._form')
    <div class="row"><button class="primary">Simpan stok</button><a class="btn" href="{{ route('peternak.stok.index') }}">Batal</a></div>
  </form>
</div>
@endsection
