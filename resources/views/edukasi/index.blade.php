@extends('layouts.app')

@section('title', 'Edukasi · Cara merawat dan jenis cupang | CekCupang')

@section('content')
@include('partials.topbar', ['aktif' => 'edukasi'])

<section class="w hero edu-hero">
  <span class="eyebrow">Edukasi cupang</span>
  <h1>Cupang sehat dimulai dari air yang bersih.</h1>
  <p class="lead">Panduan merawat, mengenal jenis-jenis cupang, dan video tutorial, supaya ikan yang kamu beli tetap sehat dan cantik.</p>
  <div class="chips edu-nav" role="navigation" aria-label="Isi halaman">
    <a class="chip" href="#panduan">Panduan merawat</a>
    <a class="chip" href="#jenis">Jenis cupang</a>
    <a class="chip" href="#video">Video</a>
    <a class="chip" href="#sakit">Kalau ikan sakit</a>
  </div>
  <dl class="angka">
    @foreach ($angka as $a)
      <div><dt>{{ $a['label'] }}</dt><dd>{{ $a['nilai'] }}</dd></div>
    @endforeach
  </dl>
</section>

<section class="w edu-sec" id="panduan">
  <div class="head"><div><h2>Panduan merawat</h2><p>Ketuk salah satu topik untuk membaca langkahnya.</p></div></div>
  <div class="acc">
    @foreach ($perawatan as $i => $p)
      <details @if ($i === 0) open @endif>
        <summary><span>{{ $p['judul'] }}</span><small>{{ $p['ringkas'] }}</small></summary>
        <ul>@foreach ($p['isi'] as $baris)<li>{{ $baris }}</li>@endforeach</ul>
      </details>
    @endforeach
  </div>
</section>

<section class="w edu-sec" id="jenis">
  <div class="head"><div><h2>Jenis-jenis cupang</h2><p>Kenali ciri tiap jenis sebelum memilih.</p></div></div>
  <div class="jenis">
    @foreach ($jenis as $j)
      <article class="item jn">
        @if ($j['foto_url'])
          <figure class="pic foto">
            <img src="{{ $j['foto_url'] }}" alt="Cupang {{ $j['nama'] }}" loading="lazy">
            @if (! empty($j['kredit']))<figcaption class="kredit">{{ $j['kredit'] }}</figcaption>@endif
          </figure>
        @else
          <div class="pic">@include('katalog._ikan', ['warna' => $j['warna'], 'id' => $loop->index])</div>
        @endif
        <h3>{{ $j['nama'] }} <span class="badge {{ $j['tingkat'] === 'Mudah' ? 'ok' : ($j['tingkat'] === 'Sulit' ? 'rd' : '') }}">{{ $j['tingkat'] }}</span></h3>
        <p class="meta">{{ $j['ciri'] }}</p>
        <p class="tip">{{ $j['tips'] }}</p>
        <a class="btn" href="{{ route('katalog.index', ['jenis' => $j['nama']]) }}#produk">Lihat {{ $j['nama'] }} yang dijual</a>
      </article>
    @endforeach
  </div>
</section>

<section class="w edu-sec" id="video">
  <div class="head"><div><h2>Video tutorial</h2><p>Dari YouTube. Video baru dimuat saat kamu menekan tombol putar.</p></div></div>
  <div class="vids">
    @foreach ($video as $v)
      <article class="vid">
        @if (! empty($v['youtube']))
          <a class="vframe" href="https://www.youtube.com/watch?v={{ $v['youtube'] }}" target="_blank" rel="noopener" data-yt="{{ $v['youtube'] }}" aria-label="Putar video: {{ $v['judul'] }}">
            <img src="https://i.ytimg.com/vi/{{ $v['youtube'] }}/hqdefault.jpg" alt="" loading="lazy">
            <span class="play" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
          </a>
        @elseif (! empty($v['file']))
          <div class="vframe"><video controls preload="metadata" src="{{ asset('videos/'.$v['file']) }}"></video></div>
        @endif
        <span class="badge">{{ $v['topik'] }}</span>
        <h3>{{ $v['judul'] }}</h3>
      </article>
    @endforeach
  </div>
</section>

<section class="w edu-sec" id="sakit">
  <div class="head"><div><h2>Kalau ikan sakit</h2><p>Penanganan awal di rumah. Ikuti dosis di kemasan obat.</p></div></div>
  <div class="tblwrap">
    <table class="tbl sakit">
      <thead><tr><th>Tanda yang terlihat</th><th>Yang bisa dilakukan</th></tr></thead>
      <tbody>@foreach ($penyakit as $p)<tr><td><b>{{ $p['gejala'] }}</b></td><td>{{ $p['tindakan'] }}</td></tr>@endforeach</tbody>
    </table>
  </div>
</section>

<section class="w edu-cta">
  <div class="box">
    <div><h2>Sudah siap memelihara cupang?</h2><p class="meta">Semua ikan di CekCupang punya grade, umur, dan jaminan sampai selamat.</p></div>
    <a class="btn primary" href="{{ route('katalog.index') }}#produk">Lihat ikan siap kirim</a>
  </div>
</section>

<script>
document.querySelectorAll('[data-yt]').forEach(function(a){
  a.addEventListener('click',function(e){
    e.preventDefault();
    var f=document.createElement('iframe');
    f.src='https://www.youtube-nocookie.com/embed/'+a.dataset.yt+'?autoplay=1&rel=0';
    f.title=a.getAttribute('aria-label');
    f.allow='accelerometer; autoplay; encrypted-media; picture-in-picture; fullscreen';
    f.allowFullscreen=true;
    a.replaceWith(f);
    f.parentNode.classList.add('vframe');
  });
});
</script>
@endsection
