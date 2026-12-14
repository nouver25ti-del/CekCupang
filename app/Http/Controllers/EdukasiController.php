<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

/**
 * Halaman EDUKASI (publik): panduan merawat, jenis-jenis cupang, dan video.
 * Seluruh isinya diatur di config/edukasi.php, jadi cukup edit satu file itu.
 */
class EdukasiController extends Controller
{
    public function index()
    {
        return view('edukasi.index', [
            'angka'     => config('edukasi.angka'),
            'perawatan' => config('edukasi.perawatan'),
            'jenis'     => collect(config('edukasi.jenis'))->map(fn ($j) => $j + ['foto_url' => $this->fotoJenis($j)])->all(),
            'video'     => config('edukasi.video'),
            'penyakit'  => config('edukasi.penyakit'),
        ]);
    }

    /**
     * Foto asli tiap jenis. Cukup taruh file di public/images/jenis/ dengan nama jenisnya
     * (plakat.jpg, halfmoon.jpg, crowntail.jpg, giant.jpg, double-tail.jpg; boleh jpg, jpeg, png, atau webp),
     * atau tulis nama file bebas di kunci 'foto' pada config/edukasi.php.
     * Kalau belum ada foto, kartu memakai ilustrasi bawaan.
     */
    private function fotoJenis(array $jenis): ?string
    {
        $kandidat = [];

        if (! empty($jenis['foto'])) {
            $kandidat[] = 'images/jenis/'.basename($jenis['foto']);
        }

        $slug = Str::slug($jenis['nama']);
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $kandidat[] = "images/jenis/{$slug}.{$ext}";
        }

        foreach ($kandidat as $path) {
            if (is_file(public_path($path))) {
                return asset($path).'?v='.filemtime(public_path($path)); // ganti foto langsung terbaca browser
            }
        }

        return null;
    }
}
