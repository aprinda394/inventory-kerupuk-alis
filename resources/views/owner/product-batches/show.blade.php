@extends('layouts.app')

@section('title', 'Detail Produksi')

@section('content')
@php
    $status = (float) $batch->remaining_quantity <= 0
        ? 'habis'
        : 'available';

    $damageLabels = [
        'stale' => 'Melempem',
        'moldy' => 'Berjamur',
        'damaged_packaging' => 'Kemasan Rusak',
        'unfit_for_sale' => 'Tidak Layak Jual',
        'other' => 'Lainnya',
    ];
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-4 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard Owner
                </a>
                <span>/</span>
                <a href="{{ route('owner.product-batches.index') }}" class="transition hover:text-teal-400">
                    Riwayat Produksi
                </a>
                <span>/</span>
                <span class="text-teal-400">Detail Produksi</span>
            </div>

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        DETAIL PERSEDIAAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Detail Produksi
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Informasi persediaan dan riwayat pergerakan stok hasil produksi.
                    </p>
                </div>

                <a href="{{ route('owner.product-batches.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>

            <div class="mt-5 inline-flex items-center gap-2 rounded-xl border border-teal-500/20 bg-teal-500/10 px-3 py-2">
                <span class="text-xs text-slate-400">Kode Produksi</span>
                <span class="text-sm font-bold text-teal-400">
                    {{ $batch->batch_code }}
                </span>
            </div>
        </div>
    </section>

    {{-- RINGKASAN PRODUKSI --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Persediaan</h2>
            <p class="mt-1 text-sm text-slate-500">
                Ikhtisar stok awal, stok tersisa, distribusi, dan kerusakan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Stok Awal</p>
                <div class="mt-3 flex items-baseline gap-1">
                    <span class="text-3xl font-bold text-white tabular-nums">
                        {{ number_format($batch->initial_quantity, 2, ',', '.') }}
                    </span>
                    <span class="text-sm text-slate-500">Kg</span>
                </div>
            </div>

            <div class="rounded-2xl border border-teal-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Sisa Stok</p>
                <div class="mt-3 flex items-baseline gap-1">
                    <span class="text-3xl font-bold text-teal-400 tabular-nums">
                        {{ number_format($batch->remaining_quantity, 2, ',', '.') }}
                    </span>
                    <span class="text-sm text-slate-500">Kg</span>
                </div>
            </div>

            <div class="rounded-2xl border border-sky-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Total Distribusi Aktif</p>
                <div class="mt-3 flex items-baseline gap-1">
                    <span class="text-3xl font-bold text-sky-400 tabular-nums">
                        {{ number_format($totalDistributed, 2, ',', '.') }}
                    </span>
                    <span class="text-sm text-slate-500">Kg</span>
                </div>
            </div>

            <div class="rounded-2xl border border-red-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Total Kerusakan</p>
                <div class="mt-3 flex items-baseline gap-1">
                    <span class="text-3xl font-bold text-red-400 tabular-nums">
                        {{ number_format($totalDamaged, 2, ',', '.') }}
                    </span>
                    <span class="text-sm text-slate-500">Kg</span>
                </div>
            </div>

        </div>
    </section>

    {{-- INFORMASI PRODUKSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-800 px-5 py-4 sm:px-7">
            <h2 class="text-lg font-bold text-white">Informasi Produksi</h2>
            <p class="mt-1 text-sm text-slate-500">
                Identitas dan detail hasil produksi.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-x-10 gap-y-7 p-5 sm:grid-cols-2 sm:p-7 lg:grid-cols-3">

            <div>
                <p class="text-xs font-medium text-slate-500">Kode Produksi</p>
                <p class="mt-2 break-words font-semibold text-teal-400">
                    {{ $batch->batch_code }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Nama Produk</p>
                <p class="mt-2 font-semibold text-white">
                    {{ $batch->product?->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Kode Produk</p>
                <p class="mt-2 font-semibold text-slate-300">
                    {{ $batch->product?->code ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Asal Stok</p>
                <div class="mt-2">
                    <span class="inline-flex rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-2 text-xs font-semibold text-teal-400">
                        {{ $batch->source === 'opening_stock' ? 'Stok Awal' : 'Hasil Produksi' }}
                    </span>
                </div>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Tanggal Produksi</p>
                <p class="mt-2 font-semibold text-slate-300">
                    {{ $batch->production_date?->format('d-m-Y') ?? 'Belum diketahui' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Status Stok</p>
                <div class="mt-2">
                    @if($status === 'available')
                        <span class="inline-flex rounded-lg border border-emerald-500/20 bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-400">
                            Tersedia
                        </span>
                    @else
                        <span class="inline-flex rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-xs font-semibold text-slate-400">
                            Stok Habis
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Dibuat Pada</p>
                <p class="mt-2 font-semibold text-slate-300">
                    {{ $batch->created_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <p class="text-xs font-medium text-slate-500">Catatan</p>
                <div class="mt-2 rounded-xl border border-zinc-800 bg-zinc-950/60 p-4">
                    <p class="text-sm leading-relaxed text-slate-300">
                        {{ $batch->notes ?: '-' }}
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- RIWAYAT DISTRIBUSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="flex flex-col justify-between gap-2 border-b border-zinc-800 px-5 py-4 sm:flex-row sm:items-center sm:px-7">
            <div>
                <h2 class="text-lg font-bold text-white">Riwayat Distribusi</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar transaksi distribusi yang menggunakan hasil produksi ini.
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1 text-xs font-medium text-slate-400">
                {{ $allocations->count() }} data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">No</th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Tanggal</th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Transaksi</th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Petugas</th>
                        <th class="whitespace-nowrap px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Jumlah</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($allocations as $allocation)
                        <tr class="transition hover:bg-zinc-800/50">

                            <td class="px-5 py-5 text-slate-500 sm:px-7">
                                {{ $loop->iteration }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 text-slate-400 sm:px-7">
                                {{ $allocation->transaction?->transaction_date?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="max-w-xs px-5 py-5 text-slate-300 sm:px-7">
                                {{ $allocation->transaction?->description ?: 'Distribusi produk' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 text-slate-400 sm:px-7">
                                {{ $allocation->transaction?->user?->name ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 text-right font-semibold text-white sm:px-7">
                                {{ number_format($allocation->quantity, 2, ',', '.') }} Kg
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 text-center sm:px-7">
                                @if($allocation->transaction?->is_cancelled)
                                    <span class="inline-flex rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-400">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-400">
                                        Aktif
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center sm:px-7">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 text-slate-500">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <p class="mt-3 font-semibold text-white">
                                    Belum Ada Riwayat Distribusi
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada transaksi distribusi untuk produksi ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </section>

    {{-- RIWAYAT KERUSAKAN --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="flex flex-col justify-between gap-2 border-b border-zinc-800 px-5 py-4 sm:flex-row sm:items-center sm:px-7">
            <div>
                <h2 class="text-lg font-bold text-white">Riwayat Kerusakan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar pencatatan produk rusak atau tidak layak jual.
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1 text-xs font-medium text-slate-400">
                {{ $damages->count() }} data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">No</th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Tanggal</th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Alasan</th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Keterangan</th>
                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Petugas</th>
                        <th class="whitespace-nowrap px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-7">Jumlah</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($damages as $damage)
                        <tr class="transition hover:bg-zinc-800/50">

                            <td class="px-5 py-5 text-slate-500 sm:px-7">
                                {{ $loop->iteration }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 text-slate-400 sm:px-7">
                                {{ $damage->damage_date?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 sm:px-7">
                                <span class="inline-flex rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-400">
                                    {{ $damageLabels[$damage->reason] ?? $damage->reason }}
                                </span>
                            </td>

                            <td class="max-w-xs px-5 py-5 text-slate-300 sm:px-7">
                                {{ $damage->description ?: '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 text-slate-400 sm:px-7">
                                {{ $damage->user?->name ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 text-right font-semibold text-white sm:px-7">
                                {{ number_format($damage->quantity, 2, ',', '.') }} Kg
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center sm:px-7">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 text-slate-500">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 9v4m0 4h.01M10.3 3.9l-8 14A2 2 0 004 21h16a2 2 0 001.7-3.1l-8-14a2 2 0 00-3.4 0z"/>
                                    </svg>
                                </div>
                                <p class="mt-3 font-semibold text-white">
                                    Belum Ada Riwayat Kerusakan
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada pencatatan kerusakan untuk produksi ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
