@extends('layouts.app')

@section('title', 'Riwayat Distribusi Produk')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="transition hover:text-teal-400">Persediaan Produk</a>
                <span>/</span>
                <span class="text-teal-400">Distribusi</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-300">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        PENGELOLAAN DISTRIBUSI
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Riwayat Distribusi Produk
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Pantau barang keluar, penerimaan hasil produksi, dan perubahan stok produk jadi.
                    </p>
                </div>

                <a href="{{ route('product-stock-transactions.create') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-bold text-zinc-950 shadow-lg shadow-teal-950/20 transition hover:bg-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Distribusi
                </a>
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

    {{-- INFORMASI --}}
    <section class="rounded-2xl border border-sky-500/20 bg-zinc-900 p-5">
        <div class="flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-sky-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
            </div>

            <div>
                <h3 class="font-semibold text-white">
                    Informasi Pencatatan Stok
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                    Barang masuk tercatat otomatis dari hasil produksi yang lolos Quality Control.
                    Barang keluar dicatat Admin saat melakukan distribusi. Seluruh persediaan produk
                    disimpan dalam satuan Kg, sedangkan distribusi dapat menggunakan Kg, Pcs, atau Bal.
                </p>
            </div>
        </div>
    </section>

    {{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Stok Produk</h2>
            <p class="mt-1 text-sm text-slate-400">
                Gambaran keseluruhan transaksi perubahan stok produk jadi.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            {{-- TOTAL TRANSAKSI --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:-translate-y-1 hover:border-sky-500/30">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-sky-500/5"></div>

                <div class="relative flex min-h-[125px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Transaksi</p>

                        <p class="mt-4 text-3xl font-bold text-sky-400">
                            {{ number_format($totalTransactions ?? 0, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500">
                            Termasuk transaksi dibatalkan
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-sky-400">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-sky-500 to-transparent"></div>
            </div>

            {{-- BARANG MASUK --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:-translate-y-1 hover:border-emerald-500/30">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-emerald-500/5"></div>

                <div class="relative flex min-h-[125px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Barang Masuk</p>

                        <p class="mt-4 text-3xl font-bold text-emerald-400">
                            {{ number_format((float) ($totalStockIn ?? 0), 2, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500">
                            Hasil produksi yang lolos QC (Kg)
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-emerald-400">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 19V5m-7 7l7-7 7 7"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-500 to-transparent"></div>
            </div>

            {{-- BARANG KELUAR --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:-translate-y-1 hover:border-red-500/30">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-red-500/5"></div>

                <div class="relative flex min-h-[125px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Barang Keluar</p>

                        <p class="mt-4 text-3xl font-bold text-red-400">
                            {{ number_format((float) ($totalStockOut ?? 0), 2, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500">
                            Distribusi aktif (Kg)
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-red-500/20 bg-red-500/10 text-red-400">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 5v14m7-7l-7 7-7-7"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-red-500 to-transparent"></div>
            </div>

        </div>
    </section>

    {{-- PENCARIAN DAN FILTER --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-xl">
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Pencarian dan Filter</h2>
            <p class="mt-1 text-sm text-slate-400">
                Cari berdasarkan kode transaksi, nama produk, kode produk, atau jenis transaksi.
            </p>
        </div>

        <form method="GET"
              action="{{ route('product-stock-transactions.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-[minmax(0,1fr)_220px_auto] md:items-end">

            <div>
                <label for="search" class="mb-2 block text-xs font-semibold text-slate-400">
                    Cari Transaksi atau Produk
                </label>

                <div class="relative">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>

                    <input type="text"
                           name="search"
                           id="search"
                           value="{{ $search ?? '' }}"
                           placeholder="Kode transaksi atau nama produk..."
                           class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </div>
            </div>

            <div>
                <label for="type" class="mb-2 block text-xs font-semibold text-slate-400">
                    Jenis Transaksi
                </label>

                <select name="type"
                        id="type"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    <option value="" {{ ($type ?? '') === '' ? 'selected' : '' }}>
                        Semua Transaksi
                    </option>

                    <option value="in" {{ ($type ?? '') === 'in' ? 'selected' : '' }}>
                        Barang Masuk
                    </option>

                    <option value="out" {{ ($type ?? '') === 'out' ? 'selected' : '' }}>
                        Barang Keluar
                    </option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400 md:flex-none">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>
                    Cari
                </button>

                @if(!empty($search) || !empty($type))
                    <a href="{{ route('product-stock-transactions.index') }}"
                       class="inline-flex flex-1 items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white md:flex-none">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    {{-- DAFTAR RIWAYAT --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        {{-- HEADER TABEL --}}
        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">
                        Daftar Riwayat Transaksi Stok
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Seluruh perubahan stok produk yang tercatat dalam sistem.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-semibold text-teal-300">
                    {{ number_format($transactions->total(), 0, ',', '.') }} Data
                </span>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[1400px] border-collapse">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-5 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">No.</th>
                        <th class="px-5 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Kode Transaksi</th>
                        <th class="px-5 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
                        <th class="px-5 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Produk</th>
                        <th class="px-5 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Jenis</th>
                        <th class="px-5 py-4 text-right text-[10px] font-semibold uppercase tracking-wide text-slate-500">Jumlah Transaksi</th>
                        <th class="px-5 py-4 text-right text-[10px] font-semibold uppercase tracking-wide text-slate-500">Perubahan Stok</th>
                        <th class="px-5 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Dicatat Oleh</th>
                        <th class="px-5 py-4 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-500">Pengembalian Rusak</th>
                        <th class="px-5 py-4 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-4 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($transactions as $transaction)
                        <tr class="transition hover:bg-zinc-800/50">

                            {{-- NOMOR --}}
                            <td class="whitespace-nowrap px-5 py-5 text-xs text-slate-500">
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>

                            {{-- KODE TRANSAKSI --}}
                            <td class="whitespace-nowrap px-5 py-5">
                                @if($transaction->transaction_code)
                                    <span class="inline-flex rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-bold text-teal-300">
                                        {{ $transaction->transaction_code }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-500">Transaksi lama</span>
                                @endif
                            </td>

                            {{-- TANGGAL --}}
                            <td class="whitespace-nowrap px-5 py-5 text-xs text-slate-300">
                                {{ $transaction->transaction_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            {{-- PRODUK --}}
                            <td class="px-5 py-5">
                                <p class="text-xs font-semibold text-white">
                                    {{ $transaction->product?->name ?? 'Produk tidak ditemukan' }}
                                </p>

                                <p class="mt-2 text-[10px] text-slate-500">
                                    Kode: {{ $transaction->product?->code ?? '-' }}
                                </p>

                                @if($transaction->description)
                                    <p class="mt-2 max-w-xs truncate text-[10px] text-slate-500"
                                       title="{{ $transaction->description }}">
                                        {{ $transaction->description }}
                                    </p>
                                @endif
                            </td>

                            {{-- JENIS --}}
                            <td class="whitespace-nowrap px-5 py-5">
                                @if($transaction->type === 'out')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-[10px] font-semibold text-red-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                        Barang Keluar
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-[10px] font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Barang Masuk
                                    </span>
                                @endif
                            </td>

                            {{-- JUMLAH TRANSAKSI --}}
                            <td class="whitespace-nowrap px-5 py-5 text-right">
                                <p class="text-xs font-semibold tabular-nums text-white">
                                    {{ number_format((float) $transaction->quantity, 2, ',', '.') }}
                                    {{ $transaction->unit ?: 'Kg' }}
                                </p>
                            </td>

                            {{-- PERUBAHAN STOK --}}
                            <td class="whitespace-nowrap px-5 py-5 text-right">
                                <p class="text-xs font-bold tabular-nums {{ $transaction->type === 'out' ? 'text-red-400' : 'text-emerald-400' }}">
                                    {{ $transaction->type === 'out' ? '-' : '+' }}{{ number_format((float) $transaction->stock_quantity, 2, ',', '.') }} Kg
                                </p>

                                <p class="mt-2 text-[10px] text-slate-500">
                                    {{ $transaction->is_cancelled ? 'Tidak dihitung dalam stok aktif' : 'Dalam satuan Kg' }}
                                </p>
                            </td>

                            {{-- PENCATAT --}}
                            <td class="whitespace-nowrap px-5 py-5 text-xs text-slate-300">
                                {{ $transaction->user?->name ?? '-' }}
                            </td>

                            {{-- PENGEMBALIAN PRODUK RUSAK --}}
                            <td class="whitespace-nowrap px-5 py-5 text-center">
                                @if($transaction->type === 'out' && $transaction->has_returned_product)
                                    <span class="inline-flex rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-[10px] font-semibold text-amber-300">
                                        Sudah Dicatat
                                    </span>
                                    <p class="mt-2 text-[10px] font-semibold tabular-nums text-amber-200">
                                        {{ number_format((float) $transaction->returned_damage_quantity, 2, ',', '.') }} Kg
                                    </p>
                                @elseif($transaction->type === 'out')
                                    <span class="inline-flex rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1 text-[10px] font-semibold text-slate-400">
                                        Belum Ada
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-500">Tidak berlaku</span>
                                @endif
                            </td>

                            {{-- STATUS MASA BERLAKU TRANSAKSI --}}
                            <td class="whitespace-nowrap px-5 py-5 text-center">
                                @if($transaction->is_cancelled)
                                    <span class="inline-flex rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-[10px] font-semibold text-red-300">
                                        Dibatalkan
                                    </span>

                                    @if($transaction->cancellation_reason)
                                        <p class="mt-2 max-w-40 whitespace-normal text-left text-[10px] leading-relaxed text-slate-500"
                                           title="{{ $transaction->cancellation_reason }}">
                                            {{ $transaction->cancellation_reason }}
                                        </p>
                                    @endif
                                @elseif($transaction->type === 'in')
                                    <span class="inline-flex rounded-full border border-zinc-600 bg-zinc-700/50 px-3 py-1 text-[10px] font-semibold text-zinc-300">
                                        Selesai
                                    </span>
                                    <p class="mt-2 text-[10px] text-slate-500">
                                        Barang masuk hasil produksi
                                    </p>
                                @elseif($transaction->is_within_distribution_period)
                                    <span class="inline-flex rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-[10px] font-semibold text-emerald-300">
                                        Aktif
                                    </span>
                                    <p class="mt-2 text-[10px] text-slate-500">
                                        Masa pengembalian masih berlaku
                                    </p>
                                @else
                                    <span class="inline-flex rounded-full border border-zinc-600 bg-zinc-700/50 px-3 py-1 text-[10px] font-semibold text-zinc-300">
                                        Selesai
                                    </span>
                                    <p class="mt-2 text-[10px] text-slate-500">
                                        Batas pengembalian 14 hari berakhir
                                    </p>
                                @endif
                            </td>

                            {{-- AKSI / SHOW --}}
                            <td class="whitespace-nowrap px-5 py-5 text-center">
                                <div class="flex items-center justify-center">
                                    <a href="{{ route('product-stock-transactions.show', $transaction) }}"
                                       title="Lihat Detail Transaksi"
                                       aria-label="Lihat Detail Transaksi"
                                       class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-teal-500/20 bg-teal-500/10 text-teal-400 transition hover:border-teal-400/40 hover:bg-teal-500/20 hover:text-teal-300">

                                        {{-- ICON MATA --}}
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                                            <circle cx="12" cy="12" r="3" stroke-width="2"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="11" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800">
                                    <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M4 7h16M4 12h16M4 17h16"/>
                                    </svg>
                                </div>

                                <h3 class="mt-3 text-sm font-semibold text-white">
                                    @if(!empty($search) || !empty($type))
                                        Data Transaksi Tidak Ditemukan
                                    @else
                                        Belum Ada Riwayat Transaksi
                                    @endif
                                </h3>

                                <p class="mt-1 text-xs text-slate-400">
                                    @if(!empty($search) || !empty($type))
                                        Tidak ada transaksi yang sesuai dengan pencarian atau filter.
                                    @else
                                        Barang masuk akan tercatat otomatis dari hasil produksi yang lolos QC.
                                    @endif
                                </p>

                                @if(empty($search) && empty($type))
                                    <a href="{{ route('product-stock-transactions.create') }}"
                                       class="mt-4 inline-flex items-center rounded-lg bg-teal-500 px-4 py-2 text-xs font-semibold text-zinc-950 transition hover:bg-teal-400">
                                        Tambah Distribusi
                                    </a>
                                @else
                                    <a href="{{ route('product-stock-transactions.index') }}"
                                       class="mt-4 inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-xs font-semibold text-slate-300 transition hover:bg-zinc-700">
                                        Reset Filter
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($transactions->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $transactions->links() }}
            </div>
        @endif

    </section>

    {{-- KETERANGAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
        <h3 class="font-semibold text-white">Hal yang Perlu Diperhatikan</h3>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-red-400"></span>
                <div>
                    <p class="text-sm font-semibold text-red-300">Distribusi Mengurangi Stok</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Distribusi akan mengurangi stok produk dan stok batch penerimaan berdasarkan metode FIFO.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-teal-400"></span>
                <div>
                    <p class="text-sm font-semibold text-teal-300">Status Masa Berlaku</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Barang Masuk hasil produksi langsung berstatus Selesai. Barang Keluar berstatus Aktif selama masa pengembalian 14 hari masih berlaku, lalu berubah menjadi Selesai. Pembatalan Barang Keluar tetap dibatasi 24 jam.
                    </p>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
