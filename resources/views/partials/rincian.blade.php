{{-- Rincian pesanan (dipakai pelanggan, penjual, dan owner). Butuh $pesanan dengan items. --}}
<div class="box">
  <h3>Rincian</h3>
  @foreach ($pesanan->items as $it)
    <div class="line"><span>{{ $it->nama }} <span class="meta">× {{ $it->jumlah }}</span></span><span>Rp {{ number_format($it->harga * $it->jumlah, 0, ',', '.') }}</span></div>
  @endforeach
  <div class="line"><span class="meta">Ongkir {{ $pesanan->kurir }}</span><span>Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}</span></div>
  <div class="line total"><span>Total</span><span>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span></div>
</div>
<div class="box">
  <h3>Pengiriman</h3>
  <div class="meta" style="white-space:pre-line">{{ $pesanan->alamat }}</div>
  <div class="line"><span class="meta">Kurir</span><span>{{ $pesanan->kurir }}</span></div>
  <div class="line"><span class="meta">Nomor resi</span><span>{{ $pesanan->resi ?: 'Belum ada' }}</span></div>
</div>
@if ($pesanan->ulasan)
  <div class="box">
    <h3>Ulasan pembeli</h3>
    <div class="stars" aria-label="{{ $pesanan->ulasan->rating }} dari 5">{{ str_repeat('★', $pesanan->ulasan->rating) }}{{ str_repeat('☆', 5 - $pesanan->ulasan->rating) }}</div>
    @if ($pesanan->ulasan->komentar)<p style="margin:6px 0 0">{{ $pesanan->ulasan->komentar }}</p>@endif
  </div>
@endif
