<?php

namespace App\Http\Controllers;

use App\Models\Listing;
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

    public function update(Request $request, Listing $listing)
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'min:0', 'max:999']]);

        $cart = session('cart', []);

        if ($data['qty'] === 0) {
            unset($cart[$listing->id]);
        } elseif (isset($cart[$listing->id])) {
            $cart[$listing->id] = min($data['qty'], $listing->jumlah);
        }

        session(['cart' => $cart]);

        return redirect()->route('keranjang.index')->with('status', 'Keranjang diperbarui.');
    }

    public function destroy(Listing $listing)
    {
        $cart = session('cart', []);
        unset($cart[$listing->id]);
        session(['cart' => $cart]);

        return redirect()->route('keranjang.index')->with('status', 'Item dihapus dari keranjang.');
    }
}
