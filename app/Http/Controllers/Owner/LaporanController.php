<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\PesananItem;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Laporan penjualan untuk owner: ringkasan, per admin, ikan terlaris, grafik, dan ekspor CSV. */
class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        $semua = Pesanan::whereBetween('created_at', [$dari, $sampai]);
        $selesai = (clone $semua)->where('status', 'selesai');

        $jumlahSelesai = (clone $selesai)->count();
        $omzet = (int) (clone $selesai)->sum('total');

        $ringkas = [
            'pesanan' => (clone $semua)->count(),
            'selesai' => $jumlahSelesai,
            'omzet'   => $omzet,
            'komisi'  => (int) round($omzet * DashboardController::KOMISI),
            'rata'    => $jumlahSelesai > 0 ? (int) round($omzet / $jumlahSelesai) : 0,
        ];

        $perStatus = (clone $semua)->select('status', DB::raw('COUNT(*) as jumlah'))->groupBy('status')->pluck('jumlah', 'status');

        $perAdmin = (clone $selesai)
            ->select('penjual_id', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(total) as omzet'))
            ->groupBy('penjual_id')->orderByDesc('omzet')->with('penjual')->get();

        $topIkan = PesananItem::query()
            ->join('pesanans', 'pesanans.id', '=', 'pesanan_items.pesanan_id')
            ->where('pesanans.status', 'selesai')
            ->whereBetween('pesanans.created_at', [$dari, $sampai])
            ->select('pesanan_items.nama', DB::raw('SUM(pesanan_items.jumlah) as terjual'), DB::raw('SUM(pesanan_items.harga * pesanan_items.jumlah) as pendapatan'))
            ->groupBy('pesanan_items.nama')->orderByDesc('terjual')->orderBy('pesanan_items.nama')->limit(10)->get();

        $grafik = $this->grafik($selesai->get(['created_at', 'total']), $dari, $sampai);

        $awal = Pesanan::min('created_at');
        $awal = $awal ? Carbon::parse($awal)->startOfDay() : now()->startOfDay();

        return view('owner.laporan.index', [
            'dari' => $dari, 'sampai' => $sampai, 'awal' => $awal,
            'ringkas' => $ringkas, 'perStatus' => $perStatus, 'perAdmin' => $perAdmin,
            'topIkan' => $topIkan, 'grafik' => $grafik,
        ]);
    }

    /** Unduh semua pesanan pada periode sebagai CSV (dibuka langsung di Excel atau Google Sheets). */
    public function ekspor(Request $request): StreamedResponse
    {
        [$dari, $sampai] = $this->periode($request);

        $nama = 'laporan-cekcupang-'.$dari->format('Ymd').'-'.$sampai->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($dari, $sampai) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca huruf UTF-8 dengan benar

            $baris = fn (array $kolom) => fputcsv($out, array_map([$this, 'aman'], $kolom), ';');

            $baris(['Kode', 'Tanggal', 'Pembeli', 'Email pembeli', 'Admin penjual', 'Ikan', 'Subtotal', 'Ongkir', 'Total', 'Komisi owner', 'Status', 'Kurir', 'Resi']);

            Pesanan::with(['customer', 'penjual', 'items'])
                ->whereBetween('created_at', [$dari, $sampai])
                ->orderBy('id')
                ->chunk(200, function ($pesanans) use ($baris) {
                    foreach ($pesanans as $p) {
                        $baris([
                            $p->kode,
                            $p->created_at->format('Y-m-d H:i'),
                            $p->customer->name,
                            $p->customer->email,
                            $p->penjual->name,
                            $p->items->map(fn ($i) => $i->nama.' x'.$i->jumlah)->join(', '),
                            $p->subtotal(),
                            $p->ongkir,
                            $p->total,
                            $p->status === 'selesai' ? (int) round($p->total * DashboardController::KOMISI) : 0,
                            $p->label(),
                            $p->kurir,
                            $p->resi,
                        ]);
                    }
                });

            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array{0: Carbon, 1: Carbon} awal hari dan akhir hari. Bawaan: 30 hari terakhir. */
    private function periode(Request $request): array
    {
        $data = $request->validate([
            'dari'   => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ], [
            'dari.date_format'      => 'Tanggal awal tidak valid.',
            'sampai.date_format'    => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $sampai = isset($data['sampai']) ? Carbon::parse($data['sampai']) : now();
        $dari = isset($data['dari']) ? Carbon::parse($data['dari']) : $sampai->copy()->subDays(29);

        return [$dari->startOfDay(), $sampai->endOfDay()];
    }

    /** Omzet pesanan selesai per hari (periode sampai 62 hari) atau per bulan. */
    private function grafik($pesanans, Carbon $dari, Carbon $sampai): array
    {
        $harian = $dari->diffInDays($sampai) <= 62;
        $format = $harian ? 'Y-m-d' : 'Y-m';

        $jumlah = [];
        foreach ($pesanans as $p) {
            $kunci = $p->created_at->format($format);
            $jumlah[$kunci] = ($jumlah[$kunci] ?? 0) + $p->total;
        }

        $titik = [];
        $periode = CarbonPeriod::create($harian ? $dari->copy()->startOfDay() : $dari->copy()->startOfMonth(), $harian ? '1 day' : '1 month', $sampai);
        foreach ($periode as $tgl) {
            $kunci = $tgl->format($format);
            $titik[] = ['label' => $harian ? $tgl->translatedFormat('d M') : $tgl->translatedFormat('M Y'), 'omzet' => (int) ($jumlah[$kunci] ?? 0)];
        }

        return $titik;
    }

    /** Cegah injeksi rumus spreadsheet: sel yang diawali = + - @ diberi tanda petik di depannya. */
    private function aman(mixed $nilai): mixed
    {
        if (is_string($nilai) && $nilai !== '' && in_array($nilai[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$nilai;
        }

        return $nilai;
    }
}
