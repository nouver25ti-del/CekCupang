<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ikan;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = auth()->user();
        $ikans = $admin->ikans();
        $pesanans = Pesanan::where('penjual_id', $admin->id);

        $ringkas = [
            'perlu'    => (clone $pesanans)->whereIn('status', ['menunggu_bayar', 'dibayar', 'dikemas'])->count(),
            'aktif'    => (clone $ikans)->where('aktif', true)->count(),
            'stok'     => (int) (clone $ikans)->sum('stok'),
            'menipis'  => (clone $ikans)->where('stok', '<=', Ikan::STOK_MENIPIS)->count(),
            'omzet'    => (int) (clone $pesanans)->where('status', 'selesai')->sum('total'),
        ];

        $terbaru = (clone $pesanans)->with(['customer', 'items'])->latest()->take(5)->get();
        $restock = (clone $ikans)->where('stok', '<=', Ikan::STOK_MENIPIS)->orderBy('stok')->take(5)->get();

        return view('admin.dashboard', compact('ringkas', 'terbaru', 'restock'));
    }
}
