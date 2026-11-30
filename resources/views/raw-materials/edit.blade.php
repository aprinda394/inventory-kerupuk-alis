@extends('layouts.app')

@section('title', 'Edit Bahan Baku')

@section('content')

@php
    $hasBatches = $rawMaterial->batches()->exists();
    $hasTransactions = $rawMaterial->stockTransactions()->exists();

    $stockLocked = $hasBatches || $hasTransactions;
    $unitLocked = $hasBatches || $hasTransactions;

    $currentUnit = old('unit', $rawMaterial->unit);

    $availableUnits = ['Kg', 'Gram', 'Liter', 'Pcs', 'Karung'];

    if (!in_array($currentUnit, $availableUnits, true)) {
        $availableUnits[] = $currentUnit;
    }
@endphp

<div class="mx-auto max-w-4xl space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('raw-materials.index') }}" class="transition hover:text-teal-400">Persediaan Bahan Baku</a>
                <span>/</span>
                <span class="text-teal-400">Edit</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        PEMBARUAN DATA
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Edit Bahan Baku
                    </h1>

                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Perbarui informasi bahan baku yang sudah terdaftar dalam sistem.
                    </p>
                </div>

                <a href="{{ route('raw-materials.show', $rawMaterial) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-800 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Detail
                </a>
            </div>
        </div>
    </section>

    {{-- ERROR VALIDATION --}}
    @if($errors->any())
        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-5">
            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-500/10 text-red-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <div>
                    <p class="font-semibold text-red-300">Terdapat kesalahan pada data.</p>

                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-300">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- FORM --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 px-5 py-5 sm:px-7">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-semibold text-white">Informasi Bahan Baku</h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Perbarui data bahan baku sesuai kondisi saat ini.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('raw-materials.update', $rawMaterial) }}"
              method="POST"
              class="p-5 sm:p-7">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- NAMA --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-200">
                        Nama Bahan Baku <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $rawMaterial->name) }}"
                        maxlength="150"
                        required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    >

                    @error('name')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- SATUAN --}}
                <div>
                    <label for="unit" class="mb-2 block text-sm font-semibold text-slate-200">
                        Satuan <span class="text-red-400">*</span>
                    </label>

                    @if($unitLocked)
                        <input type="hidden" name="unit" value="{{ $rawMaterial->unit }}">

                        <div class="rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3">
                            <p class="text-sm font-semibold text-white">
                                {{ $rawMaterial->unit }}
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                Satuan tidak dapat diubah karena bahan baku sudah memiliki kelompok stok atau riwayat transaksi.
                            </p>
                        </div>
                    @else
                        <select
                            id="unit"
                            name="unit"
                            required
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                        >
                            @foreach($availableUnits as $unit)
                                <option value="{{ $unit }}" {{ $currentUnit === $unit ? 'selected' : '' }}>
                                    {{ $unit }}
                                </option>
                            @endforeach
                        </select>
                    @endif

                    @error('unit')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STOK --}}
                <div>
                    <label for="stock" class="mb-2 block text-sm font-semibold text-slate-200">
                        Jumlah Stok <span class="text-red-400">*</span>
                    </label>

                    @if($stockLocked)
                        <input type="hidden" name="stock" value="{{ $rawMaterial->stock }}">

                        <div class="rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3">
                            <p class="text-xl font-bold text-white">
                                {{ number_format((float) $rawMaterial->stock, 2, ',', '.') }}
                                <span class="text-sm font-medium text-teal-400">{{ $rawMaterial->unit }}</span>
                            </p>

                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                Jumlah stok tidak dapat diubah dari halaman ini karena sudah memiliki kelompok stok atau riwayat transaksi.
                            </p>
                        </div>
                    @else
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', $rawMaterial->stock) }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                        >

                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            Jika stok awal diubah, sistem akan menyesuaikan kelompok stok awal selama belum ada kelompok stok atau transaksi sebelumnya.
                        </p>
                    @endif

                    @error('stock')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STOK MINIMUM --}}
                <div>
                    <label for="minimum_stock" class="mb-2 block text-sm font-semibold text-slate-200">
                        Batas Minimum Stok <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="number"
                        id="minimum_stock"
                        name="minimum_stock"
                        value="{{ old('minimum_stock', $rawMaterial->minimum_stock) }}"
                        min="0"
                        step="0.01"
                        required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    >

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        Sistem akan memberikan pemberitahuan apabila jumlah stok mencapai atau berada di bawah batas ini.
                    </p>

                    @error('minimum_stock')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- INFORMASI PENGELOLAAN STOK --}}
            <div class="mt-6 rounded-xl border {{ $stockLocked ? 'border-amber-500/20 bg-amber-500/5' : 'border-sky-500/20 bg-sky-500/5' }} p-4">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 {{ $stockLocked ? 'text-amber-400' : 'text-sky-400' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 100-18 9 9 0 000 18z"/>
                    </svg>

                    <div>
                        <p class="text-sm font-semibold {{ $stockLocked ? 'text-amber-300' : 'text-sky-300' }}">
                            {{ $stockLocked ? 'Pengelolaan Stok Terkunci' : 'Informasi Pengelolaan Stok' }}
                        </p>

                        @if($stockLocked)
                            <p class="mt-1 text-xs leading-relaxed {{ $stockLocked ? 'text-amber-300/80' : 'text-slate-400' }}">
                                Bahan baku ini sudah memiliki
                                {{ $hasBatches ? 'kelompok stok' : '' }}
                                {{ $hasBatches && $hasTransactions ? 'dan' : '' }}
                                {{ $hasTransactions ? 'riwayat transaksi' : '' }}.
                                Oleh karena itu, jumlah stok dan satuan tidak dapat diubah melalui halaman edit.
                                Gunakan proses penerimaan, penggunaan, atau pencatatan kerusakan untuk mengubah jumlah stok.
                            </p>
                        @else
                            <p class="mt-1 text-xs leading-relaxed text-slate-400">
                                Bahan baku ini belum memiliki kelompok stok atau riwayat transaksi. Jumlah stok awal dan satuan masih dapat disesuaikan. Jika stok awal lebih dari nol, sistem akan membuat kelompok stok awal saat perubahan disimpan.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- IDENTITAS BAHAN BAKU --}}
            <div class="mt-4 rounded-xl border border-zinc-800 bg-zinc-950 p-4">
                <p class="text-sm font-semibold text-white">Identitas Bahan Baku</p>

                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-500">Nama Bahan Baku</p>
                        <p class="mt-1 text-sm font-semibold text-slate-200">
                            {{ $rawMaterial->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Kode Bahan Baku</p>
                        <p class="mt-1 text-sm font-semibold text-teal-300">
                            {{ $rawMaterial->code }}
                        </p>
                    </div>
                </div>

                <p class="mt-3 text-xs leading-relaxed text-slate-500">
                    Kode bahan baku dibuat otomatis oleh sistem dan tidak dapat diubah.
                </p>
            </div>

            {{-- TOMBOL --}}
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-zinc-800 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('raw-materials.show', $rawMaterial) }}"
                   class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-6 py-3 text-sm font-bold text-zinc-950 shadow-lg shadow-teal-950/20 transition hover:bg-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </section>

</div>
@endsection
