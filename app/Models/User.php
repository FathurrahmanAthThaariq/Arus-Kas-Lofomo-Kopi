<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Model User untuk sistem login dan otorisasi
// Ada 2 role: owner (akses penuh) dan staff (akses terbatas)
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Konstanta untuk role user
    public const ROLE_OWNER = 'owner';
    public const ROLE_STAFF = 'staff';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Cek apakah user adalah owner (pemilik usaha)
    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    // Relasi ke transaksi: 1 user punya banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
