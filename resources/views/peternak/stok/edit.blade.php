@extends('layouts.panel')
@section('title', 'Ubah stok')
@section('content')
<div class="formpage wide">
  <a class="back" href="{{ route('peternak.stok.index') }}">← Kembali</a>
  <h1>Ubah stok ikan</h1>
  <form method="POST" action="{{ route('peternak.stok.update', $stok) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('peternak.stok._form')
    <div class="row"><button class="primary">Simpan perubahan</button><a class="btn" href="{{ route('peternak.stok.index') }}">Batal</a></div>
  </form>
</div>
@endsection
