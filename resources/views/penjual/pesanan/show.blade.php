@extends('layouts.panel')
@section('title', 'Pesanan '.$pesanan->kode)
@section('content')
<a href="{{ route('penjual.pesanan.index') }}" style="color:var(--mute);font-size:14px">← Semua pesanan</a>
<div class="head"><div><h1>{{ $pesanan->kode }}</h1><p>Pembeli {{ $pesanan->customer->name }} · {{ $pesanan->created_at->format('d M Y H:i') }}</p></div><span class="badge {{ $pesanan->kelas() }}">{{ $pesanan->label() }}</span></div>

@include('partials.tracker')

<div class="twocol">
  <div>@include('partials.rincian')</div>
  <div class="box actions">
    @if ($pesanan->status === 'menunggu_bayar')
      <h3>Verifikasi pembayaran</h3>
      @if ($pesanan->bukti_bayar)
        <a href="{{ asset('uploads/bukti/'.$pesanan->bukti_bayar) }}" target="_blank" rel="noopener"><img class="bukti" src="{{ asset('uploads/bukti/'.$pesanan->bukti_bayar) }}" alt="Bukti bayar"></a>
        <p class="hint">Cocokkan nominal Rp {{ number_format($pesanan->total, 0, ',', '.') }} dengan mutasi rekening.</p>
        <form method="POST" action="{{ route('penjual.pesanan.update', $pesanan) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="bayar"><button class="primary" style="width:100%">Konfirmasi pembayaran</button></form>
      @else
        <div class="note">Pembeli belum mengunggah bukti bayar.</div>
      @endif
    @elseif ($pesanan->status === 'dibayar')
      <h3>Siap dikemas</h3>
      <form method="POST" action="{{ route('penjual.pesanan.update', $pesanan) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="kemas"><button class="primary" style="width:100%">Tandai sudah dikemas</button></form>
    @elseif ($pesanan->status === 'dikemas')
      <h3>Kirim pesanan</h3>
      <div class="note">Kemas dalam kantong oksigen dan styrofoam. Kurir: {{ $pesanan->kurir }}.</div>
      <form method="POST" action="{{ route('penjual.pesanan.update', $pesanan) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="kirim">
        <label for="resi" style="margin-top:0">Nomor resi</label>
        <input id="resi" name="resi" value="{{ old('resi') }}" placeholder="JN00812345" required>
        @error('resi')<p class="err">{{ $message }}</p>@enderror
        <button class="primary" style="width:100%;margin-top:10px">Tandai dikirim</button>
      </form>
    @elseif ($pesanan->status === 'klaim')
      <h3>Pembeli mengajukan klaim</h3>
      <div class="note">{{ $pesanan->catatan }}<br><br>Owner yang memutuskan klaim ini.</div>
    @else
      <div class="note">Tidak ada tindakan untuk status {{ $pesanan->label() }}.</div>
    @endif
  </div>
</div>
@endsection
