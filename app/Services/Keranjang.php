<?php

namespace App\Services;

use App\Models\Ikan;
use Illuminate\Support\Collection;

/** Keranjang disimpan di session: [ikan_id => jumlah]. */
class Keranjang
{
    /** @return Collection<int, array{ikan: Ikan, qty: int, subtotal: int}> */
    public static function baris(): Collection
    {
        $cart = session('cart', []);

        $ikans = Ikan::with('admin')
            ->whereIn('id', array_keys($cart))
            ->where('aktif', true)
            ->where('stok', '>', 0)
            ->get();

        $baris = $ikans->map(function (Ikan $i) use ($cart) {
            $qty = min((int) $cart[$i->id], $i->stok);

            return ['ikan' => $i, 'qty' => $qty, 'subtotal' => $qty * $i->harga];
        });

        // Bersihkan item yang sudah tidak tersedia, dan sesuaikan jumlah dengan stok.
        session(['cart' => $baris->mapWithKeys(fn ($b) => [$b['ikan']->id => $b['qty']])->all()]);

        return $baris->values();
    }

    public static function jumlah(): int
    {
        return array_sum(session('cart', []));
    }
}
