@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="font-display text-2xl">Tambah Kategori</h1>
        <p class="mt-1 text-sm text-(--muted)">Buat kategori baru untuk transaksi.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('categories.index') }}">Kembali</a>
</div>

{{-- Form --}}
<div class="card mt-6 p-4 sm:p-6">
    <form method="post" action="{{ route('categories.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="text-sm font-semibold text-slate-700">Nama</label>
            <input name="name" value="{{ old('name') }}" required maxlength="100"
                class="input mt-2 {{ $errors->has('name') ? 'border-rose-300' : '' }}">
            @error('name')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Tipe</label>
            <select name="type" required class="select mt-2 {{ $errors->has('type') ? 'border-rose-300' : '' }}">
                <option value="income" @selected(old('type')==='income')>Kas Masuk</option>
                <option value="expense" @selected(old('type')==='expense')>Kas Keluar</option>
            </select>
            @error('type')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Deskripsi</label>
            <textarea name="description" rows="3" class="textarea mt-2 {{ $errors->has('description') ? 'border-rose-300' : '' }}">{{ old('description') }}</textarea>
            @error('description')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
        </div>
        <div class="flex flex-wrap gap-2">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <button class="btn btn-outline" type="reset">Bersihkan</button>
        </div>
    </form>
</div>
@endsection
