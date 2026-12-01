@extends('layouts.app')

@section('title', 'CekCupang · Jual beli cupang')

@section('content')
<header class="topbar">
  <div class="w">
    <a class="brand" href="{{ route('katalog.index') }}">@include('partials.logo')</a>
    <nav aria-label="Menu utama">
      <a href="#produk">Ikan</a><a href="#kontak">Kontak</a>
      @guest
        <a href="{{ route('login') }}">Masuk</a>
        <a class="btn primary" href="{{ route('register') }}">Daftar</a>
      @endguest
      @auth
        @if (auth()->user()->role !== 'customer')
          <a href="{{ auth()->user()->homeUrl() }}">Panel {{ auth()->user()->role }}</a>
        @else
          <span class="who">Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
        @endif
        <form class="navform" method="POST" action="{{ route('logout') }}">@csrf<button class="lnk">Keluar</button></form>
      @endauth
      @if (! auth()->user() || auth()->user()->role === 'customer')
        <a class="cart" href="#produk" aria-label="Keranjang: {{ $jumlahKeranjang }} item"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8h14l1 13H4zM8 8a4 4 0 018 0"/></svg><b>{{ $jumlahKeranjang }}</b></a>
      @endif
    </nav>
  </div>
</header>

<section class="w hero">
  <div class="heroart">
    <div>
      <span class="eyebrow">Marketplace cupang hias</span>
      <h1>Cupang pilihan peternak, tiba hidup dan sehat.</h1>
      <p class="lead">Beli dari penjual terpercaya, ikan langsung dari peternak. Setiap ikan punya grade, umur, dan jaminan sampai selamat.</p>
      <a class="btn primary" href="#produk">Belanja sekarang</a>
    </div>
    <div class="stage"><img src="{{ asset('images/hero-cupang.jpg') }}" alt="Ikan cupang halfmoon warna biru dan merah"></div>
  </div>
</section>

<section class="w" id="produk">
  <div class="head"><div><h2>Ikan siap kirim</h2><p>Stok diperbarui oleh penjual dan peternak.</p></div></div>

  <form class="tools" method="GET" action="{{ route('katalog.index') }}#produk">
    @if ($jenis)<input type="hidden" name="jenis" value="{{ $jenis }}">@endif
    <input name="q" value="{{ $q }}" placeholder="Cari nama atau kode ikan…" aria-label="Cari ikan">
    <button class="primary">Cari</button>
  </form>

  <div class="chips">
    <a class="chip" href="{{ route('katalog.index', ['q' => $q ?: null]) }}#produk" @if (! $jenis) aria-current="true" @endif>Semua</a>
    @foreach (\App\Models\StokIkan::JENIS as $j)
      <a class="chip" href="{{ route('katalog.index', ['jenis' => $j, 'q' => $q ?: null]) }}#produk" @if ($jenis === $j) aria-current="true" @endif>{{ $j }}</a>
    @endforeach
  </div>

  <div class="grid">
    @forelse ($listings as $l)
      @php $s = $l->stokIkan; @endphp
      <article class="item">
        <div class="pic">
          @if ($s->gambar)
            <img src="{{ asset('uploads/ikan/'.$s->gambar) }}" alt="{{ $s->nama }}" loading="lazy">
          @else
            @include('katalog._ikan', ['warna' => $s->warna, 'id' => $l->id])
          @endif
        </div>
        <h3>{{ $s->nama }}</h3>
        <div class="meta">{{ $s->jenis }} · {{ $s->warna }} · {{ $s->umur_bulan }} bln · <span class="badge">Grade {{ $s->grade }}</span></div>
        <div class="meta">Peternak {{ $s->peternak->name }} · Penjual {{ $l->penjual->name }}</div>
        <div class="price">Rp {{ number_format($l->harga_jual, 0, ',', '.') }}</div>
        <div class="meta">Sisa {{ $l->jumlah }} ekor</div>
        <form method="POST" action="{{ route('katalog.beli', $l) }}">@csrf<button class="primary">Tambah ke keranjang</button></form>
      </article>
    @empty
      <p class="empty">Belum ada ikan yang cocok.</p>
    @endforelse
  </div>
</section>
@endsection
