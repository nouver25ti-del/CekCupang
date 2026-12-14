@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
@include('partials.topbar')
<main class="pagew">
  <div class="head"><div><h1>Keranjang</h1><p>Periksa ikan pilihan Anda sebelum checkout.</p></div></div>

  @if ($baris->isEmpty())
    <div class="box empty">Keranjang masih kosong. <a href="{{ route('katalog.index') }}#produk" style="color:var(--red);font-weight:500">Cari ikan</a></div>
  @else
    <div class="twocol">
      <div class="box">
        @foreach ($baris as $b)
          @php $i = $b['ikan']; @endphp
          <div class="cartrow">
            <div class="pic">@if ($i->gambar)<img src="{{ asset('uploads/ikan/'.$i->gambar) }}" alt="{{ $i->nama }}">@else @include('katalog._ikan', ['warna' => $i->warna, 'id' => $i->id]) @endif</div>
            <div><b>{{ $i->nama }}</b><div class="meta">Dijual oleh {{ $i->admin->name }} · Rp {{ number_format($i->harga, 0, ',', '.') }} · sisa {{ $i->stok }}</div></div>
            <div>
              <form class="qty" method="POST" action="{{ route('keranjang.update', $i) }}">@csrf @method('PATCH')
                <input type="number" name="qty" min="0" max="{{ $i->stok }}" value="{{ $b['qty'] }}" aria-label="Jumlah {{ $i->nama }}"><button>Ubah</button>
              </form>
              <div class="num" style="font-weight:600;margin-top:4px">Rp {{ number_format($b['subtotal'], 0, ',', '.') }}</div>
              <form method="POST" action="{{ route('keranjang.destroy', $i) }}" class="aksi" style="margin-top:4px">@csrf @method('DELETE')<button class="del lnk">Hapus</button></form>
            </div>
          </div>
        @endforeach
      </div>
      <div class="box sum">
        <h3>Ringkasan</h3>
        <div class="line"><span class="meta">Subtotal</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
        <p class="hint">Ongkir dihitung saat checkout. Ikan dari admin penjual yang berbeda dikirim sebagai pesanan terpisah.</p>
        <a class="btn primary" href="{{ route('checkout.create') }}">Lanjut checkout</a>
      </div>
    </div>
  @endif
</main>
@endsection
