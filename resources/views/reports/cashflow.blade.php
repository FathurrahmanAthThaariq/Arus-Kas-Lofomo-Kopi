@extends('layouts.app')

@section('content')
{{-- Header --}}
<div>
    <h1 class="font-display text-2xl">Laporan Arus Kas</h1>
    <p class="mt-1 text-sm text-(--muted)">Rekap pemasukan, pengeluaran, dan saldo per periode.</p>
</div>

{{-- Filter --}}
<form class="card-plain mt-6 p-4 sm:p-5" method="get" action="{{ route('reports.cashflow') }}">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
        <div class="sm:col-span-3">
            <label for="period" class="text-sm font-semibold text-slate-700">Periode</label>
            <select id="period" class="select mt-2" name="period">
                <option value="daily" @selected($period==='daily')>Harian</option>
                <option value="weekly" @selected($period==='weekly')>Mingguan</option>
                <option value="monthly" @selected($period==='monthly')>Bulanan</option>
            </select>
        </div>
        <div class="sm:col-span-3">
            <label for="start_date" class="text-sm font-semibold text-slate-700">Dari tanggal</label>
            <input id="start_date" type="date" class="input mt-2" name="start_date" value="{{ $startDate }}">
        </div>
        <div class="sm:col-span-3">
            <label for="end_date" class="text-sm font-semibold text-slate-700">Sampai tanggal</label>
            <input id="end_date" type="date" class="input mt-2" name="end_date" value="{{ $endDate }}">
        </div>
        <div class="sm:col-span-3">
            <div class="flex flex-wrap gap-2">
                <button class="btn btn-primary w-full sm:w-auto" type="submit">Tampilkan</button>
                <a class="btn btn-outline w-full sm:w-auto" href="{{ route('reports.cashflow') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

{{-- Summary cards --}}
<div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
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

{{-- Chart --}}
<div class="card mt-6 p-4 sm:p-5">
    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-sm font-semibold text-slate-900">Grafik Arus Kas ({{ $period==='daily' ? 'Harian' : ($period==='weekly' ? 'Mingguan' : 'Bulanan') }})</h2>
        <div class="text-xs text-(--muted)">Hover untuk detail</div>
    </div>
    <div class="mt-3" style="height: 340px;"><canvas id="cashflowReportChart"></canvas></div>
</div>

{{-- Table --}}
<div class="card mt-6 p-4 sm:p-5">
    <div class="grid gap-3 md:hidden">
        @forelse($reportRowsPaginated as $r)
            <div class="rounded-2xl border border-slate-200 bg-white/80 p-4">
                <div class="text-sm font-semibold text-slate-900">{{ $r['label'] }}</div>
                <div class="mt-2 grid gap-1 text-sm text-slate-700">
                    <div class="flex justify-between"><span>Kas Masuk</span><span>Rp {{ number_format($r['income'], 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Kas Keluar</span><span>Rp {{ number_format($r['expense'], 0, ',', '.') }}</span></div>
                    <div class="flex justify-between font-semibold"><span>Saldo</span><span>Rp {{ number_format($r['balance'], 0, ',', '.') }}</span></div>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white/70 p-6 text-center text-sm text-(--muted)">Belum ada data pada periode yang dipilih.</div>
        @endforelse
    </div>

    <div class="hidden overflow-x-auto md:block">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="table-head text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <th class="px-3 py-2">Periode</th>
                    <th class="px-3 py-2 text-right">Kas Masuk</th>
                    <th class="px-3 py-2 text-right">Kas Keluar</th>
                    <th class="px-3 py-2 text-right">Saldo</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @forelse($reportRowsPaginated as $r)
                <tr class="hover:bg-white/60 transition">
                    <td class="px-3 py-2">{{ $r['label'] }}</td>
                    <td class="px-3 py-2 text-right font-medium">Rp {{ number_format($r['income'], 0, ',', '.') }}</td>
                    <td class="px-3 py-2 text-right font-medium">Rp {{ number_format($r['expense'], 0, ',', '.') }}</td>
                    <td class="px-3 py-2 text-right font-medium">Rp {{ number_format($r['balance'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-3 py-6 text-center text-(--muted)">Belum ada data pada periode yang dipilih.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($reportRowsPaginated->hasPages())
        <div class="mt-4">
            {{ $reportRowsPaginated->links() }}
        </div>
    @endif
</div>
@endsection

{{-- Chart script --}}
@section('scripts')
<script>
(() => {
    const el = document.getElementById('cashflowReportChart');
    if (!el || typeof Chart === 'undefined') return;

    // Warna hijau untuk pemasukan, merah untuk pengeluaran
    const incomeColor = 'rgb(16, 185, 129)';
    const incomeBg = 'rgba(16, 185, 129, 0.65)';
    const expenseColor = 'rgb(225, 29, 72)';
    const expenseBg = 'rgba(225, 29, 72, 0.6)';

    const rows = @json($reportRows);

    new Chart(el, {
        type: 'bar',
        data: {
            labels: rows.map(r => r.label),
            datasets: [
                { label: 'Kas Masuk', data: rows.map(r => Number(r.income)), backgroundColor: incomeBg, borderColor: incomeColor, borderWidth: 1 },
                { label: 'Kas Keluar', data: rows.map(r => Number(r.expense)), backgroundColor: expenseBg, borderColor: expenseColor, borderWidth: 1 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { tooltip: { callbacks: { label: (c) => `${c.dataset.label}: Rp ${Number(c.parsed.y).toLocaleString('id-ID')}` } } },
            scales: {
                x: { ticks: { display: false }, grid: { display: false } },
                y: { ticks: { callback: (v) => `Rp ${Number(v).toLocaleString('id-ID')}` } }
            }
        }
    });
})();
</script>
@endsection