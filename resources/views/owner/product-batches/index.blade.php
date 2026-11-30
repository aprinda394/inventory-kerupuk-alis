@extends('layouts.app')

@section('title', 'Riwayat Produksi')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-4 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">Dashboard Owner</a>
                <span>/</span>
                <a href="{{ route('owner.products.index') }}" class="transition hover:text-teal-400">Produk Jadi</a>
                <span>/</span>
                <span class="text-teal-400">Riwayat Produksi</span>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                RIWAYAT PERSEDIAAN
            </span>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Riwayat Produksi
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                Informasi hasil produksi, jumlah stok, dan tanggal produksi produk jadi.
            </p>
        </div>
    </section>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-400">
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Riwayat Produksi</h2>
            <p class="mt-1 text-sm text-slate-500">
                Rekapitulasi seluruh catatan persediaan produk jadi.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Total Catatan Produksi</p>
                <p class="mt-2 text-3xl font-bold text-white tabular-nums">
                    {{ number_format($summary['total'], 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-slate-500">
                    Seluruh catatan produksi produk jadi
                </p>
            </div>

            <div class="rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Produksi Tersedia</p>
                <p class="mt-2 text-3xl font-bold text-emerald-400 tabular-nums">
                    {{ number_format($summary['available'], 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-slate-500">
                    Produksi yang masih memiliki stok
                </p>
            </div>

            <div class="rounded-2xl border border-teal-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Total Sisa Stok Produksi</p>
                <p class="mt-2 text-3xl font-bold text-teal-400 tabular-nums">
                    {{ number_format((float) $summary['remaining_stock'], 2, ',', '.') }}
                    <span class="text-base">Kg</span>
                </p>
                <p class="mt-2 text-xs text-slate-500">
                    Akumulasi sisa seluruh catatan produksi
                </p>
            </div>

        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="rounded-2xl border border-teal-500/20 bg-teal-500/5 p-4 sm:p-5">
        <div class="flex gap-3">
            <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
            </div>

            <div>
                <p class="text-sm font-semibold text-teal-400">
                    Informasi Riwayat Produksi
                </p>
                <p class="mt-1 text-sm leading-relaxed text-slate-400">
                    Setiap catatan produksi menyimpan riwayat persediaan.
                    Stok akan berkurang ketika terjadi distribusi atau pencatatan kerusakan.
                    Catatan yang stoknya sudah habis tetap disimpan sebagai arsip dan tidak dihapus.
                </p>
            </div>
        </div>
    </section>

    {{-- FILTER --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">

        <div class="mb-4">
            <h2 class="font-semibold text-white">Pencarian dan Filter</h2>
            <p class="mt-1 text-xs text-slate-500">
                Cari catatan produksi berdasarkan kode atau nama produk.
            </p>
        </div>

        <form action="{{ route('owner.product-batches.index') }}" method="GET">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">
                        Pencarian
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Kode produksi atau nama produk..."
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">
                        Produk Jadi
                    </label>

                    <select
                        name="product_id"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                        <option value="">Semua Produk</option>

                        @foreach($products as $product)
                            <option
                                value="{{ $product->id }}"
                                @selected(request('product_id') == $product->id)
                            >
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-300">
                        Status Stok
                    </label>

                    <select
                        name="status"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                        <option value="">Semua Status</option>
                        <option value="available" @selected(request('status') === 'available')>
                            Tersedia
                        </option>
                        <option value="empty" @selected(request('status') === 'empty')>
                            Stok Habis
                        </option>
                    </select>
                </div>

            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-teal-500 px-5 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>
                    Cari
                </button>

                <a
                    href="{{ route('owner.product-batches.index') }}"
                    class="inline-flex items-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700"
                >
                    Reset
                </a>
            </div>

        </form>
    </section>

    {{-- TABEL RIWAYAT PRODUKSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-800 px-5 py-4">
            <h2 class="font-semibold text-white">Daftar Riwayat Produksi</h2>
            <p class="mt-1 text-xs text-slate-500">
                Seluruh catatan produksi, termasuk yang stoknya sudah habis.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">No</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kode Produksi</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Produk Jadi</th>
                        <th class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Produksi</th>
                        <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Stok Awal</th>
                        <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Sisa Stok</th>
                        <th class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($batches as $batch)
                        @php
                            if ((float) $batch->remaining_quantity <= 0) {
                                $statusLabel = 'Stok Habis';
                                $statusClass = 'border-zinc-700 bg-zinc-800 text-slate-400';
                            } else {
                                $statusLabel = 'Tersedia';
                                $statusClass = 'border-emerald-500/20 bg-emerald-500/10 text-emerald-400';
                            }
                        @endphp

                        <tr class="transition hover:bg-zinc-800/50">

                            <td class="px-4 py-5 text-center text-sm text-slate-500">
                                {{ $batches->firstItem() + $loop->index }}
                            </td>

                            <td class="px-4 py-5">
                                <span class="inline-block max-w-full break-words rounded-lg border border-teal-500/20 bg-teal-500/10 px-2.5 py-2 text-xs font-semibold leading-5 text-teal-400">
                                    {{ $batch->batch_code }}
                                </span>
                            </td>

                            <td class="px-4 py-5">
                                <p class="break-words text-sm font-semibold leading-5 text-white">
                                    {{ $batch->product?->name ?? 'Produk tidak ditemukan' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $batch->product?->code ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-4 py-5 text-center text-xs text-slate-400">
                                {{ $batch->production_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-5 text-right text-xs text-slate-400">
                                {{ number_format((float) $batch->initial_quantity, 2, ',', '.') }} Kg
                            </td>

                            <td class="whitespace-nowrap px-4 py-5 text-right">
                                <span class="text-sm font-bold text-white">
                                    {{ number_format((float) $batch->remaining_quantity, 2, ',', '.') }}
                                </span>
                                <span class="text-xs text-slate-500">Kg</span>
                            </td>

                            <td class="px-4 py-5 text-center">
                                <span class="inline-flex justify-center rounded-full border px-2.5 py-1.5 text-xs font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td class="px-4 py-5 text-center">
                                <a
                                    href="{{ route('owner.product-batches.show', $batch) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-2 text-xs font-semibold text-teal-400 transition hover:bg-teal-500/20"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">

                                    <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800">
                                        <svg class="h-8 w-8 text-slate-500"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>
                                        </svg>
                                    </div>

                                    <h4 class="font-semibold text-white">
                                        Belum Ada Riwayat Produksi
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Catatan produksi belum tersedia atau tidak ditemukan.
                                    </p>

                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($batches->hasPages())
            <div class="border-t border-zinc-800 px-6 py-4">
                {{ $batches->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
