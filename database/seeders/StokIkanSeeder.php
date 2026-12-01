<?php

namespace Database\Seeders;

use App\Models\StokIkan;
use App\Models\User;
use Illuminate\Database\Seeder;

class StokIkanSeeder extends Seeder
{
    public function run(): void
    {
        $peternak = User::where('email', 'peternak@cekcupang.test')->firstOrFail();

        // kode, nama, jenis, warna, umur (bln), grade, harga dasar, stok
        $data = [
            ['CP-001', 'Plakat Blue Rim',      'Plakat',      'Biru',   3, 'B', 30000, 20],
            ['CP-002', 'Halfmoon Red Dragon',  'Halfmoon',    'Merah',  4, 'A', 60000, 12],
            ['CP-003', 'Crowntail Nemo',       'Crowntail',   'Kuning', 4, 'A', 45000, 0],
            ['CP-004', 'Giant Koi',            'Giant',       'Merah',  5, 'A', 100000, 8],
            ['CP-005', 'Plakat Black Samurai', 'Plakat',      'Hitam',  3, 'B', 40000, 15],
            ['CP-006', 'Double Tail Snow',     'Double Tail', 'Putih',  4, 'A', 75000, 6],
        ];

        foreach ($data as [$kode, $nama, $jenis, $warna, $umur, $grade, $harga, $stok]) {
            $row = StokIkan::firstOrNew(['kode' => $kode]);
            if (! $row->exists) {
                $row->fill(['nama' => $nama, 'jenis' => $jenis, 'warna' => $warna, 'umur_bulan' => $umur,
                    'grade' => $grade, 'harga_dasar' => $harga, 'stok' => $stok]);
                $row->peternak_id = $peternak->id;
                $row->save();
            }
        }
    }
}
