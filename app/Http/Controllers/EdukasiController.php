<?php

namespace App\Http\Controllers;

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
            'jenis'     => config('edukasi.jenis'),
            'video'     => config('edukasi.video'),
            'penyakit'  => config('edukasi.penyakit'),
        ]);
    }
}
