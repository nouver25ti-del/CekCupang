<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Pakai: ->middleware('role:owner') atau ->middleware('role:penjual,peternak').
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Akun yang diblokir atau belum diverifikasi tidak boleh lanjut.
        if (! $user->isAktif()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('staff.login')
                ->withErrors(['email' => 'Akun Anda belum aktif atau diblokir.']);
        }

        if (! in_array($user->role, $roles, true)) {
            return redirect($user->homeUrl())
                ->with('status', 'Anda tidak punya akses ke halaman itu.');
        }

        return $next($request);
    }
}
