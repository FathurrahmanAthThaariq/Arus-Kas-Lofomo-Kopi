@extends('layouts.app')

@section('content')
<div class="mx-auto grid max-w-5xl gap-6 lg:grid-cols-[0.9fr_1.1fr]">
    <div class="card-plain flex flex-col justify-between p-6 sm:p-8">
        <div>
            <div class="flex h-16 w-16 items-center justify-center rounded-[28px] bg-amber-100 text-amber-800 font-display text-2xl">LK</div>
            <h1 class="mt-6 font-display text-3xl">Arus Kas Lofomo Kopi</h1>
            <p class="mt-3 text-sm text-(--muted)">Kelola transaksi, laporan, dan arus kas dengan cepat.</p>
        </div>
        <div class="mt-6 space-y-3 text-sm text-slate-700">
            <div class="flex items-start gap-3">
                <span class="pill bg-amber-100 text-amber-800">Owner</span>
                <p>Mengatur kategori, laporan, dan akun staff.</p>
            </div>
            <div class="flex items-start gap-3">
                <span class="pill bg-teal-100 text-teal-800">Staff</span>
                <p>Input transaksi harian sesuai kategori yang ditentukan.</p>
            </div>
        </div>
    </div>

    <div class="card p-6 sm:p-8">
        <div>
            <h2 class="font-display text-2xl">Login</h2>
            <p class="mt-2 text-sm text-(--muted)">Masuk untuk melanjutkan pekerjaan hari ini.</p>
        </div>

        <form class="mt-6 space-y-4" method="post" action="{{ route('login.submit') }}">
            @csrf

            <div>
                <label class="text-sm font-semibold text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="input mt-2 {{ $errors->has('email') ? 'border-rose-300' : '' }}">
                @error('email')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Password</label>
                <input type="password" name="password" required
                    class="input mt-2 {{ $errors->has('password') ? 'border-rose-300' : '' }}">
                @error('password')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input class="h-4 w-4 rounded border-slate-300 text-slate-900" type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button type="submit" class="btn btn-primary w-full">Masuk</button>
        </form>

        <p class="mt-4 text-xs text-(--muted)">Akun baru hanya dapat dibuat oleh owner.</p>
    </div>
</div>
@endsection
