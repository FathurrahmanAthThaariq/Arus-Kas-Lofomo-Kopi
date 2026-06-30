@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="font-display text-xl sm:text-2xl">Dashboard</h1>
        <p class="mt-1 text-xs sm:text-sm text-(--muted)">Ringkasan arus kas dan transaksi terbaru.</p>
    </div>
    <a class="btn btn-primary self-start py-2 text-sm sm:self-auto sm:py-2.5 sm:text-base"
       href="{{ route('transactions.create') }}">
        + Tambah Transaksi
    </a>
</div>

{{-- Summary cards --}}
<div class="mt-4 sm:mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="card p-4">
        <div class="text-xs font-semibold uppercase tracking-widest text-(--muted)">Total Kas Masuk</div>
        <div class="mt-2 text-2xl font-semibold">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        <div class="mt-3 h-1.5 w-16 rounded-full bg-emerald-400"></div>
    </div>
    <div class="card p-4">
        <div class="text-xs font-semibold uppercase tracking-widest text-(--muted)">Total Kas Keluar</div>
        <div class="mt-2 text-2xl font-semibold">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
        <div class="mt-3 h-1.5 w-16 rounded-full bg-rose-400"></div>
    </div>
    <div class="card p-4">
        <div class="text-xs font-semibold uppercase tracking-widest text-(--muted)">Saldo</div>
        <div class="mt-2 text-2xl font-semibold">Rp {{ number_format($balance, 0, ',', '.') }}</div>
        <div class="mt-3 h-1.5 w-16 rounded-full bg-amber-400"></div>
    </div>
</div>

{{-- Tren Arus Kas --}}
<div class="card mt-6 p-4 sm:p-5 overflow-hidden">
    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-sm font-semibold text-slate-900">Tren Arus Kas</h2>
        <div class="text-xs text-(--muted)">7 hari terakhir</div>
    </div>
    <div class="mt-3 w-full overflow-hidden" style="height: 320px;"><canvas id="cashflowChart"></canvas></div>
</div>

{{-- Distribusi per Kategori --}}
<div class="card mt-6 p-4 sm:p-5">
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-sm font-semibold text-slate-900">Distribusi per Kategori</h2>
            <p class="text-[10px] sm:text-xs text-(--muted)">Kas masuk &amp; keluar.</p>
        </div>
        <a class="btn btn-outline py-1.5 text-xs whitespace-nowrap"
           href="{{ route('transactions.index') }}">Lihat semua</a>
    </div>

    <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div>
            <h3 class="text-xs font-semibold uppercase tracking-widest text-(--muted)">Kas Masuk</h3>
            <div class="mt-2" style="height: 240px;">
                @if($incomeCategoryLabels->isEmpty())
                    <div class="flex h-full items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-white/70 text-xs text-(--muted) text-center px-2">
                        Belum ada data pemasukan.
                    </div>
                @else
                    <canvas id="incomeCategoryChart"></canvas>
                @endif
            </div>
        </div>

        <div>
            <h3 class="text-xs font-semibold uppercase tracking-widest text-(--muted)">Kas Keluar</h3>
            <div class="mt-2" style="height: 240px;">
                @if($expenseCategoryLabels->isEmpty())
                    <div class="flex h-full items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-white/70 text-xs text-(--muted) text-center px-2">
                        Belum ada data pengeluaran.
                    </div>
                @else
                    <canvas id="expenseCategoryChart"></canvas>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Chart script --}}
@section('scripts')
<script>
(() => {
    const ctx = document.getElementById('cashflowChart');
    if (!ctx || typeof Chart === 'undefined') return;

    // Warna hijau untuk pemasukan, merah untuk pengeluaran
    const incomeColor = 'rgb(16, 185, 129)';
    const incomeBg = 'rgba(16, 185, 129, 0.18)';
    const expenseColor = 'rgb(225, 29, 72)';
    const expenseBg = 'rgba(225, 29, 72, 0.16)';

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                { label: 'Kas Masuk', data: @json($chartIncome), backgroundColor: incomeBg, borderColor: incomeColor, borderWidth: 1, borderRadius: 6 },
                { label: 'Kas Keluar', data: @json($chartExpense), backgroundColor: expenseBg, borderColor: expenseColor, borderWidth: 1, borderRadius: 6 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { labels: { boxWidth: 14, font: { size: 11 } } },
                tooltip: { callbacks: { label: (c) => `${c.dataset.label}: Rp ${Number(c.parsed.y).toLocaleString('id-ID')}` } }
            },
            scales: {
                x: { stacked: false, ticks: { autoSkip: true, maxRotation: 0, font: { size: 10 } }, grid: { display: false } },
                y: {
                    ticks: {
                        font: { size: 10 },
                        callback: (v) => {
                            const num = Number(v);
                            if (num >= 1000000) return `Rp ${(num / 1000000).toLocaleString('id-ID')}jt`;
                            if (num >= 1000) return `Rp ${(num / 1000).toLocaleString('id-ID')}rb`;
                            return `Rp ${num.toLocaleString('id-ID')}`;
                        }
                    }
                }
            }
        }
    });
})();

(() => {
    if (typeof Chart === 'undefined') return;

    // Palet warna untuk segmen pie chart (cukup untuk 8 kategori)
    const palette = [
        'rgba(16, 185, 129, 0.75)',  // emerald
        'rgba(180, 83, 9, 0.75)',    // amber/accent
        'rgba(15, 118, 110, 0.75)',  // teal
        'rgba(225, 29, 72, 0.75)',   // rose
        'rgba(99, 102, 241, 0.75)',  // indigo
        'rgba(234, 179, 8, 0.75)',   // yellow
        'rgba(20, 184, 166, 0.75)',  // cyan
        'rgba(168, 85, 247, 0.75)',  // purple
    ];

    const buildPie = (canvasId, labels, data) => {
        const el = document.getElementById(canvasId);
        if (!el) return;

        new Chart(el, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: labels.map((_, i) => palette[i % palette.length]),
                    borderColor: '#fffaf3',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 10, font: { size: 11 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: (c) => {
                                const total = c.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? ((c.parsed / total) * 100).toFixed(1) : 0;
                                return `${c.label}: Rp ${Number(c.parsed).toLocaleString('id-ID')} (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    };

    buildPie('incomeCategoryChart', @json($incomeCategoryLabels), @json($incomeCategoryTotals));
    buildPie('expenseCategoryChart', @json($expenseCategoryLabels), @json($expenseCategoryTotals));
})();
</script>
@endsection