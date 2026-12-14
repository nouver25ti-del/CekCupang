<?php

namespace App\Http\Controllers;

use App\Models\Ikan;
use App\Services\Keranjang;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $baris = Keranjang::baris();
        $total = $baris->sum('subtotal');

        return view('keranjang.index', compact('baris', 'total'));
    }

    public function update(Request $request, Ikan $ikan)
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'min:0', 'max:999']]);

        $cart = session('cart', []);

        if ($data['qty'] === 0) {
            unset($cart[$ikan->id]);
        } elseif (isset($cart[$ikan->id])) {
            $cart[$ikan->id] = min($data['qty'], $ikan->stok);
        }

        session(['cart' => $cart]);

        return redirect()->route('keranjang.index')->with('status', 'Keranjang diperbarui.');
    }

    public function destroy(Ikan $ikan)
    {
        $cart = session('cart', []);
        unset($cart[$ikan->id]);
        session(['cart' => $cart]);

        return redirect()->route('keranjang.index')->with('status', 'Item dihapus dari keranjang.');
    }
}
