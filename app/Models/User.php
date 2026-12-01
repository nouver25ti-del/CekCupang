<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_OWNER = 'owner';
    public const ROLE_PENJUAL = 'penjual';
    public const ROLE_PETERNAK = 'peternak';
    public const ROLE_CUSTOMER = 'customer';

    public const ROLES = [self::ROLE_OWNER, self::ROLE_PENJUAL, self::ROLE_PETERNAK, self::ROLE_CUSTOMER];
    public const ROLES_STAF = [self::ROLE_OWNER, self::ROLE_PENJUAL, self::ROLE_PETERNAK];

    public const STATUS_AKTIF = 'aktif';
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_BLOKIR = 'blokir';
    public const STATUSES = [self::STATUS_AKTIF, self::STATUS_MENUNGGU, self::STATUS_BLOKIR];

    /**
     * 'role' dan 'status' sengaja TIDAK ada di $fillable supaya tidak bisa
     * diisi dari form publik (mencegah pembeli mendaftar sebagai owner).
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'email', 'password'];

    /** @var list<string> */
    protected $hidden = ['password', 'remember_token'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isOwner(): bool { return $this->role === self::ROLE_OWNER; }
    public function isAktif(): bool { return $this->status === self::STATUS_AKTIF; }

    /** Halaman utama sesuai peran. */
    public function homeUrl(): string
    {
        return match ($this->role) {
            self::ROLE_OWNER => route('owner.dashboard'),
            self::ROLE_PENJUAL => route('penjual.dashboard'),
            self::ROLE_PETERNAK => route('peternak.dashboard'),
            default => route('katalog.index'),
        };
    }

    public function stokIkans() { return $this->hasMany(StokIkan::class, 'peternak_id'); }
    public function listings() { return $this->hasMany(Listing::class, 'penjual_id'); }
}
