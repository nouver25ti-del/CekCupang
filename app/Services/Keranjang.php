<?php

namespace App\Services;

use App\Models\Listing;
use Illuminate\Support\Collection;

/** Keranjang disimpan di session: [listing_id => jumlah]. */
class Keranjang
{
    /** @return Collection<int, array{listing: Listing, qty: int, subtotal: int}> */
    public static function baris(): Collection
    {
        $cart = session('cart', []);

        $listings = Listing::with(['stokIkan', 'penjual'])
            ->whereIn('id', array_keys($cart))
            ->where('aktif', true)
            ->where('jumlah', '>', 0)
            ->get();

        $baris = $listings->map(function (Listing $l) use ($cart) {
            $qty = min((int) $cart[$l->id], $l->jumlah);

            return ['listing' => $l, 'qty' => $qty, 'subtotal' => $qty * $l->harga_jual];
        });

        // Bersihkan item yang sudah tidak tersedia, dan sesuaikan jumlah dengan stok.
        session(['cart' => $baris->mapWithKeys(fn ($b) => [$b['listing']->id => $b['qty']])->all()]);

        return $baris->values();
    }

    public static function jumlah(): int
    {
        return array_sum(session('cart', []));
    }
}
