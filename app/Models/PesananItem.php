<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananItem extends Model
{
    protected $fillable = ['listing_id', 'nama', 'harga', 'jumlah'];

    public function pesanan() { return $this->belongsTo(Pesanan::class); }
}
