@extends('layouts.panel')
@section('title', 'Ubah ikan')
@section('content')
<div class="formpage wide">
  <a class="back" href="{{ route('admin.ikan.index') }}">← Kembali</a>
  <h1>Ubah ikan</h1>
  <form method="POST" action="{{ route('admin.ikan.update', $ikan) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.ikan._form')
    <div class="row"><button class="primary">Simpan perubahan</button><a class="btn" href="{{ route('admin.ikan.index') }}">Batal</a></div>
  </form>
</div>
@endsection
