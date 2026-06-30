<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Menampilkan halaman dashboard dengan ringkasan keuangan
    // Catatan: dashboard tidak memiliki filter tanggal (sesuai arahan dosen pembimbing).
    // Filter tanggal hanya tersedia di halaman Laporan (ReportController).
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Query dasar untuk transaksi
        $query = Transaction::query();

        // Filter transaksi berdasarkan role user
        if (!($user instanceof User && $user->isOwner())) {
            // Staff hanya bisa melihat transaksi mereka sendiri
            $query->where('user_id', Auth::id());
        }

        // Hitung total pemasukan (income) dari semua transaksi
        $totalIncome = (clone $query)->where('type', 'income')->sum('amount');

        // Hitung total pengeluaran (expense) dari semua transaksi
        $totalExpense = (clone $query)->where('type', 'expense')->sum('amount');

        // Hitung saldo bersih (pemasukan - pengeluaran)
        $balance = $totalIncome - $totalExpense;

        // Ambil 10 transaksi terbaru dengan relasi category dan user
        $latestTransactions = (clone $query)
            ->with(['category', 'user']) // Eager load untuk menghindari N+1 query
            ->orderByDesc('transaction_date') // Urutkan dari tanggal terbaru
            ->orderByDesc('id') // Jika tanggal sama, urutkan dari ID terbesar
            ->limit(10) // Batasi hanya 10 transaksi
            ->get();

        // Agregasi pengeluaran per kategori untuk pie chart
        $expenseByCategory = (clone $query)
            ->where('transactions.type', 'expense')
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->selectRaw('categories.name as category_name')
            ->selectRaw('SUM(transactions.amount) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Agregasi pemasukan per kategori untuk pie chart
        $incomeByCategory = (clone $query)
            ->where('transactions.type', 'income')
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->selectRaw('categories.name as category_name')
            ->selectRaw('SUM(transactions.amount) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Format data untuk pie chart pengeluaran per kategori
        $expenseCategoryLabels = $expenseByCategory->pluck('category_name');
        $expenseCategoryTotals = $expenseByCategory->pluck('total')->map(fn($v) => (float) $v);

        // Format data untuk pie chart pemasukan per kategori
        $incomeCategoryLabels = $incomeByCategory->pluck('category_name');
        $incomeCategoryTotals = $incomeByCategory->pluck('total')->map(fn($v) => (float) $v);

        // Query terpisah untuk data tren arus kas (selalu 7 hari terakhir)
        $chartQuery = Transaction::query();

        // Filter hak akses untuk chart
        if (!($user instanceof User && $user->isOwner())) {
            // Staff hanya bisa melihat chart transaksi mereka sendiri
            $chartQuery->where('user_id', Auth::id());
        }

        // Tampilkan 7 hari terakhir (termasuk hari ini)
        $chartQuery->whereDate('transaction_date', '>=', now()->subDays(6));

        // Agregasi data per tanggal untuk chart
        $chartRows = $chartQuery
            ->selectRaw('transaction_date') // Group by tanggal
            ->selectRaw("SUM(CASE WHEN type='income' THEN amount ELSE 0 END) as total_income") // Total pemasukan per tanggal
            ->selectRaw("SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) as total_expense") // Total pengeluaran per tanggal
            ->groupBy('transaction_date') // Kelompokkan berdasarkan tanggal
            ->orderBy('transaction_date') // Urutkan berdasarkan tanggal
            ->get();

        // Format data untuk chart JavaScript (Chart.js)
        $chartLabels = $chartRows->pluck('transaction_date')
            ->map(fn($d) => Carbon::parse($d)->format('d/m/Y')); // Label tanggal tanpa waktu
        $chartIncome = $chartRows->pluck('total_income')->map(fn($v) => (float) $v); // Data pemasukan
        $chartExpense = $chartRows->pluck('total_expense')->map(fn($v) => (float) $v); // Data pengeluaran

        // Return view dengan semua data yang diperlukan
        return view('dashboard.index', [
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'latestTransactions' => $latestTransactions,
            'chartLabels' => $chartLabels,
            'chartIncome' => $chartIncome,
            'chartExpense' => $chartExpense,
            'expenseCategoryLabels' => $expenseCategoryLabels,
            'expenseCategoryTotals' => $expenseCategoryTotals,
            'incomeCategoryLabels' => $incomeCategoryLabels,
            'incomeCategoryTotals' => $incomeCategoryTotals,
        ]);
    }
}