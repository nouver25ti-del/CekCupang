@extends('layouts.panel')
@section('title', 'Laporan')
@section('content')
@php
  $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
  $kueri = ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')];
  $maks = max(1, collect($grafik)->max('omzet'));
  $preset = [
    '7 hari'    => [now()->subDays(6), now()],
    '30 hari'   => [now()->subDays(29), now()],
    'Bulan ini' => [now()->startOfMonth(), now()],
    'Semua'     => [$awal, now()],
  ];
@endphp

<div class="head">
  <div><h1>Laporan penjualan</h1><p>{{ $dari->translatedFormat('d M Y') }} sampai {{ $sampai->translatedFormat('d M Y') }}. Omzet dihitung dari pesanan yang selesai.</p></div>
  <a class="btn primary" href="{{ route('owner.laporan.ekspor', $kueri) }}">Unduh CSV</a>
</div>

<form class="tools" method="GET" action="{{ route('owner.laporan.index') }}" style="align-items:flex-end;flex-wrap:wrap">
  <div style="flex:1;min-width:150px"><label for="dari" style="margin-top:0">Dari</label><input id="dari" type="date" name="dari" value="{{ $dari->format('Y-m-d') }}"></div>
  <div style="flex:1;min-width:150px"><label for="sampai" style="margin-top:0">Sampai</label><input id="sampai" type="date" name="sampai" value="{{ $sampai->format('Y-m-d') }}"></div>
  <button class="primary">Terapkan</button>
</form>
@error('dari')<p class="err">{{ $message }}</p>@enderror
@error('sampai')<p class="err">{{ $message }}</p>@enderror

<div class="filter">
  @foreach ($preset as $nama => [$a, $b])
    <a class="chip" href="{{ route('owner.laporan.index', ['dari' => $a->format('Y-m-d'), 'sampai' => $b->format('Y-m-d')]) }}">{{ $nama }}</a>
  @endforeach
</div>

<div class="stats">
  <div><b>{{ $rp($ringkas['omzet']) }}</b><span>Omzet (pesanan selesai)</span></div>
  <div><b>{{ $rp($ringkas['komisi']) }}</b><span>Komisi owner {{ (int) (\App\Http\Controllers\Owner\DashboardController::KOMISI * 100) }}%</span></div>
  <div><b>{{ $ringkas['selesai'] }}</b><span>Pesanan selesai</span></div>
  <div><b>{{ $rp($ringkas['rata']) }}</b><span>Rata-rata per pesanan</span></div>
  <div><b>{{ $ringkas['pesanan'] }}</b><span>Semua pesanan di periode</span></div>
</div>

<div class="box">
  <h3>Omzet {{ count($grafik) > 0 && $dari->diffInDays($sampai) > 62 ? 'per bulan' : 'per hari' }}</h3>
  @if ($ringkas['omzet'] > 0)
    <div class="grafik" role="img" aria-label="Grafik omzet, tertinggi {{ $rp($maks) }}">
      @foreach ($grafik as $t)
        <i style="height:{{ max(2, round($t['omzet'] / $maks * 100)) }}%" title="{{ $t['label'] }}: {{ $rp($t['omzet']) }}"></i>
      @endforeach
    </div>
    <div class="grafik-sumbu"><span>{{ $grafik[0]['label'] ?? '' }}</span><span>Tertinggi {{ $rp($maks) }}</span><span>{{ end($grafik)['label'] ?? '' }}</span></div>
  @else
    <p class="meta" style="margin:0">Belum ada pesanan selesai di periode ini.</p>
  @endif
</div>

<div class="twocol" style="grid-template-columns:1fr 1fr">
  <div class="box">
    <h3>Pesanan per status</h3>
    @foreach (\App\Models\Pesanan::LABEL as $kode => $label)
      <div class="line"><span>{{ $label }}</span><span>{{ $perStatus[$kode] ?? 0 }}</span></div>
    @endforeach
  </div>
  <div class="box">
    <h3>Ikan terlaris</h3>
    @forelse ($topIkan as $i)
      <div class="line"><span>{{ $i->nama }} <span class="meta">× {{ $i->terjual }}</span></span><span>{{ $rp($i->pendapatan) }}</span></div>
    @empty
      <p class="meta" style="margin:0">Belum ada penjualan.</p>
    @endforelse
  </div>
</div>

<h3 style="margin:8px 0 10px">Penjualan per admin</h3>
<div class="tblwrap">
  <table class="tbl">
    <thead><tr><th>Admin</th><th class="num">Pesanan selesai</th><th class="num">Omzet</th><th class="num">Komisi owner</th><th class="num">Bagian admin</th></tr></thead>
    <tbody>
      @forelse ($perAdmin as $a)
        @php $komisi = (int) round($a->omzet * \App\Http\Controllers\Owner\DashboardController::KOMISI); @endphp
        <tr><td>{{ $a->penjual->name }}</td><td class="num">{{ $a->jumlah }}</td><td class="num">{{ $rp($a->omzet) }}</td><td class="num">{{ $rp($komisi) }}</td><td class="num">{{ $rp($a->omzet - $komisi) }}</td></tr>
      @empty
        <tr><td colspan="5" class="empty">Belum ada penjualan di periode ini.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
