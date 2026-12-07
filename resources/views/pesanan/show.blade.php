@extends('layouts.app')
@section('title', 'Pesanan '.$pesanan->kode)
@section('content')
@include('partials.topbar')
<main class="pagew">
  <a href="{{ route('pesanan.index') }}" style="color:var(--mute);font-size:14px">← Semua pesanan</a>
  <div class="head"><div><h1>{{ $pesanan->kode }}</h1><p>Penjual {{ $pesanan->penjual->name }} · {{ $pesanan->created_at->format('d M Y H:i') }}</p></div><span class="badge {{ $pesanan->kelas() }}">{{ $pesanan->label() }}</span></div>

  @include('partials.tracker')

  <div class="twocol">
    <div>@include('partials.rincian')</div>

    <div class="box actions">
      @if ($pesanan->status === 'menunggu_bayar')
        <h3>Pembayaran</h3>
        <div class="note">Transfer <b>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</b> ke <b>BRI 1234-5678-9012</b> a.n. CekCupang, lalu unggah bukti transfer.</div>
        @if ($pesanan->bukti_bayar)
          <img class="bukti" src="{{ asset('uploads/bukti/'.$pesanan->bukti_bayar) }}" alt="Bukti bayar">
          <p class="hint">Bukti terkirim. Menunggu verifikasi penjual. Anda bisa mengunggah ulang jika salah.</p>
        @endif
        <form method="POST" action="{{ route('pesanan.bayar', $pesanan) }}" enctype="multipart/form-data">@csrf
          <input type="file" name="bukti" accept="image/png,image/jpeg,image/webp" required>
          @error('bukti')<p class="err">{{ $message }}</p>@enderror
          <button class="primary" style="width:100%;margin-top:10px">Kirim bukti bayar</button>
        </form>
        <form method="POST" action="{{ route('pesanan.batal', $pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button class="del" style="width:100%">Batalkan pesanan</button></form>
      @endif

      @if ($pesanan->status === 'dikirim')
        <h3>Ikan sudah dikirim</h3>
        <div class="note">Resi {{ $pesanan->kurir }}: <b>{{ $pesanan->resi }}</b>. Cek ikan saat tiba, lalu konfirmasi.</div>
        <form method="POST" action="{{ route('pesanan.terima', $pesanan) }}">@csrf<button class="primary" style="width:100%">Ikan sudah saya terima</button></form>
      @endif

      @if ($pesanan->status === 'selesai' && ! $pesanan->ulasan)
        <h3>Beri ulasan</h3>
        <form method="POST" action="{{ route('pesanan.ulasan', $pesanan) }}">@csrf
          <label for="rating" style="margin-top:0">Rating</label>
          <select id="rating" name="rating">@foreach ([5 => '5 · Sangat puas', 4 => '4 · Puas', 3 => '3 · Cukup', 2 => '2 · Kurang', 1 => '1 · Buruk'] as $v => $t)<option value="{{ $v }}" @selected((int) old('rating', 5) === $v)>{{ $t }}</option>@endforeach</select>
          @error('rating')<p class="err">{{ $message }}</p>@enderror
          <label for="komentar">Komentar</label>
          <textarea id="komentar" name="komentar" placeholder="Kondisi ikan, packing, pengiriman…">{{ old('komentar') }}</textarea>
          @error('komentar')<p class="err">{{ $message }}</p>@enderror
          <button class="primary" style="width:100%;margin-top:10px">Kirim ulasan</button>
        </form>
      @endif

      @if ($pesanan->bisaKlaim())
        <h3>Ikan bermasalah?</h3>
        <form method="POST" action="{{ route('pesanan.klaim', $pesanan) }}">@csrf
          <textarea name="catatan" placeholder="Contoh: ikan mati saat tiba. Jelaskan kondisinya.">{{ old('catatan') }}</textarea>
          @error('catatan')<p class="err">{{ $message }}</p>@enderror
          <button class="del" style="width:100%;margin-top:10px">Ajukan klaim</button>
        </form>
      @endif

      @if ($pesanan->status === 'klaim')
        <h3>Klaim diproses</h3>
        <div class="note">Owner sedang meninjau klaim Anda:<br>{{ $pesanan->catatan }}</div>
      @endif

      @if (in_array($pesanan->status, ['dibayar', 'dikemas']))
        <h3>Sedang diproses</h3>
        <div class="note">Penjual sedang {{ $pesanan->status === 'dibayar' ? 'menyiapkan' : 'mengemas' }} ikan Anda.</div>
      @endif

      @if ($pesanan->status === 'batal')
        <div class="note">Pesanan ini dibatalkan.</div>
      @endif
    </div>
  </div>
</main>
@endsection
