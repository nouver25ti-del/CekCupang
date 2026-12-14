<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * Membuat atau memperbarui akun owner/admin dengan kata sandi pilihan sendiri.
 * Dipakai di server sungguhan, sebagai pengganti seeder demo yang berkata sandi lemah.
 *
 *   php artisan cekcupang:akun owner@tokoanda.com --nama="Nama Owner" --peran=owner
 */
class BuatAkun extends Command
{
    protected $signature = 'cekcupang:akun {email : Email akun} {--nama= : Nama lengkap} {--peran=owner : owner atau admin}';

    protected $description = 'Buat atau perbarui akun owner/admin dengan kata sandi yang Anda ketik sendiri';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $peran = (string) $this->option('peran');

        $cek = Validator::make(['email' => $email, 'peran' => $peran], [
            'email' => ['required', 'email', 'max:255'],
            'peran' => ['in:owner,admin'],
        ], ['peran.in' => 'Peran harus owner atau admin.']);

        if ($cek->fails()) {
            $this->error($cek->errors()->first());

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);

        if ($user->exists && ! $this->confirm("Akun {$email} sudah ada. Ubah nama, peran, dan kata sandinya?")) {
            $this->info('Dibatalkan, tidak ada yang diubah.');

            return self::SUCCESS;
        }

        $nama = $this->option('nama') ?: $this->ask('Nama lengkap', $user->name ?: null);
        $sandi = (string) $this->secret('Kata sandi (minimal 8 karakter)');

        if (strlen($sandi) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        if ($sandi !== (string) $this->secret('Ulangi kata sandi')) {
            $this->error('Kata sandi tidak sama.');

            return self::FAILURE;
        }

        $user->name = $nama;
        $user->password = $sandi; // di-hash otomatis oleh cast 'hashed'
        $user->role = $peran;
        $user->status = User::STATUS_AKTIF;
        $user->save();

        $this->info("Akun {$peran} {$email} siap dipakai. Masuk lewat /login.");

        return self::SUCCESS;
    }
}
