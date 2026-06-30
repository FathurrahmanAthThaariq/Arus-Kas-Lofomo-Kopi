<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    // Daftar periode yang valid untuk laporan
    private const VALID_PERIODS = ['daily', 'weekly', 'monthly'];
    
    // Periode default jika tidak ada yang dipilih
    private const DEFAULT_PERIOD = 'daily';

    // Menampilkan laporan arus kas dengan berbagai periode
    public function cashflow(Request $request): View
    {
        // Ambil dan validasi periode yang dipilih
        $period = $this->getValidPeriod($request->input('period', self::DEFAULT_PERIOD));
        
        // Ambil filter tanggal dari request
        $start = $request->date('start_date');
        $end = $request->date('end_date');
        $user = Auth::user();

        // Query dasar untuk transaksi
        $baseQuery = Transaction::query();

        // Filter berdasarkan role user
        if (!($user instanceof User && $user->isOwner())) {
            // Staff hanya bisa melihat laporan transaksi mereka sendiri
            $baseQuery->where('user_id', Auth::id());
        }

        // Filter berdasarkan tanggal mulai jika ada
        if ($start) {
            $baseQuery->whereDate('transaction_date', '>=', $start);
        }

        // Filter berdasarkan tanggal akhir jika ada
        if ($end) {
            $baseQuery->whereDate('transaction_date', '<=', $end);
        }

        // Hitung total pemasukan dari semua transaksi yang difilter
        $totalIncome = (clone $baseQuery)->where('type', 'income')->sum('amount');
        
        // Hitung total pengeluaran dari semua transaksi yang difilter
        $totalExpense = (clone $baseQuery)->where('type', 'expense')->sum('amount');
        
        // Hitung saldo keseluruhan (pemasukan - pengeluaran)
        $balance = $totalIncome - $totalExpense;

        // Tentukan cara grouping SQL berdasarkan periode yang dipilih
        $groupSelect = $this->getGroupSelect($period);

        // Query data terkelompok berdasarkan periode
        $rows = (clone $baseQuery)
            ->selectRaw("{$groupSelect} as period_key") // Key untuk periode (tanggal/minggu/bulan)
            ->selectRaw("SUM(CASE WHEN type='income' THEN amount ELSE 0 END) as total_income") // Total pemasukan per periode
            ->selectRaw("SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) as total_expense") // Total pengeluaran per periode
            ->groupBy(DB::raw($groupSelect)) // Kelompokkan berdasarkan periode
            ->orderBy('period_key') // Urutkan berdasarkan periode
            ->get();

        // Format data untuk ditampilkan di view (dipakai untuk chart, semua periode)
        $reportRows = $rows->map(fn($row) => [
            'label' => $this->formatPeriodLabel($row->period_key, $period), // Format label yang user-friendly
            'income' => (float) $row->total_income, // Total pemasukan
            'expense' => (float) $row->total_expense, // Total pengeluaran
            'balance' => (float) $row->total_income - (float) $row->total_expense, // Saldo per periode
        ]);

        // Pagination manual untuk tabel (10 baris per halaman)
        // Chart tetap menggunakan $reportRows penuh, tabel menggunakan hasil paginasi ini.
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pagedRows = $reportRows
            ->slice(($currentPage - 1) * $perPage, $perPage)
            ->values();

        $reportRowsPaginated = new LengthAwarePaginator(
            $pagedRows,
            $reportRows->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // Return view dengan semua data yang diperlukan
        return view('reports.cashflow', [
            'period' => $period,
            'startDate' => $request->input('start_date'),
            'endDate' => $request->input('end_date'),
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'reportRows' => $reportRows,
            'reportRowsPaginated' => $reportRowsPaginated,
        ]);
    }

    // Validasi dan kembalikan periode yang valid
    private function getValidPeriod(string $period): string
    {
        // Cek apakah periode yang diminta valid
        return in_array($period, self::VALID_PERIODS, true) ? $period : self::DEFAULT_PERIOD;
    }

    // Mendapatkan SQL grouping berdasarkan periode
    private function getGroupSelect(string $period): string
    {
        return match ($period) {
            // Mingguan: group by tahun dan minggu (mode 3 = ISO week)
            'weekly' => "YEARWEEK(transaction_date, 3)",
            
            // Bulanan: group by tahun-bulan (format YYYY-MM)
            'monthly' => "DATE_FORMAT(transaction_date, '%Y-%m')",
            
            // Harian: group by tanggal langsung
            default => 'transaction_date',
        };
    }

    // Format label periode agar mudah dibaca
    private function formatPeriodLabel(string $key, string $period): string
    {
        // Untuk periode mingguan, format menjadi YYYY-WXX
        if ($period === 'weekly') {
            $keyInt = (int) $key;
            $year = intdiv($keyInt, 100); // Ambil tahun dari YYYYWW
            $week = $keyInt % 100; // Ambil minggu dari YYYYWW
            
            return sprintf('%d-W%02d', $year, $week); // Format: 2024-W01
        }

        if ($period === 'daily') {
            return Carbon::parse($key)->format('d/m/Y');
        }

        // Untuk bulanan, gunakan key langsung
        return $key;
    }
}