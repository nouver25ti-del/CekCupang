@extends('layouts.panel')
@section('title', 'Stok ikan')
@section('content')
<div class="head"><div><h1>Stok ikan</h1><p>Atur jenis, grade, harga dasar, stok, dan foto.</p></div><a class="btn primary" href="{{ route('peternak.stok.create') }}">+ Tambah stok</a></div>

<form class="tools" method="GET" action="{{ route('peternak.stok.index') }}">
  <input name="q" value="{{ $q }}" placeholder="Cari nama atau kode ikan…" aria-label="Cari stok">
  <button class="primary">Cari</button>
</form>

<div class="tblwrap">
  <table class="tbl">
    <thead><tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Jenis</th><th>Grade</th><th class="num">Harga dasar</th><th class="num">Stok</th><th></th></tr></thead>
    <tbody>
      @forelse ($stoks as $s)
        <tr>
          <td class="thumb">@if ($s->gambar)<img src="{{ asset('uploads/ikan/'.$s->gambar) }}" alt="{{ $s->nama }}" loading="lazy">@else @include('katalog._ikan', ['warna' => $s->warna, 'id' => $s->id]) @endif</td>
          <td>{{ $s->kode }}</td>
          <td>{{ $s->nama }}<div class="meta">{{ $s->warna }} · {{ $s->umur_bulan }} bln</div></td>
          <td>{{ $s->jenis }}</td>
          <td><span class="badge">{{ $s->grade }}</span></td>
          <td class="num">Rp {{ number_format($s->harga_dasar, 0, ',', '.') }}</td>
          <td class="num">@if ($s->stok > 0){{ $s->stok }}@else<span class="out">Habis</span>@endif</td>
          <td class="aksi">
            <a class="btn" href="{{ route('peternak.stok.edit', $s) }}">Edit</a>
            <form method="POST" action="{{ route('peternak.stok.destroy', $s) }}" onsubmit="return confirm('Hapus stok ini?')">@csrf @method('DELETE')<button class="del">Hapus</button></form>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" class="empty">Belum ada stok yang cocok.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
