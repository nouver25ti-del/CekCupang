@extends('layouts.panel')
@section('title', 'Listing ikan')
@section('content')
<div class="head"><div><h1>Listing ikan</h1><p>Atur harga jual, jumlah, dan tampil di toko.</p></div><a class="btn primary" href="{{ route('penjual.listing.create') }}">+ Tambah listing</a></div>

<div class="tblwrap">
  <table class="tbl">
    <thead><tr><th>Foto</th><th>Ikan</th><th>Peternak</th><th class="num">Harga jual</th><th class="num">Jumlah</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse ($listings as $l)
        @php $s = $l->stokIkan; @endphp
        <tr>
          <td class="thumb">@if ($s->gambar)<img src="{{ asset('uploads/ikan/'.$s->gambar) }}" alt="{{ $s->nama }}" loading="lazy">@else @include('katalog._ikan', ['warna' => $s->warna, 'id' => $l->id]) @endif</td>
          <td>{{ $s->nama }}<div class="meta">{{ $s->jenis }} · Grade {{ $s->grade }}</div></td>
          <td>{{ $s->peternak->name }}</td>
          <td class="num">Rp {{ number_format($l->harga_jual, 0, ',', '.') }}</td>
          <td class="num">@if ($l->jumlah > 0){{ $l->jumlah }}@else<span class="out">Habis</span>@endif</td>
          <td><span class="badge {{ $l->aktif ? 'ok' : '' }}">{{ $l->aktif ? 'Tayang' : 'Disembunyikan' }}</span></td>
          <td class="aksi">
            <a class="btn" href="{{ route('penjual.listing.edit', $l) }}">Edit</a>
            <form method="POST" action="{{ route('penjual.listing.destroy', $l) }}" onsubmit="return confirm('Hapus listing ini? Sisa jumlah dikembalikan ke peternak.')">@csrf @method('DELETE')<button class="del">Hapus</button></form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="empty">Belum ada listing.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
