<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // GANTI kata sandi ini sebelum aplikasi dipakai di server sungguhan.
        $akun = [
            ['Owner CekCupang',  'owner@cekcupang.test',     User::ROLE_OWNER,    'owner12345'],
            ['Rizky Penjual',    'penjual@cekcupang.test',   User::ROLE_PENJUAL,  'penjual123'],
            ['Pak Harun',        'peternak@cekcupang.test',  User::ROLE_PETERNAK, 'peternak123'],
            ['Pelanggan Demo',   'pelanggan@cekcupang.test', User::ROLE_CUSTOMER, 'pelanggan123'],
        ];

        foreach ($akun as [$name, $email, $role, $password]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->name = $name;
            $user->password = $password; // di-hash otomatis oleh cast 'hashed'
            $user->role = $role;
            $user->status = User::STATUS_AKTIF;
            $user->save();
        }
    }
}
