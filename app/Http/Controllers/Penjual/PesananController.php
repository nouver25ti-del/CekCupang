<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

/** Pesanan masuk milik penjual: verifikasi bayar, kemas, kirim. */
class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $pesanans = Pesanan::with(['customer', 'items'])
            ->where('penjual_id', $request->user()->id)
            ->when(array_key_exists((string) $status, Pesanan::LABEL), fn ($w) => $w->where('status', $status))
            ->latest()->get();

        return view('penjual.pesanan.index', compact('pesanans', 'status'));
    }

    public function show(Request $request, Pesanan $pesanan)
    {
        $this->milik($request, $pesanan);
        $pesanan->load(['customer', 'items', 'ulasan']);

        return view('penjual.pesanan.show', compact('pesanan'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $this->milik($request, $pesanan);

        $aksi = $request->input('aksi');

        if ($aksi === 'bayar' && $pesanan->status === 'menunggu_bayar') {
            if (! $pesanan->bukti_bayar) {
                return $this->kembali($pesanan, 'Pembeli belum mengunggah bukti bayar.');
            }
            $pesanan->update(['status' => 'dibayar']);
            $pesan = 'Pembayaran dikonfirmasi. Siap dikemas.';
        } elseif ($aksi === 'kemas' && $pesanan->status === 'dibayar') {
            $pesanan->update(['status' => 'dikemas']);
            $pesan = 'Pesanan ditandai dikemas.';
        } elseif ($aksi === 'kirim' && $pesanan->status === 'dikemas') {
            $data = $request->validate(['resi' => ['required', 'max:50']], ['resi.required' => 'Isi nomor resi.']);
            $pesanan->update(['status' => 'dikirim', 'resi' => $data['resi']]);
            $pesan = 'Pesanan dikirim. Pembeli bisa melacak dengan nomor resi.';
        } else {
            $pesan = 'Aksi tidak sesuai dengan status pesanan.';
        }

        return $this->kembali($pesanan, $pesan);
    }

    private function milik(Request $request, Pesanan $pesanan): void
    {
        abort_unless($pesanan->penjual_id === $request->user()->id, 403);
    }

    private function kembali(Pesanan $pesanan, string $pesan)
    {
        return redirect()->route('penjual.pesanan.show', $pesanan)->with('status', $pesan);
    }
}
