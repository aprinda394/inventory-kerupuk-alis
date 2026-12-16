@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')

<div class="mx-auto max-w-6xl space-y-7">

    {{-- HEADER --}}
    <div>
        <div class="mb-3 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">Dashboard Owner</a>
            <span>/</span>
            <a href="{{ route('owner.products.index') }}" class="transition hover:text-teal-400">Persediaan Produk</a>
            <span>/</span>
            <span class="text-slate-400">Detail Produk</span>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">{{ $product->name }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi produk, ketersediaan stok, dan riwayat pergerakan stok.
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('owner.products.edit', $product) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-4 py-2.5 text-sm font-bold text-zinc-950 transition hover:bg-teal-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Produk
                </a>

                <a href="{{ route('owner.products.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:border-zinc-600 hover:bg-zinc-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- INFORMASI PRODUK DAN STOK --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

        {{-- INFORMASI PRODUK --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">
            <div class="border-b border-zinc-800 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Informasi Produk</h2>
                        <p class="text-sm text-slate-500">Data utama produk dalam sistem.</p>
                    </div>
                </div>
            </div>

            <div class="divide-y divide-zinc-800 px-6">
                <div class="py-4">
                    <p class="text-sm text-slate-500">Kode Produk</p>
                    <p class="mt-1 font-semibold text-white">{{ $product->code }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-slate-500">Nama Produk</p>
                    <p class="mt-1 font-semibold text-white">{{ $product->name }}</p>
                </div>

                <div class="py-4">
                    <p class="text-sm text-slate-500">Satuan Stok</p>
                    <span class="mt-2 inline-flex rounded-lg bg-teal-500/10 px-3 py-1.5 text-sm font-semibold text-teal-300">
                        Kilogram (Kg)
                    </span>
                </div>
            </div>
        </div>

        {{-- INFORMASI STOK --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">
            <div class="border-b border-zinc-800 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-5"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Informasi Stok</h2>
                        <p class="text-sm text-slate-500">Ketersediaan stok produk saat ini.</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="rounded-2xl border border-teal-500/10 bg-teal-500/10 p-8 text-center">
                    <p class="text-sm font-medium text-teal-300">Stok Produk Saat Ini</p>

                    <p class="mt-3 text-4xl font-bold tracking-tight text-teal-300">
                        {{ number_format((float) $product->stock, 2, ',', '.') }}
                    </p>

                    <p class="mt-2 text-sm font-semibold text-teal-300">Kilogram (Kg)</p>
                </div>

                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    Stok bertambah dari hasil produksi yang lolos QC dan berkurang melalui distribusi maupun pencatatan kerusakan produk.
                </p>
            </div>
        </div>
    </div>

    {{-- RINGKASAN PERGERAKAN STOK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- BARANG MASUK --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Total Barang Masuk</p>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7l7 7 7-7"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-2xl font-bold text-teal-300">
                {{ number_format((float) $totalStockIn, 2, ',', '.') }} Kg
            </p>
            <p class="mt-1 text-xs text-slate-500">Hasil produksi lolos QC</p>
        </div>

        {{-- DISTRIBUSI --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Total Distribusi</p>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-2xl font-bold text-teal-300">
                {{ number_format((float) $totalDistribution, 2, ',', '.') }} Kg
            </p>
            <p class="mt-1 text-xs text-slate-500">Distribusi yang masih aktif</p>
        </div>

        {{-- KERUSAKAN --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Total Kerusakan</p>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-500/10 text-red-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-2xl font-bold text-red-300">
                {{ number_format((float) $totalDamage, 2, ',', '.') }} Kg
            </p>
            <p class="mt-1 text-xs text-slate-500">Produk rusak yang dicatat</p>
        </div>

        {{-- PEMBATALAN --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-400">Transaksi Dibatalkan</p>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-2xl font-bold text-amber-300">
                {{ $cancelledTransactions->count() }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Distribusi yang dibatalkan</p>
        </div>
    </div>

    {{-- RIWAYAT STOK --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="flex flex-col gap-2 border-b border-zinc-800 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Riwayat Stok Produk</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Catatan barang masuk dari QC, distribusi, dan kerusakan produk.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-medium text-slate-400">
                {{ $stockTransactions->total() }} Transaksi
            </span>
        </div>

        {{-- PENCARIAN RIWAYAT --}}
        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <form action="{{ route('owner.products.show', $product) }}" method="GET">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <svg class="h-5 w-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M19 10.5a8.5 8.5 0 11-17 0 8.5 8.5 0 0117 0z"/>
                            </svg>
                        </div>

                        <input
                            type="text"
                            name="history_search"
                            value="{{ $historySearch }}"
                            placeholder="Cari tanggal, jenis transaksi, petugas, keterangan, atau jumlah..."
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-11 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                        >
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-teal-500 px-6 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                        Cari Riwayat
                    </button>

                    @if($historySearch !== '')
                        <a href="{{ route('owner.products.show', $product) }}"
                           class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                            Reset
                        </a>
                    @endif
                </div>

                <p class="mt-3 text-xs text-slate-500">
                    Gunakan kata kunci untuk menemukan transaksi berdasarkan informasi yang tercatat.
                </p>
            </form>
        </div>

        {{-- INFORMASI HASIL PENCARIAN --}}
        @if($historySearch !== '')
            <div class="border-b border-zinc-800 bg-teal-500/5 px-6 py-3">
                <p class="text-sm text-slate-400">
                    Menampilkan
                    <span class="font-semibold text-teal-300">{{ $stockTransactions->total() }} transaksi</span>
                    untuk pencarian
                    <span class="font-semibold text-white">"{{ $historySearch }}"</span>.
                </p>
            </div>
        @endif

        {{-- TABEL RIWAYAT --}}
        <div class="overflow-x-auto">
            <table class="min-w-[1050px] w-full table-fixed divide-y divide-zinc-800">
                <colgroup>
                    <col class="w-[11%]">
                    <col class="w-[16%]">
                    <col class="w-[13%]">
                    <col class="w-[14%]">
                    <col class="w-[12%]">
                    <col class="w-[23%]">
                    <col class="w-[11%]">
                </colgroup>

                <thead class="bg-zinc-950/60">
                    <tr>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah Transaksi</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Perubahan Stok</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Petugas</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Keterangan</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800 bg-zinc-900">
                    @forelse($stockTransactions as $transaction)
                        @php
                            $transactionUnit = $transaction->unit ?? 'Kg';

                            $convertedQuantity = $transaction->stock_quantity;

                            if ($convertedQuantity === null) {
                                $originalQuantity = (float) $transaction->quantity;

                                $convertedQuantity = match ($transactionUnit) {
                                    'Pcs' => $originalQuantity * 0.2,
                                    'Bal' => $originalQuantity * 5,
                                    default => $originalQuantity,
                                };
                            }

                            $isDamage = !$transaction->is_cancelled
                                && (
                                    ($transaction->is_return_damage ?? false)
                                    || (
                                        $transaction->type === 'out'
                                        && str_starts_with(
                                            (string) $transaction->description,
                                            'Kerusakan Produk Jadi'
                                        )
                                    )
                                );
                        @endphp

                        <tr class="transition {{ $transaction->is_cancelled ? 'bg-zinc-950/40' : 'hover:bg-zinc-800/40' }}">

                            {{-- TANGGAL --}}
                            <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-300">
                                {{ $transaction->transaction_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            {{-- JENIS TRANSAKSI --}}
                            <td class="px-4 py-4">
                                @if($transaction->is_cancelled)
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-300">
                                        Barang Keluar Dibatalkan
                                    </span>
                                @elseif($transaction->type === 'in')
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-teal-500/10 px-3 py-1.5 text-xs font-semibold text-teal-300">
                                        Barang Masuk
                                    </span>
                                @elseif($isDamage)
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                                        Produk Rusak
                                    </span>
                                @else
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                                        Barang Keluar
                                    </span>
                                @endif
                            </td>

                            {{-- JUMLAH TRANSAKSI --}}
                            <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-slate-200">
                                {{ number_format((float) $transaction->quantity, 2, ',', '.') }}
                                {{ $transactionUnit }}
                            </td>

                            {{-- PERUBAHAN STOK --}}
                            <td class="whitespace-nowrap px-4 py-4 text-sm font-semibold">
                                @if($transaction->is_cancelled)
                                    <span class="text-slate-500">Tidak berubah</span>
                                @elseif($transaction->is_return_damage ?? false)
                                    <span class="text-red-300">Dicatat sebagai rusak</span>
                                @elseif($transaction->type === 'in')
                                    <span class="text-teal-300">
                                        + {{ number_format((float) $convertedQuantity, 2, ',', '.') }} Kg
                                    </span>
                                @else
                                    <span class="text-red-300">
                                        - {{ number_format((float) $convertedQuantity, 2, ',', '.') }} Kg
                                    </span>
                                @endif
                            </td>

                            {{-- PETUGAS --}}
                            <td class="px-4 py-4 text-sm text-slate-300">
                                <span class="block truncate" title="{{ $transaction->user?->name ?? 'Tidak diketahui' }}">
                                    {{ $transaction->user?->name ?? 'Tidak diketahui' }}
                                </span>
                            </td>

                            {{-- KETERANGAN --}}
                            <td class="px-4 py-4 text-sm text-slate-300">
                                <div class="min-w-0 whitespace-normal break-words leading-relaxed">
                                    {{ $transaction->description ?: '-' }}
                                </div>

                                @if($transaction->is_return_damage ?? false)
                                    <span class="mt-2 inline-flex rounded-md border border-red-500/20 bg-red-500/10 px-2 py-1 text-xs font-semibold text-red-300">
                                        Pengembalian dari Barang Keluar {{ $transaction->damage_source_code }}
                                    </span>
                                @endif

                                @if($transaction->is_cancelled && $transaction->cancellation_reason)
                                    <div class="mt-2 rounded-lg border border-amber-500/20 bg-amber-500/10 p-3">
                                        <p class="text-xs font-semibold text-amber-300">
                                            Alasan Pembatalan
                                        </p>
                                        <p class="mt-1 whitespace-normal break-words text-xs leading-relaxed text-amber-200">
                                            {{ $transaction->cancellation_reason }}
                                        </p>
                                    </div>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td class="px-4 py-4">
                                @if($transaction->is_cancelled)
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-slate-700/40 px-3 py-1.5 text-xs font-semibold text-slate-400">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-teal-500/10 px-3 py-1.5 text-xs font-semibold text-teal-300">
                                        Tercatat
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-zinc-800 text-slate-500">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>

                                @if($historySearch !== '')
                                    <p class="mt-3 font-semibold text-slate-300">
                                        Transaksi tidak ditemukan
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Tidak ada riwayat stok yang cocok dengan kata kunci pencarian tersebut.
                                    </p>
                                @else
                                    <p class="mt-3 font-semibold text-slate-300">
                                        Belum ada riwayat stok produk
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Transaksi produksi, distribusi, dan kerusakan akan muncul di sini.
                                    </p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($stockTransactions->hasPages())
            <div class="border-t border-zinc-800 px-6 py-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-slate-500">
                        Menampilkan
                        <span class="font-semibold text-slate-300">{{ $stockTransactions->firstItem() }}</span>
                        sampai
                        <span class="font-semibold text-slate-300">{{ $stockTransactions->lastItem() }}</span>
                        dari
                        <span class="font-semibold text-slate-300">{{ $stockTransactions->total() }}</span>
                        transaksi
                    </p>

                    <div>
                        {{ $stockTransactions->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- STATUS PRODUK --}}
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6 shadow-lg">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Status Produk</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Kondisi ketersediaan stok produk saat ini.
                </p>
            </div>

            @if((float) $product->stock > 0)
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-4 py-2 text-sm font-semibold text-teal-300">
                    <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                    Tersedia
                </span>
            @else
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-red-500/20 bg-red-500/10 px-4 py-2 text-sm font-semibold text-red-300">
                    <span class="h-2 w-2 rounded-full bg-red-400"></span>
                    Stok Kosong
                </span>
            @endif
        </div>
    </div>

    {{-- INFORMASI HAK AKSES --}}
    <div class="rounded-2xl border border-teal-500/20 bg-zinc-900 p-6 shadow-lg">
        <div class="flex items-start gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4"/>
                </svg>
            </div>

            <div>
                <h2 class="font-bold text-white">Informasi Akses Produk</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                    Halaman ini digunakan untuk melihat informasi produk, memantau ketersediaan stok,
                    serta memeriksa riwayat pergerakan stok. Pengelolaan data produk seperti
                    penambahan, perubahan, dan penghapusan hanya dapat dilakukan oleh Owner.
                </p>
            </div>
        </div>
    </div>

</div>

@endsection
