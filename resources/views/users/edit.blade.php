@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Pengguna</h1>
            <p class="mt-1 text-sm text-gray-500">Perbarui data akun pengguna.</p>
        </div>
        <a href="{{ route('users.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 19l-7-7 7-7"/><path d="M19 12H8"/></svg>
            Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-base font-bold text-gray-900">Form Edit</h2>
            <p class="mt-1 text-xs text-gray-500">Kosongkan password jika tidak ingin mengganti.</p>
        </div>

        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4 px-6 py-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1.5 block text-xs font-semibold text-gray-700">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                       maxlength="100" required
                       class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none transition
                              {{ $errors->has('name') ? 'border-red-300 bg-red-50 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 bg-gray-50 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100' }}">
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                       maxlength="100" required
                       class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none transition
                              {{ $errors->has('email') ? 'border-red-300 bg-red-50 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 bg-gray-50 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100' }}">
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="mb-1.5 block text-xs font-semibold text-gray-700">Role</label>
                <select id="role" name="role"
                        class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none transition
                               {{ $errors->has('role') ? 'border-red-300 bg-red-50 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 bg-gray-50 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100' }}"
                        {{ $user->isOwner() ? 'disabled' : '' }}>
                    <option value="owner" @selected(old('role', $user->role) === 'owner')>Owner</option>
                    <option value="staff" @selected(old('role', $user->role) === 'staff')>Staff</option>
                </select>
                @if($user->isOwner())
                    <input type="hidden" name="role" value="owner">
                    <p class="mt-1.5 text-xs text-gray-400">Role owner tidak dapat diubah.</p>
                @endif
                @error('role')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1.5 block text-xs font-semibold text-gray-700">Password Baru</label>
                    <input id="password" type="password" name="password"
                           placeholder="Min. 8 karakter"
                           class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none transition
                                  {{ $errors->has('password') ? 'border-red-300 bg-red-50 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 bg-gray-50 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100' }}">
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold text-gray-700">Konfirmasi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           placeholder="Ulangi"
                           class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-sm outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="submit"
                        class="flex items-center gap-2 rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-600 active:scale-[.98]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('users.index') }}"
                   class="flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
