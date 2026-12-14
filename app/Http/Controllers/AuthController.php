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
    /* ---------- Login satu pintu (semua peran) ---------- */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        return $this->masuk($request);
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
        ], [
            'name.required'      => 'Isi nama lengkap.',
            'email.required'     => 'Isi email.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.required'  => 'Isi kata sandi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // Pendaftaran publik HANYA untuk pelanggan. Akun admin dan owner dibuat oleh owner.
        $user = new User(collect($data)->only(['name', 'email', 'password'])->all());
        $user->role = User::ROLE_CUSTOMER;
        $user->status = User::STATUS_AKTIF;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('katalog.index')->with('status', 'Akun berhasil dibuat. Selamat berbelanja!');
    }

    /* ---------- Keluar ---------- */

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('katalog.index');
    }

    /* ---------- Proses login bersama ---------- */

    /**
     * Satu proses login untuk semua peran. Tujuan setelah masuk ditentukan oleh peran akun
     * (owner dan admin ke panelnya, customer ke toko), jadi pembedanya hanya email.
     */
    private function masuk(Request $request)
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

        if ($user->status === User::STATUS_MENUNGGU) {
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

        // Staf selalu diarahkan ke panelnya; pelanggan boleh kembali ke halaman yang tadi dituju.
        return $user->role === User::ROLE_CUSTOMER
            ? redirect()->intended($user->homeUrl())
            : redirect($user->homeUrl());
    }
}
