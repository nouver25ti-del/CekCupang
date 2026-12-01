<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Stok ikan milik PETERNAK. Penjual mengambil stok ini untuk dijadikan listing. */
class StokIkan extends Model
{
    public const JENIS = ['Plakat', 'Halfmoon', 'Crowntail', 'Giant', 'Double Tail'];
    public const GRADE = ['A', 'B', 'C'];

    /** Warna => [ekor/sirip, badan, sirip kecil] untuk ilustrasi ikan (palet logo). */
    public const WARNA = [
        'Merah'  => ['#cf1d25', '#0b1330', '#2c4a9a'],
        'Biru'   => ['#2c4a9a', '#0b1330', '#cf1d25'],
        'Hitam'  => ['#0b1330', '#cf1d25', '#2c4a9a'],
        'Kuning' => ['#f5a623', '#0b1330', '#cf1d25'],
        'Putih'  => ['#cfd6ea', '#2c4a9a', '#cf1d25'],
        'Ungu'   => ['#6a3fd1', '#0b1330', '#cf1d25'],
    ];

    protected $table = 'stok_ikans';

    protected $fillable = ['kode', 'nama', 'jenis', 'warna', 'umur_bulan', 'grade', 'harga_dasar', 'stok', 'gambar'];

    public function peternak() { return $this->belongsTo(User::class, 'peternak_id'); }
    public function listings() { return $this->hasMany(Listing::class); }
}
