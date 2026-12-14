@extends('layouts.panel')
@section('title', 'Ikan dan stok')
@section('content')
<div class="head"><div><h1>Ikan dan stok</h1><p>Tambah, ubah, hapus ikan, atur harga dan stok.</p></div><a class="btn primary" href="{{ route('admin.ikan.create') }}">+ Tambah ikan</a></div>

<form class="tools" method="GET" action="{{ route('admin.ikan.index') }}">
  <input name="q" value="{{ $q }}" placeholder="Cari nama atau kode ikan…" aria-label="Cari ikan">
  <button class="primary">Cari</button>
</form>

<div class="tblwrap">
  <table class="tbl">
    <thead><tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Jenis</th><th>Grade</th><th class="num">Harga jual</th><th>Stok</th><th>Toko</th><th></th></tr></thead>
    <tbody>
      @forelse ($ikans as $i)
        <tr>
          <td class="thumb">@if ($i->gambar)<img src="{{ asset('uploads/ikan/'.$i->gambar) }}" alt="{{ $i->nama }}" loading="lazy">@else @include('katalog._ikan', ['warna' => $i->warna, 'id' => $i->id]) @endif</td>
          <td>{{ $i->kode }}</td>
          <td>{{ $i->nama }}<div class="meta">{{ $i->warna }} · {{ $i->umur_bulan }} bln</div></td>
          <td>{{ $i->jenis }}</td>
          <td><span class="badge">{{ $i->grade }}</span></td>
          <td class="num">Rp {{ number_format($i->harga, 0, ',', '.') }}</td>
          <td>
            <form class="qty" method="POST" action="{{ route('admin.ikan.stok', $i) }}">@csrf @method('PATCH')
              <input type="number" name="stok" min="0" value="{{ $i->stok }}" aria-label="Stok {{ $i->nama }}" @if ($i->stok === 0) style="border-color:var(--danger)" @endif><button>Simpan</button>
            </form>
          </td>
          <td><span class="badge {{ $i->aktif ? 'ok' : '' }}">{{ $i->aktif ? 'Tayang' : 'Disembunyikan' }}</span></td>
          <td class="aksi">
            <a class="btn" href="{{ route('admin.ikan.edit', $i) }}">Edit</a>
            <form method="POST" action="{{ route('admin.ikan.destroy', $i) }}" onsubmit="return confirm('Hapus ikan ini?')">@csrf @method('DELETE')<button class="del">Hapus</button></form>
          </td>
        </tr>
      @empty
        <tr><td colspan="9" class="empty">Belum ada ikan. Mulai dengan menambah ikan pertama.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
