<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /* ---------- Pelanggan ---------- */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        return $this->masuk($request, [User::ROLE_CUSTOMER], 'Akun staf masuk lewat halaman login staf.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'max:100'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
            'sebagai'  => ['required', Rule::in([User::ROLE_CUSTOMER, User::ROLE_PENJUAL, User::ROLE_PETERNAK])],
        ], [
            'name.required'      => 'Isi nama lengkap.',
            'email.required'     => 'Isi email.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.required'  => 'Isi kata sandi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // Peran hanya dari daftar putih di atas. Owner TIDAK bisa didaftarkan lewat form (dibuat via seeder).
        $user = new User(collect($data)->only(['name', 'email', 'password'])->all());
        $user->role = $data['sebagai'];
        $user->status = $data['sebagai'] === User::ROLE_CUSTOMER ? User::STATUS_AKTIF : User::STATUS_MENUNGGU;
        $user->save();

        // Penjual dan peternak menunggu verifikasi owner.
        if ($user->status === User::STATUS_MENUNGGU) {
            return redirect()->route('staff.login')
                ->with('status', 'Pendaftaran diterima. Akun Anda akan aktif setelah diverifikasi owner.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('katalog.index')->with('status', 'Akun berhasil dibuat. Selamat berbelanja!');
    }

    /* ---------- Staf (owner, penjual, peternak) ---------- */

    public function showStaffLogin()
    {
        return view('auth.staff-login');
    }

    public function staffLogin(Request $request)
    {
        return $this->masuk($request, User::ROLES_STAF, 'Akun pelanggan masuk lewat halaman login pelanggan.');
    }

    /* ---------- Keluar ---------- */

    public function logout(Request $request)
    {
        $staf = in_array($request->user()?->role, User::ROLES_STAF, true);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect($staf ? route('staff.login') : route('katalog.index'));
    }

    /* ---------- Proses login bersama ---------- */

    private function masuk(Request $request, array $perans, string $pesanSalahHalaman)
    {
        $cred = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Isi email.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Isi kata sandi.',
        ]);

        $kunci = Str::lower($cred['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."])
                ->onlyInput('email');
        }

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            RateLimiter::hit($kunci);

            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        $user = Auth::user();
        $pesan = null;

        if (! in_array($user->role, $perans, true)) {
            $pesan = $pesanSalahHalaman;
        } elseif ($user->status === User::STATUS_MENUNGGU) {
            $pesan = 'Akun Anda masih menunggu verifikasi owner.';
        } elseif ($user->status === User::STATUS_BLOKIR) {
            $pesan = 'Akun Anda diblokir. Hubungi owner.';
        }

        if ($pesan) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => $pesan])->onlyInput('email');
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();

        return redirect()->intended($user->homeUrl());
    }
}
