@extends('layouts.app')

@section('title', 'Detail Quality Control')

@section('content')
@php
    $isOwner = request()->routeIs('owner.*');

    $indexRoute = $isOwner
        ? route('owner.quality-controls.index')
        : route('quality-controls.index');

    $production = $qc->productionPlan;
    $product = $production?->product;

    $formatKg = fn ($value) => number_format((float) $value, 2, ',', '.');

    $statusConfig = [
        'sesuai' => [
            'label' => 'Sesuai',
            'class' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-400',
            'dot' => 'bg-emerald-400',
            'description' => 'Seluruh hasil produksi dinyatakan lolos pemeriksaan.',
        ],
        'sebagian_sesuai' => [
            'label' => 'Sebagian Sesuai',
            'class' => 'border-amber-500/20 bg-amber-500/10 text-amber-400',
            'dot' => 'bg-amber-400',
            'description' => 'Sebagian hasil produksi lolos dan sebagian tidak lolos pemeriksaan.',
        ],
        'tidak_sesuai' => [
            'label' => 'Tidak Sesuai',
            'class' => 'border-rose-500/20 bg-rose-500/10 text-rose-400',
            'dot' => 'bg-rose-400',
            'description' => 'Hasil produksi tidak dinyatakan lolos pemeriksaan.',
        ],
    ];

    $config = $statusConfig[$qc->status] ?? [
        'label' => $qc->status_label ?? 'Tidak diketahui',
        'class' => 'border-zinc-700 bg-zinc-800 text-slate-300',
        'dot' => 'bg-slate-400',
        'description' => 'Status pemeriksaan Quality Control.',
    ];

    $totalQuantity = (float) $qc->passed_quantity + (float) $qc->failed_quantity;
@endphp

<div class="space-y-7">

    {{-- HERO / HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">

        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <a href="{{ $indexRoute }}" class="transition hover:text-teal-400">
                    Riwayat QC
                </a>
                <span>/</span>
                <span class="font-medium text-teal-400">Detail Pemeriksaan</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        QUALITY CONTROL
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Detail Quality Control
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm text-slate-400">
                        Informasi lengkap hasil pemeriksaan kualitas produk dari proses produksi.
                    </p>
                </div>

                <a href="{{ $indexRoute }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:border-teal-500/40 hover:bg-zinc-700 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Riwayat QC
                </a>
            </div>
        </div>
    </section>


    {{-- STATUS PEMERIKSAAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-sm sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    ID Pemeriksaan
                </p>

                <h2 class="mt-1 text-2xl font-bold text-white">
                    #{{ $qc->id }}
                </h2>

                <p class="mt-2 text-sm text-slate-400">
                    Kode Produksi:
                    <span class="font-semibold text-slate-200">
                        {{ $production?->production_code ?? '-' }}
                    </span>
                </p>
            </div>

            <div class="sm:text-right">
                <span class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold {{ $config['class'] }}">
                    <span class="h-2 w-2 rounded-full {{ $config['dot'] }}"></span>
                    {{ $config['label'] }}
                </span>

                <p class="mt-2 max-w-md text-xs leading-relaxed text-slate-400 sm:ml-auto">
                    {{ $config['description'] }}
                </p>
            </div>
        </div>
    </section>


    {{-- HASIL PEMERIKSAAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">
                Hasil Pemeriksaan
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Rincian kuantitas produk berdasarkan hasil Quality Control.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            {{-- JUMLAH TOTAL --}}
            <div class="relative overflow-hidden rounded-2xl border border-teal-500/20 bg-zinc-900 p-5">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-teal-500/5"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            Total Diperiksa
                        </p>
                        <p class="mt-3 text-3xl font-bold text-white">
                            {{ $formatKg($totalQuantity) }}
                            <span class="text-base font-semibold text-slate-400">Kg</span>
                        </p>
                        <p class="mt-2 text-xs text-teal-400">
                            Total hasil produksi
                        </p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-2xl text-teal-400">
                        ⚖
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>


            {{-- PRODUK LOLOS --}}
            <div class="relative overflow-hidden rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-emerald-500/5"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-emerald-400">
                            Produk Lolos QC
                        </p>
                        <p class="mt-3 text-3xl font-bold text-white">
                            {{ $formatKg($qc->passed_quantity) }}
                            <span class="text-base font-semibold text-slate-400">Kg</span>
                        </p>
                        <p class="mt-2 text-xs text-slate-400">
                            Memenuhi standar kualitas
                        </p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-2xl text-emerald-400">
                        ✓
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-500 to-transparent"></div>
            </div>


            {{-- PRODUK TIDAK LOLOS --}}
            <div class="relative overflow-hidden rounded-2xl border border-rose-500/20 bg-zinc-900 p-5">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-rose-500/5"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-rose-400">
                            Produk Tidak Lolos
                        </p>
                        <p class="mt-3 text-3xl font-bold text-white">
                            {{ $formatKg($qc->failed_quantity) }}
                            <span class="text-base font-semibold text-slate-400">Kg</span>
                        </p>
                        <p class="mt-2 text-xs text-slate-400">
                            Tidak memenuhi standar kualitas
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


    {{-- INFORMASI PEMERIKSAAN --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">

        <div class="border-b border-zinc-800 p-5">
            <h2 class="text-lg font-bold text-white">
                Informasi Pemeriksaan
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Informasi produksi dan petugas yang melakukan pemeriksaan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-x-8 gap-y-6 p-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Kode Produksi
                </p>
                <p class="mt-1 font-semibold text-slate-200">
                    {{ $production?->production_code ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Nama Produk
                </p>
                <p class="mt-1 font-semibold text-slate-200">
                    {{ $product?->name ?? $production?->planned_product_name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Tanggal Pemeriksaan
                </p>
                <p class="mt-1 font-semibold text-slate-200">
                    {{ $qc->inspected_at?->format('d M Y, H:i') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Petugas Pemeriksa
                </p>
                <p class="mt-1 font-semibold text-slate-200">
                    {{ $qc->user?->name ?? 'Tidak diketahui' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Jumlah Total Diperiksa
                </p>
                <p class="mt-1 font-semibold text-slate-200">
                    {{ $formatKg($totalQuantity) }} Kg
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Hasil Pemeriksaan
                </p>
                <p class="mt-1 font-semibold text-slate-200">
                    {{ $config['label'] }}
                </p>
            </div>

        </div>
    </section>


    {{-- CATATAN QC --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">

        <div class="border-b border-zinc-800 p-5">
            <h2 class="text-lg font-bold text-white">
                Catatan Pemeriksaan
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Keterangan tambahan mengenai hasil pemeriksaan produk.
            </p>
        </div>

        <div class="p-5">
            <div class="rounded-xl border border-zinc-700 bg-zinc-800/60 p-4 text-sm leading-relaxed text-slate-300">
                {{ $qc->notes ?: 'Tidak ada catatan pemeriksaan.' }}
            </div>
        </div>

    </section>


    {{-- TOMBOL KEMBALI --}}
    <div class="flex justify-start">
        <a href="{{ $indexRoute }}"
            class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-500">

            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>

            Kembali ke Riwayat QC
        </a>
    </div>

</div>
@endsection
