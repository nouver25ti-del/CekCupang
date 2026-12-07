@php
  $jumlahKeranjang = $jumlahKeranjang ?? array_sum(session('cart', []));
  $aktif = $aktif ?? 'katalog';
@endphp
<header class="topbar">
  <div class="w">
    <a class="brand" href="{{ route('katalog.index') }}">@include('partials.logo')</a>
    <nav aria-label="Menu utama">
      <a href="{{ route('katalog.index') }}#produk">Ikan</a>
      <a href="{{ route('edukasi.index') }}" @if ($aktif === 'edukasi') aria-current="page" @endif>Edukasi</a>
      <a href="#kontak">Kontak</a>
      @guest
        <a href="{{ route('login') }}">Masuk</a>
        <a class="btn primary" href="{{ route('register') }}">Daftar</a>
      @endguest
      @auth
        @if (auth()->user()->role !== 'customer')
          <a href="{{ auth()->user()->homeUrl() }}">Panel {{ auth()->user()->role }}</a>
        @else
          <a href="{{ route('pesanan.index') }}">Pesanan saya</a>
          <span class="who">Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
        @endif
        <form class="navform" method="POST" action="{{ route('logout') }}">@csrf<button class="lnk">Keluar</button></form>
      @endauth
      @if (! auth()->user() || auth()->user()->role === 'customer')
        <a class="cart" href="{{ route('keranjang.index') }}" aria-label="Keranjang: {{ $jumlahKeranjang }} item"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8h14l1 13H4zM8 8a4 4 0 018 0"/></svg><b>{{ $jumlahKeranjang }}</b></a>
      @endif
    </nav>
  </div>
</header>
