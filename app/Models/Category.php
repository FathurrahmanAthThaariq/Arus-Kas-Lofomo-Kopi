<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model Category untuk mengelompokkan transaksi
// Contoh: Penjualan Kopi, Listrik, Gaji, dll
class Category extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi saat create/update
    protected $fillable = [
        'name',        // Nama kategori
        'type',        // Tipe: income (masuk) atau expense (keluar)
        'description', // Deskripsi opsional
    ];

    // Relasi ke transaksi: 1 kategori dipakai banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
