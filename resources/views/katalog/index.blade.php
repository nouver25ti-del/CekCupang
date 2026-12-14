@extends('layouts.app')

@section('title', 'CekCupang · Jual beli cupang')

@section('content')
@include('partials.topbar', ['aktif' => 'katalog'])

<section class="hero-full">
  <img class="hero-foto" src="{{ asset('images/hero-cupang.jpg') }}" alt="Ikan cupang halfmoon warna biru dan merah">
  <div class="w hero-isi">
    <span class="eyebrow">Marketplace cupang hias</span>
    <h1>Cupang pilihan peternak, tiba hidup dan sehat.</h1>
    <p class="lead">Beli dari toko terpercaya, ikan dirawat langsung oleh admin kami. Setiap ikan punya grade, umur, dan jaminan sampai selamat.</p>
    <a class="btn primary" href="#produk">Belanja sekarang</a>
  </div>
</section>

<section class="w" id="produk">
  <div class="head"><div><h2>Ikan siap kirim</h2><p>Stok diperbarui langsung oleh admin toko.</p></div></div>

  <form class="tools" method="GET" action="{{ route('katalog.index') }}#produk">
    @if ($jenis)<input type="hidden" name="jenis" value="{{ $jenis }}">@endif
    <input name="q" value="{{ $q }}" placeholder="Cari nama atau kode ikan…" aria-label="Cari ikan">
    <button class="primary">Cari</button>
  </form>

  <div class="chips">
    <a class="chip" href="{{ route('katalog.index', ['q' => $q ?: null]) }}#produk" @if (! $jenis) aria-current="true" @endif>Semua</a>
    @foreach (\App\Models\Ikan::JENIS as $j)
      <a class="chip" href="{{ route('katalog.index', ['jenis' => $j, 'q' => $q ?: null]) }}#produk" @if ($jenis === $j) aria-current="true" @endif>{{ $j }}</a>
    @endforeach
  </div>

  <div class="grid">
    @forelse ($ikans as $i)
      <article class="item">
        <div class="pic">
          @if ($i->gambar)
            <img src="{{ asset('uploads/ikan/'.$i->gambar) }}" alt="{{ $i->nama }}" loading="lazy">
          @else
            @include('katalog._ikan', ['warna' => $i->warna, 'id' => $i->id])
          @endif
        </div>
        <h3>{{ $i->nama }}</h3>
        <div class="meta">{{ $i->jenis }} · {{ $i->warna }} · {{ $i->umur_bulan }} bln · <span class="badge">Grade {{ $i->grade }}</span></div>
        <div class="meta">Dijual oleh {{ $i->admin->name }}</div>
        <div class="price">Rp {{ number_format($i->harga, 0, ',', '.') }}</div>
        <div class="meta">Sisa {{ $i->stok }} ekor</div>
        <form method="POST" action="{{ route('katalog.beli', $i) }}">@csrf<button class="primary">Tambah ke keranjang</button></form>
      </article>
    @empty
      <p class="empty">Belum ada ikan yang cocok.</p>
    @endforelse
  </div>
</section>
@endsection
