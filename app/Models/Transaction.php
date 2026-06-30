<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model Transaction untuk mencatat pemasukan dan pengeluaran
class Transaction extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi saat create/update
    protected $fillable = [
        'transaction_date', // Tanggal transaksi
        'type',            // Tipe: income (masuk) atau expense (keluar)
        'amount',          // Jumlah uang
        'description',     // Keterangan transaksi
        'category_id',     // ID kategori
        'user_id',         // ID user yang buat transaksi
    ];

    // Casting tipe data otomatis
    protected $casts = [
        'transaction_date' => 'date',      // Otomatis jadi Carbon date
        'amount' => 'decimal:2',           // Format 2 desimal untuk rupiah
    ];

    // Relasi ke kategori: setiap transaksi punya 1 kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke user: setiap transaksi dibuat oleh 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
