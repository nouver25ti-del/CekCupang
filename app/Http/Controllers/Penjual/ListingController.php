<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\StokIkan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * CRUD listing penjual. Jumlah listing diambil dari stok peternak:
 * membuat listing mengurangi stok, menghapus listing mengembalikannya.
 */
class ListingController extends Controller
{
    public function index(Request $request)
    {
        $listings = $request->user()->listings()
            ->with('stokIkan.peternak')
            ->orderByDesc('id')
            ->get();

        return view('penjual.listing.index', compact('listings'));
    }

    public function create()
    {
        return view('penjual.listing.create', [
            'listing' => new Listing(['jumlah' => 1, 'aktif' => true]),
            'stoks'   => $this->stokTersedia(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'stok_ikan_id' => ['required', 'exists:stok_ikans,id'],
            'harga_jual'   => ['required', 'integer', 'min:0'],
            'jumlah'       => ['required', 'integer', 'min:1'],
        ], [
            'stok_ikan_id.required' => 'Pilih stok ikan.',
            'harga_jual.required'   => 'Isi harga jual.',
            'jumlah.required'       => 'Isi jumlah.',
        ]);

        DB::transaction(function () use ($request, $data) {
            $stok = StokIkan::lockForUpdate()->findOrFail($data['stok_ikan_id']);

            if ($data['harga_jual'] < $stok->harga_dasar) {
                throw ValidationException::withMessages(['harga_jual' => 'Harga jual tidak boleh di bawah harga dasar peternak (Rp '.number_format($stok->harga_dasar, 0, ',', '.').').']);
            }
            if ($data['jumlah'] > $stok->stok) {
                throw ValidationException::withMessages(['jumlah' => 'Jumlah melebihi stok peternak ('.$stok->stok.').']);
            }

            $stok->decrement('stok', $data['jumlah']);

            $listing = new Listing(['harga_jual' => $data['harga_jual'], 'jumlah' => $data['jumlah'], 'aktif' => true]);
            $listing->stok_ikan_id = $stok->id;
            $listing->penjual_id = $request->user()->id;
            $listing->save();
        });

        return $this->kembali('Listing diterbitkan.');
    }

    public function edit(Request $request, Listing $listing)
    {
        $this->milik($request, $listing);

        return view('penjual.listing.edit', ['listing' => $listing->load('stokIkan'), 'stoks' => collect()]);
    }

    public function update(Request $request, Listing $listing)
    {
        $this->milik($request, $listing);

        $data = $request->validate([
            'harga_jual' => ['required', 'integer', 'min:0'],
            'jumlah'     => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $listing, $data) {
            $stok = StokIkan::lockForUpdate()->findOrFail($listing->stok_ikan_id);
            $selisih = $data['jumlah'] - $listing->jumlah;

            if ($data['harga_jual'] < $stok->harga_dasar) {
                throw ValidationException::withMessages(['harga_jual' => 'Harga jual tidak boleh di bawah harga dasar peternak.']);
            }
            if ($selisih > $stok->stok) {
                throw ValidationException::withMessages(['jumlah' => 'Stok peternak hanya tersisa '.$stok->stok.' untuk ditambahkan.']);
            }

            $stok->update(['stok' => $stok->stok - $selisih]);
            $listing->update([
                'harga_jual' => $data['harga_jual'],
                'jumlah'     => $data['jumlah'],
                'aktif'      => $request->boolean('aktif'),
            ]);
        });

        return $this->kembali('Perubahan disimpan.');
    }

    public function destroy(Request $request, Listing $listing)
    {
        $this->milik($request, $listing);

        DB::transaction(function () use ($listing) {
            // Kembalikan sisa jumlah ke stok peternak.
            StokIkan::whereKey($listing->stok_ikan_id)->increment('stok', $listing->jumlah);
            $listing->delete();
        });

        return $this->kembali('Listing dihapus dan stok dikembalikan ke peternak.');
    }

    private function stokTersedia()
    {
        return StokIkan::with('peternak')->where('stok', '>', 0)->orderBy('nama')->get();
    }

    private function milik(Request $request, Listing $listing): void
    {
        abort_unless($listing->penjual_id === $request->user()->id, 403);
    }

    private function kembali(string $pesan)
    {
        return redirect()->route('penjual.listing.index')->with('status', $pesan);
    }
}
