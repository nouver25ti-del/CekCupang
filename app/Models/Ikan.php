<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Ikan yang dijual. Dikelola admin: data ikan, harga, stok, dan tampil di toko. */
class Ikan extends Model
{
    public const JENIS = ['Plakat', 'Halfmoon', 'Crowntail', 'Giant', 'Double Tail'];
    public const GRADE = ['A', 'B', 'C'];

    /** Stok di bawah atau sama dengan angka ini dianggap menipis. */
    public const STOK_MENIPIS = 3;

    /** Warna => [ekor/sirip, badan, sirip kecil] untuk ilustrasi ikan (palet logo). */
    public const WARNA = [
        'Merah'  => ['#cf1d25', '#0b1330', '#2c4a9a'],
        'Biru'   => ['#2c4a9a', '#0b1330', '#cf1d25'],
        'Hitam'  => ['#0b1330', '#cf1d25', '#2c4a9a'],
        'Kuning' => ['#f5a623', '#0b1330', '#cf1d25'],
        'Putih'  => ['#cfd6ea', '#2c4a9a', '#cf1d25'],
        'Ungu'   => ['#6a3fd1', '#0b1330', '#cf1d25'],
    ];

    protected $table = 'ikans';

    protected $fillable = ['kode', 'nama', 'jenis', 'warna', 'umur_bulan', 'grade', 'harga', 'stok', 'aktif', 'gambar'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function admin() { return $this->belongsTo(User::class, 'admin_id'); }
    public function pesananItems() { return $this->hasMany(PesananItem::class); }
}
