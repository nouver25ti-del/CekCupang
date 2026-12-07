@extends('layouts.panel')
@section('title', 'Pesanan masuk')
@section('content')
<div class="head"><div><h1>Pesanan masuk</h1><p>Verifikasi pembayaran, kemas, lalu kirim.</p></div></div>
<div class="filter">
  <a class="chip" href="{{ route('penjual.pesanan.index') }}" @if (! $status) aria-current="true" @endif>Semua</a>
  @foreach (\App\Models\Pesanan::LABEL as $k => $t)<a class="chip" href="{{ route('penjual.pesanan.index', ['status' => $k]) }}" @if ($status === $k) aria-current="true" @endif>{{ $t }}</a>@endforeach
</div>
<div class="tblwrap">
  <table class="tbl">
    <thead><tr><th>Kode</th><th>Pembeli</th><th>Ikan</th><th class="num">Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse ($pesanans as $p)
        <tr>
          <td>{{ $p->kode }}<div class="meta">{{ $p->created_at->format('d M Y') }}</div></td>
          <td>{{ $p->customer->name }}</td>
          <td>{{ $p->items->map(fn ($i) => $i->nama.' ×'.$i->jumlah)->join(', ') }}</td>
          <td class="num">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
          <td><span class="badge {{ $p->kelas() }}">{{ $p->label() }}</span>@if ($p->status === 'menunggu_bayar' && $p->bukti_bayar)<div class="meta">Bukti masuk</div>@endif</td>
          <td class="aksi"><a class="btn" href="{{ route('penjual.pesanan.show', $p) }}">Buka</a></td>
        </tr>
      @empty
        <tr><td colspan="6" class="empty">Belum ada pesanan.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
