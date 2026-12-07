<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

/** Owner memantau semua pesanan dan memutuskan klaim. */
class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $pesanans = Pesanan::with(['customer', 'penjual'])
            ->when(array_key_exists((string) $status, Pesanan::LABEL), fn ($w) => $w->where('status', $status))
            ->latest()->get();

        return view('owner.pesanan.index', compact('pesanans', 'status'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['customer', 'penjual', 'items', 'ulasan']);

        return view('owner.pesanan.show', compact('pesanan'));
    }

    public function klaim(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate(['putusan' => ['required', 'in:tolak,setujui']]);

        if ($pesanan->status !== 'klaim') {
            return back()->with('status', 'Pesanan ini tidak sedang diklaim.');
        }

        // tolak: pesanan kembali selesai. setujui: pesanan dibatalkan (dana dikembalikan ke pembeli).
        $pesanan->update(['status' => $data['putusan'] === 'tolak' ? 'selesai' : 'batal']);

        return redirect()->route('owner.pesanan.show', $pesanan)
            ->with('status', $data['putusan'] === 'tolak' ? 'Klaim ditolak, pesanan selesai.' : 'Klaim disetujui, pesanan dibatalkan.');
    }
}
