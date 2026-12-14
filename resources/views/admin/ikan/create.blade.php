@extends('layouts.panel')
@section('title', 'Tambah ikan')
@section('content')
<div class="formpage wide">
  <a class="back" href="{{ route('admin.ikan.index') }}">← Kembali</a>
  <h1>Tambah ikan</h1>
  <form method="POST" action="{{ route('admin.ikan.store') }}" enctype="multipart/form-data">
    @include('admin.ikan._form')
    <div class="row"><button class="primary">Simpan</button><a class="btn" href="{{ route('admin.ikan.index') }}">Batal</a></div>
  </form>
</div>
@endsection
