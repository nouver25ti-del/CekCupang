<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $fillable = ['rating', 'komentar'];

    public function pesanan() { return $this->belongsTo(Pesanan::class); }
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
}
