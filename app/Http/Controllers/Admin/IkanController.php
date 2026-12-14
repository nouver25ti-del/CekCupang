<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ikan;
use App\Models\PesananItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** CRUD ikan dan stok milik admin yang sedang login. */
class IkanController extends Controller
{
    /** Status pesanan yang masih berjalan: ikannya belum boleh dihapus. */
    private const PESANAN_BERJALAN = ['menunggu_bayar', 'dibayar', 'dikemas', 'dikirim', 'klaim'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $ikans = $request->user()->ikans()
            ->when($q !== '', fn ($w) => $w->where(
                fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%")
            ))
            ->orderBy('id')
            ->get();

        return view('admin.ikan.index', compact('ikans', 'q'));
    }

    public function create()
    {
        return view('admin.ikan.create', [
            'ikan' => new Ikan(['jenis' => Ikan::JENIS[0], 'warna' => 'Merah', 'grade' => 'A', 'umur_bulan' => 3, 'harga' => 0, 'stok' => 0, 'aktif' => true]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['gambar'] = $this->simpanGambar($request);
        $data['aktif'] = $request->boolean('aktif');

        $ikan = new Ikan($data);
        $ikan->admin_id = $request->user()->id;
        $ikan->save();

        return $this->kembali('Ikan ditambahkan.');
    }

    public function edit(Request $request, Ikan $ikan)
    {
        $this->milik($request, $ikan);

        return view('admin.ikan.edit', compact('ikan'));
    }

    public function update(Request $request, Ikan $ikan)
    {
        $this->milik($request, $ikan);

        $data = $this->validated($request, $ikan);
        unset($data['gambar']);
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('gambar')) {
            $this->hapusFile($ikan->gambar);
            $data['gambar'] = $this->simpanGambar($request);
        } elseif ($request->boolean('hapus_gambar')) {
            $this->hapusFile($ikan->gambar);
            $data['gambar'] = null;
        }

        $ikan->update($data);

        return $this->kembali('Perubahan disimpan.');
    }

    /** Ubah stok dengan cepat dari daftar ikan. */
    public function stok(Request $request, Ikan $ikan)
    {
        $this->milik($request, $ikan);

        $data = $request->validate(['stok' => ['required', 'integer', 'min:0', 'max:100000']], [
            'stok.required' => 'Isi jumlah stok.',
            'stok.integer'  => 'Stok harus berupa angka.',
        ]);

        $ikan->update(['stok' => $data['stok']]);

        return $this->kembali('Stok '.$ikan->nama.' menjadi '.$data['stok'].'.');
    }

    public function destroy(Request $request, Ikan $ikan)
    {
        $this->milik($request, $ikan);

        $dipakai = PesananItem::where('ikan_id', $ikan->id)
            ->whereHas('pesanan', fn ($q) => $q->whereIn('status', self::PESANAN_BERJALAN))
            ->exists();

        if ($dipakai) {
            return $this->kembali('Ikan ini masih ada di pesanan yang berjalan. Sembunyikan dari toko atau ubah stok menjadi 0.');
        }

        $this->hapusFile($ikan->gambar);
        $ikan->delete(); // item pesanan lama tetap tersimpan (nama dan harga disalin saat checkout)

        return $this->kembali('Ikan dihapus.');
    }

    /** Admin hanya boleh mengubah ikan miliknya sendiri. */
    private function milik(Request $request, Ikan $ikan): void
    {
        abort_unless($ikan->admin_id === $request->user()->id, 403);
    }

    private function validated(Request $request, ?Ikan $ikan = null): array
    {
        return $request->validate([
            'kode'       => ['required', 'max:20', Rule::unique('ikans', 'kode')->ignore($ikan?->id)],
            'nama'       => ['required', 'max:100'],
            'jenis'      => ['required', Rule::in(Ikan::JENIS)],
            'warna'      => ['required', Rule::in(array_keys(Ikan::WARNA))],
            'umur_bulan' => ['required', 'integer', 'min:0', 'max:36'],
            'grade'      => ['required', Rule::in(Ikan::GRADE)],
            'harga'      => ['required', 'integer', 'min:0'],
            'stok'       => ['required', 'integer', 'min:0'],
            'gambar'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.mimes'    => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar.max'      => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah. Ukuran maksimal 2 MB.',
            'kode.required'   => 'Isi kode ikan.',
            'kode.unique'     => 'Kode ini sudah dipakai.',
            'nama.required'   => 'Isi nama ikan.',
            'harga.required'  => 'Isi harga jual.',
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
        return redirect()->route('admin.ikan.index')->with('status', $pesan);
    }
}
