@extends('layouts.app')

@section('title', 'Hasil Produksi')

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
                <span class="text-teal-400">Hasil Produksi</span>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                RIWAYAT PRODUKSI PRODUK JADI
            </span>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Hasil Produksi
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                Pantau catatan hasil produksi, jumlah stok awal, sisa stok, serta riwayat setiap kelompok produksi produk jadi.
            </p>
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

    {{-- RINGKASAN HASIL PRODUKSI --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Hasil Produksi</h2>
            <p class="mt-1 text-sm text-slate-400">
                Informasi jumlah kelompok produksi dan total stok produk jadi yang tersisa.
            </p>
        </div>

        {{-- Ketiga kartu memiliki ukuran dan lebar yang sama --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {{-- TOTAL PRODUKSI --}}
            <div class="group relative flex min-w-0 flex-col justify-between overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-teal-500/5"></div>

                <div class="relative flex min-h-[120px] items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-400">Total Catatan Produksi</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">
                            {{ number_format($summary['total'], 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-xs font-medium text-teal-400">
                            Seluruh kelompok produksi
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-2xl">
                        🗂️
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>

            {{-- PRODUKSI TERSEDIA --}}
            <div class="group relative flex min-w-0 flex-col justify-between overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-emerald-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-emerald-500/5"></div>

                <div class="relative flex min-h-[120px] items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-400">Produksi Tersedia</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-emerald-300">
                            {{ number_format($summary['available'], 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-xs font-medium text-emerald-400">
                            Kelompok yang masih memiliki stok
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-2xl">
                        📦
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-500 to-transparent"></div>
            </div>

            {{-- TOTAL SISA STOK --}}
            <div class="group relative flex min-w-0 flex-col justify-between overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-violet-500/40">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-violet-500/5"></div>

                <div class="relative flex min-h-[120px] items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-400">Total Sisa Stok</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-violet-300">
                            {{ number_format((float) $summary['remaining_stock'], 2, ',', '.') }}
                            <span class="text-base font-semibold">Kg</span>
                        </p>
                        <p class="mt-2 text-xs font-medium text-violet-400">
                            Akumulasi sisa stok seluruh batch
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

    {{-- DAFTAR HASIL PRODUKSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-4">

                <div>
                    <h2 class="text-lg font-bold text-white">Daftar Hasil Produksi</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Pantau informasi setiap kelompok produksi dan jumlah stok yang masih tersedia.
                    </p>

                    <span class="mt-3 inline-flex items-center rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1 text-xs font-medium text-slate-300">
                        {{ number_format($batches->total(), 0, ',', '.') }} data produksi
                    </span>
                </div>

                {{-- PENCARIAN DAN FILTER --}}
                <form method="GET" action="{{ route('product-batches.index') }}"
                      class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">

                    <div class="relative min-w-0 xl:col-span-2">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari kode produksi atau nama produk..."
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                        >
                    </div>

                    <select
                        name="product_id"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    >
                        <option value="">Semua Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>

                    <select
                        name="status"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    >
                        <option value="">Semua Status</option>
                        <option value="available" @selected(request('status') === 'available')>Stok Tersedia</option>
                        <option value="empty" @selected(request('status') === 'empty')>Stok Habis</option>
                    </select>

                    <div class="flex flex-wrap gap-2 md:col-span-2 xl:col-span-4">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                            </svg>
                            Cari
                        </button>

                        @if(request()->filled('search') || request()->filled('product_id') || request()->filled('status'))
                            <a href="{{ route('product-batches.index') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                                Reset
                            </a>
                        @endif
                    </div>

                </form>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-sm">
                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="w-[6%] px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No</th>
                        <th class="w-[17%] px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode Produksi</th>
                        <th class="w-[23%] px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nama Produk</th>
                        <th class="w-[14%] px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Produksi</th>
                        <th class="w-[12%] px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Stok Awal</th>
                        <th class="w-[12%] px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Sisa Stok</th>
                        <th class="w-[10%] px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="w-[6%] px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">
                    @forelse($batches as $index => $batch)
                        @php
                            $remainingStock = (float) $batch->remaining_quantity;
                            $isEmpty = $remainingStock <= 0;
                        @endphp

                        <tr class="transition hover:bg-zinc-800/50">

                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                {{ $batches->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-bold text-teal-300">
                                    {{ $batch->batch_code }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-white">
                                    {{ $batch->product?->name ?? 'Produk tidak ditemukan' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $batch->product?->code ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center text-slate-400">
                                {{ $batch->production_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <p class="font-semibold text-slate-300">
                                    {{ number_format((float) $batch->initial_quantity, 2, ',', '.') }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">Kg</p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <p class="font-bold {{ $isEmpty ? 'text-red-400' : 'text-emerald-400' }}">
                                    {{ number_format($remainingStock, 2, ',', '.') }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">Kg</p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                @if($isEmpty)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                        Stok Habis
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Tersedia
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-center">
                                    <a href="{{ route('product-batches.show', $batch) }}"
                                       title="Lihat Detail Hasil Produksi"
                                       aria-label="Lihat Detail Hasil Produksi"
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
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-2xl">
                                    🗂️
                                </div>

                                <h3 class="mt-4 font-semibold text-white">
                                    Belum Ada Hasil Produksi
                                </h3>

                                <p class="mt-1 text-sm text-slate-400">
                                    Catatan produksi belum tersedia atau tidak ditemukan.
                                </p>

                                @if(request()->filled('search') || request()->filled('product_id') || request()->filled('status'))
                                    <a href="{{ route('product-batches.index') }}"
                                       class="mt-4 inline-flex rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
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
        @if($batches->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $batches->links() }}
            </div>
        @endif

    </section>

    {{-- INFORMASI ALUR HASIL PRODUKSI --}}
    <section class="rounded-2xl border border-sky-500/20 bg-zinc-900 p-5">
        <div class="flex items-start gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-sky-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
            </span>

            <div>
                <h3 class="font-semibold text-white">Informasi Hasil Produksi</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                    Setiap hasil produksi dicatat sebagai kelompok stok tersendiri.
                    Jumlah stok akan berkurang ketika terjadi distribusi atau pencatatan kerusakan produk.
                    Kelompok produksi yang stoknya sudah habis tetap disimpan sebagai arsip
                    agar riwayat persediaan dapat ditelusuri kembali.
                </p>
            </div>
        </div>
    </section>

</div>
@endsection
