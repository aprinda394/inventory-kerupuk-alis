@extends('layouts.app')

@section('title', 'Persediaan Produk')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-500">
                    <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                    <span>/</span>
                    <span class="text-teal-400">Persediaan Produk</span>
                </div>

                <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                    <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                    INVENTARIS PRODUK JADI
                </span>

                <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Persediaan Produk
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                    Pantau stok produk jadi, batch hasil produksi, serta riwayat pergerakan stok setelah pemeriksaan kualitas.
                </p>
            </div>

            {{-- INFORMASI HAK AKSES ADMIN --}}
            <div class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm font-medium text-slate-300">
                <svg class="h-5 w-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4"/>
                </svg>
                Data Produk: Lihat Saja
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.82 13.5A2 2 0 004.2 20h15.6a2 2 0 001.73-2.64l-7.82-13.5a2 2 0 00-3.42 0z"/>
            </svg>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- RINGKASAN PERSEDIAAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Persediaan</h2>
            <p class="mt-1 text-sm text-slate-400">
                Informasi jumlah jenis produk dan stok produk jadi yang tercatat.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            {{-- TOTAL PRODUK --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-teal-500/5"></div>

                <div class="relative flex min-h-[120px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Jenis Produk</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">
                            {{ number_format($totalProducts, 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-xs font-medium text-teal-400">
                            Produk yang terdaftar
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-2xl">
                        📦
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>

            {{-- TOTAL STOK --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-violet-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-violet-500/5"></div>

                <div class="relative flex min-h-[120px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Stok Produk Jadi</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-violet-300">
                            {{ number_format((float) $totalStock, 2, ',', '.') }}
                            <span class="text-base font-semibold">Kg</span>
                        </p>
                        <p class="mt-2 text-xs font-medium text-violet-400">
                            Akumulasi stok seluruh produk
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 text-2xl">
                        ⚖️
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-violet-500 to-transparent"></div>
            </div>

        </div>
    </section>

    {{-- AKSES CEPAT --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Pengelolaan Stok Produk</h2>
            <p class="mt-1 text-sm text-slate-400">
                Akses hasil produksi, distribusi, dan pencatatan produk rusak.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            {{-- HASIL PRODUKSI --}}
            <a href="{{ route('product-batches.index') }}"
               class="group flex items-center gap-4 rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:border-teal-500/40 hover:bg-zinc-800/80">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-xl">🗂️</span>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-white">Hasil Produksi</p>
                    <p class="mt-1 text-xs text-slate-400">Informasi stok berdasarkan batch produksi</p>
                </div>
                <svg class="h-5 w-5 text-slate-500 transition group-hover:translate-x-1 group-hover:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/>
                </svg>
            </a>

            {{-- DISTRIBUSI --}}
            <a href="{{ route('product-stock-transactions.index') }}"
               class="group flex items-center gap-4 rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:border-sky-500/40 hover:bg-zinc-800/80">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-xl">🚚</span>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-white">Distribusi</p>
                    <p class="mt-1 text-xs text-slate-400">Pencatatan produk keluar untuk distribusi</p>
                </div>
                <svg class="h-5 w-5 text-slate-500 transition group-hover:translate-x-1 group-hover:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/>
                </svg>
            </a>

            {{-- PRODUK RUSAK --}}
            <a href="{{ route('product-batch-damages.index') }}"
               class="group flex items-center gap-4 rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:border-amber-500/40 hover:bg-zinc-800/80">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-xl">⚠️</span>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-white">Produk Rusak</p>
                    <p class="mt-1 text-xs text-slate-400">Pencatatan kerusakan produk jadi</p>
                </div>
                <svg class="h-5 w-5 text-slate-500 transition group-hover:translate-x-1 group-hover:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/>
                </svg>
            </a>

        </div>
    </section>

    {{-- DAFTAR PRODUK --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">Daftar Produk Jadi</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Pantau jumlah stok dan informasi setiap produk.
                    </p>
                    <span class="mt-3 inline-flex items-center rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1 text-xs font-medium text-slate-300">
                        {{ number_format($products->total(), 0, ',', '.') }} data produk
                    </span>
                </div>

                {{-- PENCARIAN --}}
                <form method="GET" action="{{ route('products.index') }}"
                      class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">

                    <div class="relative min-w-0 flex-1 lg:w-80">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>

                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari kode atau nama produk..."
                               class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>
                        Cari
                    </button>

                    @if($search)
                        <a href="{{ route('products.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-sm">
                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="w-[6%] px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                        <th class="w-[17%] px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode Produk</th>
                        <th class="w-[25%] px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nama Produk</th>
                        <th class="w-[10%] px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Satuan</th>
                        <th class="w-[13%] px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Stok</th>
                        <th class="w-[13%] px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="w-[16%] px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">
                    @forelse($products as $index => $product)
                        @php
                            $currentStock = (float) $product->stock;
                            $isOutOfStock = $currentStock <= 0;
                        @endphp

                        <tr class="transition hover:bg-zinc-800/50">
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                {{ $products->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-bold text-teal-300">
                                    {{ $product->code }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-white">{{ $product->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">Produk jadi Kerupuk Alis</p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <span class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-slate-300">
                                    Kg
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <p class="font-bold {{ $isOutOfStock ? 'text-red-400' : 'text-emerald-400' }}">
                                    {{ number_format($currentStock, 2, ',', '.') }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">Kg</p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                @if($isOutOfStock)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                        Stok Habis
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Stok Tersedia
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI ADMIN: CATAT KERUSAKAN DAN DETAIL --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- CATAT KERUSAKAN --}}
                                    @if(!$isOutOfStock)
                                        <a href="{{ route('product-batch-damages.create') }}"
                                           title="Catat Kerusakan Produk"
                                           aria-label="Catat Kerusakan Produk"
                                           class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-red-500/20 bg-red-500/10 px-2.5 text-xs font-semibold text-red-300 transition hover:bg-red-500/20">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                                            </svg>
                                            Catat
                                        </a>
                                    @else
                                        <span title="Stok kosong, tidak ada produk yang dapat dicatat rusak"
                                              class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-zinc-700 bg-zinc-800 text-zinc-600">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                                            </svg>
                                        </span>
                                    @endif

                                    {{-- DETAIL PRODUK --}}
                                    <a href="{{ route('products.show', $product) }}"
                                       title="Lihat Detail Produk"
                                       aria-label="Lihat Detail Produk"
                                       class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-sky-500/20 bg-sky-500/10 text-sky-300 transition hover:bg-sky-500/20">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7z"/>
                                        </svg>
                                    </a>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-2xl">
                                    📦
                                </div>

                                <h3 class="mt-4 font-semibold text-white">
                                    {{ $search ? 'Produk Tidak Ditemukan' : 'Belum Ada Produk' }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-400">
                                    {{ $search
                                        ? 'Tidak ada produk yang sesuai dengan pencarian.'
                                        : 'Belum terdapat data produk yang dapat ditampilkan.' }}
                                </p>

                                @if($search)
                                    <a href="{{ route('products.index') }}"
                                       class="mt-4 inline-flex rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                                        Reset Pencarian
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($products->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $products->links() }}
            </div>
        @endif

    </section>

    {{-- INFORMASI ALUR STOK --}}
    <section class="rounded-2xl border border-sky-500/20 bg-zinc-900 p-5">
        <div class="flex items-start gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-sky-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
            </span>

            <div>
                <h3 class="font-semibold text-white">Alur Persediaan Produk Jadi</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                    Produk yang selesai diproduksi diperiksa terlebih dahulu melalui Quality Control.
                    Jumlah produk yang dinyatakan lolos QC kemudian dicatat sebagai stok produk jadi.
                    Perubahan stok akibat distribusi atau kerusakan dicatat dalam riwayat transaksi
                    agar jumlah persediaan dapat dipantau secara akurat.
                </p>
            </div>
        </div>
    </section>

</div>
@endsection
