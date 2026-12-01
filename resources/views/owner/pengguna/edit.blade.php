@extends('layouts.panel')
@section('title', 'Ubah pengguna')
@section('content')
<div class="formpage wide">
  <a class="back" href="{{ route('owner.pengguna.index') }}">← Kembali</a>
  <h1>Ubah pengguna</h1>
  <form method="POST" action="{{ route('owner.pengguna.update', $pengguna) }}">
    @method('PUT')
    @include('owner.pengguna._form')
    <div class="row"><button class="primary">Simpan perubahan</button><a class="btn" href="{{ route('owner.pengguna.index') }}">Batal</a></div>
  </form>
</div>
@endsection
