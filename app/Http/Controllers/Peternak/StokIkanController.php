<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Models\StokIkan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** CRUD stok ikan milik peternak yang sedang login. */
class StokIkanController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $stoks = $request->user()->stokIkans()
            ->when($q !== '', fn ($w) => $w->where(
                fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%")
            ))
            ->orderBy('id')
            ->get();

        return view('peternak.stok.index', compact('stoks', 'q'));
    }

    public function create()
    {
        return view('peternak.stok.create', [
            'stok' => new StokIkan(['jenis' => StokIkan::JENIS[0], 'warna' => 'Merah', 'grade' => 'A', 'umur_bulan' => 3, 'harga_dasar' => 0, 'stok' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->simpanGambar($request);

        $stok = new StokIkan($data);
        $stok->peternak_id = $request->user()->id;
        $stok->save();

        return $this->kembali('Stok ikan ditambahkan.');
    }

    public function edit(Request $request, StokIkan $stok)
    {
        $this->milik($request, $stok);

        return view('peternak.stok.edit', compact('stok'));
    }

    public function update(Request $request, StokIkan $stok)
    {
        $this->milik($request, $stok);

        $data = $this->validated($request, $stok);
        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            $this->hapusFile($stok->gambar);
            $data['gambar'] = $this->simpanGambar($request);
        } elseif ($request->boolean('hapus_gambar')) {
            $this->hapusFile($stok->gambar);
            $data['gambar'] = null;
        }

        $stok->update($data);

        return $this->kembali('Perubahan disimpan.');
    }

    public function destroy(Request $request, StokIkan $stok)
    {
        $this->milik($request, $stok);

        if ($stok->listings()->exists()) {
            return $this->kembali('Stok ini sudah diambil penjual dan tidak bisa dihapus. Ubah stoknya menjadi 0.');
        }

        $this->hapusFile($stok->gambar);
        $stok->delete();

        return $this->kembali('Stok ikan dihapus.');
    }

    /** Peternak hanya boleh mengubah stok miliknya sendiri. */
    private function milik(Request $request, StokIkan $stok): void
    {
        abort_unless($stok->peternak_id === $request->user()->id, 403);
    }

    private function validated(Request $request, ?StokIkan $stok = null): array
    {
        return $request->validate([
            'kode'        => ['required', 'max:20', Rule::unique('stok_ikans', 'kode')->ignore($stok?->id)],
            'nama'        => ['required', 'max:100'],
            'jenis'       => ['required', Rule::in(StokIkan::JENIS)],
            'warna'       => ['required', Rule::in(array_keys(StokIkan::WARNA))],
            'umur_bulan'  => ['required', 'integer', 'min:0', 'max:36'],
            'grade'       => ['required', Rule::in(StokIkan::GRADE)],
            'harga_dasar' => ['required', 'integer', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.mimes'    => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar.max'      => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah. Ukuran maksimal 2 MB.',
            'kode.required'   => 'Isi kode ikan.',
            'kode.unique'     => 'Kode ini sudah dipakai.',
            'nama.required'   => 'Isi nama ikan.',
        ]);
    }

    private function simpanGambar(Request $request): ?string
    {
        if (! $request->hasFile('gambar')) {
            return null;
        }

        $file = $request->file('gambar');
        $nama = Str::random(20).'.'.$file->extension();
        $file->move(public_path('uploads/ikan'), $nama);

        return $nama;
    }

    private function hapusFile(?string $nama): void
    {
        if ($nama) {
            @unlink(public_path('uploads/ikan/'.basename($nama)));
        }
    }

    private function kembali(string $pesan)
    {
        return redirect()->route('peternak.stok.index')->with('status', $pesan);
    }
}
