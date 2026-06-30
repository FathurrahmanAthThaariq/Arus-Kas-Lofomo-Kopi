@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="font-display text-2xl">Kategori</h1>
        <p class="mt-1 text-sm text-(--muted)">Kelola kategori pemasukan dan pengeluaran.</p>
    </div>
    <a class="btn btn-primary py-2 text-sm sm:py-2.5 sm:text-base" href="{{ route('categories.create') }}">+ Tambah Kategori</a>
</div>

{{-- Filter --}}
<form class="card-plain mt-6 p-4 sm:p-5" method="get" action="{{ route('categories.index') }}">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
        <div class="sm:col-span-4">
            <label for="filter_type" class="text-sm font-semibold text-slate-700">Tipe</label>
            <select id="filter_type" class="select mt-2" name="type">
                <option value="">Semua</option>
                <option value="income" @selected($type==='income')>Kas Masuk</option>
                <option value="expense" @selected($type==='expense')>Kas Keluar</option>
            </select>
        </div>
        <div class="sm:col-span-8">
            <div class="flex flex-wrap gap-2">
                <button class="btn btn-primary w-full sm:w-auto" type="submit">Filter</button>
                <a class="btn btn-outline w-full sm:w-auto" href="{{ route('categories.index') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

{{-- Table --}}
<div class="card mt-6 p-4 sm:p-5">
    <div class="grid gap-3 md:hidden">
        @forelse($categories as $c)
            <div class="rounded-2xl border border-slate-200 bg-white/80 p-4">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-semibold text-slate-900">{{ $c->name }}</div>
                    <span class="pill {{ $c->type === 'income' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $c->type === 'income' ? 'Kas Masuk' : 'Kas Keluar' }}
                    </span>
                </div>
                <div class="mt-2 text-sm text-slate-700">{{ $c->description ?: 'Tanpa deskripsi' }}</div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a class="btn btn-outline text-xs" href="{{ route('categories.edit', $c) }}">Edit</a>
                    <form method="post" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('delete')
                        <button class="btn btn-outline text-xs border-rose-200 text-rose-700" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-200 bg-white/70 p-6 text-center text-sm text-(--muted)">Belum ada kategori.</div>
        @endforelse
    </div>

    <div class="hidden overflow-x-auto md:block">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="table-head text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <th class="px-3 py-2">Nama</th>
                    <th class="px-3 py-2">Tipe</th>
                    <th class="px-3 py-2">Deskripsi</th>
                    <th class="px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @forelse($categories as $c)
                <tr class="hover:bg-white/60 transition">
                    <td class="px-3 py-2 font-medium text-slate-900">{{ $c->name }}</td>
                    <td class="px-3 py-2">
                        <span class="pill {{ $c->type === 'income' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $c->type === 'income' ? 'Kas Masuk' : 'Kas Keluar' }}
                        </span>
                    </td>
                    <td class="px-3 py-2 text-slate-600">{{ $c->description }}</td>
                    <td class="px-3 py-2 text-center">
                        <div class="flex justify-center gap-2">
                            <a class="btn btn-outline text-xs" href="{{ route('categories.edit', $c) }}">Edit</a>
                            <form method="post" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('delete')
                                <button class="btn btn-outline text-xs border-rose-200 text-rose-700" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-3 py-6 text-center text-(--muted)">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
</div>
@endsection
