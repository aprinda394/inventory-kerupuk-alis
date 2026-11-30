@extends('layouts.app')

@section('title', 'Detail Riwayat Stok Bahan Baku')

@section('content')
@php
    $isIn = $stockTransaction->type === 'in';
    $material = $stockTransaction->rawMaterial;
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-4 flex flex-wrap items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Inventory</a>
                <span>/</span>
                <a href="{{ route('stock-transactions.index') }}" class="transition hover:text-teal-400">Riwayat Stok</a>
                <span>/</span>
                <span class="text-slate-300">Detail</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        DETAIL TRANSAKSI STOK
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Detail Riwayat Stok
                    </h1>

                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Informasi lengkap transaksi perubahan persediaan bahan baku.
                    </p>
                </div>

                <a href="{{ route('stock-transactions.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:border-teal-500/40 hover:text-teal-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </section>

    {{-- IDENTITAS TRANSAKSI --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 sm:p-6">
        <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-600 to-transparent"></div>

        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-slate-400">Bahan Baku</p>

                <h2 class="mt-2 text-xl font-bold text-white sm:text-2xl">
                    {{ $material->name ?? '-' }}
                </h2>

                <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-slate-400">
                    <span>Kode: <span class="font-medium text-slate-300">{{ $material->code ?? '-' }}</span></span>
                    <span class="hidden text-zinc-600 sm:inline">|</span>
                    <span>Satuan: <span class="font-medium text-slate-300">{{ $material->unit ?? '-' }}</span></span>
                </div>

                <div class="mt-4">
                    <p class="text-xs text-slate-500">Kode Transaksi</p>
                    <p class="mt-1 font-mono text-sm font-bold text-teal-400">
                        {{ $stockTransaction->transaction_code ?: 'Transaksi lama' }}
                    </p>
                </div>
            </div>

            <div class="shrink-0">
                @if($isIn)
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-4 py-2.5 text-sm font-bold text-emerald-400">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        STOK MASUK
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 rounded-full border border-red-500/20 bg-red-500/10 px-4 py-2.5 text-sm font-bold text-red-400">
                        <span class="h-2 w-2 rounded-full bg-red-400"></span>
                        STOK KELUAR
                    </span>
                @endif
            </div>
        </div>
    </section>

    {{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Transaksi</h2>
            <p class="mt-1 text-sm text-slate-400">Informasi utama dari perubahan stok bahan baku.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            {{-- JUMLAH --}}
            <div class="group relative overflow-hidden rounded-2xl border {{ $isIn ? 'border-emerald-500/20 hover:border-emerald-500/40' : 'border-red-500/20 hover:border-red-500/40' }} bg-zinc-900 p-5 transition">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full {{ $isIn ? 'bg-emerald-500/5' : 'bg-red-500/5' }}"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Jumlah Transaksi</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight {{ $isIn ? 'text-emerald-400' : 'text-red-400' }}">
                            {{ $isIn ? '+' : '-' }}{{ number_format($stockTransaction->quantity, 2, ',', '.') }}
                        </p>
                        <p class="mt-2 text-xs text-slate-500">{{ $material->unit ?? '-' }}</p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border {{ $isIn ? 'border-emerald-500/20 bg-emerald-500/10 text-emerald-400' : 'border-red-500/20 bg-red-500/10 text-red-400' }}">
                        @if($isIn)
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        @else
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        @endif
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full {{ $isIn ? 'bg-gradient-to-r from-emerald-500 to-transparent' : 'bg-gradient-to-r from-red-500 to-transparent' }}"></div>
            </div>

            {{-- STOK SAAT INI --}}
            <div class="group relative overflow-hidden rounded-2xl border border-amber-500/20 bg-zinc-900 p-5 transition hover:border-amber-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-amber-500/5"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Stok Saat Ini</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-amber-400">
                            {{ number_format($material->stock ?? 0, 2, ',', '.') }}
                        </p>
                        <p class="mt-2 text-xs text-slate-500">{{ $material->unit ?? '-' }}</p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-amber-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-amber-500 to-transparent"></div>
            </div>

            {{-- TANGGAL --}}
            <div class="group relative overflow-hidden rounded-2xl border border-sky-500/20 bg-zinc-900 p-5 transition hover:border-sky-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-sky-500/5"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Tanggal Transaksi</p>
                        <p class="mt-4 text-xl font-bold tracking-tight text-white">
                            {{ $stockTransaction->transaction_date ? \Carbon\Carbon::parse($stockTransaction->transaction_date)->translatedFormat('d F Y') : '-' }}
                        </p>
                        <p class="mt-2 text-xs text-slate-500">Tanggal pencatatan</p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-sky-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-sky-500 to-transparent"></div>
            </div>
        </div>
    </section>

    {{-- INFORMASI TRANSAKSI --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Informasi Transaksi</h2>
            <p class="mt-1 text-sm text-slate-400">Rincian pencatatan perubahan persediaan bahan baku.</p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
            <div class="border-b border-zinc-800 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-white">Detail Pencatatan</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Data transaksi stok bahan baku</p>
                    </div>
                </div>
            </div>

            <div class="divide-y divide-zinc-800">
                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-slate-400">Kode Transaksi</p>
                    <p class="font-mono text-sm font-semibold text-teal-400 sm:col-span-2">
                        {{ $stockTransaction->transaction_code ?: 'Transaksi lama' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-slate-400">Nama Bahan Baku</p>
                    <p class="text-sm font-semibold text-white sm:col-span-2">
                        {{ $material->name ?? '-' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-slate-400">Kode Bahan Baku</p>
                    <p class="text-sm text-slate-300 sm:col-span-2">
                        {{ $material->code ?? '-' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-slate-400">Jenis Transaksi</p>
                    <div class="sm:col-span-2">
                        @if($isIn)
                            <span class="inline-flex rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-400">Stok Masuk</span>
                        @else
                            <span class="inline-flex rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">Stok Keluar</span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-slate-400">Jumlah</p>
                    <p class="text-sm font-semibold tabular-nums {{ $isIn ? 'text-emerald-400' : 'text-red-400' }} sm:col-span-2">
                        {{ $isIn ? '+' : '-' }}{{ number_format($stockTransaction->quantity, 2, ',', '.') }} {{ $material->unit ?? '' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-slate-400">Tanggal Transaksi</p>
                    <p class="text-sm text-slate-300 sm:col-span-2">
                        {{ $stockTransaction->transaction_date ? \Carbon\Carbon::parse($stockTransaction->transaction_date)->translatedFormat('d F Y') : '-' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-slate-400">Dicatat Oleh</p>
                    <p class="text-sm text-slate-300 sm:col-span-2">
                        {{ $stockTransaction->user->name ?? '-' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-slate-400">Keterangan</p>
                    <p class="whitespace-pre-line text-sm leading-6 text-slate-300 sm:col-span-2">
                        {{ $stockTransaction->description ?: 'Tidak ada keterangan.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- RINGKASAN --}}
    <section class="rounded-2xl border border-teal-500/20 bg-gradient-to-r from-teal-500/10 to-zinc-900 p-5 sm:p-6">
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
            </span>

            <div>
                <h3 class="text-sm font-semibold text-teal-300">Ringkasan Transaksi</h3>
                <p class="mt-1 text-sm leading-6 text-slate-400">
                    Transaksi ini mencatat
                    <span class="font-bold {{ $isIn ? 'text-emerald-400' : 'text-red-400' }}">
                        {{ $isIn ? 'penambahan' : 'pengurangan' }}
                    </span>
                    stok bahan baku
                    <span class="font-semibold text-white">{{ $material->name ?? '-' }}</span>
                    sebesar
                    <span class="font-bold text-white">{{ number_format($stockTransaction->quantity, 2, ',', '.') }} {{ $material->unit ?? '' }}</span>.
                </p>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <div class="flex justify-end">
        <a href="{{ route('stock-transactions.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-slate-300 transition hover:border-teal-500/40 hover:text-teal-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Riwayat Stok
        </a>
    </div>

</div>
@endsection
