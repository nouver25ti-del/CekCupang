@extends('layouts.panel')
@section('title', 'Pengguna')
@section('content')
<div class="head">
  <div><h1>Pengguna</h1><p>Kelola akun, verifikasi, dan blokir.</p></div>
  <a class="btn primary" href="{{ route('owner.pengguna.create') }}">+ Tambah pengguna</a>
</div>

<form class="tools" method="GET" action="{{ route('owner.pengguna.index') }}">
  <input name="q" value="{{ $q }}" placeholder="Cari nama atau email…" aria-label="Cari pengguna">
  <select name="role" aria-label="Filter peran" style="max-width:160px">
    <option value="">Semua peran</option>
    @foreach (\App\Models\User::ROLES as $r)<option value="{{ $r }}" @selected($role === $r)>{{ $r }}</option>@endforeach
  </select>
  <button class="primary">Cari</button>
</form>

<div class="tblwrap">
  <table class="tbl">
    <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse ($penggunas as $p)
        <tr>
          <td>{{ $p->name }}</td>
          <td>{{ $p->email }}</td>
          <td><span class="badge nv">{{ $p->role }}</span></td>
          <td><span class="badge {{ $p->status === 'aktif' ? 'ok' : ($p->status === 'blokir' ? 'rd' : '') }}">{{ $p->status }}</span></td>
          <td class="aksi">
            @if ($p->id !== auth()->id())
              @if ($p->status !== 'aktif')
                <form method="POST" action="{{ route('owner.pengguna.status', $p) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="aktif"><button class="primary">{{ $p->status === 'menunggu' ? 'Setujui' : 'Aktifkan' }}</button></form>
              @else
                <form method="POST" action="{{ route('owner.pengguna.status', $p) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="blokir"><button>Blokir</button></form>
              @endif
            @endif
            <a class="btn" href="{{ route('owner.pengguna.edit', $p) }}">Edit</a>
            @if ($p->id !== auth()->id())
              <form method="POST" action="{{ route('owner.pengguna.destroy', $p) }}" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="del">Hapus</button></form>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="empty">Belum ada pengguna yang cocok.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
