<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananItem extends Model
{
    protected $fillable = ['ikan_id', 'nama', 'harga', 'jumlah'];

    public function pesanan() { return $this->belongsTo(Pesanan::class); }
    public function ikan() { return $this->belongsTo(Ikan::class); }
}
