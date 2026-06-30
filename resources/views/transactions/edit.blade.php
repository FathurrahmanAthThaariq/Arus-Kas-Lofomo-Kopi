@extends('layouts.app')

@section('content')
{{-- Header --}}
<div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="font-display text-2xl">Edit Transaksi</h1>
        <p class="mt-1 text-sm text-(--muted)">Perbarui data transaksi.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('transactions.index') }}">Kembali</a>
</div>

{{-- Form --}}
<div class="card mt-6 p-4 sm:p-6">
    <form method="post" action="{{ route('transactions.update', $transaction) }}">
        @csrf @method('put')
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">
            <div class="sm:col-span-3">
                <label class="text-sm font-semibold text-slate-700">Tanggal</label>
                <input type="date" name="transaction_date" value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}" required
                    class="input mt-2 {{ $errors->has('transaction_date') ? 'border-rose-300' : '' }}">
                @error('transaction_date')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>
            <div class="sm:col-span-3">
                <label class="text-sm font-semibold text-slate-700">Tipe</label>
                <select id="txType" name="type" required class="select mt-2 {{ $errors->has('type') ? 'border-rose-300' : '' }}">
                    <option value="income" @selected(old('type', $transaction->type)==='income')>Kas Masuk</option>
                    <option value="expense" @selected(old('type', $transaction->type)==='expense')>Kas Keluar</option>
                </select>
                @error('type')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>
            <div class="sm:col-span-3">
                <label class="text-sm font-semibold text-slate-700">Kategori</label>
                <select id="txCategory" name="category_id" required class="select mt-2 {{ $errors->has('category_id') ? 'border-rose-300' : '' }}">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" data-type="{{ $c->type }}" @selected((string)old('category_id', $transaction->category_id)===(string)$c->id)>{{ $c->type === 'income' ? 'Masuk' : 'Keluar' }} - {{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>
            <div class="sm:col-span-3">
                <label class="text-sm font-semibold text-slate-700">Nominal</label>
                <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', $transaction->amount) }}" required
                    class="input mt-2 {{ $errors->has('amount') ? 'border-rose-300' : '' }}">
                @error('amount')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>
            <div class="sm:col-span-12">
                <label class="text-sm font-semibold text-slate-700">Keterangan</label>
                <textarea name="description" rows="3" required class="textarea mt-2 {{ $errors->has('description') ? 'border-rose-300' : '' }}">{{ old('description', $transaction->description) }}</textarea>
                @error('description')<div class="mt-2 text-sm text-rose-700">{{ $message }}</div>@enderror
            </div>
            <div class="sm:col-span-12 flex flex-wrap gap-2">
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a class="btn btn-outline" href="{{ route('transactions.index') }}">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection

{{-- Category filter script --}}
@section('scripts')
<script>
(() => {
    const typeEl = document.getElementById('txType');
    const catEl = document.getElementById('txCategory');
    if (!typeEl || !catEl) return;

    const refresh = () => {
        const type = typeEl.value;
        let first = '';
        [...catEl.options].forEach(opt => {
            if (!opt.value) return;
            const visible = opt.dataset.type === type;
            opt.hidden = !visible;
            if (visible && !first) first = opt.value;
        });
        const sel = catEl.options[catEl.selectedIndex];
        if (sel && sel.hidden) catEl.value = first;
    };

    typeEl.addEventListener('change', refresh);
    refresh();
})();
</script>
@endsection
