<?php

namespace Database\Seeders;

use App\Models\Ikan;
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
        $admin = User::where('email', 'admin@cekcupang.test')->firstOrFail();
        $ikans = Ikan::where('admin_id', $admin->id)->where('aktif', true)->where('stok', '>', 0)->orderBy('id')->get();

        if ($ikans->count() < 3) {
            return;
        }

        // kode, ikan ke-, jumlah, status, resi
        $contoh = [
            ['CC-DEMO01', 0, 1, 'selesai', 'JN00811111'],
            ['CC-DEMO02', 1, 1, 'dikirim', 'JN00822222'],
            ['CC-DEMO03', 2, 1, 'menunggu_bayar', null],
        ];

        foreach ($contoh as [$kode, $i, $qty, $status, $resi]) {
            if (Pesanan::where('kode', $kode)->exists()) {
                continue;
            }

            $ikan = $ikans[$i];
            $ongkir = Pesanan::KURIR['JNE'];

            $p = new Pesanan([
                'kode' => $kode, 'total' => $ikan->harga * $qty + $ongkir, 'ongkir' => $ongkir,
                'status' => $status, 'alamat' => 'Jl. Sudirman No. 12, Pekanbaru, Riau 28111. HP 0812-0000-0000',
                'kurir' => 'JNE', 'resi' => $resi,
            ]);
            $p->customer_id = $customer->id;
            $p->penjual_id = $admin->id; // kolom lama; isinya admin yang menjual
            $p->save();

            $p->items()->create(['ikan_id' => $ikan->id, 'nama' => $ikan->nama, 'harga' => $ikan->harga, 'jumlah' => $qty]);
            $ikan->decrement('stok', min($qty, $ikan->stok));

            if ($status === 'selesai') {
                $u = new Ulasan(['rating' => 5, 'komentar' => 'Ikan sehat, warna sesuai foto, packing aman.']);
                $u->pesanan_id = $p->id;
                $u->customer_id = $customer->id;
                $u->penjual_id = $admin->id;
                $u->save();
            }
        }
    }
}
