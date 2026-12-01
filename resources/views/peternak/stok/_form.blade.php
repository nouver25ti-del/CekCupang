@csrf
<label for="kode">Kode</label>
<input id="kode" name="kode" value="{{ old('kode', $stok->kode) }}" placeholder="CP-007" required>
@error('kode')<p class="err">{{ $message }}</p>@enderror

<label for="nama">Nama ikan</label>
<input id="nama" name="nama" value="{{ old('nama', $stok->nama) }}" placeholder="Halfmoon Red Dragon" required>
@error('nama')<p class="err">{{ $message }}</p>@enderror

<div class="two">
  <div>
    <label for="jenis">Jenis</label>
    <select id="jenis" name="jenis">@foreach (\App\Models\StokIkan::JENIS as $j)<option @selected(old('jenis', $stok->jenis) === $j)>{{ $j }}</option>@endforeach</select>
    @error('jenis')<p class="err">{{ $message }}</p>@enderror
  </div>
  <div>
    <label for="warna">Warna</label>
    <select id="warna" name="warna">@foreach (array_keys(\App\Models\StokIkan::WARNA) as $w)<option @selected(old('warna', $stok->warna) === $w)>{{ $w }}</option>@endforeach</select>
    @error('warna')<p class="err">{{ $message }}</p>@enderror
  </div>
  <div>
    <label for="umur_bulan">Umur (bulan)</label>
    <input id="umur_bulan" name="umur_bulan" type="number" min="0" max="36" value="{{ old('umur_bulan', $stok->umur_bulan) }}" required>
    @error('umur_bulan')<p class="err">{{ $message }}</p>@enderror
  </div>
  <div>
    <label for="grade">Grade</label>
    <select id="grade" name="grade">@foreach (\App\Models\StokIkan::GRADE as $g)<option @selected(old('grade', $stok->grade) === $g)>{{ $g }}</option>@endforeach</select>
    @error('grade')<p class="err">{{ $message }}</p>@enderror
  </div>
  <div>
    <label for="harga_dasar">Harga dasar (Rp)</label>
    <input id="harga_dasar" name="harga_dasar" type="number" min="0" value="{{ old('harga_dasar', $stok->harga_dasar) }}" required>
    @error('harga_dasar')<p class="err">{{ $message }}</p>@enderror
  </div>
  <div>
    <label for="stok">Stok</label>
    <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', $stok->stok) }}" required>
    @error('stok')<p class="err">{{ $message }}</p>@enderror
  </div>
</div>

<label for="gambar">Foto ikan</label>
<img class="preview" id="preview" alt="Pratinjau foto" @if ($stok->gambar) src="{{ asset('uploads/ikan/'.$stok->gambar) }}" @else hidden @endif>
<input id="gambar" name="gambar" type="file" accept="image/png,image/jpeg,image/webp">
<p class="hint">JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan untuk memakai ilustrasi bawaan.</p>
@error('gambar')<p class="err">{{ $message }}</p>@enderror
@if ($stok->gambar)<label class="cek"><input type="checkbox" name="hapus_gambar" value="1"> Hapus foto ini</label>@endif
<script>
document.getElementById('gambar').addEventListener('change', function () {
  var img = document.getElementById('preview'), f = this.files[0];
  if (!f) return;
  img.src = URL.createObjectURL(f); img.hidden = false;
});
</script>
