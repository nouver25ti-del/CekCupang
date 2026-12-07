@extends('layouts.app')
@section('title', 'Pesanan saya')
@section('content')
@include('partials.topbar')
<main class="pagew">
  <div class="head"><div><h1>Pesanan saya</h1><p>Pantau pembayaran dan pengiriman.</p></div></div>
  <div class="tblwrap">
    <table class="tbl">
      <thead><tr><th>Kode</th><th>Penjual</th><th>Ikan</th><th class="num">Total</th><th>Status</th><th></th></tr></thead>
      <tbody>
        @forelse ($pesanans as $p)
          <tr>
            <td>{{ $p->kode }}<div class="meta">{{ $p->created_at->format('d M Y') }}</div></td>
            <td>{{ $p->penjual->name }}</td>
            <td>{{ $p->items->map(fn ($i) => $i->nama.' ×'.$i->jumlah)->join(', ') }}</td>
            <td class="num">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
            <td><span class="badge {{ $p->kelas() }}">{{ $p->label() }}</span></td>
            <td class="aksi"><a class="btn" href="{{ route('pesanan.show', $p) }}">Detail</a></td>
          </tr>
        @empty
          <tr><td colspan="6" class="empty">Belum ada pesanan. <a href="{{ route('katalog.index') }}#produk" style="color:var(--red)">Mulai belanja</a></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</main>
@endsection
