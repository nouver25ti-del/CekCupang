<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\StokIkan;

class DashboardController extends Controller
{
    public function index()
    {
        $listings = auth()->user()->listings();

        $ringkas = [
            'listing' => (clone $listings)->where('aktif', true)->count(),
            'jumlah'  => (int) (clone $listings)->sum('jumlah'),
            'tersedia' => (int) StokIkan::sum('stok'),
        ];

        $terbaru = (clone $listings)->with('stokIkan')->latest()->take(5)->get();

        return view('penjual.dashboard', compact('ringkas', 'terbaru'));
    }
}
