@extends('layouts.app')

@section('title', 'Detail Produksi')

@section('content')

@php
    $product = $productionPlan->product;

    $productName = $product?->name
        ?? $productionPlan->planned_product_name
        ?? 'Belum ditentukan';

    $productCode = $product?->code;

    $materialStockDeducted = $productionPlan->material_stock_deducted_at !== null;
    $productStockAdded = $productionPlan->product_stock_added_at !== null;

    // Relasi qualityControls adalah HasOne: satu data QC atau null.
    $latestQC = $productionPlan->qualityControls;

    $requirements = $productionPlan->materialRequirements;
    $totalProduction = (float) ($productionPlan->result_quantity ?? 0);
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="mb-2 flex flex-wrap items-center gap-2 text-sm text-slate-400">
            <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">
                Dashboard
            </a>
            <span>/</span>
            <a href="{{ route('owner.production.index') }}" class="transition hover:text-teal-400">
                Pemantauan Produksi
            </a>
            <span>/</span>
            <span class="text-slate-500">Detail</span>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">
                    {{ $productionPlan->production_code }}
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Detail rencana produksi, penggunaan bahan baku, dan hasil pemeriksaan kualitas.
                </p>
            </div>

            <a href="{{ route('owner.production.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-zinc-800 bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-slate-400 transition hover:bg-zinc-800">
                Kembali
            </a>
        </div>
    </div>

    {{-- INFORMASI PRODUKSI DAN PRODUK --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- INFORMASI PRODUKSI --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">
            <div class="border-b border-zinc-800 px-6 py-5">
                <h2 class="text-lg font-bold text-white">Informasi Produksi</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi utama rencana produksi.
                </p>
            </div>

            <div class="space-y-5 p-6">
                <div>
                    <p class="text-sm text-slate-500">Kode Produksi</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $productionPlan->production_code }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Produk</p>
                    <p class="mt-1 font-semibold text-white">{{ $productName }}</p>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $productCode ?? 'Produk belum dibuat' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Target Produksi</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ number_format($productionPlan->target_quantity, 2, ',', '.') }} Kg
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Tanggal Produksi</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $productionPlan->production_date?->format('d/m/Y') ?? '-' }}
                    </p>
                </div>

                {{-- INSTRUKSI TAMBAHAN DARI OWNER --}}
                <div class="rounded-xl border border-teal-500/20 bg-teal-500/10 p-4">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 text-teal-400"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8 10h8M8 14h5m-9 6h16a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-sm font-semibold text-teal-300">
                            Instruksi Tambahan dari Owner
                        </p>
                    </div>

                    @if(filled($productionPlan->owner_instruction))
                        <p class="mt-3 whitespace-pre-line break-words text-sm leading-relaxed text-slate-300">{{ $productionPlan->owner_instruction }}</p>
                    @else
                        <p class="mt-3 text-sm italic text-slate-500">
                            Tidak ada instruksi tambahan.
                        </p>
                    @endif
                </div>

                <div>
                    <p class="text-sm text-slate-500">Status Produksi</p>

                    @if($productionPlan->status === 'planned')
                        <span class="mt-2 inline-flex rounded-full bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                            Direncanakan
                        </span>
                    @elseif($productionPlan->status === 'in_progress')
                        <span class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                            Sedang Berjalan
                        </span>
                    @elseif($productionPlan->status === 'pending_qc')
                        <span class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                            Menunggu QC
                        </span>
                    @elseif($productionPlan->status === 'completed')
                        <span class="mt-2 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Selesai
                        </span>
                    @elseif($productionPlan->status === 'cancelled')
                        <span class="mt-2 inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                            Dibatalkan
                        </span>
                    @else
                        <span class="mt-2 inline-flex rounded-full bg-zinc-800 px-3 py-1 text-xs font-semibold text-slate-400">
                            {{ $productionPlan->status }}
                        </span>
                    @endif
                </div>

                @if($productionPlan->result_quantity !== null)
                    <div>
                        <p class="text-sm text-slate-500">Hasil Produksi</p>
                        <p class="mt-1 font-semibold text-white">
                            {{ number_format($productionPlan->result_quantity, 2, ',', '.') }} Kg
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- INFORMASI PRODUK --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">
            <div class="border-b border-zinc-800 px-6 py-5">
                <h2 class="text-lg font-bold text-white">Informasi Produk</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi produk hasil produksi.
                </p>
            </div>

            <div class="space-y-5 p-6">
                <div>
                    <p class="text-sm text-slate-500">Kode Produk</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $productCode ?? 'Belum dibuat' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Nama Produk</p>
                    <p class="mt-1 font-semibold text-white">{{ $productName }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Satuan</p>
                    <p class="mt-1 font-semibold text-white">Kg</p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Stok Produk Saat Ini</p>
                    @if($product)
                        <p class="mt-1 font-semibold text-white">
                            {{ number_format($product->stock, 2, ',', '.') }} Kg
                        </p>
                    @else
                        <p class="mt-1 font-semibold text-slate-400">Belum tersedia</p>
                    @endif
                </div>

                <div>
                    <p class="text-sm text-slate-500">Status Stok Hasil Produksi</p>

                    @if($latestQC && (float) $latestQC->passed_quantity > 0)
                        <span class="mt-2 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                            {{ number_format($latestQC->passed_quantity, 2, ',', '.') }} Kg Masuk Stok
                        </span>
                    @elseif($latestQC)
                        <span class="mt-2 inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                            Tidak Ada Produk Lolos QC
                        </span>
                    @elseif($productionPlan->status === 'pending_qc')
                        <span class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                            Menunggu Pemeriksaan QC
                        </span>
                    @else
                        <span class="mt-2 inline-flex rounded-full bg-zinc-800 px-3 py-1 text-xs font-semibold text-slate-400">
                            Belum Diproses
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- KEBUTUHAN BAHAN BAKU --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="border-b border-zinc-800 px-6 py-5">
            <h2 class="text-lg font-bold text-white">Kebutuhan Bahan Baku</h2>
            <p class="mt-1 text-sm text-slate-500">
                Daftar bahan baku yang dibutuhkan dalam produksi.
            </p>
        </div>

        @if($requirements->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-sm">
                    <thead class="bg-zinc-950/60 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Bahan Baku</th>
                            <th class="px-6 py-4 text-left font-semibold">Kebutuhan</th>
                            <th class="px-6 py-4 text-left font-semibold">Stok Tersedia</th>
                            <th class="px-6 py-4 text-left font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">
                        @foreach($requirements as $requirement)
                            @php
                                $currentStock = (float) ($requirement->rawMaterial?->stock ?? 0);
                                $requiredQuantity = (float) $requirement->required_quantity;
                            @endphp

                            <tr class="transition hover:bg-zinc-800">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-white">
                                        {{ $requirement->rawMaterial?->name ?? 'Bahan tidak tersedia' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $requirement->rawMaterial?->code ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-slate-300">
                                    {{ number_format($requiredQuantity, 2, ',', '.') }}
                                    {{ $requirement->rawMaterial?->unit ?? '' }}
                                </td>

                                <td class="px-6 py-4 text-slate-300">
                                    @if($materialStockDeducted)
                                        <span class="text-slate-500">Sudah digunakan</span>
                                    @else
                                        {{ number_format($currentStock, 2, ',', '.') }}
                                        {{ $requirement->rawMaterial?->unit ?? '' }}
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    @if($materialStockDeducted)
                                        <span class="inline-flex rounded-full bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                                            Sudah Digunakan
                                        </span>
                                    @elseif($currentStock >= $requiredQuantity)
                                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Kurang
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 gap-4 border-t border-zinc-800 p-6 sm:grid-cols-3">
                <div class="rounded-xl border border-zinc-800 bg-zinc-950/60 p-4">
                    <p class="text-sm text-slate-500">Total Bahan</p>
                    <p class="mt-1 text-2xl font-bold text-white">
                        {{ $requirements->count() }}
                    </p>
                </div>

                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                    <p class="text-sm text-emerald-700">Bahan Digunakan</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-700">
                        {{ $materialStockDeducted ? $requirements->count() : 0 }}
                    </p>
                </div>

                <div class="rounded-xl border border-teal-500/20 bg-teal-500/10 p-4">
                    <p class="text-sm text-teal-400">Status Pemakaian</p>
                    <p class="mt-1 text-lg font-bold text-teal-400">
                        {{ $materialStockDeducted ? 'Sudah Dicatat' : 'Belum Digunakan' }}
                    </p>
                </div>
            </div>
        @else
            <div class="p-10 text-center">
                <p class="font-semibold text-slate-300">
                    Belum ada kebutuhan bahan baku.
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    Belum terdapat data kebutuhan bahan untuk produksi ini.
                </p>
            </div>
        @endif
    </div>

    {{-- HASIL PRODUKSI --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="border-b border-zinc-800 px-6 py-5">
            <h2 class="text-lg font-bold text-white">Hasil Produksi</h2>
            <p class="mt-1 text-sm text-slate-500">
                Jumlah produk yang dihasilkan dari proses produksi.
            </p>
        </div>

        <div class="p-6">
            @if($productionPlan->result_quantity !== null)
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                    <p class="font-semibold text-emerald-800">
                        Hasil produksi telah dicatat.
                    </p>
                    <p class="mt-1 text-sm text-emerald-700">
                        Jumlah hasil produksi tercatat sebanyak:
                    </p>
                    <p class="mt-3 text-2xl font-bold text-emerald-800">
                        {{ number_format($productionPlan->result_quantity, 2, ',', '.') }} Kg
                    </p>
                    <p class="mt-2 text-sm text-emerald-700">
                        Produk harus melalui pemeriksaan QC sebelum jumlah yang lolos ditambahkan ke stok produk jadi.
                    </p>
                </div>
            @else
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <p class="font-semibold text-amber-800">
                        Hasil produksi belum dicatat.
                    </p>
                    <p class="mt-1 text-sm text-amber-700">
                        Belum ada jumlah hasil produksi yang tercatat untuk rencana ini.
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- QUALITY CONTROL --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="border-b border-zinc-800 px-6 py-5">
            <h2 class="text-lg font-bold text-white">Quality Control</h2>
            <p class="mt-1 text-sm text-slate-500">
                Hasil pemeriksaan produk sebelum masuk ke stok produk jadi.
            </p>
        </div>

        <div class="space-y-6 p-6">

            @if($latestQC)
                @php
                    $qcIsFullyPassed = $latestQC->status === 'sesuai';
                    $qcIsPartiallyPassed = $latestQC->status === 'sebagian_sesuai';

                    $qcColor = $qcIsFullyPassed
                        ? 'emerald'
                        : ($qcIsPartiallyPassed ? 'amber' : 'red');
                @endphp

                <div class="rounded-xl border p-5
                    {{ $qcColor === 'emerald' ? 'border-emerald-200 bg-emerald-50' : '' }}
                    {{ $qcColor === 'amber' ? 'border-amber-200 bg-amber-50' : '' }}
                    {{ $qcColor === 'red' ? 'border-red-200 bg-red-50' : '' }}">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-white">
                                Hasil Pemeriksaan
                            </p>
                            <p class="mt-1 text-sm text-slate-400">
                                {{ $latestQC->inspected_at?->format('d/m/Y H:i') ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-semibold
                            {{ $qcColor === 'emerald' ? 'bg-emerald-100 text-emerald-700' : '' }}
                            {{ $qcColor === 'amber' ? 'bg-amber-100 text-amber-700' : '' }}
                            {{ $qcColor === 'red' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ $latestQC->status_label }}
                        </span>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="rounded-xl bg-zinc-800/80 p-4">
                            <p class="text-xs font-medium text-slate-500">Total Hasil</p>
                            <p class="mt-1 text-xl font-bold text-white">
                                {{ number_format($totalProduction, 2, ',', '.') }} Kg
                            </p>
                        </div>

                        <div class="rounded-xl bg-emerald-100/70 p-4">
                            <p class="text-xs font-medium text-emerald-700">Produk Lolos</p>
                            <p class="mt-1 text-xl font-bold text-emerald-800">
                                {{ number_format($latestQC->passed_quantity ?? 0, 2, ',', '.') }} Kg
                            </p>
                        </div>

                        <div class="rounded-xl bg-red-100/70 p-4">
                            <p class="text-xs font-medium text-red-700">Produk Gagal</p>
                            <p class="mt-1 text-xl font-bold text-red-800">
                                {{ number_format($latestQC->failed_quantity ?? 0, 2, ',', '.') }} Kg
                            </p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <p class="text-xs font-semibold text-slate-400">
                            Catatan Pemeriksaan
                        </p>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-300">
                            {{ $latestQC->notes ?: 'Tidak ada catatan.' }}
                        </p>
                    </div>

                    <p class="mt-3 text-xs text-slate-500">
                        Pemeriksa: {{ $latestQC->user?->name ?? 'Pengguna tidak tersedia' }}
                    </p>
                </div>

                <div class="rounded-xl border p-4
                    {{ $qcIsFullyPassed ? 'border-emerald-200 bg-emerald-50' : '' }}
                    {{ $qcIsPartiallyPassed ? 'border-amber-200 bg-amber-50' : '' }}
                    {{ !$qcIsFullyPassed && !$qcIsPartiallyPassed ? 'border-red-200 bg-red-50' : '' }}">

                    @if($qcIsFullyPassed)
                        <p class="font-semibold text-emerald-800">
                            Seluruh produk lolos QC.
                        </p>
                        <p class="mt-1 text-sm text-emerald-700">
                            Seluruh hasil produksi berhasil ditambahkan ke stok produk jadi.
                        </p>
                    @elseif($qcIsPartiallyPassed)
                        <p class="font-semibold text-amber-800">
                            Sebagian produk lolos QC.
                        </p>
                        <p class="mt-1 text-sm text-amber-700">
                            Hanya {{ number_format($latestQC->passed_quantity, 2, ',', '.') }} Kg yang ditambahkan ke stok.
                            Produk gagal sebanyak {{ number_format($latestQC->failed_quantity, 2, ',', '.') }} Kg tidak masuk stok.
                        </p>
                    @else
                        <p class="font-semibold text-red-800">
                            Seluruh produk tidak lolos QC.
                        </p>
                        <p class="mt-1 text-sm text-red-700">
                            Tidak ada hasil produksi yang ditambahkan ke stok produk jadi.
                        </p>
                    @endif
                </div>

                {{-- RIWAYAT QC: SATU RENCANA PRODUKSI MEMILIKI SATU DATA QC --}}
                <div class="border-t border-zinc-800 pt-6">
                    <h3 class="text-base font-bold text-white">
                        Riwayat Pemeriksaan
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Catatan pemeriksaan Quality Control untuk produksi ini.
                    </p>

                    <div class="mt-4 rounded-xl border border-zinc-800 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-white">
                                    Pemeriksaan #{{ $latestQC->id }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $latestQC->inspected_at?->format('d/m/Y H:i') ?? '-' }}
                                    ·
                                    {{ $latestQC->user?->name ?? 'Pengguna tidak tersedia' }}
                                </p>
                            </div>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $latestQC->status === 'sesuai' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                {{ $latestQC->status === 'sebagian_sesuai' ? 'bg-amber-100 text-amber-700' : '' }}
                                {{ $latestQC->status === 'tidak_sesuai' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ $latestQC->status_label }}
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="rounded-lg bg-emerald-50 p-3">
                                <p class="text-xs text-emerald-700">Produk Lolos</p>
                                <p class="mt-1 font-bold text-emerald-800">
                                    {{ $latestQC->passed_quantity !== null ? number_format($latestQC->passed_quantity, 2, ',', '.') . ' Kg' : 'Belum tercatat' }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-red-50 p-3">
                                <p class="text-xs text-red-700">Produk Gagal</p>
                                <p class="mt-1 font-bold text-red-800">
                                    {{ $latestQC->failed_quantity !== null ? number_format($latestQC->failed_quantity, 2, ',', '.') . ' Kg' : 'Belum tercatat' }}
                                </p>
                            </div>
                        </div>

                        <p class="mt-3 whitespace-pre-line text-sm text-slate-400">
                            {{ $latestQC->notes ?: 'Tidak ada catatan.' }}
                        </p>
                    </div>
                </div>

            @else
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <p class="font-semibold text-amber-800">
                        Belum ada pemeriksaan QC.
                    </p>
                    <p class="mt-1 text-sm text-amber-700">
                        Hasil produksi belum memiliki catatan pemeriksaan kualitas.
                    </p>
                </div>

                <div class="border-t border-zinc-800 pt-6">
                    <h3 class="text-base font-bold text-white">
                        Riwayat Pemeriksaan
                    </h3>
                    <div class="mt-4 rounded-xl border border-dashed border-zinc-700 p-6 text-center">
                        <p class="text-sm text-slate-500">
                            Belum ada riwayat pemeriksaan QC.
                        </p>
                    </div>
                </div>
            @endif

        </div>
    </div>

</div>

@endsection
