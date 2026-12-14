<?php

namespace App\Http\Controllers;

use App\Models\Ikan;
use App\Models\Pesanan;
use App\Services\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create()
    {
        $baris = Keranjang::baris();

        if ($baris->isEmpty()) {
            return redirect()->route('keranjang.index')->with('status', 'Keranjang masih kosong.');
        }

        $grup = $baris->groupBy(fn ($b) => $b['ikan']->admin_id);

        return view('checkout.index', compact('baris', 'grup'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alamat' => ['required', 'min:10', 'max:500'],
            'kurir'  => ['required', Rule::in(array_keys(Pesanan::KURIR))],
        ], [
            'alamat.required' => 'Isi alamat pengiriman.',
            'alamat.min'      => 'Alamat terlalu pendek. Tulis lengkap dengan kota dan kode pos.',
            'kurir.required'  => 'Pilih kurir.',
        ]);

        $user = $request->user();
        $dibuat = 0;

        DB::transaction(function () use ($user, $data, &$dibuat) {
            $cart = session('cart', []);

            if (! $cart) {
                throw ValidationException::withMessages(['alamat' => 'Keranjang kosong.']);
            }

            // Kunci baris ikan supaya dua pembeli tidak membeli stok yang sama.
            $ikans = Ikan::whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');

            $grup = [];
            foreach ($cart as $id => $qty) {
                $i = $ikans->get($id);

                if (! $i || ! $i->aktif || $i->stok < $qty) {
                    throw ValidationException::withMessages(['alamat' => 'Stok '.($i?->nama ?? 'ikan').' tidak cukup. Perbarui keranjang.']);
                }
                $grup[$i->admin_id][] = [$i, (int) $qty];
            }

            $ongkir = Pesanan::KURIR[$data['kurir']];

            foreach ($grup as $adminId => $baris) {
                $subtotal = array_sum(array_map(fn ($b) => $b[0]->harga * $b[1], $baris));

                do {
                    $kode = 'CC-'.strtoupper(Str::random(6));
                } while (Pesanan::where('kode', $kode)->exists());

                $pesanan = new Pesanan([
                    'kode' => $kode, 'total' => $subtotal + $ongkir, 'ongkir' => $ongkir,
                    'status' => 'menunggu_bayar', 'alamat' => $data['alamat'], 'kurir' => $data['kurir'],
                ]);
                $pesanan->customer_id = $user->id;
                $pesanan->penjual_id = $adminId; // kolom lama; isinya admin yang menjual
                $pesanan->save();

                foreach ($baris as [$i, $qty]) {
                    $pesanan->items()->create(['ikan_id' => $i->id, 'nama' => $i->nama, 'harga' => $i->harga, 'jumlah' => $qty]);
                    $i->decrement('stok', $qty);
                }

                $dibuat++;
            }
        });

        session()->forget('cart');

        return redirect()->route('pesanan.index')
            ->with('status', $dibuat > 1 ? "Dibuat {$dibuat} pesanan (satu per admin penjual). Silakan bayar masing-masing." : 'Pesanan dibuat. Silakan lakukan pembayaran.');
    }
}
