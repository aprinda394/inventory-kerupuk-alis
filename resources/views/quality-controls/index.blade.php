@extends('layouts.app')

@section('title', 'Riwayat QC')

@section('content')

@php
    $isOwner = request()->routeIs('owner.*');

    $indexRoute = $isOwner
        ? route('owner.quality-controls.index')
        : route('quality-controls.index');

    $formatKg = fn ($value) => number_format((float) $value, 2, ',', '.');

    $statusConfig = [
        'sesuai' => [
            'label' => 'Sesuai',
            'class' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-400',
            'dot' => 'bg-emerald-400',
        ],
        'sebagian_sesuai' => [
            'label' => 'Sebagian Sesuai',
            'class' => 'border-amber-500/20 bg-amber-500/10 text-amber-400',
            'dot' => 'bg-amber-400',
        ],
        'tidak_sesuai' => [
            'label' => 'Tidak Sesuai',
            'class' => 'border-rose-500/20 bg-rose-500/10 text-rose-400',
            'dot' => 'bg-rose-400',
        ],
    ];
@endphp

<div class="space-y-7">

    {{-- HEADER QUALITY CONTROL --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">

        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">

            <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                QUALITY CONTROL
            </span>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Riwayat Quality Control
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                Pantau hasil pemeriksaan kualitas produk, jumlah produk yang lolos, serta produk yang tidak lolos dari setiap proses produksi.
            </p>

        </div>
    </section>


    {{-- RINGKASAN UTAMA --}}
    <section>

        <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">

            <div>
                <h2 class="text-lg font-bold text-white">
                    Ringkasan Utama
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Gambaran keseluruhan hasil pemeriksaan kualitas produk.
                </p>
            </div>

            <span class="text-xs text-slate-500">
                Informasi Quality Control
            </span>

        </div>


        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL PEMERIKSAAN --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-500/50 hover:shadow-lg hover:shadow-teal-950/20">

                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-teal-500/5"></div>

                <div class="relative flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            Total Pemeriksaan QC
                        </p>

                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">
                            {{ $totalQualityControls }}
                        </p>

                        <p class="mt-2 text-xs font-medium text-teal-400">
                            Seluruh pemeriksaan
                        </p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-2xl text-teal-400">
                        🔍
                    </span>

                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-600 to-transparent"></div>
            </div>


            {{-- SESUAI --}}
            <div class="group relative overflow-hidden rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-emerald-500/50 hover:shadow-lg hover:shadow-emerald-950/20">

                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-emerald-500/5"></div>

                <div class="relative flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            QC Sesuai
                        </p>

                        <p class="mt-4 text-3xl font-bold tracking-tight text-emerald-400">
                            {{ $totalPassed }}
                        </p>

                        <p class="mt-2 text-xs font-medium text-emerald-400">
                            Seluruh produk lolos
                        </p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-2xl text-emerald-400">
                        ✓
                    </span>

                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-500 to-transparent"></div>
            </div>


            {{-- SEBAGIAN SESUAI --}}
            <div class="group relative overflow-hidden rounded-2xl border border-amber-500/20 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-amber-500/50 hover:shadow-lg hover:shadow-amber-950/20">

                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-amber-500/5"></div>

                <div class="relative flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            QC Sebagian Sesuai
                        </p>

                        <p class="mt-4 text-3xl font-bold tracking-tight text-amber-400">
                            {{ $totalPartiallyPassed }}
                        </p>

                        <p class="mt-2 text-xs font-medium text-amber-400">
                            Sebagian produk lolos
                        </p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-2xl text-amber-400">
                        ⚠
                    </span>

                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-amber-500 to-transparent"></div>
            </div>


            {{-- TIDAK SESUAI --}}
            <div class="group relative overflow-hidden rounded-2xl border border-rose-500/20 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-rose-500/50 hover:shadow-lg hover:shadow-rose-950/20">

                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-rose-500/5"></div>

                <div class="relative flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            QC Tidak Sesuai
                        </p>

                        <p class="mt-4 text-3xl font-bold tracking-tight text-rose-400">
                            {{ $totalFailed }}
                        </p>

                        <p class="mt-2 text-xs font-medium text-rose-400">
                            Seluruh produk gagal
                        </p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-rose-500/20 bg-rose-500/10 text-2xl text-rose-400">
                        ✕
                    </span>

                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-rose-500 to-transparent"></div>
            </div>

        </div>
    </section>


    {{-- RINGKASAN KUANTITAS --}}
    <section>

        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">
                Ringkasan Kuantitas Produk
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Total berat produk berdasarkan hasil pemeriksaan QC.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            {{-- PRODUK LOLOS --}}
            <div class="relative overflow-hidden rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5">

                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-emerald-500/5"></div>

                <div class="relative flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-emerald-400">
                            Total Produk Lolos QC
                        </p>

                        <p class="mt-3 text-3xl font-bold tracking-tight text-white">
                            {{ $formatKg($totalPassedQuantity) }}
                            <span class="text-base font-semibold text-slate-400">Kg</span>
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Akumulasi seluruh produk yang lolos pemeriksaan.
                        </p>
                    </div>

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-2xl text-emerald-400">
                        ✓
                    </span>

                </div>
            </div>


            {{-- PRODUK TIDAK LOLOS --}}
            <div class="relative overflow-hidden rounded-2xl border border-rose-500/20 bg-zinc-900 p-5">

                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-rose-500/5"></div>

                <div class="relative flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-rose-400">
                            Total Produk Tidak Lolos QC
                        </p>

                        <p class="mt-3 text-3xl font-bold tracking-tight text-white">
                            {{ $formatKg($totalFailedQuantity) }}
                            <span class="text-base font-semibold text-slate-400">Kg</span>
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Akumulasi seluruh produk yang tidak lolos pemeriksaan.
                        </p>
                    </div>

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-rose-500/20 bg-rose-500/10 text-2xl text-rose-400">
                        ✕
                    </span>

                </div>
            </div>

        </div>
    </section>



    {{-- DATA RIWAYAT QC --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">

        <div class="border-b border-zinc-800 p-5">

            <h2 class="text-lg font-bold text-white">
                Data Riwayat QC
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Daftar pemeriksaan kualitas produk yang telah dilakukan.
            </p>

        </div>


        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ $indexRoute }}" method="GET"
            class="border-b border-zinc-800 bg-zinc-900/70 p-5">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

                {{-- PENCARIAN --}}
                <div class="xl:col-span-2">

                    <label for="search" class="mb-2 block text-xs font-semibold text-slate-400">
                        Cari Data QC
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ $search }}"
                        placeholder="Kode produksi, nama produk, pemeriksa..."
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10">

                </div>


                {{-- STATUS --}}
                <div>

                    <label for="status" class="mb-2 block text-xs font-semibold text-slate-400">
                        Status QC
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-3 py-2.5 text-sm text-white outline-none transition focus:border-teal-500">

                        <option value="">Semua Status</option>

                        <option value="sesuai" @selected($status === 'sesuai')>
                            Sesuai
                        </option>

                        <option value="sebagian_sesuai" @selected($status === 'sebagian_sesuai')>
                            Sebagian Sesuai
                        </option>

                        <option value="tidak_sesuai" @selected($status === 'tidak_sesuai')>
                            Tidak Sesuai
                        </option>

                    </select>

                </div>


                {{-- TANGGAL MULAI --}}
                <div>

                    <label for="date_from" class="mb-2 block text-xs font-semibold text-slate-400">
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        name="date_from"
                        id="date_from"
                        value="{{ $dateFrom }}"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-3 py-2.5 text-sm text-white outline-none transition focus:border-teal-500">

                </div>


                {{-- TANGGAL AKHIR --}}
                <div>

                    <label for="date_to" class="mb-2 block text-xs font-semibold text-slate-400">
                        Tanggal Akhir
                    </label>

                    <input
                        type="date"
                        name="date_to"
                        id="date_to"
                        value="{{ $dateTo }}"
                        min="{{ $dateFrom }}"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-3 py-2.5 text-sm text-white outline-none transition focus:border-teal-500">

                </div>

            </div>


            <div class="mt-4 flex flex-wrap items-center gap-2">

                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-500">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 4h18M6 9h12m-9 5h6m-4 5h2"/>
                    </svg>

                    Terapkan Filter
                </button>


                <a href="{{ $indexRoute }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">

                    Reset Filter

                </a>

            </div>

        </form>


        {{-- INFORMASI DATA --}}
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-zinc-800 px-5 py-3">

            <p class="text-xs text-slate-500">
                Daftar hasil pemeriksaan QC.
            </p>

            <p class="text-xs font-medium text-slate-400">
                {{ $qualityControls->total() }} data ditemukan
            </p>

        </div>


        {{-- TABEL --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-zinc-800/70 text-xs uppercase tracking-wider text-slate-400">

                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Kode Produksi</th>
                        <th class="px-5 py-4 font-semibold">Produk</th>
                        <th class="px-5 py-4 font-semibold">Tanggal QC</th>
                        <th class="px-5 py-4 text-right font-semibold">Lolos (Kg)</th>
                        <th class="px-5 py-4 text-right font-semibold">Tidak Lolos (Kg)</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-zinc-800">

                    @forelse ($qualityControls as $qc)

                        @php
                            $config = $statusConfig[$qc->status] ?? [
                                'label' => $qc->status_label,
                                'class' => 'border-zinc-700 bg-zinc-800 text-slate-300',
                                'dot' => 'bg-slate-400',
                            ];

                            $production = $qc->productionPlan;
                            $product = $production?->product;

                            $detailRoute = $isOwner
                                ? route('owner.quality-controls.show', $qc->id)
                                : route('quality-controls.show', $qc->id);
                        @endphp

                        <tr class="transition hover:bg-zinc-800/50">

                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                {{ $qualityControls->firstItem() + $loop->index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-white">
                                {{ $production?->production_code ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-300">
                                {{ $product?->name ?? $production?->planned_product_name ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">

                                {{ $qc->inspected_at?->format('d M Y') ?? '-' }}

                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $qc->inspected_at?->format('H:i') ?? '' }}
                                </p>

                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-emerald-400">
                                {{ $formatKg($qc->passed_quantity) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-rose-400">
                                {{ $formatKg($qc->failed_quantity) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">

                                <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-semibold {{ $config['class'] }}">

                                    <span class="h-1.5 w-1.5 rounded-full {{ $config['dot'] }}"></span>

                                    {{ $config['label'] }}

                                </span>

                            </td>

                            <td class="px-5 py-4 text-center">

                                <a href="{{ $detailRoute }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-2 text-xs font-semibold text-teal-400 transition hover:bg-teal-500/20">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-4 w-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7s-8.268-2.943-9.542-7z"/>

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>

                                    </svg>

                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="px-5 py-14 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-zinc-800 text-slate-500">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-7 w-7"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.5">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>

                                    </svg>

                                </div>

                                <p class="mt-3 font-semibold text-white">
                                    Tidak Ada Data QC
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Data pemeriksaan akan muncul setelah proses QC dilakukan atau sesuaikan filter pencarian.
                                </p>

                                @if ($search || $status || $dateFrom || $dateTo)

                                    <a href="{{ $indexRoute }}"
                                        class="mt-4 inline-flex text-sm font-semibold text-teal-400 hover:text-teal-300">
                                        Reset pencarian
                                    </a>

                                @endif

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if ($qualityControls->hasPages() || $qualityControls->total() > 0)

            <div class="flex flex-col gap-3 border-t border-zinc-800 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-sm text-slate-500">

                    Menampilkan

                    <span class="font-semibold text-slate-300">
                        {{ $qualityControls->firstItem() ?? 0 }}
                    </span>

                    sampai

                    <span class="font-semibold text-slate-300">
                        {{ $qualityControls->lastItem() ?? 0 }}
                    </span>

                    dari

                    <span class="font-semibold text-slate-300">
                        {{ $qualityControls->total() }}
                    </span>

                    data

                </p>

                <div class="text-slate-300">
                    {{ $qualityControls->links() }}
                </div>

            </div>

        @endif

    </section>

</div>

@endsection
