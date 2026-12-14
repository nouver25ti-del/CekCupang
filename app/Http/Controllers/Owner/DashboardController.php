<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Ikan;
use App\Models\Pesanan;
use App\Models\User;

class DashboardController extends Controller
{
    /** Komisi platform dari pesanan yang selesai. */
    public const KOMISI = 0.10;

    public function index()
    {
        $omzet = (int) Pesanan::where('status', 'selesai')->sum('total');

        $ringkas = [
            'pengguna' => User::count(),
            'admin'    => User::where('role', User::ROLE_ADMIN)->count(),
            'ikan'     => Ikan::where('aktif', true)->count(),
            'stok'     => (int) Ikan::sum('stok'),
            'pesanan'  => Pesanan::count(),
            'klaim'    => Pesanan::where('status', 'klaim')->count(),
            'omzet'    => $omzet,
            'komisi'   => (int) round($omzet * self::KOMISI),
        ];

        $menunggu = User::where('status', User::STATUS_MENUNGGU)->latest()->get();

        return view('owner.dashboard', compact('ringkas', 'menunggu'));
    }
}
