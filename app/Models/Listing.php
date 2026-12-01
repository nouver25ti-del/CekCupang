<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Barang dagangan PENJUAL yang tampil di toko (diambil dari stok peternak). */
class Listing extends Model
{
    protected $fillable = ['harga_jual', 'jumlah', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function stokIkan() { return $this->belongsTo(StokIkan::class); }
    public function penjual() { return $this->belongsTo(User::class, 'penjual_id'); }
}
