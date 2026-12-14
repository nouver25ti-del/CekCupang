<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun dan data demo berkata sandi lemah: jangan sampai terpasang di server sungguhan.
        if (app()->environment('production')) {
            $this->command?->warn('Seeder demo dilewati di produksi. Buat owner dengan: php artisan cekcupang:akun email --peran=owner');

            return;
        }

        $this->call([
            UserSeeder::class,
            IkanSeeder::class,
            PesananSeeder::class,
        ]);
    }
}
