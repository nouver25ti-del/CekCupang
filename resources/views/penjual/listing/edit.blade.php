@extends('layouts.panel')
@section('title', 'Ubah listing')
@section('content')
<div class="formpage wide">
  <a class="back" href="{{ route('penjual.listing.index') }}">← Kembali</a>
  <h1>Ubah listing</h1>
  <form method="POST" action="{{ route('penjual.listing.update', $listing) }}">
    @method('PUT')
    @include('penjual.listing._form')
    <div class="row"><button class="primary">Simpan perubahan</button><a class="btn" href="{{ route('penjual.listing.index') }}">Batal</a></div>
  </form>
</div>
@endsection
