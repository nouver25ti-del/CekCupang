@extends('layouts.panel')
@section('title', 'Dashboard admin')
@section('content')
<div class="head"><div><h1>Dashboard admin</h1><p>Penjualan, stok, dan data ikan toko.</p></div><a class="btn primary" href="{{ route('admin.ikan.create') }}">+ Tambah ikan</a></div>

<div class="stats">
  <div><b>{{ $ringkas['perlu'] }}</b><span>Pesanan diproses</span></div>
  <div><b>{{ $ringkas['aktif'] }}</b><span>Ikan tampil di toko</span></div>
  <div><b>{{ $ringkas['stok'] }}</b><span>Total stok</span></div>
  <div><b>{{ $ringkas['menipis'] }}</b><span>Stok menipis atau habis</span></div>
  <div><b>Rp {{ number_format($ringkas['omzet'], 0, ',', '.') }}</b><span>Penjualan selesai</span></div>
</div>

<div class="box">
  <h3>Pesanan terbaru</h3>
  @forelse ($terbaru as $p)
    <div class="line"><span><a href="{{ route('admin.pesanan.show', $p) }}" style="color:var(--red);font-weight:500">{{ $p->kode }}</a> <span class="meta">· {{ $p->customer->name }} · {{ $p->items->map(fn ($i) => $i->nama.' ×'.$i->jumlah)->join(', ') }}</span></span><span class="badge {{ $p->kelas() }}">{{ $p->label() }}</span></div>
  @empty
    <p class="meta" style="margin:0">Belum ada pesanan masuk.</p>
  @endforelse
</div>

<div class="box">
  <h3>Perlu restock</h3>
  @forelse ($restock as $i)
    <div class="line"><span>{{ $i->nama }} <span class="meta">· {{ $i->kode }}</span></span><span>@if ($i->stok > 0){{ $i->stok }} ekor @else<span class="out">Habis</span>@endif <a class="btn" style="padding:3px 10px;font-size:13px;margin-left:8px" href="{{ route('admin.ikan.edit', $i) }}">Ubah</a></span></div>
  @empty
    <p class="meta" style="margin:0">Semua stok aman.</p>
  @endforelse
</div>
@endsection
