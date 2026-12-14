<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Satu pesanan = satu admin penjual (kolom penjual_id). Alur: menunggu_bayar > dibayar > dikemas > dikirim > selesai. */
class Pesanan extends Model
{
    public const ALUR = ['menunggu_bayar', 'dibayar', 'dikemas', 'dikirim', 'selesai'];

    public const LABEL = [
        'menunggu_bayar' => 'Menunggu bayar',
        'dibayar'        => 'Dibayar',
        'dikemas'        => 'Dikemas',
        'dikirim'        => 'Dikirim',
        'selesai'        => 'Selesai',
        'klaim'          => 'Klaim',
        'batal'          => 'Dibatalkan',
    ];

    /** Kurir => ongkir per pesanan (rupiah). */
    public const KURIR = ['JNE' => 25000, 'J&T' => 22000, 'SiCepat' => 20000];

    protected $fillable = ['kode', 'total', 'ongkir', 'status', 'alamat', 'kurir', 'resi', 'bukti_bayar', 'catatan'];

    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function penjual() { return $this->belongsTo(User::class, 'penjual_id'); }
    public function items() { return $this->hasMany(PesananItem::class); }
    public function ulasan() { return $this->hasOne(Ulasan::class); }

    public function label(): string
    {
        return self::LABEL[$this->status] ?? $this->status;
    }

    public function kelas(): string
    {
        return match ($this->status) {
            'dibayar', 'dikemas', 'dikirim', 'selesai' => 'ok',
            'klaim', 'batal' => 'rd',
            default => '',
        };
    }

    /** Posisi di alur normal, -1 untuk klaim/batal. */
    public function langkah(): int
    {
        $i = array_search($this->status, self::ALUR, true);

        return $i === false ? -1 : $i;
    }

    public function subtotal(): int
    {
        return $this->total - $this->ongkir;
    }

    /** Pembeli boleh mengajukan klaim saat ikan dikirim, atau 24 jam setelah selesai. */
    public function bisaKlaim(): bool
    {
        return $this->status === 'dikirim'
            || ($this->status === 'selesai' && $this->updated_at->gt(now()->subDay()));
    }
}
