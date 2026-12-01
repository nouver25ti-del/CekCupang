@extends('layouts.panel')
@section('title', 'Listing baru')
@section('content')
<div class="formpage wide">
  <a class="back" href="{{ route('penjual.listing.index') }}">← Kembali</a>
  <h1>Listing baru</h1>
  <p class="hint">Jumlah yang Anda ambil akan mengurangi stok peternak.</p>
  <form method="POST" action="{{ route('penjual.listing.store') }}">
    @include('penjual.listing._form')
    <div class="row"><button class="primary">Terbitkan</button><a class="btn" href="{{ route('penjual.listing.index') }}">Batal</a></div>
  </form>
</div>
@endsection
