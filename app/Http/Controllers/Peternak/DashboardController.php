<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $stoks = auth()->user()->stokIkans();

        $ringkas = [
            'jenis' => (clone $stoks)->count(),
            'stok'  => (int) (clone $stoks)->sum('stok'),
            'habis' => (clone $stoks)->where('stok', 0)->count(),
        ];

        $terbaru = (clone $stoks)->latest()->take(5)->get();

        return view('peternak.dashboard', compact('ringkas', 'terbaru'));
    }
}
