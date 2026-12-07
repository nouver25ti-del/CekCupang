<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Sisi PELANGGAN: pesanan saya, bayar, terima, klaim, batal. */
class PesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanans = Pesanan::with(['penjual', 'items'])
            ->where('customer_id', $request->user()->id)
            ->latest()->get();

        return view('pesanan.index', compact('pesanans'));
    }

    public function show(Request $request, Pesanan $pesanan)
    {
        $this->milik($request, $pesanan);
        $pesanan->load(['penjual', 'items', 'ulasan']);

        return view('pesanan.show', compact('pesanan'));
    }

    public function bayar(Request $request, Pesanan $pesanan)
    {
        $this->milik($request, $pesanan);

        if ($pesanan->status !== 'menunggu_bayar') {
            return $this->kembali($pesanan, 'Pesanan ini tidak menunggu pembayaran.');
        }

        $request->validate(['bukti' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']], [
            'bukti.required' => 'Pilih foto bukti transfer.',
            'bukti.image'    => 'File harus berupa gambar.',
            'bukti.mimes'    => 'Format harus JPG, PNG, atau WebP.',
            'bukti.max'      => 'Ukuran maksimal 2 MB.',
            'bukti.uploaded' => 'Gagal mengunggah. Ukuran maksimal 2 MB.',
        ]);

        $file = $request->file('bukti');
        $nama = Str::random(20).'.'.$file->extension();
        $file->move(public_path('uploads/bukti'), $nama);

        if ($pesanan->bukti_bayar) {
            @unlink(public_path('uploads/bukti/'.basename($pesanan->bukti_bayar)));
        }

        $pesanan->update(['bukti_bayar' => $nama]);

        return $this->kembali($pesanan, 'Bukti terkirim. Penjual akan memverifikasi pembayaran.');
    }

    public function terima(Request $request, Pesanan $pesanan)
    {
        $this->milik($request, $pesanan);

        if ($pesanan->status !== 'dikirim') {
            return $this->kembali($pesanan, 'Pesanan belum dalam pengiriman.');
        }

        $pesanan->update(['status' => 'selesai']);

        return $this->kembali($pesanan, 'Terima kasih! Jangan lupa beri ulasan.');
    }

    public function klaim(Request $request, Pesanan $pesanan)
    {
        $this->milik($request, $pesanan);

        if (! $pesanan->bisaKlaim()) {
            return $this->kembali($pesanan, 'Klaim hanya bisa diajukan saat ikan dikirim atau 24 jam setelah selesai.');
        }

        $data = $request->validate(['catatan' => ['required', 'min:10', 'max:500']], [
            'catatan.required' => 'Jelaskan masalahnya.',
            'catatan.min'      => 'Jelaskan lebih rinci (minimal 10 karakter).',
        ]);

        $pesanan->update(['status' => 'klaim', 'catatan' => $data['catatan']]);

        return $this->kembali($pesanan, 'Klaim diajukan. Owner akan meninjau.');
    }

    public function batal(Request $request, Pesanan $pesanan)
    {
        $this->milik($request, $pesanan);

        $batal = DB::transaction(function () use ($pesanan) {
            $p = Pesanan::with('items')->lockForUpdate()->find($pesanan->id);

            if ($p->status !== 'menunggu_bayar') {
                return false;
            }

            foreach ($p->items as $item) {
                if ($item->listing_id) {
                    Listing::whereKey($item->listing_id)->increment('jumlah', $item->jumlah);
                }
            }
            $p->update(['status' => 'batal']);

            return true;
        });

        return $this->kembali($pesanan, $batal ? 'Pesanan dibatalkan dan stok dikembalikan.' : 'Pesanan yang sudah dibayar tidak bisa dibatalkan.');
    }

    private function milik(Request $request, Pesanan $pesanan): void
    {
        abort_unless($pesanan->customer_id === $request->user()->id, 403);
    }

    private function kembali(Pesanan $pesanan, string $pesan)
    {
        return redirect()->route('pesanan.show', $pesanan)->with('status', $pesan);
    }
}
