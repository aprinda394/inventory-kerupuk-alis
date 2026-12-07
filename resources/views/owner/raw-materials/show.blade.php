@extends('layouts.app')

@section('title', 'Detail Bahan Baku')

@section('content')

@php
    $transactions = $rawMaterial->stockTransactions;

    $totalIncoming = $transactions
        ->where('type', 'in')
        ->sum('quantity');

    $totalOutgoing = $transactions
        ->where('type', 'out')
        ->sum('quantity');

    $allDamages = $rawMaterial->batches
        ->flatMap(fn ($batch) => $batch->damages)
        ->sortByDesc('damage_date')
        ->values();

    $totalDamage = $allDamages->sum('quantity');

    $sourceLabels = [
        'opening_stock' => 'Stok Awal',
        'purchase' => 'Pembelian',
        'adjustment' => 'Penambahan Stok',
    ];

    $stock = (float) $rawMaterial->stock;
    $minimumStock = (float) $rawMaterial->minimum_stock;
    $stockDifference = $stock - $minimumStock;

    // Riwayat transaksi, batch, dan produksi tidak menghalangi Soft Delete.
    // Penghapusan hanya ditentukan oleh stok bahan baku yang harus 0.
    $canDeleteMaster = round($stock, 2) === 0.0;
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">

        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">

            {{-- BREADCRUMB --}}
            <div class="mb-4 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('owner.dashboard') }}"
                   class="transition hover:text-teal-400">
                    Dashboard Owner
                </a>

                <span>/</span>

                <a href="{{ route('owner.raw-materials.index') }}"
                   class="transition hover:text-teal-400">
                    Persediaan Bahan Baku
                </a>

                <span>/</span>

                <span class="text-teal-400">Detail</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        DETAIL PERSEDIAAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Detail Bahan Baku
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Informasi persediaan, batch, riwayat kerusakan, dan transaksi stok bahan baku.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 self-start sm:self-center">
                    <a href="{{ route('owner.raw-materials.edit', $rawMaterial) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-4 py-3 text-sm font-bold text-zinc-950 transition hover:bg-teal-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l2.651 2.651M8 16l8.5-8.5a1.875 1.875 0 112.652 2.652L10.652 18.65a4 4 0 01-1.697 1.02L5 20l.33-3.955A4 4 0 016.35 14.35L8 16z"/>
                        </svg>
                        Edit Master
                    </a>

                    @if($canDeleteMaster)
                        <form action="{{ route('owner.raw-materials.destroy', $rawMaterial) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus master bahan baku {{ addslashes($rawMaterial->name) }}? Data master akan disembunyikan dari daftar aktif, sedangkan riwayat transaksi, batch, dan produksi tetap disimpan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-300 transition hover:bg-red-500/20">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12m-10 0V5h8v2m-9 0l1 13h8l1-13M10 11v5m4-5v5"/>
                                </svg>
                                Hapus
                            </button>
                        </form>
                    @else
                        <span class="inline-flex items-center rounded-xl border border-amber-500/20 bg-amber-500/10 px-3 py-2 text-xs text-amber-300">
                            Tidak dapat dihapus karena stok masih tersedia
                        </span>
                    @endif

                    <a href="{{ route('owner.raw-materials.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm font-semibold text-slate-300 transition hover:border-teal-500/40 hover:bg-zinc-700 hover:text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </section>


    {{-- INFORMASI UTAMA BAHAN BAKU --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-start sm:justify-between sm:p-6">

            <div>
                <span class="inline-flex rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-bold text-teal-300">
                    {{ $rawMaterial->code }}
                </span>

                <h2 class="mt-3 text-xl font-bold text-white sm:text-2xl">
                    {{ $rawMaterial->name }}
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Bahan baku produksi Kerupuk Alis
                </p>
            </div>

            {{-- STATUS --}}
            <div>
                @if($stock <= 0)
                    <span class="inline-flex items-center gap-2 rounded-full border border-red-500/20 bg-red-500/10 px-4 py-2 text-sm font-semibold text-red-400">
                        <span class="h-2 w-2 rounded-full bg-red-400"></span>
                        Stok Habis
                    </span>
                @elseif($stock <= $minimumStock)
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-500/20 bg-amber-500/10 px-4 py-2 text-sm font-semibold text-amber-400">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        Stok Menipis
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-4 py-2 text-sm font-semibold text-emerald-400">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Tersedia
                    </span>
                @endif
            </div>

        </div>

        <div class="grid grid-cols-1 gap-4 border-t border-zinc-800 p-5 sm:grid-cols-3 sm:p-6">

            {{-- STOK SAAT INI --}}
            <div class="relative overflow-hidden rounded-xl border border-teal-500/20 bg-teal-500/5 p-5">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">
                        Stok Saat Ini
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-xl">
                        📦
                    </span>
                </div>

                <p class="mt-4 text-2xl font-bold text-teal-300">
                    {{ number_format($stock, 2, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-teal-400">
                    {{ $rawMaterial->unit }}
                </p>

            </div>

            {{-- STOK MINIMUM --}}
            <div class="relative overflow-hidden rounded-xl border border-amber-500/20 bg-amber-500/5 p-5">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">
                        Stok Minimum
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-xl">
                        ⚠️
                    </span>
                </div>

                <p class="mt-4 text-2xl font-bold text-amber-400">
                    {{ number_format($minimumStock, 2, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-amber-400">
                    {{ $rawMaterial->unit }}
                </p>

            </div>

            {{-- SELISIH --}}
            <div class="relative overflow-hidden rounded-xl border border-violet-500/20 bg-violet-500/5 p-5">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">
                        Selisih Stok Minimum
                    </p>

                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 text-xl">
                        📊
                    </span>
                </div>

                <p class="mt-4 text-2xl font-bold {{ $stockDifference >= 0 ? 'text-violet-300' : 'text-red-400' }}">
                    {{ $stockDifference > 0 ? '+' : '' }}{{ number_format($stockDifference, 2, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-violet-400">
                    {{ $rawMaterial->unit }}
                </p>

            </div>

        </div>
    </section>


    {{-- DAFTAR BATCH --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="flex flex-col gap-3 border-b border-zinc-800 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-500/10 text-lg">
                        🗂️
                    </span>

                    <h2 class="font-bold text-white">
                        Daftar Batch Bahan Baku
                    </h2>
                </div>

                <p class="mt-2 text-xs text-slate-400">
                    Rincian stok berdasarkan kelompok penerimaan bahan baku.
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-semibold text-teal-300">
                {{ $rawMaterial->batches->count() }} Batch
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px]">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode Batch</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Sumber</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Masuk</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Stok Awal</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Sisa Stok</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($rawMaterial->batches as $batch)

                        <tr class="transition hover:bg-zinc-800/40">

                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 text-sm font-semibold text-teal-300">
                                {{ $batch->batch_code }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-300">
                                {{ $sourceLabels[$batch->source] ?? ucfirst(str_replace('_', ' ', $batch->source ?? '-')) }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-400">
                                {{ $batch->received_date ? \Carbon\Carbon::parse($batch->received_date)->format('d/m/Y') : '-' }}
                            </td>

                            <td class="px-6 py-4 text-right text-sm text-slate-300">
                                {{ number_format($batch->initial_quantity, 2, ',', '.') }}
                                {{ $rawMaterial->unit }}
                            </td>

                            <td class="px-6 py-4 text-right text-sm font-semibold text-white">
                                {{ number_format($batch->remaining_quantity, 2, ',', '.') }}
                                {{ $rawMaterial->unit }}
                            </td>

                            <td class="px-6 py-4 text-center">

                                @if($batch->remaining_quantity > 0)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-slate-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span>
                                        Habis
                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="text-3xl">🗂️</div>
                                <p class="mt-3 text-sm font-semibold text-white">
                                    Belum Terdapat Batch
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Belum ada kelompok penerimaan untuk bahan baku ini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </section>


    {{-- RIWAYAT KERUSAKAN --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="flex flex-col gap-3 border-b border-zinc-800 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-500/10 text-lg">
                        ⚠️
                    </span>

                    <h2 class="font-bold text-white">
                        Riwayat Kerusakan Bahan Baku
                    </h2>
                </div>

                <p class="mt-2 text-xs text-slate-400">
                    Catatan bahan baku yang rusak atau tidak layak digunakan.
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-400">
                {{ $allDamages->count() }} Catatan
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px]">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode Kerusakan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Batch</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Alasan</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Keterangan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($allDamages as $damage)

                        <tr class="transition hover:bg-zinc-800/40">

                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-400">
                                {{ $damage->damage_date ? \Carbon\Carbon::parse($damage->damage_date)->format('d/m/Y') : '-' }}
                            </td>

                            <td class="px-6 py-4 text-sm font-semibold text-red-300">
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
                                {{ $rawMaterial->unit }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-400">
                                {{ $damage->description ?: '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="text-3xl">✓</div>
                                <p class="mt-3 text-sm font-semibold text-white">
                                    Tidak Ada Catatan Kerusakan
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Belum ada bahan baku yang dicatat mengalami kerusakan.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </section>


    {{-- RIWAYAT TRANSAKSI STOK --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">

            <div class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-500/10 text-lg">
                    📋
                </span>

                <h2 class="font-bold text-white">
                    Riwayat Transaksi Stok
                </h2>
            </div>

            <p class="mt-2 text-xs text-slate-400">
                Daftar transaksi stok untuk bahan baku {{ $rawMaterial->name }}.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px]">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Keterangan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($transactions as $transaction)

                        <tr class="transition hover:bg-zinc-800/40">

                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-400">
                                {{ $transaction->transaction_date
                                    ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td class="px-6 py-4 text-center">

                                @if($transaction->type === 'in')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Stok Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                        Stok Keluar
                                    </span>
                                @endif

                            </td>

                            <td class="px-6 py-4 text-right text-sm font-semibold">

                                @if($transaction->type === 'in')
                                    <span class="text-emerald-400">+</span>
                                    <span class="text-white">
                                        {{ number_format($transaction->quantity, 2, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-red-400">-</span>
                                    <span class="text-white">
                                        {{ number_format($transaction->quantity, 2, ',', '.') }}
                                    </span>
                                @endif

                                <span class="text-slate-500">
                                    {{ $rawMaterial->unit }}
                                </span>

                            </td>

                            <td class="px-6 py-4 text-sm text-slate-400">
                                {{ $transaction->description ?: '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="text-3xl">📋</div>
                                <p class="mt-3 text-sm font-semibold text-white">
                                    Belum Ada Transaksi
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Belum terdapat riwayat transaksi stok bahan baku.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </section>


    {{-- RINGKASAN TRANSAKSI DAN KERUSAKAN --}}
    <section>

        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">
                Ringkasan Aktivitas Stok
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Akumulasi transaksi dan kerusakan bahan baku.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL TRANSAKSI --}}
            <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">
                        Total Transaksi
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-500/10 text-lg">
                        📋
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-white">
                    {{ $transactions->count() }}
                </p>

                <p class="mt-2 text-xs text-slate-500">
                    Seluruh transaksi stok
                </p>

            </div>

            {{-- TOTAL STOK MASUK --}}
            <div class="relative overflow-hidden rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">
                        Total Stok Masuk
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-lg">
                        ↙️
                    </span>
                </div>

                <p class="mt-4 text-2xl font-bold text-emerald-400">
                    +{{ number_format($totalIncoming, 2, ',', '.') }}
                </p>

                <p class="mt-2 text-xs text-slate-500">
                    {{ $rawMaterial->unit }}
                </p>

            </div>

            {{-- TOTAL STOK KELUAR --}}
            <div class="relative overflow-hidden rounded-2xl border border-red-500/20 bg-zinc-900 p-5">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">
                        Total Stok Keluar
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-500/10 text-lg">
                        ↗️
                    </span>
                </div>

                <p class="mt-4 text-2xl font-bold text-red-400">
                    -{{ number_format($totalOutgoing, 2, ',', '.') }}
                </p>

                <p class="mt-2 text-xs text-slate-500">
                    {{ $rawMaterial->unit }}
                </p>

            </div>

            {{-- TOTAL CATATAN KERUSAKAN --}}
            <div class="relative overflow-hidden rounded-2xl border border-amber-500/20 bg-zinc-900 p-5">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">
                        Catatan Kerusakan
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/10 text-lg">
                        ⚠️
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-amber-400">
                    {{ $allDamages->count() }}
                </p>

                <p class="mt-2 text-xs text-slate-500">
                    Jumlah kejadian kerusakan
                </p>

            </div>

        </div>

    </section>


    {{-- TOTAL BAHAN BAKU RUSAK --}}
    <section class="overflow-hidden rounded-2xl border border-red-500/20 bg-gradient-to-r from-red-500/10 via-zinc-900 to-zinc-900 p-5 sm:p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-500/10 text-lg">
                        ⚠️
                    </span>

                    <h2 class="font-bold text-white">
                        Total Bahan Baku Rusak
                    </h2>
                </div>

                <p class="mt-2 text-sm text-slate-400">
                    Akumulasi jumlah bahan baku yang dicatat mengalami kerusakan.
                </p>
            </div>

            <div class="sm:text-right">
                <p class="text-3xl font-bold text-red-400">
                    {{ number_format($totalDamage, 2, ',', '.') }}
                </p>

                <p class="mt-1 text-sm font-medium text-red-300">
                    {{ $rawMaterial->unit }}
                </p>
            </div>

        </div>

    </section>

</div>

@endsection
