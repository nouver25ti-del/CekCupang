@extends('layouts.panel')
@section('title', 'Dashboard peternak')
@section('content')
<div class="head"><div><h1>Kandang saya</h1><p>Ringkasan stok ikan budidaya.</p></div><a class="btn primary" href="{{ route('peternak.stok.create') }}">+ Tambah stok</a></div>
<div class="stats">
  <div><b>{{ $ringkas['stok'] }}</b><span>Total stok</span></div>
  <div><b>{{ $ringkas['jenis'] }}</b><span>Jenis ikan</span></div>
  <div><b>{{ $ringkas['habis'] }}</b><span>Stok habis</span></div>
</div>
<div class="box">
  <h3>Stok terbaru</h3>
  @forelse ($terbaru as $s)
    <div class="row" style="justify-content:space-between;margin:0;padding:8px 0;border-bottom:1px solid var(--line)"><span>{{ $s->nama }} <span class="meta">· {{ $s->kode }}</span></span><span>{{ $s->stok }} ekor</span></div>
  @empty
    <p class="meta" style="margin:0">Belum ada stok. Tambahkan ikan pertama Anda.</p>
  @endforelse
</div>
@endsection
