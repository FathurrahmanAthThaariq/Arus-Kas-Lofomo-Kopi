<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'owner@lofomokopi.com')->first();
        $staff = User::where('email', 'staff@lofomokopi.com')->first();

        if (!$owner || !$staff) {
            return;
        }

        // Ambil semua kategori income & expense yang ada
        $incomeCategories = Category::where('type', 'income')->orderBy('id')->get();
        $expenseCategories = Category::where('type', 'expense')->orderBy('id')->get();

        if ($incomeCategories->isEmpty() || $expenseCategories->isEmpty()) {
            return;
        }

        // Helper untuk ambil kategori berdasarkan nama (fallback ke kategori pertama jika tidak ketemu)
        $findCategory = function ($categories, string $name) {
            return $categories->firstWhere('name', $name) ?? $categories->first();
        };

        $penjualanKopi = $findCategory($incomeCategories, 'Penjualan Kopi');
        $penjualanMakanan = $findCategory($incomeCategories, 'Penjualan Makanan');
        $lainLainPendapatan = $findCategory($incomeCategories, 'Lain-lain Pendapatan');

        $bahanBaku = $findCategory($expenseCategories, 'Bahan Baku');
        $gajiKaryawan = $findCategory($expenseCategories, 'Gaji Karyawan');
        $listrikAir = $findCategory($expenseCategories, 'Listrik & Air');
        $sewaTempat = $findCategory($expenseCategories, 'Sewa Tempat');
        $operasional = $findCategory($expenseCategories, 'Operasional');

        // Buat data dummy untuk 30 hari terakhir
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dayOfWeek = now()->subDays($i)->dayOfWeek; // 0 = Minggu, 6 = Sabtu
            $isWeekend = in_array($dayOfWeek, [0, 6], true);

            // --- INCOME ---

            // Penjualan kopi harian, lebih tinggi saat weekend
            Transaction::updateOrCreate(
                [
                    'transaction_date' => $date,
                    'type' => 'income',
                    'category_id' => $penjualanKopi->id,
                    'description' => 'Penjualan kopi harian (dummy)',
                ],
                [
                    'amount' => $isWeekend
                        ? random_int(400000, 650000)
                        : random_int(180000, 350000),
                    'user_id' => $staff->id,
                ]
            );

            // Penjualan makanan harian
            Transaction::updateOrCreate(
                [
                    'transaction_date' => $date,
                    'type' => 'income',
                    'category_id' => $penjualanMakanan->id,
                    'description' => 'Penjualan makanan harian (dummy)',
                ],
                [
                    'amount' => $isWeekend
                        ? random_int(150000, 300000)
                        : random_int(80000, 180000),
                    'user_id' => $staff->id,
                ]
            );

            // Pendapatan lain-lain, hanya beberapa hari
            if ($i % 6 === 0) {
                Transaction::updateOrCreate(
                    [
                        'transaction_date' => $date,
                        'type' => 'income',
                        'category_id' => $lainLainPendapatan->id,
                        'description' => 'Pendapatan lain-lain, mis. titip jual produk (dummy)',
                    ],
                    [
                        'amount' => random_int(50000, 150000),
                        'user_id' => $owner->id,
                    ]
                );
            }

            // --- EXPENSE ---

            // Belanja bahan baku, hampir setiap hari
            if ($i % 2 === 0) {
                Transaction::updateOrCreate(
                    [
                        'transaction_date' => $date,
                        'type' => 'expense',
                        'category_id' => $bahanBaku->id,
                        'description' => 'Belanja bahan baku kopi & makanan (dummy)',
                    ],
                    [
                        'amount' => random_int(80000, 250000),
                        'user_id' => $staff->id,
                    ]
                );
            }

            // Gaji karyawan, setiap tanggal 1 dan 15 (disimulasikan tiap 15 hari)
            if ($i % 15 === 0) {
                Transaction::updateOrCreate(
                    [
                        'transaction_date' => $date,
                        'type' => 'expense',
                        'category_id' => $gajiKaryawan->id,
                        'description' => 'Pembayaran gaji karyawan (dummy)',
                    ],
                    [
                        'amount' => random_int(1500000, 2500000),
                        'user_id' => $owner->id,
                    ]
                );
            }

            // Listrik & air, mingguan
            if ($i % 7 === 0) {
                Transaction::updateOrCreate(
                    [
                        'transaction_date' => $date,
                        'type' => 'expense',
                        'category_id' => $listrikAir->id,
                        'description' => 'Pembayaran listrik & air (dummy)',
                    ],
                    [
                        'amount' => random_int(150000, 400000),
                        'user_id' => $owner->id,
                    ]
                );
            }

            // Sewa tempat, hanya sekali (awal bulan)
            if ($i === 29) {
                Transaction::updateOrCreate(
                    [
                        'transaction_date' => $date,
                        'type' => 'expense',
                        'category_id' => $sewaTempat->id,
                        'description' => 'Pembayaran sewa tempat bulanan (dummy)',
                    ],
                    [
                        'amount' => random_int(2000000, 4000000),
                        'user_id' => $owner->id,
                    ]
                );
            }

            // Operasional lainnya, acak setiap 4 hari
            if ($i % 4 === 0) {
                Transaction::updateOrCreate(
                    [
                        'transaction_date' => $date,
                        'type' => 'expense',
                        'category_id' => $operasional->id,
                        'description' => 'Biaya operasional lainnya (dummy)',
                    ],
                    [
                        'amount' => random_int(30000, 120000),
                        'user_id' => $staff->id,
                    ]
                );
            }
        }
    }
}