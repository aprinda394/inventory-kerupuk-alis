@extends('layouts.app')

@section('title', 'Edit Master Bahan Baku')

@section('content')
@php
    $hasBatches = $rawMaterial->batches()->exists();
    $hasTransactions = $rawMaterial->stockTransactions()->exists();
    $unitLocked = $hasBatches || $hasTransactions;

    $currentUnit = old('unit', $rawMaterial->unit);
    $availableUnits = ['Kg', 'Gram', 'Liter', 'Pcs', 'Karung'];

    if (!in_array($currentUnit, $availableUnits, true)) {
        $availableUnits[] = $currentUnit;
    }
@endphp

<div class="mx-auto max-w-4xl space-y-7">
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>
        <div class="relative">
            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('owner.raw-materials.index') }}" class="transition hover:text-teal-400">Persediaan Bahan Baku</a>
                <span>/</span>
                <a href="{{ route('owner.raw-materials.show', $rawMaterial) }}" class="transition hover:text-teal-400">{{ $rawMaterial->code }}</a>
                <span>/</span>
                <span class="text-teal-400">Edit Master</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        KELOLA MASTER BAHAN BAKU
                    </span>
                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">Edit Bahan Baku</h1>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">Perbarui identitas, batas minimum, atau catat penambahan stok bahan baku.</p>
                </div>
                <a href="{{ route('owner.raw-materials.show', $rawMaterial) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-800 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke Detail
                </a>
            </div>
        </div>
    </section>

    @if($errors->any())
        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-5">
            <p class="font-semibold text-red-300">Terdapat kesalahan pada data.</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">
        <div class="border-b border-zinc-800 px-5 py-5 sm:px-7">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div>
                    <h2 class="font-semibold text-white">Informasi Master Bahan Baku</h2>
                    <p class="mt-1 text-xs text-slate-400">Kode bahan baku: {{ $rawMaterial->code }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('owner.raw-materials.update', $rawMaterial) }}" method="POST" class="p-5 sm:p-7">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-200">Nama Bahan Baku <span class="text-red-400">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $rawMaterial->name) }}" required maxlength="150" autocomplete="off" class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    @error('name')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="unit" class="mb-2 block text-sm font-semibold text-slate-200">Satuan <span class="text-red-400">*</span></label>
                    @if($unitLocked)
                        <input type="hidden" name="unit" value="{{ $currentUnit }}">
                        <input type="text" id="unit" value="{{ $currentUnit }}" readonly class="w-full cursor-not-allowed rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-slate-400">
                        <p class="mt-2 text-xs text-amber-400">Satuan dikunci karena bahan baku sudah memiliki batch atau riwayat transaksi.</p>
                    @else
                        <select id="unit" name="unit" required class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                            @foreach($availableUnits as $unit)
                                <option value="{{ $unit }}" {{ $currentUnit === $unit ? 'selected' : '' }}>{{ $unit }}</option>
                            @endforeach
                        </select>
                    @endif
                    @error('unit')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="current_stock" class="mb-2 block text-sm font-semibold text-slate-200">Stok Saat Ini</label>
                    <input type="text" id="current_stock" value="{{ number_format((float) $rawMaterial->stock, 2, ',', '.') . ' ' . $rawMaterial->unit }}" readonly aria-readonly="true" class="w-full cursor-not-allowed rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm font-semibold text-slate-400">
                    <p class="mt-2 text-xs text-slate-500">Stok saat ini hanya ditampilkan dan tidak dapat diubah langsung dari master bahan baku.</p>
                </div>

                <div>
                    <label for="additional_stock" class="mb-2 block text-sm font-semibold text-slate-200">Penambahan Stok</label>
                    <input type="number" id="additional_stock" name="additional_stock" value="{{ old('additional_stock') }}" min="0" step="0.01" placeholder="0.00" class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    <p class="mt-2 text-xs text-slate-500">Kosongkan atau isi 0 jika tidak ada penambahan stok. Jumlah yang diisi akan dicatat sebagai transaksi stok masuk.</p>
                    @error('additional_stock')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="stock_note" class="mb-2 block text-sm font-semibold text-slate-200">Keterangan Penambahan Stok</label>
                    <textarea id="stock_note" name="stock_note" rows="3" maxlength="1000" placeholder="Contoh: Diberikan oleh pemilik untuk kebutuhan produksi." class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('stock_note') }}</textarea>
                    <p class="mt-2 text-xs text-slate-500">Wajib diisi jika jumlah penambahan stok lebih dari 0.</p>
                    @error('stock_note')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="minimum_stock" class="mb-2 block text-sm font-semibold text-slate-200">Batas Minimum Stok <span class="text-red-400">*</span></label>
                    <input type="number" id="minimum_stock" name="minimum_stock" value="{{ old('minimum_stock', $rawMaterial->minimum_stock) }}" min="0" step="0.01" required class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    <p class="mt-2 text-xs text-slate-500">Digunakan sebagai batas pemantauan stok minimum.</p>
                    @error('minimum_stock')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 rounded-xl border border-teal-500/20 bg-teal-500/5 p-4">
                <p class="text-sm font-semibold text-teal-300">Informasi perubahan</p>
                <p class="mt-1 text-xs leading-relaxed text-slate-400">Owner dapat memperbarui identitas bahan baku dan batas minimum stok. Stok saat ini tidak dapat diedit langsung. Jika Owner menambahkan stok, sistem akan mencatat transaksi stok masuk beserta batch baru, tanggal, pengguna, dan keterangan agar riwayat persediaan serta perhitungan FIFO tetap terjaga. Keterangan wajib diisi apabila jumlah penambahan stok lebih dari 0.</p>
            </div>

            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-zinc-800 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('owner.raw-materials.show', $rawMaterial) }}" class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-6 py-3 text-sm font-bold text-zinc-950 shadow-lg shadow-teal-950/20 transition hover:bg-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
