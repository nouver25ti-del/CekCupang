@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
@include('partials.topbar')
<main class="pagew">
  <a class="back" href="{{ route('keranjang.index') }}" style="color:var(--mute);font-size:14px">← Kembali ke keranjang</a>
  <div class="head"><div><h1>Checkout</h1><p>Isi alamat dan pilih kurir.</p></div></div>

  <form method="POST" action="{{ route('checkout.store') }}" class="twocol">
    @csrf
    <div class="box">
      <label for="alamat" style="margin-top:0">Alamat pengiriman</label>
      <textarea id="alamat" name="alamat" placeholder="Nama penerima, jalan, kota, kode pos, no. HP" required>{{ old('alamat') }}</textarea>
      @error('alamat')<p class="err">{{ $message }}</p>@enderror

      <label for="kurir">Kurir</label>
      <select id="kurir" name="kurir">
        @foreach (\App\Models\Pesanan::KURIR as $k => $ongkir)
          <option value="{{ $k }}" @selected(old('kurir', 'JNE') === $k)>{{ $k }} · Rp {{ number_format($ongkir, 0, ',', '.') }} per pesanan</option>
        @endforeach
      </select>
      @error('kurir')<p class="err">{{ $message }}</p>@enderror
      <p class="hint">Ikan dikemas dengan kantong oksigen. Pembayaran lewat transfer setelah pesanan dibuat.</p>
    </div>

    <div class="box sum">
      <h3>Pesanan Anda</h3>
      @foreach ($grup as $penjualId => $items)
        <div class="meta" style="margin-top:8px">Dari {{ $items->first()['listing']->penjual->name }}</div>
        @foreach ($items as $b)
          <div class="line"><span>{{ $b['listing']->stokIkan->nama }} <span class="meta">× {{ $b['qty'] }}</span></span><span>Rp {{ number_format($b['subtotal'], 0, ',', '.') }}</span></div>
        @endforeach
      @endforeach
      <div class="line total"><span>Subtotal</span><span>Rp {{ number_format($baris->sum('subtotal'), 0, ',', '.') }}</span></div>
      <button class="primary">Buat pesanan</button>
    </div>
  </form>
</main>
@endsection
