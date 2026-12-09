@extends('layouts.app')

@section('title', 'Detail Distribusi Produk')

@section('content')
@php
    $unit = $productStockTransaction->unit ?: 'Kg';
    $quantity = (float) $productStockTransaction->quantity;

    $conversion = match ($unit) {
        'Pcs' => 0.2,
        'Bal' => 5,
        default => 1,
    };

    $stockQuantity = (float) $productStockTransaction->stock_quantity;

    if ($stockQuantity <= 0 && $quantity > 0) {
        $stockQuantity = $quantity * $conversion;
    }

    $isOut = $productStockTransaction->type === 'out';
    $isCancelled = (bool) $productStockTransaction->is_cancelled;

    $allocations = $productStockTransaction->allocations ?? collect();
    $totalAllocated = $allocations->sum('quantity');

    $createdAt = $productStockTransaction->created_at;

    $withinCancellationPeriod = $createdAt
        ? $createdAt->gte(now()->subHours(24))
        : false;

    $hasBatchAllocations = $allocations->isNotEmpty();

    $canCancel = $isOut
        && ! $isCancelled
        && $withinCancellationPeriod
        && $hasBatchAllocations;

    $hasReturned = $hasReturned ?? false;
    $withinReturnPeriod = $withinReturnPeriod ?? (
        $createdAt ? $createdAt->gte(now()->subDays(14)) : false
    );
    $canReturn = $canReturn ?? (
        $isOut
        && ! $isCancelled
        && ! $hasReturned
        && $withinReturnPeriod
        && $hasBatchAllocations
    );

    $returnDamageRecords = $returnDamageRecords ?? collect();
@endphp

