<?php

namespace App\Http\Controllers;

use App\Models\Ikan;
use Illuminate\Http\Request;

/**
 * Sisi PELANGGAN: melihat katalog dan menambah ke keranjang.
 */
class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $jenis = $request->query('jenis');

        $ikans = Ikan::query()
            ->with('admin')
            ->where('aktif', true)
            ->where('stok', '>', 0)
            ->when($q !== '', fn ($w) => $w->where(
                fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%")
            ))
            ->when(in_array($jenis, Ikan::JENIS, true), fn ($w) => $w->where('jenis', $jenis))
            ->orderByDesc('id')
            ->get();

        $jumlahKeranjang = array_sum(session('cart', []));

        return view('katalog.index', compact('ikans', 'q', 'jenis', 'jumlahKeranjang'));
    }

    public function beli(Ikan $ikan)
    {
        $cart = session('cart', []);
        $jumlah = $cart[$ikan->id] ?? 0;

        if (! $ikan->aktif || $jumlah >= $ikan->stok) {
            return redirect(route('katalog.index').'#produk')->with('status', 'Stok tidak cukup.');
        }

        $cart[$ikan->id] = $jumlah + 1;
        session(['cart' => $cart]);

        return redirect(route('katalog.index').'#produk')->with('status', 'Ditambahkan ke keranjang.');
    }
}
