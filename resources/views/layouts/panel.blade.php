@php
  $u = auth()->user();
  $menu = match ($u->role) {
    'owner'    => [['Dashboard', 'owner.dashboard', 'owner.dashboard'], ['Pengguna', 'owner.pengguna.index', 'owner.pengguna.*'], ['Pesanan', 'owner.pesanan.index', 'owner.pesanan.*']],
    'peternak' => [['Dashboard', 'peternak.dashboard', 'peternak.dashboard'], ['Stok ikan', 'peternak.stok.index', 'peternak.stok.*']],
    'penjual'  => [['Dashboard', 'penjual.dashboard', 'penjual.dashboard'], ['Listing ikan', 'penjual.listing.index', 'penjual.listing.*'], ['Pesanan masuk', 'penjual.pesanan.index', 'penjual.pesanan.*']],
  };
  $badge = [];
  if ($u->isOwner()) {
    $badge['owner.pengguna.index'] = \App\Models\User::where('status', 'menunggu')->count();
    $badge['owner.pesanan.index'] = \App\Models\Pesanan::where('status', 'klaim')->count();
  } elseif ($u->role === 'penjual') {
    $badge['penjual.pesanan.index'] = \App\Models\Pesanan::where('penjual_id', $u->id)->whereIn('status', ['menunggu_bayar', 'dibayar', 'dikemas'])->count();
  }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex">
<title>@yield('title', 'Panel') · CekCupang {{ ucfirst($u->role) }}</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&display=swap">
<link rel="stylesheet" href="{{ asset('css/toko.css') }}">
</head>
<body>
<header class="topbar">
  <div class="w">
    <a class="brand" href="{{ $u->homeUrl() }}">@include('partials.logo')<small>{{ $u->role }}</small></a>
    <nav aria-label="Menu panel">
      <a href="{{ route('katalog.index') }}">Lihat toko</a>
      <span class="who">{{ $u->name }}</span>
      <form class="navform" method="POST" action="{{ route('logout') }}">@csrf<button class="lnk">Keluar</button></form>
    </nav>
  </div>
</header>

<div class="w panel">
  <aside class="side" aria-label="Navigasi {{ $u->role }}">
    @foreach ($menu as [$label, $rute, $pola])
      <a href="{{ route($rute) }}" @if (request()->routeIs($pola)) aria-current="page" @endif>
        {{ $label }}
        @if (($badge[$rute] ?? 0) > 0)<span class="n">{{ $badge[$rute] }}</span>@endif
      </a>
    @endforeach
  </aside>
  <main>@yield('content')</main>
</div>

@if (session('status'))
  <div class="toast on" id="toast" role="status">{{ session('status') }}</div>
  <script>setTimeout(function(){document.getElementById('toast').classList.remove('on')},2800)</script>
@endif
</body>
</html>
