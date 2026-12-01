<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\StokIkan;
use Illuminate\Http\Request;

/**
 * Sisi PELANGGAN: melihat katalog dan menambah ke keranjang.
 * Checkout dan pesanan dibuat di Tahap 3.
 */
class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $jenis = $request->query('jenis');

        $listings = Listing::query()
            ->with(['stokIkan.peternak', 'penjual'])
            ->where('aktif', true)
            ->where('jumlah', '>', 0)
            ->whereHas('stokIkan', function ($s) use ($q, $jenis) {
                $s->when($q !== '', fn ($w) => $w->where(
                    fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%")
                ))->when(in_array($jenis, StokIkan::JENIS, true), fn ($w) => $w->where('jenis', $jenis));
            })
            ->orderByDesc('id')
            ->get();

        $jumlahKeranjang = array_sum(session('cart', []));

        return view('katalog.index', compact('listings', 'q', 'jenis', 'jumlahKeranjang'));
    }

    public function beli(Listing $listing)
    {
        $cart = session('cart', []);
        $jumlah = $cart[$listing->id] ?? 0;

        if (! $listing->aktif || $jumlah >= $listing->jumlah) {
            return redirect(route('katalog.index').'#produk')->with('status', 'Stok tidak cukup.');
        }

        $cart[$listing->id] = $jumlah + 1;
        session(['cart' => $cart]);

        return redirect(route('katalog.index').'#produk')->with('status', 'Ditambahkan ke keranjang.');
    }
}