<div class="mx-auto w-full max-w-3xl space-y-6">

    {{-- BREADCRUMB --}}
    <div class="flex flex-wrap items-center gap-2 text-sm text-zinc-400">
        <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Inventory</a>
        <span>/</span>
        <a href="{{ route('product-stock-transactions.index') }}" class="transition hover:text-teal-400">
            Distribusi Produk
        </a>
        <span>/</span>
        <span class="font-medium text-zinc-200">Detail</span>
    </div>

    {{-- HEADER --}}
    <div>
        <a href="{{ route('product-stock-transactions.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-zinc-400 transition hover:text-teal-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Distribusi Produk
        </a>

        <div class="mt-3 flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-100">
                    Detail Transaksi Stok Produk
                </h1>
                <p class="mt-1 text-sm text-zinc-400">
                    Informasi lengkap pencatatan perubahan stok produk.
                </p>
            </div>

            @if ($isCancelled)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-600 bg-zinc-800 px-3 py-1.5 text-sm font-semibold text-zinc-300">
                    <span class="h-2 w-2 rounded-full bg-zinc-400"></span>
                    Dibatalkan
                </span>
            @elseif ($isOut)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-sm font-semibold text-red-400">
                    <span class="h-2 w-2 rounded-full bg-red-400"></span>
                    Barang Keluar
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-sm font-semibold text-teal-400">
                    <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                    Barang Masuk
                </span>
            @endif
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-zinc-700 bg-[#18181b] p-5 shadow-sm">
            <p class="text-sm font-medium text-zinc-400">Jumlah Transaksi</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-100">
                {{ number_format($quantity, 2, ',', '.') }}
                <span class="text-lg text-zinc-400">{{ $unit }}</span>
            </p>
            <p class="mt-1 text-xs text-zinc-500">Jumlah sesuai satuan yang dicatat</p>
        </div>

        <div class="rounded-xl border border-red-500/20 bg-red-500/5 p-5 shadow-sm">
            <p class="text-sm font-medium text-zinc-400">Perubahan Stok</p>
            <p class="mt-2 text-3xl font-bold tabular-nums {{ $isCancelled ? 'text-teal-400' : ($isOut ? 'text-red-400' : 'text-teal-400') }}">
                @if ($isCancelled)
                    +{{ number_format($stockQuantity, 2, ',', '.') }}
                @elseif ($isOut)
                    -{{ number_format($stockQuantity, 2, ',', '.') }}
                @else
                    +{{ number_format($stockQuantity, 2, ',', '.') }}
                @endif
                <span class="text-lg">Kg</span>
            </p>
            <p class="mt-1 text-xs text-zinc-500">
                {{ $isCancelled ? 'Jumlah stok yang dikembalikan' : 'Jumlah stok yang diperhitungkan' }}
            </p>
        </div>
    </div>

    {{-- INFORMASI TRANSAKSI --}}
    <div class="overflow-hidden rounded-xl border border-zinc-700 bg-[#18181b] shadow-sm">
        <div class="border-b border-zinc-700 px-5 py-4 sm:px-6">
            <h2 class="text-base font-semibold text-zinc-100">Informasi Transaksi</h2>
            <p class="mt-1 text-sm text-zinc-400">Rincian produk dan pencatatan transaksi.</p>
        </div>

        <div class="divide-y divide-zinc-700">

            {{-- KODE TRANSAKSI --}}
            <div class="grid grid-cols-1 gap-2 bg-teal-500/5 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Kode Transaksi</p>
                <div class="sm:col-span-2">
                    @if ($productStockTransaction->transaction_code)
                        <span class="inline-flex rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-sm font-bold text-teal-400">
                            {{ $productStockTransaction->transaction_code }}
                        </span>
                    @else
                        <span class="text-sm text-zinc-500">
                            Transaksi lama belum memiliki kode
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Nama Produk</p>
                <p class="text-sm font-semibold text-zinc-100 sm:col-span-2">
                    {{ $productStockTransaction->product->name ?? 'Produk tidak ditemukan' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Kode Produk</p>
                <p class="text-sm text-zinc-300 sm:col-span-2">
                    {{ $productStockTransaction->product->code ?? '-' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Jenis Transaksi</p>
                <div class="sm:col-span-2">
                    @if ($isOut)
                        <span class="rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">Barang Keluar</span>
                    @else
                        <span class="rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">Barang Masuk</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Status Transaksi</p>
                <div class="sm:col-span-2">
                    @if ($isCancelled)
                        <span class="rounded-full border border-zinc-600 bg-zinc-800 px-3 py-1 text-xs font-semibold text-zinc-300">Dibatalkan</span>
                    @else
                        <span class="rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">Aktif</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Jumlah Transaksi</p>
                <p class="text-sm font-semibold text-zinc-200 sm:col-span-2">
                    {{ number_format($quantity, 2, ',', '.') }} {{ $unit }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 bg-zinc-900/60 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Perubahan Stok</p>
                <p class="text-sm font-bold {{ $isCancelled ? 'text-teal-400' : ($isOut ? 'text-red-400' : 'text-teal-400') }} sm:col-span-2">
                    @if ($isCancelled)
                        +{{ number_format($stockQuantity, 2, ',', '.') }}
                    @elseif ($isOut)
                        -{{ number_format($stockQuantity, 2, ',', '.') }}
                    @else
                        +{{ number_format($stockQuantity, 2, ',', '.') }}
                    @endif
                    Kg
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Tanggal Transaksi</p>
                <p class="text-sm text-zinc-300 sm:col-span-2">
                    {{ $productStockTransaction->transaction_date
                        ? \Carbon\Carbon::parse($productStockTransaction->transaction_date)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Dicatat Oleh</p>
                <p class="text-sm text-zinc-300 sm:col-span-2">
                    {{ $productStockTransaction->user->name ?? '-' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                <p class="text-sm font-medium text-zinc-400">Catatan Distribusi</p>
                <p class="whitespace-pre-line text-sm text-zinc-300 sm:col-span-2">
                    {{ $productStockTransaction->description ?: '-' }}
                </p>
            </div>

            @if ($isCancelled)
                <div class="bg-zinc-900/60 px-5 py-4 sm:px-6">
                    <h3 class="mb-3 text-sm font-semibold text-zinc-100">Informasi Pembatalan</h3>

                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-4">
                        <p class="text-sm font-medium text-zinc-400">Alasan Pembatalan</p>
                        <p class="whitespace-pre-line text-sm text-zinc-300 sm:col-span-2">
                            {{ $productStockTransaction->cancellation_reason ?: '-' }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-zinc-400">Dibatalkan Pada</p>
                    <p class="text-sm text-zinc-300 sm:col-span-2">
                        {{ $productStockTransaction->cancelled_at
                            ? $productStockTransaction->cancelled_at->translatedFormat('d F Y, H:i')
                            : '-' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-5 py-4 sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <p class="text-sm font-medium text-zinc-400">Dibatalkan Oleh</p>
                    <p class="text-sm text-zinc-300 sm:col-span-2">
                        {{ $productStockTransaction->cancelledBy->name ?? '-' }}
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- ALOKASI BATCH --}}
    @if ($isOut)
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-[#18181b] shadow-sm">
            <div class="border-b border-zinc-700 px-5 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-zinc-100">Detail Pengambilan Batch</h2>
                <p class="mt-1 text-sm text-zinc-400">
                    Rincian batch produk yang digunakan dalam transaksi distribusi.
                </p>
            </div>

            @if ($allocations->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-700">
                        <thead class="bg-zinc-900/70">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">No.</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Kode Batch</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Tanggal Produksi</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400">Jumlah</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-zinc-700">
                            @foreach ($allocations as $index => $allocation)
                                <tr class="transition hover:bg-zinc-900/50">
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-zinc-400">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-teal-400">
                                        {{ $allocation->batch->batch_code ?? '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-zinc-300">
                                        {{ $allocation->batch?->production_date
                                            ? \Carbon\Carbon::parse($allocation->batch->production_date)->translatedFormat('d F Y')
                                            : '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-zinc-200">
                                        {{ number_format((float) $allocation->quantity, 2, ',', '.') }} Kg
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="bg-teal-500/5">
                            <tr>
                                <td colspan="3" class="px-5 py-4 text-sm font-semibold text-teal-300">
                                    Total Batch Digunakan
                                </td>
                                <td class="px-5 py-4 text-right text-sm font-bold text-teal-300">
                                    {{ number_format((float) $totalAllocated, 2, ',', '.') }} Kg
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="px-5 py-5 sm:px-6">
                    <p class="text-sm leading-relaxed text-zinc-400">
                        Transaksi ini belum memiliki rincian alokasi batch.
                        Hal ini dapat terjadi pada transaksi lama yang dicatat sebelum fitur alokasi batch diterapkan.
                    </p>
                </div>
            @endif
        </div>
    @endif

    {{-- INFORMASI STOK --}}
    <div class="rounded-xl border p-5 {{ $isCancelled ? 'border-zinc-600 bg-zinc-800/60' : 'border-teal-500/20 bg-teal-500/5' }}">
        <div class="flex gap-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-zinc-800 text-teal-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div>
                <p class="text-sm font-semibold text-zinc-100">Informasi Stok</p>
                <p class="mt-1 text-sm leading-relaxed text-zinc-300">
                    @if ($isCancelled)
                        Transaksi ini telah dibatalkan. Perubahan stok sebesar
                        {{ number_format($stockQuantity, 2, ',', '.') }} Kg telah dikembalikan ke stok produk dan batch asal.
                    @elseif ($isOut)
                        Transaksi ini mencatat pengurangan stok produk sebesar
                        {{ number_format($stockQuantity, 2, ',', '.') }} Kg.
                        Stok terkini dapat dilihat pada menu Produk.
                    @else
                        Transaksi ini mencatat penambahan stok produk sebesar
                        {{ number_format($stockQuantity, 2, ',', '.') }} Kg.
                        Stok terkini dapat dilihat pada menu Produk.
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- FORM PEMBATALAN --}}
    @if ($canCancel)
        <div class="overflow-hidden rounded-xl border border-red-500/20 bg-[#18181b] shadow-sm">
            <div class="border-b border-red-500/20 bg-red-500/5 px-5 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-red-400">Batalkan Transaksi Barang Keluar</h2>
                <p class="mt-1 text-sm text-zinc-400">
                    Pembatalan akan mengembalikan {{ number_format($stockQuantity, 2, ',', '.') }} Kg ke batch asal.
                    Pembatalan hanya tersedia maksimal 24 jam sejak transaksi dibuat.
                </p>
            </div>

            <form action="{{ route('product-stock-transactions.cancel', $productStockTransaction) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin membatalkan transaksi ini? Stok produk akan dikembalikan.');"
                  class="space-y-4 p-5 sm:p-6">
                @csrf
                @method('PATCH')

                <div>
                    <label for="cancellation_reason" class="mb-1.5 block text-sm font-semibold text-zinc-200">
                        Alasan Pembatalan <span class="text-red-400">*</span>
                    </label>

                    <textarea id="cancellation_reason"
                              name="cancellation_reason"
                              rows="3"
                              required
                              maxlength="1000"
                              placeholder="Tuliskan alasan pembatalan transaksi..."
                              class="w-full rounded-lg border border-zinc-700 bg-[#111114] px-3 py-2.5 text-sm text-zinc-200 outline-none transition placeholder:text-zinc-600 focus:border-red-500 focus:ring-2 focus:ring-red-500/10 @error('cancellation_reason') border-red-500 @enderror">{{ old('cancellation_reason') }}</textarea>

                    @error('cancellation_reason')
                        <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end border-t border-zinc-700 pt-4">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-[#18181b]">
                        Batalkan Transaksi
                    </button>
                </div>
            </form>
        </div>
    @elseif ($isOut && ! $isCancelled && ! $withinCancellationPeriod)
        <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-5">
            <div class="flex gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-zinc-800 text-amber-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-amber-400">
                        Batas Pembatalan Telah Berakhir
                    </p>
                    <p class="mt-1 text-sm leading-relaxed text-zinc-400">
                        Transaksi ini sudah melewati batas waktu pembatalan 24 jam sejak dibuat.
                        Pembatalan tidak dapat dilakukan melalui sistem.
                    </p>
                </div>
            </div>
        </div>
    @elseif ($isOut && ! $isCancelled && ! $hasBatchAllocations)
        <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-5">
            <p class="text-sm font-semibold text-amber-400">
                Pembatalan Tidak Tersedia
            </p>
            <p class="mt-1 text-sm text-zinc-400">
                Transaksi ini tidak memiliki rincian alokasi batch karena dibuat sebelum fitur alokasi batch diterapkan.
                Oleh karena itu, stok batch asal tidak dapat dikembalikan secara otomatis.
            </p>
        </div>
    @endif

    {{-- PENGEMBALIAN PRODUK --}}
    @if ($hasReturned)
        <div class="overflow-hidden rounded-xl border border-amber-500/20 bg-[#18181b] shadow-sm">
            <div class="border-b border-amber-500/20 bg-amber-500/5 px-5 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-amber-400">Pengembalian Produk Sudah Dicatat</h2>
                <p class="mt-1 text-sm text-zinc-400">
                    Transaksi ini sudah memiliki catatan pengembalian. Satu transaksi hanya dapat dikembalikan satu kali.
                </p>
            </div>
            <div class="space-y-3 p-5 sm:p-6">
                @foreach ($returnDamageRecords as $damage)
                    <div class="rounded-lg border border-zinc-700 bg-[#111114] p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-zinc-200">
                                {{ $damage->damage_code }}
                            </span>
                            <span class="text-sm font-bold text-amber-400">
                                {{ number_format((float) $damage->quantity, 2, ',', '.') }} Kg
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-zinc-400">
                            Batch: {{ $damage->batch->batch_code ?? ('#' . $damage->product_batch_id) }}
                        </p>
                        <p class="mt-1 text-sm text-zinc-400">
                            Alasan:
                            {{ $damage->reason_label ?? str_replace('_', ' ', $damage->reason) }}
                        </p>
                        @if ($damage->description)
                            <p class="mt-1 text-sm text-zinc-500">{{ $damage->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @elseif ($canReturn)
        <div class="overflow-hidden rounded-xl border border-amber-500/20 bg-[#18181b] shadow-sm">
            <div class="border-b border-amber-500/20 bg-amber-500/5 px-5 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-amber-400">Pengembalian Produk</h2>
                <p class="mt-1 text-sm text-zinc-400">
                    Catat produk yang dikembalikan karena remuk, melempem, rusak, atau tidak layak jual.
                    Pengembalian dapat dilakukan sebagian atau seluruh jumlah distribusi, maksimal satu kali
                    dan dalam 14 hari sejak transaksi dibuat. Produk akan masuk ke catatan kerusakan, bukan stok layak jual.
                </p>
            </div>

            <form action="{{ route('product-stock-transactions.return', $productStockTransaction) }}"
                  method="POST"
                  onsubmit="return confirm('Simpan pengembalian produk ini? Pengembalian hanya dapat dicatat satu kali untuk transaksi ini.');"
                  class="space-y-4 p-5 sm:p-6">
                @csrf
                @method('PATCH')

                <div>
                    <label for="return_quantity" class="mb-1.5 block text-sm font-semibold text-zinc-200">
                        Jumlah Produk Dikembalikan (Kg) <span class="text-red-400">*</span>
                    </label>
                    <input id="return_quantity"
                           name="return_quantity"
                           type="number"
                           min="0.01"
                           max="{{ number_format($stockQuantity, 2, '.', '') }}"
                           step="0.01"
                           required
                           value="{{ old('return_quantity') }}"
                           placeholder="Contoh: 3.00"
                           class="w-full rounded-lg border border-zinc-700 bg-[#111114] px-3 py-2.5 text-sm text-zinc-200 outline-none transition placeholder:text-zinc-600 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 @error('return_quantity') border-red-500 @enderror">
                    <p class="mt-1.5 text-xs text-zinc-500">
                        Jumlah distribusi: {{ number_format($stockQuantity, 2, ',', '.') }} Kg.
                        Jumlah pengembalian tidak boleh melebihi jumlah distribusi.
                    </p>
                    @error('return_quantity')
                        <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="return_reason" class="mb-1.5 block text-sm font-semibold text-zinc-200">
                        Alasan Pengembalian <span class="text-red-400">*</span>
                    </label>
                    <select id="return_reason"
                            name="return_reason"
                            required
                            class="w-full rounded-lg border border-zinc-700 bg-[#111114] px-3 py-2.5 text-sm text-zinc-200 outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 @error('return_reason') border-red-500 @enderror">
                        <option value="">Pilih alasan pengembalian</option>
                        <option value="stale" @selected(old('return_reason') === 'stale')>Melempem atau tidak renyah</option>
                        <option value="moldy" @selected(old('return_reason') === 'moldy')>Berjamur</option>
                        <option value="damaged_packaging" @selected(old('return_reason') === 'damaged_packaging')>Kemasan rusak</option>
                        <option value="unfit_for_sale" @selected(old('return_reason') === 'unfit_for_sale')>Tidak layak dijual</option>
                        <option value="other" @selected(old('return_reason') === 'other')>Lainnya</option>
                    </select>
                    @error('return_reason')
                        <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="return_description" class="mb-1.5 block text-sm font-semibold text-zinc-200">
                        Keterangan Tambahan
                    </label>
                    <textarea id="return_description"
                              name="return_description"
                              rows="3"
                              maxlength="2000"
                              placeholder="Tuliskan keterangan kondisi produk yang dikembalikan (opsional)..."
                              class="w-full rounded-lg border border-zinc-700 bg-[#111114] px-3 py-2.5 text-sm text-zinc-200 outline-none transition placeholder:text-zinc-600 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 @error('return_description') border-red-500 @enderror">{{ old('return_description') }}</textarea>
                    @error('return_description')
                        <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end border-t border-zinc-700 pt-4">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-[#18181b]">
                        Simpan Pengembalian
                    </button>
                </div>
            </form>
        </div>
    @elseif ($isOut && ! $isCancelled && ! $withinReturnPeriod && $hasBatchAllocations)
        <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-5">
            <p class="text-sm font-semibold text-amber-400">Batas Pengembalian Telah Berakhir</p>
            <p class="mt-1 text-sm text-zinc-400">
                Pengembalian produk hanya dapat dicatat maksimal 14 hari sejak transaksi distribusi dibuat.
            </p>
        </div>
    @endif

    {{-- KEMBALI --}}
    <div class="flex justify-end">
        <a href="{{ route('product-stock-transactions.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg border border-zinc-600 bg-transparent px-5 py-2.5 text-sm font-semibold text-zinc-300 transition hover:bg-zinc-800">
            Kembali ke Daftar
        </a>
    </div>

</div>
@endsection
