<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\StokIkan;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $penjual = User::where('email', 'penjual@cekcupang.test')->firstOrFail();

        // kode stok => [harga jual, jumlah yang diambil]
        $ambil = ['CP-001' => [35000, 10], 'CP-002' => [75000, 6], 'CP-004' => [120000, 4], 'CP-005' => [45000, 8]];

        foreach ($ambil as $kode => [$harga, $jumlah]) {
            $stok = StokIkan::where('kode', $kode)->first();

            // Seeder hanya membuat listing sekali, dan mengurangi stok peternak sebesar jumlahnya.
            if (! $stok || Listing::where('stok_ikan_id', $stok->id)->where('penjual_id', $penjual->id)->exists()) {
                continue;
            }

            $listing = new Listing(['harga_jual' => $harga, 'jumlah' => $jumlah, 'aktif' => true]);
            $listing->stok_ikan_id = $stok->id;
            $listing->penjual_id = $penjual->id;
            $listing->save();

            $stok->decrement('stok', $jumlah);
        }
    }
}
