<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\Pesanan;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data contoh agar alur pesanan bisa langsung dicoba. Aman dijalankan ulang. */
class PesananSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'pelanggan@cekcupang.test')->firstOrFail();
        $penjual = User::where('email', 'penjual@cekcupang.test')->firstOrFail();
        $listings = Listing::with('stokIkan')->where('penjual_id', $penjual->id)->orderBy('id')->get();

        if ($listings->count() < 3) {
            return;
        }

        // kode, listing ke-, jumlah, status, resi
        $contoh = [
            ['CC-DEMO01', 0, 1, 'selesai', 'JN00811111'],
            ['CC-DEMO02', 1, 1, 'dikirim', 'JN00822222'],
            ['CC-DEMO03', 2, 1, 'menunggu_bayar', null],
        ];

        foreach ($contoh as [$kode, $i, $qty, $status, $resi]) {
            if (Pesanan::where('kode', $kode)->exists()) {
                continue;
            }

            $l = $listings[$i];
            $ongkir = Pesanan::KURIR['JNE'];

            $p = new Pesanan([
                'kode' => $kode, 'total' => $l->harga_jual * $qty + $ongkir, 'ongkir' => $ongkir,
                'status' => $status, 'alamat' => 'Jl. Sudirman No. 12, Pekanbaru, Riau 28111. HP 0812-0000-0000',
                'kurir' => 'JNE', 'resi' => $resi,
            ]);
            $p->customer_id = $customer->id;
            $p->penjual_id = $penjual->id;
            $p->save();

            $p->items()->create(['listing_id' => $l->id, 'nama' => $l->stokIkan->nama, 'harga' => $l->harga_jual, 'jumlah' => $qty]);
            $l->decrement('jumlah', min($qty, $l->jumlah));

            if ($status === 'selesai') {
                $u = new Ulasan(['rating' => 5, 'komentar' => 'Ikan sehat, warna sesuai foto, packing aman.']);
                $u->pesanan_id = $p->id;
                $u->customer_id = $customer->id;
                $u->penjual_id = $penjual->id;
                $u->save();
            }
        }
    }
}
