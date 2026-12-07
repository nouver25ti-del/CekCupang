<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request, Pesanan $pesanan)
    {
        abort_unless($pesanan->customer_id === $request->user()->id, 403);

        if ($pesanan->status !== 'selesai' || $pesanan->ulasan()->exists()) {
            return redirect()->route('pesanan.show', $pesanan)->with('status', 'Ulasan hanya bisa diberikan sekali setelah pesanan selesai.');
        }

        $data = $request->validate([
            'rating'   => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'max:500'],
        ], ['rating.required' => 'Pilih rating.']);

        $ulasan = new Ulasan($data);
        $ulasan->pesanan_id = $pesanan->id;
        $ulasan->customer_id = $request->user()->id;
        $ulasan->penjual_id = $pesanan->penjual_id;
        $ulasan->save();

        return redirect()->route('pesanan.show', $pesanan)->with('status', 'Ulasan terkirim. Terima kasih!');
    }
}
