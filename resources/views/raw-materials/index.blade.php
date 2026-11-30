@extends('layouts.app')

@section('title', 'Persediaan Bahan Baku')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <span class="text-teal-400">Persediaan Bahan Baku</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        INVENTARIS BAHAN BAKU
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Persediaan Bahan Baku
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Kelola jumlah persediaan, penerimaan, penggunaan, dan kondisi bahan baku untuk proses produksi Kerupuk Alis.
                    </p>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <a href="{{ route('raw-material-batch-damages.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-amber-500/20 bg-amber-500/10 px-4 py-3 text-sm font-semibold text-amber-300 transition hover:border-amber-500/40 hover:bg-amber-500/15">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v4m0 4h.01M10.3 3.86L1.82 18.14A2 2 0 003.54 21h16.92a2 2 0 001.72-2.86L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>
                        Riwayat Kerusakan
                    </a>

                    <div class="inline-flex items-center rounded-xl border border-zinc-700 bg-zinc-800/70 px-4 py-3 text-sm text-slate-400">
                        daftar bahan baku dikelola oleh Owner.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            <span class="font-bold">✓</span>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            <span class="font-bold">!</span>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4">
            <p class="font-semibold text-red-300">Terdapat kesalahan:</p>
            <ul class="mt-2 list-inside list-disc text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN UTAMA --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Persediaan</h2>
            <p class="mt-1 text-sm text-slate-400">
                Gambaran umum jumlah bahan baku dan kondisi stok saat ini.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            {{-- TOTAL BAHAN BAKU --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-500/40 hover:shadow-lg hover:shadow-teal-950/20">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-teal-500/5"></div>

                <div class="relative flex min-h-[125px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            Total Jenis Bahan Baku
                        </p>

                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">
                            {{ number_format($totalMaterials, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs font-medium text-teal-400">
                            Bahan baku terdaftar
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-2xl">
                        📦
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>

            {{-- STOK MENIPIS --}}
            <div class="group relative overflow-hidden rounded-2xl border border-amber-500/20 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-amber-500/40 hover:shadow-lg hover:shadow-amber-950/20">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-amber-500/5"></div>

                <div class="relative flex min-h-[125px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            Perlu Segera Diperhatikan
                        </p>

                        <p class="mt-4 text-3xl font-bold tracking-tight text-amber-400">
                            {{ number_format($lowStock, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs font-medium text-amber-400">
                            Stok mencapai atau di bawah batas minimum
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-2xl">
                        ⚠️
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-amber-500 to-transparent"></div>
            </div>

        </div>

        {{-- INFORMASI BATAS MINIMUM --}}
        <div class="mt-4 rounded-2xl border border-sky-500/20 bg-zinc-900 p-5">
            <div class="flex items-start gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-sky-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-white">
                        Informasi Batas Minimum Stok
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Batas minimum adalah jumlah persediaan terendah yang sebaiknya tersedia.
                        Jika stok sudah sama dengan atau lebih sedikit dari batas tersebut,
                        bahan baku perlu segera ditambah agar proses produksi tidak terganggu.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- RINGKASAN STOK PER SATUAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Jumlah Persediaan per Satuan</h2>
            <p class="mt-1 text-sm text-slate-400">
                Total stok bahan baku dikelompokkan berdasarkan satuan masing-masing.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            @forelse($stockByUnit as $stock)
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:border-teal-500/30">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-400">
                                Satuan {{ $stock->unit ?: 'Tidak ditentukan' }}
                            </p>

                            <p class="mt-3 text-2xl font-bold tracking-tight text-white">
                                {{ number_format((float) $stock->total_stock, 2, ',', '.') }}
                                <span class="text-base font-semibold text-teal-400">
                                    {{ $stock->unit }}
                                </span>
                            </p>
                        </div>

                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-xl">
                            ⚖️
                        </span>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-zinc-700 bg-zinc-900 p-6 sm:col-span-2 xl:col-span-3">
                    <p class="text-center text-sm text-slate-400">
                        Belum ada data persediaan bahan baku.
                    </p>
                </div>
            @endforelse

        </div>
    </section>

    {{-- DAFTAR BAHAN BAKU --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        {{-- HEADER TABEL --}}
        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>
                    <h2 class="text-lg font-bold text-white">Daftar Bahan Baku</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Data bahan baku yang digunakan dalam proses produksi.
                    </p>
                </div>

                <form method="GET"
                      action="{{ route('raw-materials.index') }}"
                      class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">

                    <div class="relative flex-1 lg:w-80">
                        <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>

                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari kode, nama, atau satuan..."
                               class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>
                        Cari
                    </button>

                    @if($search)
                        <a href="{{ route('raw-materials.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                            Reset
                        </a>
                    @endif

                </form>
            </div>

            @if($search)
                <div class="mt-4 flex items-center gap-2 text-xs text-slate-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                    Hasil pencarian untuk:
                    <span class="font-semibold text-teal-300">{{ $search }}</span>
                </div>
            @endif
        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px]">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Bahan Baku</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Satuan</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Stok Saat Ini</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Batas Minimum</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($rawMaterials as $material)
                        @php
                            $currentStock = (float) $material->stock;
                            $minimumStock = (float) $material->minimum_stock;
                            $isOutOfStock = $currentStock <= 0;
                            $isLowStock = !$isOutOfStock && $currentStock <= $minimumStock;
                        @endphp

                        <tr class="transition hover:bg-zinc-800/50">

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                {{ $rawMaterials->firstItem() + $loop->index }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-bold text-teal-300">
                                    {{ $material->code }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-white">
                                    {{ $material->name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Bahan untuk produksi
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                <span class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-slate-300">
                                    {{ $material->unit }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <p class="text-sm font-bold {{ $isOutOfStock ? 'text-red-400' : ($isLowStock ? 'text-amber-400' : 'text-emerald-400') }}">
                                    {{ number_format($currentStock, 2, ',', '.') }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">{{ $material->unit }}</p>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <p class="text-sm font-medium text-slate-300">
                                    {{ number_format($minimumStock, 2, ',', '.') }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">{{ $material->unit }}</p>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                @if($isOutOfStock)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                        Stok Habis
                                    </span>
                                @elseif($isLowStock)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                        Perlu Ditambah
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Stok Aman
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('raw-materials.show', $material) }}"
                                       class="rounded-lg border border-sky-500/20 bg-sky-500/10 p-2 text-sky-300 transition hover:bg-sky-500/20"
                                       title="Lihat detail">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7z"/>
                                        </svg>
                                    </a>

                                    {{-- ADMIN HANYA DAPAT MELIHAT DETAIL MASTER --}}

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-2xl">
                                    📦
                                </div>

                                <h3 class="mt-4 font-semibold text-white">
                                    @if($search)
                                        Bahan Baku Tidak Ditemukan
                                    @else
                                        Belum Ada Bahan Baku
                                    @endif
                                </h3>

                                <p class="mt-1 text-sm text-slate-400">
                                    @if($search)
                                        Tidak ada bahan baku yang sesuai dengan kata kunci pencarian.
                                    @else
                                        Silakan tambahkan data bahan baku terlebih dahulu.
                                    @endif
                                </p>

                                @if($search)
                                    <a href="{{ route('raw-materials.index') }}"
                                       class="mt-4 inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                                        Reset Pencarian
                                    </a>
                                @else
                                    <span class="mt-4 inline-flex items-center rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-slate-400">
                                        Master bahan baku dikelola oleh Owner.
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($rawMaterials->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $rawMaterials->links() }}
            </div>
        @endif

    </section>

    {{-- RIWAYAT STOK BAHAN BAKU --}}
    <section id="riwayat-stok" class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">
        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-sky-300">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <h2 class="text-lg font-bold text-white">Riwayat Stok Bahan Baku</h2>
                    </div>
                    <p class="mt-2 text-sm text-slate-400">
                        Catatan seluruh transaksi stok masuk dan keluar bahan baku.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 xl:min-w-[510px]">
                    <div class="rounded-xl border border-zinc-800 bg-zinc-950/70 p-3">
                        <p class="text-xs text-slate-500">Total Transaksi</p>
                        <p class="mt-1 text-xl font-bold text-white">
                            {{ number_format($totalTransactions, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/5 p-3">
                        <p class="text-xs text-slate-500">Total Stok Masuk</p>
                        <p class="mt-1 text-xl font-bold text-emerald-400">
                            {{ number_format((float) $totalStockIn, 2, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-rose-500/20 bg-rose-500/5 p-3">
                        <p class="text-xs text-slate-500">Total Stok Keluar</p>
                        <p class="mt-1 text-xl font-bold text-rose-400">
                            {{ number_format((float) $totalStockOut, 2, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- PENCARIAN DAN FILTER RIWAYAT --}}
            <form method="GET" action="{{ route('raw-materials.index') }}#riwayat-stok"
                  class="mt-5 flex flex-col gap-2 md:flex-row">
                @if($search)
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif

                <div class="relative min-w-0 flex-1">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>

                    <input type="text" name="history_search" value="{{ $historySearch }}"
                           placeholder="Cari kode transaksi, bahan baku, atau petugas..."
                           class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </div>

                <select name="history_type"
                        class="rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-slate-300 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    <option value="">Semua Jenis Transaksi</option>
                    <option value="in" @selected($historyType === 'in')>Stok Masuk</option>
                    <option value="out" @selected($historyType === 'out')>Stok Keluar</option>
                </select>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>
                    Terapkan
                </button>

                @if($historySearch || $historyType)
                    <a href="{{ route('raw-materials.index', array_filter(['search' => $search ?: null])) }}#riwayat-stok"
                       class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                        Reset
                    </a>
                @endif
            </form>

            @if($historySearch || $historyType)
                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
                    Filter aktif:

                    @if($historySearch)
                        <span class="rounded-md border border-zinc-700 bg-zinc-800 px-2 py-1 text-slate-300">
                            {{ $historySearch }}
                        </span>
                    @endif

                    @if($historyType)
                        <span class="rounded-md border border-zinc-700 bg-zinc-800 px-2 py-1 text-slate-300">
                            {{ $historyType === 'in' ? 'Stok Masuk' : 'Stok Keluar' }}
                        </span>
                    @endif
                </div>
            @endif
        </div>

        {{-- TABEL RIWAYAT TRANSAKSI --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px]">
                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode Transaksi</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Bahan Baku</th>
                        <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</th>
                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Petugas</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Keterangan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">
                    @forelse($transactions as $transaction)
                        <tr class="transition hover:bg-zinc-800/50">
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500">
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-lg border border-zinc-700 bg-zinc-800 px-2.5 py-1.5 text-xs font-semibold text-slate-300">
                                    {{ $transaction->transaction_code ?: '-' }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-300">
                                {{ $transaction->transaction_date ? $transaction->transaction_date->format('d/m/Y') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold text-white">
                                    {{ $transaction->rawMaterial->name ?? 'Bahan baku tidak tersedia' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $transaction->rawMaterial->code ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                @if($transaction->type === 'in')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-500/20 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                                        Keluar
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <p class="text-sm font-bold {{ $transaction->type === 'in' ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $transaction->type === 'in' ? '+' : '-' }}{{ number_format((float) $transaction->quantity, 2, ',', '.') }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $transaction->rawMaterial->unit ?? '' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-300">
                                {{ $transaction->user->name ?? '-' }}
                            </td>

                            <td class="max-w-[260px] px-5 py-4 text-sm text-slate-400">
                                <span class="line-clamp-2">
                                    {{ $transaction->description ?: '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-2xl">
                                    🧾
                                </div>

                                <h3 class="mt-4 font-semibold text-white">
                                    @if($historySearch || $historyType)
                                        Riwayat Stok Tidak Ditemukan
                                    @else
                                        Belum Ada Riwayat Stok
                                    @endif
                                </h3>

                                <p class="mt-1 text-sm text-slate-400">
                                    @if($historySearch || $historyType)
                                        Tidak ada transaksi yang sesuai dengan pencarian atau filter.
                                    @else
                                        Transaksi stok bahan baku yang tercatat akan muncul di bagian ini.
                                    @endif
                                </p>

                                @if($historySearch || $historyType)
                                    <a href="{{ route('raw-materials.index', array_filter(['search' => $search ?: null])) }}#riwayat-stok"
                                       class="mt-4 inline-flex items-center rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                                        Reset Filter
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION RIWAYAT STOK --}}
        @if($transactions->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $transactions->fragment('riwayat-stok')->links() }}
            </div>
        @endif
    </section>

    {{-- KETERANGAN STATUS --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
        <h3 class="font-semibold text-white">Keterangan Status Persediaan</h3>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-400"></span>
                <div>
                    <p class="text-sm font-semibold text-emerald-300">Stok Aman</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Jumlah stok masih lebih banyak dari batas minimum.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-amber-400"></span>
                <div>
                    <p class="text-sm font-semibold text-amber-300">Perlu Ditambah</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Jumlah stok sudah sama dengan atau di bawah batas minimum.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-red-400"></span>
                <div>
                    <p class="text-sm font-semibold text-red-300">Stok Habis</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Persediaan sudah tidak tersisa dan perlu segera diisi kembali.
                    </p>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
