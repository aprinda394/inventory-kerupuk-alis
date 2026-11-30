@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')

@section('content')
@php
    $statusStyles = [
        'Masuk' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
        'Disetujui' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
        'Selesai' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
        'Selesai Diterima' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
        'Diterima' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
        'Sesuai' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',

        'Keluar' => 'bg-red-500/10 text-red-400 border-red-500/20',
        'Ditolak' => 'bg-red-500/10 text-red-400 border-red-500/20',
        'Tidak Sesuai' => 'bg-red-500/10 text-red-400 border-red-500/20',
        'Dibatalkan' => 'bg-red-500/10 text-red-400 border-red-500/20',
        'Ada Kekurangan' => 'bg-red-500/10 text-red-400 border-red-500/20',

        'Menunggu Persetujuan' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
        'Menunggu QC' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
        'Sebagian Sesuai' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
        'Direncanakan' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
        'Berlangsung' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
    ];

    $categoryStyles = [
        'bahan_baku' => 'bg-teal-500/10 text-teal-400 border-teal-500/20',
        'produk_jadi' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
        'pembelian' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
        'penerimaan' => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20',
        'produksi' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
        'quality_control' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
    ];

    $defaultStatusStyle = 'bg-zinc-800 text-slate-300 border-zinc-700';
    $defaultCategoryStyle = 'bg-zinc-800 text-slate-300 border-zinc-700';
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-5 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('owner.dashboard') }}"
                   class="transition hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <span class="text-slate-300">Riwayat Aktivitas</span>
            </div>

            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                    <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                    MONITORING SISTEM
                </span>

                <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Riwayat Aktivitas
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                    Pantau seluruh aktivitas persediaan, pembelian, penerimaan,
                    produksi, Quality Control, dan distribusi.
                </p>
            </div>
        </div>
    </section>

    {{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Aktivitas</h2>
            <p class="mt-1 text-sm text-slate-400">
                Jumlah aktivitas berdasarkan filter yang sedang digunakan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Aktivitas</p>
                        <p class="mt-3 text-3xl font-bold tracking-tight text-white">
                            {{ number_format($totalActivities, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-teal-400">Sesuai filter aktif</p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </div>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-teal-500/20 bg-zinc-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Stok dan Persediaan</p>
                        <p class="mt-3 text-lg font-bold text-teal-400">Monitoring</p>
                        <p class="mt-1 text-xs text-slate-500">Bahan baku dan produk jadi</p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M20 7.5 12 12m0 0L4 7.5M12 12v9m8-13.5v9L12 21l-8-4.5v-9L12 3l8 4.5Z"/>
                        </svg>
                    </div>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-purple-500/20 bg-zinc-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Pembelian</p>
                        <p class="mt-3 text-lg font-bold text-purple-400">Monitoring</p>
                        <p class="mt-1 text-xs text-slate-500">Pengajuan dan penerimaan</p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-500/10 text-purple-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 8H6"/>
                            <circle cx="10" cy="20" r="1"/>
                            <circle cx="18" cy="20" r="1"/>
                        </svg>
                    </div>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-purple-500 to-transparent"></div>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Produksi dan QC</p>
                        <p class="mt-3 text-lg font-bold text-emerald-400">Monitoring</p>
                        <p class="mt-1 text-xs text-slate-500">Hasil produksi dan pemeriksaan</p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="m9 12 2 2 4-4m5-1a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/>
                        </svg>
                    </div>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-500 to-transparent"></div>
            </div>

        </div>
    </section>

    {{-- FILTER RIWAYAT --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 px-5 py-4">
            <h2 class="text-base font-bold text-white">Filter Riwayat</h2>
            <p class="mt-1 text-sm text-slate-400">
                Cari aktivitas berdasarkan kategori, kata kunci, atau tanggal.
            </p>
        </div>

        <form method="GET" action="{{ route('owner.history.index') }}" class="p-5">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- KATEGORI --}}
                <div>
                    <label for="category" class="mb-2 block text-xs font-semibold text-slate-400">
                        Jenis Aktivitas
                    </label>

                    <select
                        name="category"
                        id="category"
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-slate-200 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                        <option value="">Semua Aktivitas</option>

                        <option value="bahan_baku" @selected($selectedCategory === 'bahan_baku')>
                            Stok Bahan Baku
                        </option>

                        <option value="pembelian" @selected($selectedCategory === 'pembelian')>
                            Pengajuan Pembelian
                        </option>

                        <option value="penerimaan" @selected($selectedCategory === 'penerimaan')>
                            Penerimaan Bahan Baku
                        </option>

                        <option value="produksi" @selected($selectedCategory === 'produksi')>
                            Produksi
                        </option>

                        <option value="quality_control" @selected($selectedCategory === 'quality_control')>
                            Quality Control
                        </option>

                        <option value="produk_jadi" @selected($selectedCategory === 'produk_jadi')>
                            Stok Produk Jadi / Distribusi
                        </option>
                    </select>
                </div>

                {{-- PENCARIAN --}}
                <div>
                    <label for="search" class="mb-2 block text-xs font-semibold text-slate-400">
                        Pencarian
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ $search }}"
                        placeholder="Nama barang, kode, pengguna..."
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-slate-200 placeholder:text-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

                {{-- TANGGAL AWAL --}}
                <div>
                    <label for="date_from" class="mb-2 block text-xs font-semibold text-slate-400">
                        Dari Tanggal
                    </label>

                    <input
                        type="date"
                        name="date_from"
                        id="date_from"
                        value="{{ $dateFrom }}"
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-slate-200 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

                {{-- TANGGAL AKHIR --}}
                <div>
                    <label for="date_to" class="mb-2 block text-xs font-semibold text-slate-400">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        name="date_to"
                        id="date_to"
                        value="{{ $dateTo }}"
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-slate-200 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

            </div>

            <div class="mt-5 flex flex-wrap justify-end gap-2 border-t border-zinc-800 pt-4">

                <a
                    href="{{ route('owner.history.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-zinc-700"
                >
                    Reset Filter
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-teal-500 px-5 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0z"/>
                    </svg>
                    Terapkan Filter
                </button>

            </div>

        </form>
    </section>

    {{-- DAFTAR RIWAYAT --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        {{-- HEADER DAFTAR --}}
        <div class="flex flex-col gap-2 border-b border-zinc-800 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-white">
                    Daftar Riwayat Aktivitas
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Catatan aktivitas sistem untuk pemantauan Owner.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-1.5 text-xs text-slate-400">
                {{ $history->total() }} data
            </span>
        </div>

        {{-- DAFTAR AKTIVITAS --}}
        @forelse ($history as $activity)

            @php
                $statusColor = $statusStyles[$activity['status']] ?? $defaultStatusStyle;
                $categoryColor = $categoryStyles[$activity['category']] ?? $defaultCategoryStyle;
            @endphp

            <div class="border-b border-zinc-800 p-5 last:border-b-0 transition hover:bg-zinc-800/20">

                <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">

                    {{-- INFORMASI UTAMA --}}
                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center gap-2">

                            <h3 class="break-words text-sm font-semibold text-white">
                                {{ $activity['title'] }}
                            </h3>

                            <span class="inline-flex rounded-md border px-2 py-1 text-xs font-medium {{ $categoryColor }}">
                                {{ $activity['category_label'] }}
                            </span>

                        </div>

                        <p class="mt-2 text-sm font-medium text-slate-300">
                            {{ $activity['item'] }}
                        </p>

                        @if (!empty($activity['description']))
                            <div class="mt-3 rounded-lg border border-zinc-800 bg-zinc-950/70 px-3 py-3">
                                <p class="whitespace-pre-line break-words text-sm leading-relaxed text-slate-400">{{ $activity['description'] }}</p>
                            </div>
                        @endif

                        {{-- INFORMASI TANGGAL DAN PENGGUNA --}}
                        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-xs text-slate-500">

                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/>
                                </svg>

                                <span>
                                    {{ $activity['date']
                                        ? \Carbon\Carbon::parse($activity['date'])->format('d-m-Y')
                                        : '-' }}
                                </span>
                            </span>

                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>

                                <span>
                                    Pengguna:
                                    <span class="font-medium text-slate-400">
                                        {{ $activity['user'] }}
                                    </span>
                                </span>
                            </span>

                        </div>

                    </div>

                    {{-- JUMLAH DAN STATUS --}}
                    <div class="flex flex-wrap items-start gap-2 xl:w-64 xl:shrink-0 xl:justify-end">

                        @if (
                            isset($activity['quantity'])
                            && $activity['quantity'] !== '-'
                            && $activity['quantity'] !== ''
                        )
                            <div class="min-w-28 rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2 text-right">
                                <p class="text-xs text-slate-500">
                                    {{ $activity['category'] === 'quality_control'
                                        ? 'Jumlah Lolos QC'
                                        : 'Jumlah' }}
                                </p>

                                <p class="mt-1 text-sm font-semibold text-white">
                                    {{ $activity['quantity'] }}
                                    <span class="text-xs font-medium text-slate-400">
                                        {{ $activity['unit'] }}
                                    </span>
                                </p>
                            </div>
                        @endif

                        @if (
                            isset($activity['stock_quantity'])
                            && $activity['stock_quantity'] !== null
                        )
                            <div class="min-w-28 rounded-lg border border-teal-500/20 bg-teal-500/5 px-3 py-2 text-right">
                                <p class="text-xs text-teal-400">
                                    Konversi Stok
                                </p>

                                <p class="mt-1 text-sm font-semibold text-white">
                                    {{ $activity['stock_quantity'] }}
                                    <span class="text-xs font-medium text-slate-400">Kg</span>
                                </p>
                            </div>
                        @endif

                        <div class="w-full xl:text-right">
                            <span class="inline-flex items-center rounded-full border px-3 py-1.5 text-xs font-semibold {{ $statusColor }}">
                                <span class="mr-2 h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{ $activity['status'] }}
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        @empty

            {{-- DATA KOSONG --}}
            <div class="px-5 py-16 text-center">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-950 text-slate-500">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-7 w-7"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                    </svg>
                </div>

                <h3 class="mt-4 text-sm font-semibold text-white">
                    Belum Ada Riwayat
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Belum ada aktivitas yang sesuai dengan filter yang dipilih.
                </p>

                @if ($selectedCategory || $search || $dateFrom || $dateTo)
                    <a
                        href="{{ route('owner.history.index') }}"
                        class="mt-4 inline-flex rounded-lg bg-teal-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400"
                    >
                        Reset Filter
                    </a>
                @endif

            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if ($history->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4">
                {{ $history->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
