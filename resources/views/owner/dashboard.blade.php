@extends('layouts.panel')

@section('title', 'Dashboard owner')

@section('content')
<div class="head"><div><h1>Dashboard</h1><p>Ringkasan seluruh platform CekCupang.</p></div></div>

<div class="stats">
  <div><b>{{ $ringkas['pengguna'] }}</b><span>Pengguna</span></div>
  <div><b>{{ $ringkas['penjual'] }}</b><span>Penjual</span></div>
  <div><b>{{ $ringkas['peternak'] }}</b><span>Peternak</span></div>
  <div><b>{{ $ringkas['stok'] }}</b><span>Stok peternak</span></div>
  <div><b>{{ $ringkas['listing'] }}</b><span>Listing aktif</span></div>
  <div><b>{{ $ringkas['pesanan'] }}</b><span>Pesanan</span></div>
  <div><b>{{ $ringkas['klaim'] }}</b><span>Klaim terbuka</span></div>
  <div><b>Rp {{ number_format($ringkas['omzet'], 0, ',', '.') }}</b><span>Omzet (pesanan selesai)</span></div>
  <div><b>Rp {{ number_format($ringkas['komisi'], 0, ',', '.') }}</b><span>Komisi 10%</span></div>
</div>

<div class="box">
  <h3>Menunggu verifikasi</h3>
  @forelse ($menunggu as $m)
    <div class="row" style="justify-content:space-between;align-items:center;margin:0;padding:8px 0;border-bottom:1px solid var(--line)">
      <span>{{ $m->name }} <span class="meta">· {{ $m->email }}</span> <span class="badge nv">{{ $m->role }}</span></span>
      <span class="aksi">
        <form method="POST" action="{{ route('owner.pengguna.status', $m) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="aktif"><button class="primary">Setujui</button></form>
        <form method="POST" action="{{ route('owner.pengguna.status', $m) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="blokir"><button class="del">Tolak</button></form>
      </span>
    </div>
  @empty
    <p class="meta" style="margin:0">Tidak ada pendaftar yang menunggu.</p>
  @endforelse
</div>
@endsection
