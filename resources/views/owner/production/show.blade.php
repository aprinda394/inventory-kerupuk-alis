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

            <div class="flex flex-wrap items-center gap-3">
                @if($canEditInstruction)
                    <button type="button"
                            onclick="const form = document.getElementById('owner-edit-instruction'); if (form) { form.open = true; form.scrollIntoView({ behavior: 'smooth', block: 'center' }); }"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-teal-500/30 bg-teal-500/10 px-4 py-2.5 text-sm font-semibold text-teal-300 transition hover:bg-teal-500/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        Edit Instruksi
                    </button>
                @endif

                @if(
                    $productionPlan->status === 'planned'
                    && $productionPlan->whatsapp_sent_at === null
                    && !$materialStockDeducted
                    && !$productStockAdded
                )
                    <form method="POST"
                          action="{{ route('owner.production.cancel', $productionPlan) }}"
                          onsubmit="return confirm('Apakah Anda yakin ingin membatalkan instruksi produksi ini? Tindakan ini tidak dapat dibatalkan.');">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-2.5 text-sm font-semibold text-red-400 transition hover:bg-red-500/20">
                            Batalkan Instruksi
                        </button>
                    </form>
                @endif

                <a href="{{ route('owner.production.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-zinc-800 bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-slate-400 transition hover:bg-zinc-800">
                    Kembali
                </a>
            </div>
        </div>
    </div>


    {{-- FORM EDIT INSTRUKSI: HANYA OWNER SAAT STATUS DIRencanakan --}}
    @if($canEditInstruction)
        <details id="owner-edit-instruction" class="group overflow-hidden rounded-2xl border border-teal-500/20 bg-zinc-900 shadow-sm">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 transition hover:bg-zinc-800/50">
                <div>
                    <h2 class="font-bold text-white">Edit Instruksi Produksi</h2>
                    <p class="mt-1 text-sm text-slate-400">Perubahan hanya diperbolehkan sebelum Admin mengonfirmasi WhatsApp.</p>
                </div>
                <span class="rounded-lg bg-teal-500/10 p-2 text-teal-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </span>
            </summary>

            <div class="border-t border-zinc-800 p-6">
                <form method="POST" action="{{ route('owner.production.update', $productionPlan) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="owner_product_id" class="mb-2 block text-sm font-medium text-slate-300">Produk</label>
                        <select name="product_id" id="owner_product_id" required class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                            <option value="">Pilih Produk</option>
                            @foreach($products as $item)
                                <option value="{{ $item->id }}" {{ (string) old('product_id', $productionPlan->product_id) === (string) $item->id ? 'selected' : '' }}>
                                    {{ $item->name }} ({{ $item->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="owner_target_quantity" class="mb-2 block text-sm font-medium text-slate-300">Target Produksi (Kg)</label>
                        <input type="number" name="target_quantity" id="owner_target_quantity" min="0.01" max="9999999999.99" step="0.01" required value="{{ old('target_quantity', $productionPlan->target_quantity) }}" class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        @error('target_quantity')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="owner_production_date" class="mb-2 block text-sm font-medium text-slate-300">Tanggal Produksi</label>
                        <input type="date" name="production_date" id="owner_production_date" required value="{{ old('production_date', $productionPlan->production_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 [color-scheme:dark]">
                        @error('production_date')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="owner_instruction" class="mb-2 block text-sm font-medium text-slate-300">Instruksi Tambahan</label>
                        <textarea name="owner_instruction" id="owner_instruction" rows="4" maxlength="2000" placeholder="Tuliskan instruksi tambahan untuk Admin dan petugas produksi..." class="w-full resize-y rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('owner_instruction', $productionPlan->owner_instruction) }}</textarea>
                        @error('owner_instruction')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
                    </div>

                    @error('production')
                        <div class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">{{ $message }}</div>
                    @enderror

                    <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-end">
                        <button type="reset" class="rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">Reset</button>
                        <button type="submit" onclick="return confirm('Simpan perubahan instruksi produksi? Admin akan menerima notifikasi perubahan.')" class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-500">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </details>
    @endif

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
                        <span class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-300">
                            Sedang Berjalan
                        </span>
                    @elseif($productionPlan->status === 'pending_qc')
                        <span class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-300">
                            Menunggu QC
                        </span>
                    @elseif($productionPlan->status === 'completed')
                        <span class="mt-2 inline-flex rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-300">
                            Selesai
                        </span>
                    @elseif($productionPlan->status === 'cancelled')
                        <span class="mt-2 inline-flex rounded-full bg-red-500/15 px-3 py-1 text-xs font-semibold text-red-300">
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
                        <span class="mt-2 inline-flex rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-300">
                            {{ number_format($latestQC->passed_quantity, 2, ',', '.') }} Kg Masuk Stok
                        </span>
                    @elseif($latestQC)
                        <span class="mt-2 inline-flex rounded-full bg-red-500/15 px-3 py-1 text-xs font-semibold text-red-300">
                            Tidak Ada Produk Lolos QC
                        </span>
                    @elseif($productionPlan->status === 'pending_qc')
                        <span class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-300">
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
                                        <span class="inline-flex rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-300">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-500/15 px-3 py-1 text-xs font-semibold text-red-300">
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

                <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4">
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
            <p class="mt-1 text-sm text-slate-400">
                Jumlah produk yang dihasilkan dari proses produksi.
            </p>
        </div>

        <div class="p-6">
            @if($productionPlan->result_quantity !== null)
                <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold text-emerald-300">Hasil produksi telah dicatat</p>
                            <p class="mt-1 text-sm text-slate-400">Jumlah hasil produksi yang tercatat.</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-300">
                            Tercatat
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-white">
                        {{ number_format($productionPlan->result_quantity, 2, ',', '.') }}
                        <span class="text-base font-semibold text-slate-400">Kg</span>
                    </p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Produk harus melalui pemeriksaan QC sebelum jumlah yang lolos ditambahkan ke persediaan produk jadi.
                    </p>
                </div>
            @else
                <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-5">
                    <p class="font-semibold text-amber-300">Hasil produksi belum dicatat</p>
                    <p class="mt-1 text-sm text-slate-400">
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
            <p class="mt-1 text-sm text-slate-400">
                Hasil pemeriksaan produk sebelum masuk ke persediaan produk jadi.
            </p>
        </div>

        <div class="space-y-6 p-6">
            @if($latestQC)
                @php
                    $qcIsFullyPassed = $latestQC->status === 'sesuai';
                    $qcIsPartiallyPassed = $latestQC->status === 'sebagian_sesuai';
                    $qcColor = $qcIsFullyPassed ? 'emerald' : ($qcIsPartiallyPassed ? 'amber' : 'red');
                @endphp

                <div class="rounded-xl border border-zinc-700 bg-zinc-950/50 p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-white">Hasil Pemeriksaan</h3>
                            <p class="mt-1 text-sm text-slate-400">
                                {{ $latestQC->inspected_at?->format('d/m/Y H:i') ?? '-' }}
                            </p>
                        </div>
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                            {{ $qcColor === 'emerald' ? 'bg-emerald-500/15 text-emerald-300' : '' }}
                            {{ $qcColor === 'amber' ? 'bg-amber-500/15 text-amber-300' : '' }}
                            {{ $qcColor === 'red' ? 'bg-red-500/15 text-red-300' : '' }}">
                            {{ $latestQC->status_label }}
                        </span>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-4">
                            <p class="text-xs font-medium text-slate-400">Total Hasil</p>
                            <p class="mt-2 text-2xl font-bold text-white">
                                {{ number_format($totalProduction, 2, ',', '.') }}
                                <span class="text-sm font-semibold text-slate-400">Kg</span>
                            </p>
                        </div>
                        <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4">
                            <p class="text-xs font-medium text-emerald-300">Produk Lolos</p>
                            <p class="mt-2 text-2xl font-bold text-emerald-200">
                                {{ number_format($latestQC->passed_quantity ?? 0, 2, ',', '.') }}
                                <span class="text-sm font-semibold text-emerald-300">Kg</span>
                            </p>
                        </div>
                        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4">
                            <p class="text-xs font-medium text-red-300">Produk Gagal</p>
                            <p class="mt-2 text-2xl font-bold text-red-200">
                                {{ number_format($latestQC->failed_quantity ?? 0, 2, ',', '.') }}
                                <span class="text-sm font-semibold text-red-300">Kg</span>
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-zinc-800 pt-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Catatan Pemeriksaan</p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-300">
                            {{ $latestQC->notes ?: 'Tidak ada catatan pemeriksaan.' }}
                        </p>
                    </div>
                    <p class="mt-4 text-xs text-slate-500">
                        Diperiksa oleh:
                        <span class="font-medium text-slate-300">{{ $latestQC->user?->name ?? 'Pengguna tidak tersedia' }}</span>
                    </p>
                </div>

                <div class="rounded-xl border p-4
                    {{ $qcIsFullyPassed ? 'border-emerald-500/20 bg-emerald-500/10' : '' }}
                    {{ $qcIsPartiallyPassed ? 'border-amber-500/20 bg-amber-500/10' : '' }}
                    {{ !$qcIsFullyPassed && !$qcIsPartiallyPassed ? 'border-red-500/20 bg-red-500/10' : '' }}">
                    @if($qcIsFullyPassed)
                        <p class="font-semibold text-emerald-300">Seluruh produk lolos pemeriksaan.</p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-300">
                            Seluruh hasil produksi berhasil ditambahkan ke persediaan produk jadi.
                        </p>
                    @elseif($qcIsPartiallyPassed)
                        <p class="font-semibold text-amber-300">Sebagian produk lolos pemeriksaan.</p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-300">
                            Sebanyak {{ number_format($latestQC->passed_quantity, 2, ',', '.') }} Kg ditambahkan ke persediaan.
                            Produk gagal sebanyak {{ number_format($latestQC->failed_quantity, 2, ',', '.') }} Kg tidak masuk persediaan.
                        </p>
                    @else
                        <p class="font-semibold text-red-300">Produk tidak lolos pemeriksaan.</p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-300">
                            Tidak ada hasil produksi yang ditambahkan ke persediaan produk jadi.
                        </p>
                    @endif
                </div>

                <div class="border-t border-zinc-800 pt-6">
                    <h3 class="text-base font-bold text-white">Riwayat Pemeriksaan</h3>
                    <p class="mt-1 text-sm text-slate-400">
                        Catatan pemeriksaan Quality Control untuk produksi ini.
                    </p>

                    <div class="mt-4 rounded-xl border border-zinc-700 bg-zinc-950/40 p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-white">Pemeriksaan #{{ $latestQC->id }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $latestQC->inspected_at?->format('d/m/Y H:i') ?? '-' }}
                                    <span class="mx-1">·</span>
                                    {{ $latestQC->user?->name ?? 'Pengguna tidak tersedia' }}
                                </p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $latestQC->status === 'sesuai' ? 'bg-emerald-500/15 text-emerald-300' : '' }}
                                {{ $latestQC->status === 'sebagian_sesuai' ? 'bg-amber-500/15 text-amber-300' : '' }}
                                {{ $latestQC->status === 'tidak_sesuai' ? 'bg-red-500/15 text-red-300' : '' }}">
                                {{ $latestQC->status_label }}
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="rounded-lg border border-emerald-500/20 bg-emerald-500/10 p-4">
                                <p class="text-xs font-medium text-emerald-300">Produk Lolos</p>
                                <p class="mt-2 text-lg font-bold text-emerald-200">
                                    {{ $latestQC->passed_quantity !== null ? number_format($latestQC->passed_quantity, 2, ',', '.') . ' Kg' : 'Belum tercatat' }}
                                </p>
                            </div>
                            <div class="rounded-lg border border-red-500/20 bg-red-500/10 p-4">
                                <p class="text-xs font-medium text-red-300">Produk Gagal</p>
                                <p class="mt-2 text-lg font-bold text-red-200">
                                    {{ $latestQC->failed_quantity !== null ? number_format($latestQC->failed_quantity, 2, ',', '.') . ' Kg' : 'Belum tercatat' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 border-t border-zinc-800 pt-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Catatan</p>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-300">
                                {{ $latestQC->notes ?: 'Tidak ada catatan pemeriksaan.' }}
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-5">
                    <div class="flex items-start gap-3">
                        <span class="rounded-lg bg-amber-500/10 p-2 text-amber-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-amber-300">Belum ada pemeriksaan QC</p>
                            <p class="mt-1 text-sm leading-relaxed text-slate-400">
                                Hasil produksi belum memiliki catatan pemeriksaan kualitas.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-zinc-800 pt-6">
                    <h3 class="text-base font-bold text-white">Riwayat Pemeriksaan</h3>
                    <div class="mt-4 rounded-xl border border-dashed border-zinc-700 bg-zinc-950/30 p-8 text-center">
                        <p class="text-sm text-slate-400">Belum ada riwayat pemeriksaan QC.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>

@endsection
