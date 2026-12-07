@if ($pesanan->langkah() >= 0)
  <div class="tracker" aria-label="Status pesanan">
    @foreach (\App\Models\Pesanan::ALUR as $i => $s)
      <div class="{{ $i < $pesanan->langkah() ? 'd' : ($i === $pesanan->langkah() ? 'n' : '') }}">{{ \App\Models\Pesanan::LABEL[$s] }}</div>
    @endforeach
  </div>
@endif
