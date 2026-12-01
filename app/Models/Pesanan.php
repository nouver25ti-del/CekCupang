<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Dipakai penuh di Tahap 3 (checkout dan alur pesanan). */
class Pesanan extends Model
{
    public const STATUS = ['menunggu_bayar', 'dibayar', 'dikemas', 'dikirim', 'selesai', 'klaim', 'batal'];

    protected $fillable = ['kode', 'total', 'status', 'alamat', 'kurir', 'resi'];

    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function penjual() { return $this->belongsTo(User::class, 'penjual_id'); }
    public function items() { return $this->hasMany(PesananItem::class); }
}
