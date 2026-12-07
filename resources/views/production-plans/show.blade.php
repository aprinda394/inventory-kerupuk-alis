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
            <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">
                Dashboard
            </a>
            <span>/</span>
            <a href="{{ route('production-plans.index') }}" class="transition hover:text-teal-400">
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

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('production-plans.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-zinc-800 bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-slate-400 transition hover:bg-zinc-800">
                    Kembali
                </a>
            </div>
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
                        <span class="mt-2 inline-flex rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300">
                            Sedang Berjalan
                        </span>
                    @elseif($productionPlan->status === 'pending_qc')
                        <span class="mt-2 inline-flex rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300">
                            Menunggu QC
                        </span>
                    @elseif($productionPlan->status === 'completed')
                        <span class="mt-2 inline-flex rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                            Selesai
                        </span>
                    @elseif($productionPlan->status === 'cancelled')
                        <span class="mt-2 inline-flex rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-300">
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

        {{-- RINGKASAN PRODUKSI --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">
            <div class="border-b border-zinc-800 px-6 py-5">
                <h2 class="text-lg font-bold text-white">Ringkasan Produksi</h2>
                <p class="mt-1 text-sm text-slate-400">
                    Status tahapan produksi saat ini.
                </p>
            </div>

            <div class="space-y-4 p-6">

                {{-- PENERIMAAN BAHAN BAKU --}}
                <div class="flex flex-col gap-3 rounded-xl border border-zinc-800 bg-zinc-900/70 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-semibold text-white">Penerimaan Bahan Baku</p>
                        <p class="mt-1 text-sm text-slate-400">
                            Pencatatan bahan yang dibawa petugas.
                        </p>
                    </div>
                    @if($requirements->isNotEmpty())
                        <span class="shrink-0 text-sm font-semibold text-emerald-300">Sudah Dicatat</span>
                    @else
                        <span class="shrink-0 text-sm font-semibold text-amber-300">Belum Dicatat</span>
                    @endif
                </div>

                {{-- PENGELUARAN STOK --}}
                <div class="flex flex-col gap-3 rounded-xl border border-zinc-800 bg-zinc-900/70 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-semibold text-white">Pengeluaran Stok</p>
                        <p class="mt-1 text-sm text-slate-400">
                            Pengurangan stok bahan baku berdasarkan pencatatan aktual.
                        </p>
                    </div>
                    @if($materialStockDeducted)
                        <span class="shrink-0 text-sm font-semibold text-emerald-300">Sudah Diproses</span>
                    @elseif($requirements->isNotEmpty())
                        <span class="shrink-0 text-sm font-semibold text-amber-300">Belum Diproses</span>
                    @else
                        <span class="shrink-0 text-sm font-semibold text-slate-400">Belum Diproses</span>
                    @endif
                </div>

                {{-- QUALITY CONTROL --}}
                <div class="flex flex-col gap-3 rounded-xl border border-zinc-800 bg-zinc-900/70 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-semibold text-white">Quality Control</p>
                        <p class="mt-1 text-sm text-slate-400">
                            Pemeriksaan hasil produksi.
                        </p>
                    </div>
                    @if($latestQC)
                        <span class="shrink-0 text-sm font-semibold text-emerald-300">Sudah Diproses</span>
                    @elseif($productionPlan->status === 'pending_qc')
                        <span class="shrink-0 text-sm font-semibold text-amber-300">Menunggu QC</span>
                    @else
                        <span class="shrink-0 text-sm font-semibold text-slate-400">Belum Diproses</span>
                    @endif
                </div>

            </div>
        </div>
    </div>

    {{-- KOMUNIKASI DAN KONFIRMASI WHATSAPP --}}
    @include('production-plans.partials.whatsapp-contacts')

    {{-- PANEL OPERASIONAL ADMIN --}}
    @if($productionPlan->status === 'in_progress')
        <section class="overflow-hidden rounded-2xl border border-teal-500/20 bg-zinc-900 shadow-sm">
            <div class="border-b border-zinc-800 px-6 py-5">
                <h2 class="text-lg font-bold text-white">Pengelolaan Proses Produksi</h2>
                <p class="mt-1 text-sm text-slate-400">
                    Admin mencatat bahan baku aktual yang dibawa petugas, kemudian mencatat hasil produksi.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2">
                @if(!$materialStockDeducted && !$productStockAdded)
                    <div class="rounded-xl border border-teal-500/20 bg-teal-500/5 p-5">
                        <p class="font-semibold text-white">1. Pencatatan Bahan Baku</p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">
                            Masukkan bahan baku aktual yang dibawa petugas. Sistem akan mengurangi persediaan berdasarkan bahan yang lebih dahulu masuk.
                        </p>
                        <a href="{{ route('material-requirements.create', $productionPlan) }}"
                           class="mt-4 inline-flex items-center justify-center rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-500">
                            Input Bahan Baku
                        </a>
                    </div>
                @else
                    <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/5 p-5">
                        <p class="font-semibold text-emerald-300">1. Bahan Baku Sudah Dicatat</p>
                        <p class="mt-2 text-sm text-slate-400">
                            Pengeluaran bahan baku telah dicatat. Persediaan sudah dikurangi sesuai urutan bahan yang lebih dahulu masuk.
                        </p>
                        <span class="mt-4 inline-flex rounded-lg bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-300">
                            Sudah Diproses
                        </span>
                    </div>
                @endif

                @if($materialStockDeducted && !$productStockAdded && $productionPlan->result_quantity === null)
                    <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-5">
                        <p class="font-semibold text-white">2. Input Hasil Produksi</p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">
                            Setelah proses produksi selesai, masukkan jumlah produk yang berhasil dihasilkan dalam satuan Kg.
                        </p>
                        <form method="POST"
                              action="{{ route('production-plans.complete', $productionPlan) }}"
                              class="mt-4 space-y-3">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label for="result_quantity" class="mb-2 block text-sm font-medium text-slate-300">
                                    Jumlah Hasil Produksi (Kg)
                                </label>
                                <input id="result_quantity"
                                       name="result_quantity"
                                       type="number"
                                       min="0.01"
                                       step="0.01"
                                       max="9999999999.99"
                                       required
                                       value="{{ old('result_quantity') }}"
                                       placeholder="Contoh: 10.00"
                                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none placeholder:text-zinc-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                                @error('result_quantity')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit"
                                    onclick="return confirm('Simpan hasil produksi dan ubah status menjadi Menunggu QC?')"
                                    class="inline-flex w-full items-center justify-center rounded-xl bg-amber-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-amber-500">
                                Simpan Hasil Produksi
                            </button>
                        </form>
                    </div>
                @elseif($productionPlan->result_quantity !== null)
                    <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/5 p-5">
                        <p class="font-semibold text-emerald-300">2. Hasil Produksi Sudah Dicatat</p>
                        <p class="mt-2 text-sm text-slate-400">
                            Hasil produksi sebanyak
                            <strong class="text-white">{{ number_format((float) $productionPlan->result_quantity, 2, ',', '.') }} Kg</strong>
                            telah dicatat dan menunggu pemeriksaan QC.
                        </p>
                    </div>
                @else
                    <div class="rounded-xl border border-zinc-700 bg-zinc-800/40 p-5">
                        <p class="font-semibold text-slate-300">2. Input Hasil Produksi</p>
                        <p class="mt-2 text-sm text-slate-500">
                            Catat bahan baku terlebih dahulu sebelum memasukkan hasil produksi.
                        </p>
                    </div>
                @endif
            </div>
        </section>
    @endif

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
                                        <span class="inline-flex rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-300">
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

                <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/5 p-4">
                    <p class="text-sm text-emerald-300">Bahan Digunakan</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-300">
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
                <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/5 p-5">
                    <p class="font-semibold text-emerald-300">
                        Hasil produksi telah dicatat.
                    </p>
                    <p class="mt-1 text-sm text-emerald-300">
                        Jumlah hasil produksi tercatat sebanyak:
                    </p>
                    <p class="mt-3 text-2xl font-bold text-emerald-300">
                        {{ number_format($productionPlan->result_quantity, 2, ',', '.') }} Kg
                    </p>
                    <p class="mt-2 text-sm text-emerald-300">
                        Produk harus melalui pemeriksaan QC sebelum jumlah yang lolos ditambahkan ke stok produk jadi.
                    </p>
                </div>
            @else
                <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-5">
                    <p class="font-semibold text-amber-300">
                        Hasil produksi belum dicatat.
                    </p>
                    <p class="mt-1 text-sm text-amber-300">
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

            @if(!$latestQC && $productionPlan->status === 'pending_qc' && $productionPlan->result_quantity !== null)
                <div class="rounded-xl border border-teal-500/20 bg-teal-500/5 p-5">
                    <h3 class="font-semibold text-white">Input Hasil Quality Control</h3>
                    <p class="mt-1 text-sm text-slate-400">
                        Masukkan jumlah produk yang lolos pemeriksaan. Produk gagal dihitung otomatis.
                        Jika ada produk gagal, catatan pemeriksaan wajib diisi.
                    </p>

                    <div class="mt-4 rounded-lg border border-zinc-700 bg-zinc-950/60 p-3">
                        <p class="text-xs text-slate-500">Total hasil produksi</p>
                        <p class="mt-1 text-xl font-bold text-white">
                            {{ number_format((float) $productionPlan->result_quantity, 2, ',', '.') }} Kg
                        </p>
                    </div>

                    <form method="POST"
                          action="{{ route('quality-controls.store', $productionPlan) }}"
                          class="mt-5 space-y-4">
                        @csrf

                        <div>
                            <label for="passed_quantity" class="mb-2 block text-sm font-medium text-slate-300">
                                Jumlah Produk Lolos QC (Kg)
                            </label>
                            <input id="passed_quantity"
                                   name="passed_quantity"
                                   type="number"
                                   min="0"
                                   step="0.01"
                                   max="{{ (float) $productionPlan->result_quantity }}"
                                   required
                                   value="{{ old('passed_quantity') }}"
                                   placeholder="Masukkan jumlah yang lolos"
                                   class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none placeholder:text-zinc-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                            @error('passed_quantity')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="qc_notes" class="mb-2 block text-sm font-medium text-slate-300">
                                Catatan Pemeriksaan
                            </label>
                            <textarea id="qc_notes"
                                      name="notes"
                                      rows="3"
                                      maxlength="2000"
                                      placeholder="Wajib diisi jika terdapat produk yang gagal QC..."
                                      class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none placeholder:text-zinc-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                onclick="return confirm('Simpan hasil pemeriksaan QC? Stok produk yang lolos akan ditambahkan ke persediaan.')"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-500">
                            Simpan Hasil QC
                        </button>
                    </form>
                </div>
            @endif

            @if($latestQC)
                @php
                    $qcIsFullyPassed = $latestQC->status === 'sesuai';
                    $qcIsPartiallyPassed = $latestQC->status === 'sebagian_sesuai';

                    $qcColor = $qcIsFullyPassed
                        ? 'emerald'
                        : ($qcIsPartiallyPassed ? 'amber' : 'red');
                @endphp

                <div class="rounded-xl border p-5
                    {{ $qcColor === 'emerald' ? 'border-emerald-500/20 bg-emerald-500/5' : '' }}
                    {{ $qcColor === 'amber' ? 'border-amber-500/20 bg-amber-500/5' : '' }}
                    {{ $qcColor === 'red' ? 'border-red-500/20 bg-red-500/5' : '' }}">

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
                            {{ $qcColor === 'emerald' ? 'bg-emerald-500/10 text-emerald-300' : '' }}
                            {{ $qcColor === 'amber' ? 'bg-amber-500/10 text-amber-300' : '' }}
                            {{ $qcColor === 'red' ? 'bg-red-500/10 text-red-300' : '' }}">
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

                        <div class="rounded-xl bg-emerald-500/10 p-4">
                            <p class="text-xs font-medium text-emerald-300">Produk Lolos</p>
                            <p class="mt-1 text-xl font-bold text-emerald-300">
                                {{ number_format($latestQC->passed_quantity ?? 0, 2, ',', '.') }} Kg
                            </p>
                        </div>

                        <div class="rounded-xl bg-red-500/10 p-4">
                            <p class="text-xs font-medium text-red-300">Produk Gagal</p>
                            <p class="mt-1 text-xl font-bold text-red-300">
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
                    {{ $qcIsFullyPassed ? 'border-emerald-500/20 bg-emerald-500/5' : '' }}
                    {{ $qcIsPartiallyPassed ? 'border-amber-500/20 bg-amber-500/5' : '' }}
                    {{ !$qcIsFullyPassed && !$qcIsPartiallyPassed ? 'border-red-500/20 bg-red-500/5' : '' }}">

                    @if($qcIsFullyPassed)
                        <p class="font-semibold text-emerald-300">
                            Seluruh produk lolos QC.
                        </p>
                        <p class="mt-1 text-sm text-emerald-300">
                            Seluruh hasil produksi berhasil ditambahkan ke stok produk jadi.
                        </p>
                    @elseif($qcIsPartiallyPassed)
                        <p class="font-semibold text-amber-300">
                            Sebagian produk lolos QC.
                        </p>
                        <p class="mt-1 text-sm text-amber-300">
                            Hanya {{ number_format($latestQC->passed_quantity, 2, ',', '.') }} Kg yang ditambahkan ke stok.
                            Produk gagal sebanyak {{ number_format($latestQC->failed_quantity, 2, ',', '.') }} Kg tidak masuk stok.
                        </p>
                    @else
                        <p class="font-semibold text-red-300">
                            Seluruh produk tidak lolos QC.
                        </p>
                        <p class="mt-1 text-sm text-red-300">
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
                                {{ $latestQC->status === 'sesuai' ? 'bg-emerald-500/10 text-emerald-300' : '' }}
                                {{ $latestQC->status === 'sebagian_sesuai' ? 'bg-amber-500/10 text-amber-300' : '' }}
                                {{ $latestQC->status === 'tidak_sesuai' ? 'bg-red-500/10 text-red-300' : '' }}">
                                {{ $latestQC->status_label }}
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="rounded-lg bg-emerald-500/10 p-3">
                                <p class="text-xs text-emerald-300">Produk Lolos</p>
                                <p class="mt-1 font-bold text-emerald-300">
                                    {{ $latestQC->passed_quantity !== null ? number_format($latestQC->passed_quantity, 2, ',', '.') . ' Kg' : 'Belum tercatat' }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-red-500/10 p-3">
                                <p class="text-xs text-red-300">Produk Gagal</p>
                                <p class="mt-1 font-bold text-red-300">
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
                <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-5">
                    <p class="font-semibold text-amber-300">
                        Belum ada pemeriksaan QC.
                    </p>
                    <p class="mt-1 text-sm text-amber-300">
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
