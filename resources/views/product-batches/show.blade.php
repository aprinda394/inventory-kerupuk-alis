@extends('layouts.app')

@section('title', 'Detail Hasil Produksi')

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
            <div class="mb-2 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="transition hover:text-teal-400">Persediaan Produk</a>
                <span>/</span>
                <a href="{{ route('product-batches.index') }}" class="transition hover:text-teal-400">Hasil Produksi</a>
                <span>/</span>
                <span class="text-teal-400">Detail</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        DETAIL KELOMPOK PRODUKSI
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Detail Hasil Produksi
                    </h1>

                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Informasi persediaan dan riwayat pergerakan stok hasil produksi.
                    </p>

                    <p class="mt-3 text-sm font-semibold text-teal-300">
                        {{ $batch->batch_code }}
                    </p>
                </div>

                <a href="{{ route('product-batches.index') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:border-teal-500/30 hover:bg-zinc-700 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </section>

    {{-- RINGKASAN PRODUKSI --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Produksi</h2>
            <p class="mt-1 text-sm text-slate-400">
                Informasi jumlah stok dan pergerakan produk dari kelompok produksi ini.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- STOK AWAL --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-teal-500/5"></div>
                <div class="relative flex min-h-[110px] items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-400">Stok Awal</p>
                        <p class="mt-4 break-words text-2xl font-bold tracking-tight text-white">
                            {{ number_format((float) $batch->initial_quantity, 2, ',', '.') }}
                            <span class="text-sm font-semibold text-slate-400">Kg</span>
                        </p>
                        <p class="mt-2 text-xs font-medium text-teal-400">Jumlah awal produksi</p>
                    </div>
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-xl">📦</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>

            {{-- SISA STOK --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-violet-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-violet-500/5"></div>
                <div class="relative flex min-h-[110px] items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-400">Sisa Stok</p>
                        <p class="mt-4 break-words text-2xl font-bold tracking-tight text-violet-300">
                            {{ number_format((float) $batch->remaining_quantity, 2, ',', '.') }}
                            <span class="text-sm font-semibold text-slate-400">Kg</span>
                        </p>
                        <p class="mt-2 text-xs font-medium text-violet-400">Stok yang masih tersedia</p>
                    </div>
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 text-xl">⚖️</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-violet-500 to-transparent"></div>
            </div>

            {{-- DISTRIBUSI --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-sky-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-sky-500/5"></div>
                <div class="relative flex min-h-[110px] items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-400">Total Distribusi Aktif</p>
                        <p class="mt-4 break-words text-2xl font-bold tracking-tight text-sky-300">
                            {{ number_format((float) $totalDistributed, 2, ',', '.') }}
                            <span class="text-sm font-semibold text-slate-400">Kg</span>
                        </p>
                        <p class="mt-2 text-xs font-medium text-sky-400">Jumlah produk didistribusikan</p>
                    </div>
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-xl">🚚</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-sky-500 to-transparent"></div>
            </div>

            {{-- KERUSAKAN --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-red-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-red-500/5"></div>
                <div class="relative flex min-h-[110px] items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-400">Total Kerusakan</p>
                        <p class="mt-4 break-words text-2xl font-bold tracking-tight text-red-300">
                            {{ number_format((float) $totalDamaged, 2, ',', '.') }}
                            <span class="text-sm font-semibold text-slate-400">Kg</span>
                        </p>
                        <p class="mt-2 text-xs font-medium text-red-400">Jumlah produk rusak</p>
                    </div>
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-red-500/20 bg-red-500/10 text-xl">⚠️</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-red-500 to-transparent"></div>
            </div>

        </div>
    </section>

    {{-- INFORMASI PRODUKSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">
        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <h2 class="text-lg font-bold text-white">Informasi Produksi</h2>
            <p class="mt-1 text-sm text-slate-400">
                Identitas dan informasi detail kelompok hasil produksi.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-x-10 gap-y-6 p-5 sm:grid-cols-2 sm:p-6 lg:grid-cols-3">

            <div>
                <p class="text-xs font-medium text-slate-500">Kode Produksi</p>
                <p class="mt-2 break-words font-semibold text-teal-300">{{ $batch->batch_code }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Nama Produk</p>
                <p class="mt-2 font-semibold text-white">{{ $batch->product?->name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Kode Produk</p>
                <p class="mt-2 font-semibold text-white">{{ $batch->product?->code ?? '-' }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Asal Stok</p>
                <div class="mt-2">
                    @if($batch->source === 'opening_stock')
                        <span class="inline-flex rounded-full border border-sky-500/20 bg-sky-500/10 px-3 py-1.5 text-xs font-semibold text-sky-300">Stok Awal</span>
                    @else
                        <span class="inline-flex rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-semibold text-teal-300">Hasil Produksi</span>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Tanggal Produksi</p>
                <p class="mt-2 font-semibold text-white">{{ $batch->production_date?->format('d-m-Y') ?? 'Belum diketahui' }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Status Stok</p>
                <div class="mt-2">
                    @if($status === 'available')
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            Tersedia
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                            Stok Habis
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Dibuat Pada</p>
                <p class="mt-2 font-semibold text-white">{{ $batch->created_at?->format('d-m-Y H:i') ?? '-' }}</p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <div class="rounded-xl border border-zinc-800 bg-zinc-950/50 p-4">
                    <p class="text-xs font-medium text-slate-500">Catatan</p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $batch->notes ?: '-' }}</p>
                </div>
            </div>

        </div>
    </section>

    {{-- RIWAYAT DISTRIBUSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">Riwayat Distribusi</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Daftar transaksi distribusi yang menggunakan hasil produksi ini.
                    </p>
                    <span class="mt-3 inline-flex items-center rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1 text-xs font-medium text-slate-300">
                        {{ $allocations->count() }} data ditemukan
                    </span>
                </div>

                {{-- PENCARIAN DISTRIBUSI --}}
                <form method="GET" action="{{ route('product-batches.show', $batch) }}"
                      class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">

                    <input type="hidden" name="damage_search" value="{{ $damageSearch }}">

                    <div class="relative min-w-0 flex-1 lg:w-72">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>
                        <input type="text"
                               name="distribution_search"
                               value="{{ $distributionSearch }}"
                               placeholder="Cari tanggal, transaksi, petugas..."
                               class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>
                        Cari
                    </button>

                    @if($distributionSearch !== '')
                        <a href="{{ route('product-batches.show', array_merge(['productBatch' => $batch->id], $damageSearch !== '' ? ['damage_search' => $damageSearch] : [])) }}"
                           class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-sm">
                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Transaksi</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Petugas</th>
                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                        <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">
                    @forelse($allocations as $allocation)
                        <tr class="transition hover:bg-zinc-800/50">
                            <td class="px-5 py-4 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">
                                {{ $allocation->transaction?->transaction_date?->format('d-m-Y') ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-slate-300">
                                {{ $allocation->transaction?->description ?: 'Distribusi produk' }}
                            </td>
                            <td class="px-5 py-4 text-slate-400">
                                {{ $allocation->transaction?->user?->name ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-white">
                                {{ number_format((float) $allocation->quantity, 2, ',', '.') }} Kg
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                @if($allocation->transaction?->is_cancelled)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Aktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-xl">🚚</div>
                                <h3 class="mt-4 font-semibold text-white">
                                    {{ $distributionSearch !== '' ? 'Data Distribusi Tidak Ditemukan' : 'Belum Ada Riwayat Distribusi' }}
                                </h3>
                                <p class="mt-1 text-sm text-slate-400">
                                    {{ $distributionSearch !== '' ? 'Tidak ada transaksi yang sesuai dengan pencarian.' : 'Belum ada transaksi distribusi untuk kelompok produksi ini.' }}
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

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">Riwayat Kerusakan</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Daftar pencatatan produk rusak atau tidak layak jual.
                    </p>
                    <span class="mt-3 inline-flex items-center rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1 text-xs font-medium text-slate-300">
                        {{ $damages->count() }} data ditemukan
                    </span>
                </div>

                {{-- PENCARIAN KERUSAKAN --}}
                <form method="GET" action="{{ route('product-batches.show', $batch) }}"
                      class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">

                    <input type="hidden" name="distribution_search" value="{{ $distributionSearch }}">

                    <div class="relative min-w-0 flex-1 lg:w-72">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>
                        <input type="text"
                               name="damage_search"
                               value="{{ $damageSearch }}"
                               placeholder="Cari tanggal, alasan, petugas..."
                               class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>
                        Cari
                    </button>

                    @if($damageSearch !== '')
                        <a href="{{ route('product-batches.show', array_merge(['productBatch' => $batch->id], $distributionSearch !== '' ? ['distribution_search' => $distributionSearch] : [])) }}"
                           class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-sm">
                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Alasan</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Keterangan</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Petugas</th>
                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">
                    @forelse($damages as $damage)
                        <tr class="transition hover:bg-zinc-800/50">
                            <td class="px-5 py-4 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">
                                {{ $damage->damage_date?->format('d-m-Y') ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                                    {{ $damageLabels[$damage->reason] ?? $damage->reason }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-300">
                                {{ $damage->description ?: '-' }}
                            </td>
                            <td class="px-5 py-4 text-slate-400">
                                {{ $damage->user?->name ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-red-300">
                                {{ number_format((float) $damage->quantity, 2, ',', '.') }} Kg
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-xl">⚠️</div>
                                <h3 class="mt-4 font-semibold text-white">
                                    {{ $damageSearch !== '' ? 'Data Kerusakan Tidak Ditemukan' : 'Belum Ada Riwayat Kerusakan' }}
                                </h3>
                                <p class="mt-1 text-sm text-slate-400">
                                    {{ $damageSearch !== '' ? 'Tidak ada catatan kerusakan yang sesuai dengan pencarian.' : 'Belum ada pencatatan kerusakan untuk kelompok produksi ini.' }}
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
