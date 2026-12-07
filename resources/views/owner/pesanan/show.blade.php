@extends('layouts.panel')
@section('title', 'Pesanan '.$pesanan->kode)
@section('content')
<a href="{{ route('owner.pesanan.index') }}" style="color:var(--mute);font-size:14px">← Semua pesanan</a>
<div class="head"><div><h1>{{ $pesanan->kode }}</h1><p>{{ $pesanan->customer->name }} membeli dari {{ $pesanan->penjual->name }} · {{ $pesanan->created_at->format('d M Y H:i') }}</p></div><span class="badge {{ $pesanan->kelas() }}">{{ $pesanan->label() }}</span></div>

@include('partials.tracker')

<div class="twocol">
  <div>@include('partials.rincian')</div>
  <div class="box actions">
    @if ($pesanan->status === 'klaim')
      <h3>Putuskan klaim</h3>
      <div class="note">{{ $pesanan->catatan }}</div>
      <form method="POST" action="{{ route('owner.pesanan.klaim', $pesanan) }}" onsubmit="return confirm('Setujui klaim? Pesanan akan dibatalkan.')">@csrf @method('PATCH')<input type="hidden" name="putusan" value="setujui"><button class="primary" style="width:100%">Setujui klaim (batalkan pesanan)</button></form>
      <form method="POST" action="{{ route('owner.pesanan.klaim', $pesanan) }}">@csrf @method('PATCH')<input type="hidden" name="putusan" value="tolak"><button style="width:100%">Tolak klaim (pesanan selesai)</button></form>
    @else
      <h3>Informasi</h3>
      <div class="line"><span class="meta">Komisi platform ({{ (int) (\App\Http\Controllers\Owner\DashboardController::KOMISI * 100) }}%)</span><span>Rp {{ number_format($pesanan->total * \App\Http\Controllers\Owner\DashboardController::KOMISI, 0, ',', '.') }}</span></div>
      @if ($pesanan->bukti_bayar)<a href="{{ asset('uploads/bukti/'.$pesanan->bukti_bayar) }}" target="_blank" rel="noopener"><img class="bukti" src="{{ asset('uploads/bukti/'.$pesanan->bukti_bayar) }}" alt="Bukti bayar"></a>@endif
    @endif
  </div>
</div>
@endsection
