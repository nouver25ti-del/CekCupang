<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Pesanan;
use App\Models\StokIkan;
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
            'penjual'  => User::where('role', User::ROLE_PENJUAL)->count(),
            'peternak' => User::where('role', User::ROLE_PETERNAK)->count(),
            'stok'     => (int) StokIkan::sum('stok'),
            'listing'  => Listing::where('aktif', true)->count(),
            'pesanan'  => Pesanan::count(),
            'klaim'    => Pesanan::where('status', 'klaim')->count(),
            'omzet'    => $omzet,
            'komisi'   => (int) round($omzet * self::KOMISI),
        ];

        $menunggu = User::where('status', User::STATUS_MENUNGGU)->latest()->get();

        return view('owner.dashboard', compact('ringkas', 'menunggu'));
    }
}
