@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="font-display text-2xl">Transaksi</h1>
        <p class="mt-1 text-sm text-(--muted)">Kelola pemasukan dan pengeluaran harian.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a class="btn btn-secondary py-2 text-sm sm:py-2.5 sm:text-base" href="{{ route('transactions.create', ['type' => 'income']) }}"> + Tambah Masuk</a>
        <a class="btn btn-primary py-2 text-sm sm:py-2.5 sm:text-base" href="{{ route('transactions.create', ['type' => 'expense']) }}"> + Tambah Keluar</a>
    </div>
</div>

{{-- Filter --}}
<form class="card-plain mt-6 p-4 sm:p-5" method="get" action="{{ route('transactions.index') }}">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
        <div class="sm:col-span-4">
            <label class="text-sm font-semibold text-slate-700">Cari keterangan</label>
            <input class="input mt-2" name="q" value="{{ $q }}" placeholder="contoh: kopi, listrik">
        </div>
        <div class="sm:col-span-2">
            <label class="text-sm font-semibold text-slate-700">Tipe</label>
            <select class="select mt-2" name="type">
                <option value="">Semua</option>
                <option value="income" @selected($type==='income')>Masuk</option>
                <option value="expense" @selected($type==='expense')>Keluar</option>
            </select>
        </div>
        <div class="sm:col-span-3">
            <label class="text-sm font-semibold text-slate-700">Kategori</label>
            <select class="select mt-2" name="category_id">
                <option value="">Semua</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected((string)$categoryId === (string)$c->id)>{{ $c->type === 'income' ? 'Masuk' : 'Keluar' }} - {{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="text-sm font-semibold text-slate-700">Dari</label>
            <input type="date" class="input mt-2" name="start_date" value="{{ $startDate }}">
        </div>
        <div class="sm:col-span-2">
            <label class="text-sm font-semibold text-slate-700">Sampai</label>
            <input type="date" class="input mt-2" name="end_date" value="{{ $endDate }}">
        </div>
        <div class="sm:col-span-12">
            <div class="flex flex-wrap gap-2">
                <button class="btn btn-primary w-full sm:w-auto" type="submit">Filter</button>
                <a class="btn btn-outline w-full sm:w-auto" href="{{ route('transactions.index') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

{{-- Table --}}
<div class="card mt-6 p-4 sm:p-5">
    <div class="grid gap-3 md:hidden">
        @forelse($transactions as $t)
            <div class="rounded-2xl border border-slate-200 bg-white/80 p-4">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-semibold text-slate-900">{{ $t->category?->name }}</div>
                    <span class="pill {{ $t->type === 'income' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $t->type === 'income' ? 'Masuk' : 'Keluar' }}
                    </span>
                </div>
                <div class="mt-2 text-xs text-(--muted)">{{ $t->transaction_date->format('Y-m-d') }} • {{ $t->user?->name }}</div>
                <div class="mt-2 text-sm text-slate-700">{{ $t->description }}</div>
                <div class="mt-3 text-base font-semibold">Rp {{ number_format($t->amount, 0, ',', '.') }}</div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a class="btn btn-outline text-xs" href="{{ route('transactions.edit', $t) }}">Edit</a>
                    <form method="post" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf @method('delete')
                        <button class="btn btn-outline text-xs border-rose-200 text-rose-700" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white/70 p-6 text-center text-sm text-(--muted)">Belum ada transaksi.</div>
        @endforelse
    </div>

    <div class="hidden overflow-x-auto md:block">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="table-head text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <th class="px-3 py-2">Tanggal</th>
                    <th class="px-3 py-2">Tipe</th>
                    <th class="px-3 py-2">Kategori</th>
                    <th class="px-3 py-2">Keterangan</th>
                    <th class="px-3 py-2 text-center">Nominal</th>
                    <th class="px-3 py-2">Input</th>
                    <th class="px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @forelse($transactions as $t)
                <tr class="hover:bg-white/60 transition">
                    <td class="px-3 py-2 whitespace-nowrap">{{ $t->transaction_date->format('Y-m-d') }}</td>
                    <td class="px-3 py-2">
                        <span class="pill {{ $t->type === 'income' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $t->type === 'income' ? 'Masuk' : 'Keluar' }}
                        </span>
                    </td>
                    <td class="px-3 py-2">{{ $t->category?->name }}</td>
                    <td class="px-3 py-2 text-slate-700">{{ $t->description }}</td>
                    <td class="px-3 py-2 text-center font-medium">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                    <td class="px-3 py-2">{{ $t->user?->name }}</td>
                    <td class="px-3 py-2 text-center">
                        <div class="flex justify-center gap-2">
                            <a class="btn btn-outline text-xs" href="{{ route('transactions.edit', $t) }}">Edit</a>
                            <form method="post" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('delete')
                                <button class="btn btn-outline text-xs border-rose-200 text-rose-700" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-3 py-6 text-center text-(--muted)">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $transactions->links() }}</div>
</div>
@endsection
