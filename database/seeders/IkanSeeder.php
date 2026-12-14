<?php

namespace Database\Seeders;

use App\Models\Ikan;
use App\Models\User;
use Illuminate\Database\Seeder;

class IkanSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@cekcupang.test')->firstOrFail();

        // kode, nama, jenis, warna, umur (bln), grade, harga, stok, aktif
        $data = [
            ['CP-001', 'Plakat Blue Rim',      'Plakat',      'Biru',   3, 'B', 35000,  10, true],
            ['CP-002', 'Halfmoon Red Dragon',  'Halfmoon',    'Merah',  4, 'A', 75000,  6,  true],
            ['CP-003', 'Crowntail Nemo',       'Crowntail',   'Kuning', 4, 'A', 55000,  0,  true],
            ['CP-004', 'Giant Koi',            'Giant',       'Merah',  5, 'A', 120000, 4,  true],
            ['CP-005', 'Plakat Black Samurai', 'Plakat',      'Hitam',  3, 'B', 45000,  8,  true],
            ['CP-006', 'Double Tail Snow',     'Double Tail', 'Putih',  4, 'A', 90000,  2,  false],
        ];

        foreach ($data as [$kode, $nama, $jenis, $warna, $umur, $grade, $harga, $stok, $aktif]) {
            $ikan = Ikan::firstOrNew(['kode' => $kode]);

            if (! $ikan->exists) {
                $ikan->fill(['nama' => $nama, 'jenis' => $jenis, 'warna' => $warna, 'umur_bulan' => $umur,
                    'grade' => $grade, 'harga' => $harga, 'stok' => $stok, 'aktif' => $aktif]);
                $ikan->admin_id = $admin->id;
                $ikan->save();
            }
        }
    }
}
