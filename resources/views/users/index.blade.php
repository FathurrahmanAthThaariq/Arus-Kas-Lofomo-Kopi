@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
@php
    $roleLabels = ['owner' => 'Owner', 'staff' => 'Staff'];
@endphp

<div class="space-y-6">

    {{-- ── PAGE HEADER ── --}}
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Pengguna</h1>
            <p class="mt-1 text-sm text-gray-500">
                Owner dapat menambah, mengedit, dan menghapus akun pengguna aplikasi.
            </p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Owner Only
        </span>
    </div>

    {{-- ── FLASH MESSAGES ── --}}
    @if(session('success'))
    <div class="flex items-center gap-2.5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        {{ session('error') }}
    </div>
    @endif

    {{-- ── STAT CARDS ── --}}
    <div class="grid grid-cols-3 gap-3 sm:gap-4">
        <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 sm:p-5">
            <div class="absolute left-0 top-0 h-full w-1 rounded-l-2xl bg-amber-400"></div>
            <p class="text-[11px] font-semibold uppercase tracking-widest text-gray-400">Total</p>
            <p class="mt-1.5 text-3xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            <p class="mt-0.5 text-xs text-gray-400">akun aktif</p>
        </div>
        <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 sm:p-5">
            <div class="absolute left-0 top-0 h-full w-1 rounded-l-2xl bg-amber-400"></div>
            <p class="text-[11px] font-semibold uppercase tracking-widest text-gray-400">Owner</p>
            <p class="mt-1.5 text-3xl font-bold text-gray-900">{{ $stats['owners'] }}</p>
            <p class="mt-0.5 text-xs text-gray-400">akses penuh</p>
        </div>
        <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 sm:p-5">
            <div class="absolute left-0 top-0 h-full w-1 rounded-l-2xl bg-teal-400"></div>
            <p class="text-[11px] font-semibold uppercase tracking-widest text-gray-400">Staff</p>
            <p class="mt-1.5 text-3xl font-bold text-gray-900">{{ $stats['staff'] }}</p>
            <p class="mt-0.5 text-xs text-gray-400">input transaksi</p>
        </div>
    </div>

    {{-- ── MAIN GRID ── --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[320px_1fr]">

        {{-- FORM TAMBAH USER --}}
        <div class="h-fit rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-start justify-between gap-3 border-b border-gray-100 px-6 py-5">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Tambah Akun Staff</h2>
                    <p class="mt-1 text-xs leading-relaxed text-gray-500">Akun baru otomatis dibuat sebagai staff.</p>
                </div>
                <span class="shrink-0 rounded-full bg-teal-100 px-2.5 py-0.5 text-[11px] font-semibold text-teal-700">Baru</span>
            </div>

            <form method="POST" action="{{ route('users.store') }}" class="space-y-4 px-6 py-5">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-xs font-semibold text-gray-700">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           placeholder="Contoh: Siti Rahayu"
                           autofocus maxlength="100" required
                           class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none transition
                                  {{ $errors->has('name') ? 'border-red-300 bg-red-50 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 bg-gray-50 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100' }}">
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-semibold text-gray-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="staff@lofomokopi.id"
                           maxlength="100" required
                           class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none transition
                                  {{ $errors->has('email') ? 'border-red-300 bg-red-50 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 bg-gray-50 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100' }}">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="mb-1.5 block text-xs font-semibold text-gray-700">Password</label>
                        <input id="password" type="password" name="password"
                               placeholder="Min. 8 karakter" required
                               class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none transition
                                      {{ $errors->has('password') ? 'border-red-300 bg-red-50 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 bg-gray-50 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100' }}">
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold text-gray-700">Konfirmasi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               placeholder="Ulangi" required
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-sm outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                    </div>
                </div>

                <button type="submit"
                        class="mt-1 flex w-full items-center justify-center gap-2 rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-600 active:scale-[.98]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    Buat Akun Staff
                </button>
            </form>

            <div class="mx-6 mb-6 rounded-xl bg-amber-50 p-4 text-xs text-amber-900">
                <p class="mb-2 font-bold">Catatan</p>
                <ul class="list-disc space-y-1 pl-4 text-amber-800">
                    <li>Semua akun baru dibuat sebagai staff.</li>
                    <li>Owner mengelola kategori, laporan &amp; pengguna.</li>
                    <li>Akun owner &amp; yang punya transaksi dilindungi dari penghapusan.</li>
                </ul>
            </div>
        </div>

        {{-- DAFTAR PENGGUNA --}}
        <div class="space-y-4">

            {{-- Filter bar --}}
            <form method="GET" action="{{ route('users.index') }}"
                  class="rounded-2xl border border-gray-100 bg-white px-5 py-4 shadow-sm">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
                    <div class="sm:col-span-5">
                        <label for="q" class="mb-1.5 block text-xs font-semibold text-gray-700">Cari</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <input id="q" name="q" value="{{ $search ?? '' }}"
                                   placeholder="Nama atau email..."
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-9 pr-3.5 text-sm outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                        </div>
                    </div>
                    <div class="sm:col-span-3">
                        <label for="role" class="mb-1.5 block text-xs font-semibold text-gray-700">Role</label>
                        <select id="role" name="role"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-sm outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                            <option value="">Semua Role</option>
                            <option value="owner" @selected(($role ?? '') === 'owner')>Owner</option>
                            <option value="staff"  @selected(($role ?? '') === 'staff')>Staff</option>
                        </select>
                    </div>
                    <div class="flex gap-2 sm:col-span-4 sm:justify-end">
                        <button type="submit"
                                class="flex items-center gap-1.5 rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-600 active:scale-[.98]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50 active:scale-[.98]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- User list card --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-5 py-3.5">
                    <p class="text-sm text-gray-500">
                        Menampilkan <span class="font-semibold text-gray-800">{{ $users->count() }}</span>
                        dari <span class="font-semibold text-gray-800">{{ $users->total() }}</span> pengguna
                    </p>
                    <span class="rounded-full bg-gray-100 px-3 py-0.5 text-xs text-gray-500">
                        Hal. {{ $users->currentPage() }} / {{ $users->lastPage() }}
                    </span>
                </div>

                {{-- TABLE — desktop md+ --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50 text-left text-[11px] font-bold uppercase tracking-widest text-gray-400">
                                <th class="px-5 py-3">Pengguna</th>
                                <th class="px-5 py-3">Role</th>
                                <th class="px-5 py-3 text-center">Transaksi</th>
                                <th class="px-5 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($users as $u)
                            @php
                                $isSelf  = auth()->id() === $u->id;
                                $isOwner = $u->isOwner();
                                $hasTx   = $u->transactions_count > 0;
                                $canDel  = !$isSelf && !$isOwner && !$hasTx;
                                $ini     = collect(explode(' ', $u->name))->take(2)->map(fn($w) => strtoupper($w[0]))->join('');
                            @endphp
                            <tr class="transition hover:bg-gray-50 {{ $isSelf ? 'bg-amber-50/50' : '' }}">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold
                                                    {{ $isOwner ? 'bg-amber-100 text-amber-800' : 'bg-teal-100 text-teal-700' }}">
                                            {{ $ini }}
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-1.5 font-semibold text-gray-900">
                                                {{ $u->name }}
                                                @if($isSelf)
                                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-700">Anda</span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-gray-400">{{ $u->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold
                                                 {{ $isOwner ? 'bg-amber-100 text-amber-800' : 'bg-teal-100 text-teal-700' }}">
                                        {{ $roleLabels[$u->role] ?? $u->role }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="text-sm font-semibold {{ $hasTx ? 'text-gray-700' : 'text-gray-300' }}">
                                        {{ $u->transactions_count }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('users.edit', $u) }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100 active:scale-95">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            Edit
                                        </a>
                                        @if($canDel)
                                        <form method="POST" action="{{ route('users.destroy', $u) }}"
                                              onsubmit="return confirm('Hapus akun {{ addslashes($u->name) }}? Tindakan ini tidak bisa dibatalkan.')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100 active:scale-95">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6m4-6v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                                Hapus
                                            </button>
                                        </form>
                                        @else
                                        <span class="inline-flex items-center gap-1 rounded-lg border border-gray-100 bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-400"
                                              title="{{ $isSelf ? 'Tidak bisa menghapus akun sendiri' : ($isOwner ? 'Akun owner dilindungi' : 'Punya transaksi') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                            Dilindungi
                                        </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-5 py-14 text-center">
                                    <div class="flex flex-col items-center gap-2 text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                        <p class="text-sm font-medium">Tidak ada pengguna ditemukan</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- CARD LIST — mobile --}}
                <div class="divide-y divide-gray-100 md:hidden">
                    @forelse($users as $u)
                    @php
                        $isSelf  = auth()->id() === $u->id;
                        $isOwner = $u->isOwner();
                        $hasTx   = $u->transactions_count > 0;
                        $canDel  = !$isSelf && !$isOwner && !$hasTx;
                        $ini     = collect(explode(' ', $u->name))->take(2)->map(fn($w) => strtoupper($w[0]))->join('');
                    @endphp
                    <div class="p-4 {{ $isSelf ? 'bg-amber-50/60' : '' }}">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-xs font-bold
                                        {{ $isOwner ? 'bg-amber-100 text-amber-800' : 'bg-teal-100 text-teal-700' }}">
                                {{ $ini }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="font-bold text-gray-900">{{ $u->name }}</span>
                                    @if($isSelf)
                                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-700">Anda</span>
                                    @endif
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-bold
                                                 {{ $isOwner ? 'bg-amber-100 text-amber-800' : 'bg-teal-100 text-teal-700' }}">
                                        {{ $roleLabels[$u->role] ?? $u->role }}
                                    </span>
                                </div>
                                <p class="mt-0.5 truncate text-xs text-gray-400">{{ $u->email }}</p>
                                <p class="mt-1 text-xs text-gray-400">
                                    Transaksi: <span class="font-semibold text-gray-700">{{ $u->transactions_count }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="mt-3 flex gap-2">
                            <a href="{{ route('users.edit', $u) }}"
                               class="flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100 active:scale-95">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Edit
                            </a>
                            @if($canDel)
                            <form method="POST" action="{{ route('users.destroy', $u) }}" class="flex-1"
                                  onsubmit="return confirm('Hapus akun {{ addslashes($u->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-red-200 bg-red-50 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100 active:scale-95">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6m4-6v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                    Hapus
                                </button>
                            </form>
                            @else
                                <span class="flex flex-1 items-center justify-center gap-1 rounded-lg border border-gray-100 bg-gray-50 py-2 text-xs font-medium text-gray-400"
                                  title="{{ $isSelf ? 'Akun sendiri' : ($isOwner ? 'Owner dilindungi' : 'Punya transaksi') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                Dilindungi
                            </span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="flex flex-col items-center gap-2 py-12 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <p class="text-sm font-medium">Tidak ada pengguna ditemukan</p>
                    </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($users->hasPages())
                <div class="border-t border-gray-100 px-5 py-3.5">
                    {{ $users->appends(['q' => $search ?? '', 'role' => $role ?? ''])->links() }}
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection