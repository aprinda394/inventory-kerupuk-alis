@extends('layouts.app')

@section('title', $rawMaterial->name . ' - Detail Bahan Baku')

@section('content')

@php
    $totalIn = $rawMaterial->stockTransactions
        ->where('type', 'in')
        ->sum('quantity');

    $totalOut = $rawMaterial->stockTransactions
        ->where('type', 'out')
        ->sum('quantity');

    $totalTransactions = $rawMaterial->stockTransactions->count();

    $allDamages = $rawMaterial->batches
        ->flatMap(fn ($batch) => $batch->damages);

    $totalDamage = $allDamages->sum('quantity');
    $totalDamageRecords = $allDamages->count();

    $currentStock = (float) $rawMaterial->stock;
    $minimumStock = (float) $rawMaterial->minimum_stock;

    $isOutOfStock = $currentStock <= 0;
    $isLowStock = !$isOutOfStock && $currentStock <= $minimumStock;

    $purchaseBatches = $rawMaterial->batches
        ->where('source', 'purchase')
        ->values();
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-2 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('raw-materials.index') }}" class="transition hover:text-teal-400">Bahan Baku</a>
                <span>/</span>
                <span class="text-teal-400">Detail</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        INFORMASI PERSEDIAAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Detail Bahan Baku
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Informasi persediaan, kelompok stok, kerusakan, dan riwayat barang masuk serta keluar.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('raw-materials.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-800 hover:text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Kembali
                    </a>


                </div>
            </div>
        </div>
    </section>

    {{-- INFORMASI BAHAN BAKU --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-teal-500/20 bg-gradient-to-r from-teal-500/15 via-zinc-900 to-zinc-900 px-5 py-6 sm:px-6">
            <p class="text-sm font-medium text-teal-400">Informasi Bahan Baku</p>

            <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white">
                        {{ $rawMaterial->name }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Kode: {{ $rawMaterial->code }}
                    </p>
                </div>

                <span class="w-fit rounded-lg border border-teal-500/20 bg-teal-500/10 px-4 py-2 text-sm font-semibold text-teal-300">
                    {{ $rawMaterial->unit }}
                </span>
            </div>
        </div>

        <div class="p-5 sm:p-6">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- KODE --}}
                <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-5">
                    <p class="text-sm font-medium text-slate-400">Kode Bahan Baku</p>
                    <p class="mt-3 break-all text-xl font-bold text-white">
                        {{ $rawMaterial->code }}
                    </p>
                </div>

                {{-- NAMA --}}
                <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-5">
                    <p class="text-sm font-medium text-slate-400">Nama Bahan Baku</p>
                    <p class="mt-3 text-xl font-bold text-white">
                        {{ $rawMaterial->name }}
                    </p>
                </div>

                {{-- STOK --}}
                <div class="rounded-2xl border border-teal-500/20 bg-teal-500/10 p-5">
                    <p class="text-sm font-medium text-slate-400">Stok Saat Ini</p>
                    <p class="mt-3 text-2xl font-bold text-teal-400">
                        {{ number_format($currentStock, 2, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs font-medium text-slate-400">
                        {{ $rawMaterial->unit }}
                    </p>
                </div>

                {{-- MINIMUM --}}
                <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-5">
                    <p class="text-sm font-medium text-slate-400">Batas Minimum</p>
                    <p class="mt-3 text-2xl font-bold text-white">
                        {{ number_format($minimumStock, 2, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs font-medium text-slate-400">
                        {{ $rawMaterial->unit }}
                    </p>
                </div>

            </div>

            {{-- STATUS PERSEDIAAN --}}
            <div class="mt-5">

                @if($isOutOfStock)
                    <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-500/10 text-red-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18.14A2 2 0 003.54 21h16.92a2 2 0 001.72-2.86L13.7 3.86a2 2 0 00-3.4 0z"/>
                                </svg>
                            </span>

                            <div>
                                <p class="font-semibold text-red-300">Stok Habis</p>
                                <p class="mt-1 text-sm leading-relaxed text-red-400">
                                    Persediaan {{ $rawMaterial->name }} sudah habis. Segera lakukan penerimaan atau pembelian bahan baku sebelum digunakan untuk produksi.
                                </p>
                            </div>
                        </div>
                    </div>

                @elseif($isLowStock)
                    <div class="rounded-2xl border border-amber-500/20 bg-amber-500/10 p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18.14A2 2 0 003.54 21h16.92a2 2 0 001.72-2.86L13.7 3.86a2 2 0 00-3.4 0z"/>
                                </svg>
                            </span>

                            <div>
                                <p class="font-semibold text-amber-300">Stok di Bawah Batas Minimum</p>
                                <p class="mt-1 text-sm leading-relaxed text-amber-400">
                                    Persediaan {{ $rawMaterial->name }} tersisa {{ number_format($currentStock, 2, ',', '.') }} {{ $rawMaterial->unit }}, sedangkan batas minimum adalah {{ number_format($minimumStock, 2, ',', '.') }} {{ $rawMaterial->unit }}. Sebaiknya segera jadwalkan penambahan stok agar kebutuhan produksi tetap terpenuhi.
                                </p>
                            </div>
                        </div>
                    </div>

                @else
                    <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>

                            <div>
                                <p class="font-semibold text-emerald-300">Stok Aman</p>
                                <p class="mt-1 text-sm leading-relaxed text-emerald-400">
                                    Persediaan {{ $rawMaterial->name }} masih berada di atas batas minimum. Stok saat ini mencukupi berdasarkan batas minimum yang telah ditentukan.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </section>

    {{-- KELOMPOK STOK --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">Daftar Kelompok Stok</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Rincian persediaan berdasarkan setiap pembelian bahan baku.
                    </p>
                </div>

                <span class="w-fit rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-2 text-xs font-semibold text-teal-300">
                    {{ $purchaseBatches->count() }} Kelompok Stok
                </span>
            </div>
        </div>

        {{-- PENCARIAN KELOMPOK STOK --}}
        <div class="border-b border-zinc-800 p-5">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                </svg>

                <input type="text"
                       data-history-search="batch"
                       placeholder="Cari kode kelompok stok, petugas, atau tanggal..."
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
            </div>

            <p class="mt-2 text-xs text-slate-500" data-history-count="batch"></p>
        </div>

        @if($purchaseBatches->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px]">
                    <thead class="border-b border-zinc-800 bg-zinc-950/80">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode Kelompok Stok</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Asal Barang</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Dibeli Oleh</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Masuk</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah Awal</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Sisa Stok</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">
                        @foreach($purchaseBatches as $batch)
                            @php
                                $requestCode = preg_replace('/-\d+$/', '', $batch->batch_code);
                                $purchaseRequest = $purchaseRequestsByCode->get($requestCode);
                            @endphp

                            <tr data-history-row="batch" class="transition hover:bg-zinc-800/50">

                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-teal-300">
                                    {{ $batch->batch_code }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    Pembelian
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $purchaseRequest?->contact_name ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $batch->received_date ? $batch->received_date->format('d/m/Y') : '-' }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm text-slate-300">
                                    {{ number_format($batch->initial_quantity, 2, ',', '.') }}
                                    <span class="text-xs text-slate-500">{{ $rawMaterial->unit }}</span>
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-white">
                                    {{ number_format($batch->remaining_quantity, 2, ',', '.') }}
                                    <span class="text-xs font-normal text-slate-500">{{ $rawMaterial->unit }}</span>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if($batch->remaining_quantity > 0)
                                        <span class="inline-flex rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1 text-xs font-semibold text-slate-400">
                                            Habis
                                        </span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div data-history-empty="batch" hidden class="px-6 py-8 text-center text-sm text-slate-400">
                Kelompok stok tidak ditemukan berdasarkan pencarian.
            </div>

        @else
            <div class="px-6 py-12 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-2xl">
                    📦
                </div>

                <h3 class="font-semibold text-white">Belum Ada Pembelian</h3>
                <p class="mt-1 text-sm text-slate-400">
                    Belum terdapat kelompok stok dari pembelian bahan baku ini.
                </p>
            </div>
        @endif

    </section>

    {{-- RIWAYAT KERUSAKAN --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">Riwayat Kerusakan Bahan Baku</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Catatan bahan baku yang mengalami kerusakan.
                    </p>
                </div>

                <span class="w-fit rounded-lg border border-red-500/20 bg-red-500/10 px-3 py-2 text-xs font-semibold text-red-300">
                    {{ $totalDamageRecords }} Catatan
                </span>
            </div>
        </div>

        {{-- PENCARIAN KERUSAKAN --}}
        <div class="border-b border-zinc-800 p-5">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                </svg>

                <input type="text"
                       data-history-search="damage"
                       placeholder="Cari tanggal, kode kerusakan, jenis kerusakan, atau petugas..."
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
            </div>

            <p class="mt-2 text-xs text-slate-500" data-history-count="damage"></p>
        </div>

        @if($totalDamageRecords > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px]">
                    <thead class="border-b border-zinc-800 bg-zinc-950/80">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode Kerusakan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kelompok Stok</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis Kerusakan</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah Rusak</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Keterangan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Dicatat Oleh</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">
                        @foreach($allDamages->sortByDesc(fn ($damage) => $damage->damage_date)->values() as $damage)
                            <tr data-history-row="damage" class="transition hover:bg-zinc-800/50">
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $damage->damage_date->format('d/m/Y') }}
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-white">
                                    {{ $damage->damage_code }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $damage->batch->batch_code ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $damage->reason_label }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-red-400">
                                    -{{ number_format($damage->quantity, 2, ',', '.') }}
                                    <span class="text-xs font-normal text-slate-500">
                                        {{ $rawMaterial->unit }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $damage->description ?: '-' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $damage->user->name ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div data-history-empty="damage" hidden class="px-6 py-8 text-center text-sm text-slate-400">
                Riwayat kerusakan tidak ditemukan berdasarkan pencarian.
            </div>

        @else
            <div class="px-6 py-12 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-2xl">
                    ✓
                </div>

                <h3 class="font-semibold text-white">Belum Ada Kerusakan</h3>
                <p class="mt-1 text-sm text-slate-400">
                    Belum terdapat catatan kerusakan untuk bahan baku ini.
                </p>
            </div>
        @endif
    </section>

    {{-- RIWAYAT TRANSAKSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <h2 class="text-lg font-bold text-white">Riwayat Barang Masuk dan Keluar</h2>
            <p class="mt-1 text-sm text-slate-400">
                Daftar seluruh perubahan jumlah stok {{ $rawMaterial->name }}.
            </p>
        </div>

        {{-- PENCARIAN TRANSAKSI --}}
        <div class="border-b border-zinc-800 p-5">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                </svg>

                <input type="text"
                       data-history-search="transaction"
                       placeholder="Cari tanggal, jenis barang masuk/keluar, atau keterangan..."
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
            </div>

            <p class="mt-2 text-xs text-slate-500" data-history-count="transaction"></p>
        </div>

        @if($totalTransactions > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px]">
                    <thead class="border-b border-zinc-800 bg-zinc-950/80">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Keterangan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">
                        @foreach($rawMaterial->stockTransactions as $transaction)
                            <tr data-history-row="transaction" class="transition hover:bg-zinc-800/50">
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $transaction->transaction_date->format('d/m/Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($transaction->type === 'in')
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                            Barang Diterima
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                            Barang Digunakan
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    @if($transaction->type === 'in')
                                        <span class="font-semibold text-emerald-400">
                                            +{{ number_format($transaction->quantity, 2, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="font-semibold text-red-400">
                                            -{{ number_format($transaction->quantity, 2, ',', '.') }}
                                        </span>
                                    @endif

                                    <span class="ml-1 text-xs text-slate-500">
                                        {{ $rawMaterial->unit }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $transaction->description ?: '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div data-history-empty="transaction" hidden class="px-6 py-8 text-center text-sm text-slate-400">
                Riwayat transaksi tidak ditemukan berdasarkan pencarian.
            </div>

        @else
            <div class="px-6 py-14 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-2xl">
                    📋
                </div>

                <h3 class="font-semibold text-white">Belum Ada Transaksi</h3>
                <p class="mt-1 text-sm text-slate-400">
                    Belum terdapat catatan barang masuk atau keluar untuk bahan baku ini.
                </p>
            </div>
        @endif
    </section>

    {{-- RINGKASAN TRANSAKSI --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Transaksi</h2>
            <p class="mt-1 text-sm text-slate-400">
                Rekapitulasi seluruh perubahan stok bahan baku.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-xl">
                <p class="text-sm font-medium text-slate-400">Total Transaksi</p>
                <p class="mt-3 text-3xl font-bold text-white">
                    {{ $totalTransactions }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Seluruh transaksi stok</p>
            </div>

            <div class="rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5 shadow-xl">
                <p class="text-sm font-medium text-slate-400">Total Barang Diterima</p>
                <p class="mt-3 text-3xl font-bold text-emerald-400">
                    +{{ number_format($totalIn, 2, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-500">{{ $rawMaterial->unit }}</p>
            </div>

            <div class="rounded-2xl border border-red-500/20 bg-zinc-900 p-5 shadow-xl">
                <p class="text-sm font-medium text-slate-400">Total Barang Digunakan</p>
                <p class="mt-3 text-3xl font-bold text-red-400">
                    -{{ number_format($totalOut, 2, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-500">{{ $rawMaterial->unit }}</p>
            </div>

        </div>
    </section>

    {{-- RINGKASAN KERUSAKAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Kerusakan</h2>
            <p class="mt-1 text-sm text-slate-400">
                Rekapitulasi bahan baku yang mengalami kerusakan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-xl">
                <p class="text-sm font-medium text-slate-400">Total Catatan Kerusakan</p>
                <p class="mt-3 text-3xl font-bold text-white">
                    {{ $totalDamageRecords }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Jumlah kejadian kerusakan</p>
            </div>

            <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-5 shadow-xl">
                <p class="text-sm font-medium text-red-300">Total Bahan Baku Rusak</p>
                <p class="mt-3 text-3xl font-bold text-red-400">
                    {{ number_format($totalDamage, 2, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-red-300">{{ $rawMaterial->unit }}</p>
            </div>

        </div>
    </section>

</div>

{{-- FITUR PENCARIAN RIWAYAT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-history-search]').forEach(function (input) {

        const type = input.dataset.historySearch;

        const rows = Array.from(
            document.querySelectorAll(`[data-history-row="${type}"]`)
        );

        const countElement = document.querySelector(
            `[data-history-count="${type}"]`
        );

        const emptyElement = document.querySelector(
            `[data-history-empty="${type}"]`
        );

        function filterRows() {
            const keyword = input.value.toLocaleLowerCase('id').trim();

            let visibleCount = 0;

            rows.forEach(function (row) {
                const searchableText = row.textContent.toLocaleLowerCase('id');
                const matched = searchableText.includes(keyword);

                row.hidden = !matched;

                if (matched) {
                    visibleCount++;
                }
            });

            if (countElement) {
                countElement.textContent =
                    `Menampilkan ${visibleCount} dari ${rows.length} data`;
            }

            if (emptyElement) {
                emptyElement.hidden = visibleCount !== 0;
            }
        }

        input.addEventListener('input', filterRows);

        filterRows();
    });

});
</script>

@endsection
