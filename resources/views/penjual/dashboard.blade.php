@extends('layouts.panel')
@section('title', 'Dashboard penjual')
@section('content')
<div class="head"><div><h1>Toko saya</h1><p>Ringkasan listing dan stok yang bisa diambil.</p></div><a class="btn primary" href="{{ route('penjual.listing.create') }}">+ Tambah listing</a></div>
<div class="stats">
  <div><b>{{ $ringkas['perlu'] }}</b><span>Pesanan diproses</span></div>
  <div><b>{{ $ringkas['listing'] }}</b><span>Listing aktif</span></div>
  <div><b>{{ $ringkas['jumlah'] }}</b><span>Ikan dijual</span></div>
  <div><b>{{ $ringkas['tersedia'] }}</b><span>Stok peternak tersedia</span></div>
</div>
<div class="box">
  <h3>Listing terbaru</h3>
  @forelse ($terbaru as $l)
    <div class="row" style="justify-content:space-between;margin:0;padding:8px 0;border-bottom:1px solid var(--line)"><span>{{ $l->stokIkan->nama }}</span><span>{{ $l->jumlah }} ekor · Rp {{ number_format($l->harga_jual, 0, ',', '.') }}</span></div>
  @empty
    <p class="meta" style="margin:0">Belum ada listing. Ambil stok dari peternak untuk mulai berjualan.</p>
  @endforelse
</div>
@endsection
