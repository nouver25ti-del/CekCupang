@csrf
@if ($listing->exists)
  <p class="box"><b>{{ $listing->stokIkan->nama }}</b><br><span class="meta">{{ $listing->stokIkan->jenis }} · Grade {{ $listing->stokIkan->grade }} · harga dasar Rp {{ number_format($listing->stokIkan->harga_dasar, 0, ',', '.') }}</span></p>
@else
  <label for="stok_ikan_id">Stok dari peternak</label>
  <select id="stok_ikan_id" name="stok_ikan_id" required>
    <option value="">Pilih ikan…</option>
    @foreach ($stoks as $s)
      <option value="{{ $s->id }}" @selected((int) old('stok_ikan_id') === $s->id)>{{ $s->nama }} · {{ $s->peternak->name }} · tersedia {{ $s->stok }} · dasar Rp {{ number_format($s->harga_dasar, 0, ',', '.') }}</option>
    @endforeach
  </select>
  @error('stok_ikan_id')<p class="err">{{ $message }}</p>@enderror
@endif

<div class="two">
  <div>
    <label for="harga_jual">Harga jual (Rp)</label>
    <input id="harga_jual" name="harga_jual" type="number" min="0" value="{{ old('harga_jual', $listing->harga_jual) }}" required>
    @error('harga_jual')<p class="err">{{ $message }}</p>@enderror
  </div>
  <div>
    <label for="jumlah">Jumlah (ekor)</label>
    <input id="jumlah" name="jumlah" type="number" min="{{ $listing->exists ? 0 : 1 }}" value="{{ old('jumlah', $listing->jumlah) }}" required>
    @error('jumlah')<p class="err">{{ $message }}</p>@enderror
  </div>
</div>

@if ($listing->exists)
  <label class="cek"><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $listing->aktif))> Tampilkan di toko</label>
@endif
