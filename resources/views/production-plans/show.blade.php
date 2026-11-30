@extends('layouts.app')

@section('title', 'Detail Produksi')

@section('content')

@php
    $formatQuantity = function ($value) {
        $number = number_format((float) ($value ?? 0), 2, ',', '.');

        return rtrim(rtrim($number, '0'), ',');
    };

    $product = $productionPlan->product;

    $productName = $product?->name
        ?? $productionPlan->planned_product_name
        ?? 'Belum ditentukan';

    $productCode = $product?->code;

    $materialStockDeducted = $productionPlan->material_stock_deducted_at !== null;
    $productStockAdded = $productionPlan->product_stock_added_at !== null;

    $latestQC = $productionPlan->qualityControls;

    $requirements = $productionPlan->materialRequirements;
    $hasRequirements = $requirements->isNotEmpty();

    $canEdit = in_array($productionPlan->status, ['planned', 'in_progress'], true)
        && !$materialStockDeducted
        && !$productStockAdded;

    $canInspect = $productionPlan->status === 'pending_qc'
        && !$productStockAdded
        && $productionPlan->result_quantity !== null
        && !$latestQC;

    $allMaterialsAvailable = $hasRequirements && $requirements->every(
        function ($requirement) {
            return $requirement->rawMaterial !== null
                && (float) $requirement->rawMaterial->stock
                    >= (float) $requirement->required_quantity;
        }
    );

    $canCompleteProduction = $canEdit && $allMaterialsAvailable;

    // Bahan sudah dikurangi tidak berarti hasil produksi sudah dicatat.
    // Form hasil tetap ditampilkan sampai jumlah hasil benar-benar lebih dari 0.
    $canRecordResult = $materialStockDeducted
        && !$productStockAdded
        && $productionPlan->status === 'in_progress'
        && (float) ($productionPlan->result_quantity ?? 0) <= 0;

    $totalProduction = (float) ($productionPlan->result_quantity ?? 0);
    $targetProduction = (float) ($productionPlan->target_quantity ?? 0);
    $productionDifference = $totalProduction - $targetProduction;

    $productionComparison = null;

    if ($productionPlan->result_quantity !== null && $totalProduction > 0) {
        if (abs($productionDifference) < 0.0001) {
            $productionComparison = [
                'type' => 'equal',
                'label' => 'Sesuai Target',
                'difference' => 0,
                'message' => 'Hasil produksi sudah sesuai dengan target yang ditetapkan Owner.',
            ];
        } elseif ($productionDifference > 0) {
            $productionComparison = [
                'type' => 'above',
                'label' => 'Melebihi Target',
                'difference' => $productionDifference,
                'message' => 'Hasil produksi melebihi target sebanyak ' . $formatQuantity($productionDifference) . ' Kg.',
            ];
        } else {
            $productionComparison = [
                'type' => 'below',
                'label' => 'Di Bawah Target',
                'difference' => abs($productionDifference),
                'message' => 'Hasil produksi masih kurang ' . $formatQuantity(abs($productionDifference)) . ' Kg dari target.',
            ];
        }
    }

    $editReason = match ($productionPlan->status) {
        'pending_qc' => 'Produksi sedang menunggu pemeriksaan QC sehingga tidak dapat diedit.',
        'completed' => 'Produksi yang sudah selesai tidak dapat diedit.',
        'cancelled' => 'Produksi yang sudah dibatalkan tidak dapat diedit.',
        default => 'Data produksi ini sudah diproses dan tidak dapat diedit.',
    };

    if ($materialStockDeducted || $productStockAdded) {
        $editReason = 'Stok bahan baku atau produk sudah diproses sehingga data tidak dapat diedit.';
    }

    $sourceLabels = [
        'purchase' => 'Pembelian',
        'production' => 'Produksi',
        'adjustment' => 'Penyesuaian Stok',
        'return' => 'Pengembalian',
    ];
@endphp

<div class="mx-auto max-w-7xl space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 px-5 py-5 shadow-xl sm:px-6">
        <div class="pointer-events-none absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>
        <div class="relative">
            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-300">Inventory</a>
                <span>/</span>
                <a href="{{ route('production-plans.index') }}" class="transition hover:text-teal-300">Produksi</a>
                <span>/</span>
                <span class="text-zinc-300">Detail</span>
            </div>

            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <p class="text-sm font-bold uppercase tracking-wide text-teal-400">Manajemen Produksi</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-white">Detail Produksi</h1>
                    <p class="mt-2 text-sm text-zinc-400">
                        Kode Produksi: <span class="font-semibold text-zinc-200">{{ $productionPlan->production_code }}</span>
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('production-plans.index') }}"
                       class="rounded-xl border border-zinc-700 bg-zinc-800/80 px-4 py-2.5 text-sm font-semibold text-zinc-200 transition hover:bg-zinc-700">
                        Kembali
                    </a>

                    @if($canEdit)
                        <a href="{{ route('production-plans.edit', $productionPlan) }}"
                           class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-teal-950/30 transition hover:bg-teal-500">
                            Edit Produksi
                        </a>
                    @else
                        <button type="button"
                                disabled
                                title="{{ $editReason }}"
                                class="cursor-not-allowed rounded-xl bg-zinc-800/55 px-4 py-2.5 text-sm font-semibold text-zinc-300">
                            Edit Produksi
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-700/60 bg-emerald-900/35 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-700/60 bg-red-900/35 px-4 py-3 text-sm text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-700/60 bg-red-900/35 px-4 py-3 text-sm text-red-300">
            <p class="font-semibold">Ada data yang belum valid.</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI PRODUKSI --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
            <div class="border-b border-zinc-800 px-6 py-4">
                <h2 class="text-lg font-bold text-white">Informasi Produksi</h2>
                <p class="mt-1 text-sm text-zinc-300">Informasi utama rencana produksi.</p>
            </div>

            <div class="space-y-4 p-6">
                <div>
                    <p class="text-sm text-zinc-300">Kode Produksi</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $productionPlan->production_code }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-zinc-300">Produk</p>
                    <p class="mt-1 font-semibold text-white">{{ $productName }}</p>
                    <p class="mt-1 text-xs text-zinc-300">
                        {{ $productCode ?? 'Produk belum dibuat' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-zinc-300">Target Produksi</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $formatQuantity($productionPlan->target_quantity) }} Kg
                    </p>
                </div>

                {{-- INSTRUKSI TAMBAHAN DARI OWNER --}}
                <div class="rounded-xl border border-teal-700/60 bg-teal-900/35 p-4">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 text-teal-400"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8 10h8M8 14h5m-9 6h16a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="font-semibold text-teal-200">Instruksi Owner</p>
                    </div>

                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-teal-300">
                        {{ $productionPlan->owner_instruction ?: 'Tidak ada instruksi tambahan dari Owner.' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-zinc-300">Tanggal Produksi</p>
                    <p class="mt-1 font-semibold text-white">
                        {{ $productionPlan->production_date?->format('d/m/Y') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-zinc-300">Status Produksi</p>

                    @php
                        $statusStyle = match ($productionPlan->status) {
                            'planned' => 'bg-zinc-800/55 text-zinc-300',
                            'in_progress' => 'bg-teal-900/50 text-teal-300',
                            'pending_qc' => 'bg-amber-900/50 text-amber-300',
                            'completed' => 'bg-emerald-900/50 text-emerald-300',
                            'cancelled' => 'bg-red-900/50 text-red-300',
                            default => 'bg-zinc-800/55 text-zinc-300',
                        };

                        $statusText = match ($productionPlan->status) {
                            'planned' => 'Direncanakan',
                            'in_progress' => 'Sedang Berjalan',
                            'pending_qc' => 'Menunggu QC',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            default => ucfirst($productionPlan->status),
                        };
                    @endphp

                    <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyle }}">
                        {{ $statusText }}
                    </span>
                </div>

                @if($productionPlan->result_quantity !== null)
                    <div>
                        <p class="text-sm text-zinc-300">Hasil Produksi</p>
                        <p class="mt-1 text-xl font-bold text-teal-300">
                            {{ $formatQuantity($productionPlan->result_quantity) }} Kg
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- RINGKASAN STATUS --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
            <div class="border-b border-zinc-800 px-6 py-4">
                <h2 class="text-lg font-bold text-white">Ringkasan Produksi</h2>
                <p class="mt-1 text-sm text-zinc-300">Status tahapan produksi saat ini.</p>
            </div>

            <div class="space-y-4 p-6">

                <div class="flex items-center justify-between rounded-xl border border-zinc-800 bg-zinc-800/55 p-4">
                    <div>
                        <p class="text-sm font-semibold text-white">Penerimaan Bahan Baku</p>
                        <p class="mt-1 text-xs text-zinc-300">
                            Pencatatan bahan yang dibawa petugas.
                        </p>
                    </div>

                    @if($hasRequirements)
                        <span class="rounded-full bg-emerald-900/50 px-3 py-1 text-xs font-semibold text-emerald-300">
                            Sudah Dicatat
                        </span>
                    @else
                        <span class="rounded-full bg-amber-900/50 px-3 py-1 text-xs font-semibold text-amber-300">
                            Belum Dicatat
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between rounded-xl border border-zinc-800 bg-zinc-800/55 p-4">
                    <div>
                        <p class="text-sm font-semibold text-white">Pengeluaran Stok</p>
                        <p class="mt-1 text-xs text-zinc-300">
                            Pengurangan stok bahan baku berdasarkan pencatatan aktual.
                        </p>
                    </div>

                    @if($materialStockDeducted)
                        <span class="rounded-full bg-emerald-900/50 px-3 py-1 text-xs font-semibold text-emerald-300">
                            Sudah Diproses
                        </span>
                    @else
                        <span class="rounded-full bg-zinc-800/55 px-3 py-1 text-xs font-semibold text-zinc-300">
                            Belum Diproses
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between rounded-xl border border-zinc-800 bg-zinc-800/55 p-4">
                    <div>
                        <p class="text-sm font-semibold text-white">Quality Control</p>
                        <p class="mt-1 text-xs text-zinc-300">
                            Pemeriksaan hasil produksi.
                        </p>
                    </div>

                    @if($latestQC)
                        <span class="rounded-full bg-emerald-900/50 px-3 py-1 text-xs font-semibold text-emerald-300">
                            Sudah Diperiksa
                        </span>
                    @elseif($productionPlan->status === 'pending_qc')
                        <span class="rounded-full bg-amber-900/50 px-3 py-1 text-xs font-semibold text-amber-300">
                            Menunggu QC
                        </span>
                    @else
                        <span class="rounded-full bg-zinc-800/55 px-3 py-1 text-xs font-semibold text-zinc-300">
                            Belum Diproses
                        </span>
                    @endif
                </div>

                @if($latestQC && (float) $latestQC->passed_quantity > 0)
                    <div class="rounded-xl border border-emerald-700/60 bg-emerald-900/35 p-4">
                        <p class="text-sm text-emerald-300">Produk masuk persediaan</p>
                        <p class="mt-1 text-2xl font-bold text-emerald-200">
                            {{ $formatQuantity($latestQC->passed_quantity) }} Kg
                        </p>
                    </div>
                @elseif($latestQC)
                    <div class="rounded-xl border border-red-700/60 bg-red-900/35 p-4">
                        <p class="font-semibold text-red-200">Tidak Ada Produk Lolos QC</p>
                        <p class="mt-1 text-sm text-red-300">
                            Tidak ada produk yang ditambahkan ke persediaan.
                        </p>
                    </div>
                @elseif($productionPlan->status === 'pending_qc')
                    <div class="rounded-xl border border-amber-700/60 bg-amber-900/35 p-4">
                        <p class="font-semibold text-amber-200">Menunggu Pemeriksaan QC</p>
                        <p class="mt-1 text-sm text-amber-300">
                            Hasil produksi belum masuk ke persediaan produk.
                        </p>
                    </div>
                @endif

            </div>
        </div>

    </div>

    {{-- HUBUNGI PETUGAS PRODUKSI MELALUI WHATSAPP --}}
    @include('production-plans.partials.whatsapp-contacts')

    {{-- BAHAN BAKU YANG DIBAWA PETUGAS --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">

        <div class="flex flex-col gap-4 border-b border-zinc-800 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Bahan Baku yang Dibawa Petugas</h2>
                <p class="mt-1 text-sm text-zinc-300">
                    Admin mencatat jenis dan jumlah aktual bahan baku yang dibawa petugas setelah tiba di lokasi produksi.
                </p>
            </div>

            @if($canEdit)
                <a href="{{ route('material-requirements.create', $productionPlan) }}"
                   class="rounded-xl bg-teal-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-teal-500">
                    + Catat Bahan Dibawa
                </a>
            @else
                <button type="button"
                        disabled
                        title="Catatan bahan baku tidak dapat diubah setelah stok diproses."
                        class="cursor-not-allowed rounded-xl bg-zinc-800/55 px-4 py-2.5 text-sm font-semibold text-zinc-300">
                    + Catat Bahan Dibawa
                </button>
            @endif
        </div>

        @if($hasRequirements)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-sm">
                    <thead class="bg-zinc-800/80 text-[11px] uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4 text-left">Bahan Baku</th>
                            <th class="px-6 py-4 text-left">Jumlah Dibawa</th>
                            <th class="px-6 py-4 text-left">Stok Tersedia</th>
                            <th class="px-6 py-4 text-left">Kekurangan</th>
                            <th class="px-6 py-4 text-left">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800/70">
                        @foreach($requirements as $requirement)
                            @php
                                $currentStock = (float) ($requirement->rawMaterial?->stock ?? 0);
                                $requiredQuantity = (float) $requirement->required_quantity;
                                $shortage = max(0, $requiredQuantity - $currentStock);
                                $isAvailable = $requirement->rawMaterial !== null
                                    && $currentStock >= $requiredQuantity;
                                $materialUnit = $requirement->unit
                                    ?? $requirement->rawMaterial?->unit
                                    ?? '';
                            @endphp

                            <tr class="hover:bg-zinc-700/50">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-white">
                                        {{ $requirement->rawMaterial?->name ?? 'Bahan tidak tersedia' }}
                                    </p>
                                    <p class="mt-1 text-xs text-zinc-300">
                                        {{ $requirement->rawMaterial?->code ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 font-semibold text-white">
                                    {{ $formatQuantity($requiredQuantity) }} {{ $materialUnit }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $formatQuantity($currentStock) }} {{ $materialUnit }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($shortage > 0)
                                        <span class="font-semibold text-red-400">
                                            {{ $formatQuantity($shortage) }} {{ $materialUnit }}
                                        </span>
                                    @else
                                        <span class="text-emerald-400">-</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    @if($materialStockDeducted)
                                        <span class="rounded-full bg-emerald-900/50 px-3 py-1 text-xs font-semibold text-emerald-300">
                                            Sudah Diproses
                                        </span>
                                    @elseif($isAvailable)
                                        <span class="rounded-full bg-emerald-900/50 px-3 py-1 text-xs font-semibold text-emerald-300">
                                            Stok Cukup
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-900/50 px-3 py-1 text-xs font-semibold text-red-300">
                                            Stok Kurang
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($canEdit)
                                            <a href="{{ route('material-requirements.edit', $requirement) }}"
                                               class="rounded-lg border border-teal-700/60 px-3 py-2 text-xs font-semibold text-teal-300 hover:bg-teal-950/40">
                                                Edit
                                            </a>

                                            <form action="{{ route('material-requirements.destroy', $requirement) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus catatan bahan baku yang dibawa ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="rounded-lg border border-red-700/60 px-3 py-2 text-xs font-semibold text-red-300 hover:bg-red-900/35">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <button type="button"
                                                    disabled
                                                    title="Catatan bahan sudah terkunci karena produksi telah diproses."
                                                    class="cursor-not-allowed rounded-lg bg-zinc-800/55 px-3 py-2 text-xs font-semibold text-zinc-300">
                                                Terkunci
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 gap-4 border-t border-zinc-800 p-6 sm:grid-cols-3">
                <div class="rounded-xl border border-zinc-800 bg-zinc-800/55 p-4">
                    <p class="text-sm text-zinc-300">Total Bahan</p>
                    <p class="mt-1 text-2xl font-bold text-white">
                        {{ $requirements->count() }}
                    </p>
                </div>

                <div class="rounded-xl border border-emerald-700/60 bg-emerald-900/35 p-4">
                    <p class="text-sm text-emerald-300">
                        {{ $materialStockDeducted ? 'Bahan Digunakan' : 'Bahan Tersedia' }}
                    </p>
                    <p class="mt-1 text-2xl font-bold text-emerald-200">
                        @if($materialStockDeducted)
                            {{ $requirements->count() }}
                        @else
                            {{ $requirements->filter(function ($requirement) {
                                return $requirement->rawMaterial !== null
                                    && (float) $requirement->rawMaterial->stock
                                        >= (float) $requirement->required_quantity;
                            })->count() }}
                        @endif
                    </p>
                </div>

                <div class="rounded-xl border border-red-700/60 bg-red-900/35 p-4">
                    <p class="text-sm text-red-300">Bahan Kurang</p>
                    <p class="mt-1 text-2xl font-bold text-red-200">
                        @if($materialStockDeducted)
                            0
                        @else
                            {{ $requirements->filter(function ($requirement) {
                                return $requirement->rawMaterial === null
                                    || (float) $requirement->rawMaterial->stock
                                        < (float) $requirement->required_quantity;
                            })->count() }}
                        @endif
                    </p>
                </div>
            </div>
        @else
            <div class="p-10 text-center">
                <p class="font-semibold text-white">Belum ada bahan baku yang dicatat.</p>
                <p class="mt-1 text-sm text-zinc-300">
                    Setelah petugas datang membawa bahan baku, Admin dapat mencatat bahan dan jumlah aktual yang diterima.
                </p>
            </div>
        @endif
    </div>

    {{-- RIWAYAT PEMAKAIAN BAHAN BAKU --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
        <div class="border-b border-zinc-800 px-6 py-4">
            <h2 class="text-lg font-bold text-white">Bahan yang Digunakan</h2>
            <p class="mt-1 text-sm text-zinc-300">
                Jumlah bahan baku yang sudah dipakai untuk produksi ini.
            </p>
        </div>

        @php
            $materialTransactions = $productionPlan->rawMaterialStockTransactions
                ->where('type', 'out')
                ->sortBy('created_at');
        @endphp

        @if($materialTransactions->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[520px] text-sm">
                    <thead class="bg-zinc-800/80 text-xs uppercase tracking-wide text-zinc-300">
                        <tr>
                            <th class="px-6 py-4 text-left">Tanggal</th>
                            <th class="px-6 py-4 text-left">Nama Bahan</th>
                            <th class="px-6 py-4 text-right">Jumlah Dipakai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @foreach($materialTransactions as $transaction)
                            <tr class="hover:bg-zinc-800/40">
                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $transaction->transaction_date?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-white">
                                    {{ $transaction->rawMaterial?->name ?? 'Bahan tidak tersedia' }}
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-red-300">
                                    {{ $formatQuantity($transaction->quantity) }}
                                    {{ $transaction->rawMaterial?->unit ?? '' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-800 px-6 py-3">
                <p class="text-xs text-zinc-400">
                    Total {{ $materialTransactions->count() }} jenis catatan pemakaian bahan.
                </p>
            </div>
        @else
            <div class="p-8 text-center">
                <p class="font-semibold text-white">Belum ada bahan yang digunakan.</p>
                <p class="mt-1 text-sm text-zinc-300">
                    Catatan pemakaian akan muncul setelah bahan baku diproses.
                </p>
            </div>
        @endif
    </div>

    {{-- HASIL PRODUKSI --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
        <div class="border-b border-zinc-800 px-6 py-4">
            <h2 class="text-lg font-bold text-white">Hasil Produksi</h2>
            <p class="mt-1 text-sm text-zinc-300">
                Masukkan jumlah kerupuk yang berhasil dihasilkan.
            </p>
        </div>

        <div class="p-6">
            @if($productionPlan->result_quantity !== null && (float) $productionPlan->result_quantity > 0)
                <div class="rounded-xl border border-zinc-700 bg-zinc-800/55 p-5 space-y-4">
                    <div>
                        <p class="font-semibold text-white">Hasil produksi telah dicatat.</p>
                        <p class="mt-1 text-sm text-zinc-300">
                            Pemakaian bahan baku telah dicatat. Hasil produksi selanjutnya akan melalui pemeriksaan QC.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-xl border border-zinc-700 bg-zinc-900/70 p-4">
                            <p class="text-sm text-zinc-300">Target Produksi Owner</p>
                            <p class="mt-2 text-2xl font-bold text-white">
                                {{ $formatQuantity($targetProduction) }} Kg
                            </p>
                        </div>

                        <div class="rounded-xl border border-teal-700/60 bg-teal-950/40 p-4">
                            <p class="text-sm text-teal-300">Hasil Produksi Aktual</p>
                            <p class="mt-2 text-2xl font-bold text-teal-200">
                                {{ $formatQuantity($totalProduction) }} Kg
                            </p>
                        </div>
                    </div>

                    @if($productionComparison)
                        @if($productionComparison['type'] === 'equal')
                            <div class="rounded-xl border border-emerald-700/60 bg-emerald-900/35 p-4">
                                <p class="font-semibold text-emerald-200">
                                    {{ $productionComparison['label'] }}
                                </p>
                                <p class="mt-1 text-sm text-emerald-300">
                                    {{ $productionComparison['message'] }}
                                </p>
                            </div>
                        @elseif($productionComparison['type'] === 'above')
                            <div class="rounded-xl border border-sky-700/60 bg-sky-900/35 p-4">
                                <p class="font-semibold text-sky-200">
                                    {{ $productionComparison['label'] }}
                                </p>
                                <p class="mt-1 text-sm text-sky-300">
                                    {{ $productionComparison['message'] }}
                                </p>
                            </div>
                        @else
                            <div class="rounded-xl border border-amber-700/60 bg-amber-900/35 p-4">
                                <p class="font-semibold text-amber-200">
                                    {{ $productionComparison['label'] }}
                                </p>
                                <p class="mt-1 text-sm text-amber-300">
                                    {{ $productionComparison['message'] }}
                                </p>
                            </div>
                        @endif
                    @endif

                    <p class="text-xs leading-relaxed text-zinc-400">
                        Perbandingan ini hanya untuk hasil produksi terhadap target Owner. Pemeriksaan QC tetap dicatat secara terpisah berdasarkan jumlah produk yang lolos dan tidak lolos.
                    </p>
                </div>

            @elseif(!$hasRequirements)
                <div class="rounded-xl border border-amber-700/60 bg-amber-900/35 p-5">
                    <p class="font-semibold text-amber-200">Bahan baku yang dibawa petugas belum dicatat.</p>
                    <p class="mt-1 text-sm text-amber-300">
                        Catat bahan baku yang benar-benar dibawa petugas sebelum mencatat hasil produksi.
                    </p>
                </div>

            @elseif($canRecordResult || ($canCompleteProduction && $allMaterialsAvailable))
                <form action="{{ route('production-plans.complete', $productionPlan) }}"
                      method="POST"
                      onsubmit="return confirm('Catat hasil produksi sekarang? Pastikan bahan baku yang dibawa petugas sudah dicatat.')"
                      class="space-y-4">

                    @csrf
                    @method('PATCH')

                    <div class="rounded-xl border border-teal-700 bg-teal-950/40 p-4">
                        <p class="font-semibold text-teal-200">Pencatatan hasil produksi</p>
                        <p class="mt-1 text-sm text-teal-300">
                            Admin mencatat hasil berdasarkan laporan Petugas Produksi. Stok produk jadi belum bertambah sebelum QC.
                        </p>
                    </div>

                    <div class="max-w-md">
                        <label for="result_quantity" class="mb-2 block text-sm font-semibold text-zinc-200">
                            Jumlah Kerupuk yang Dihasilkan (Kg)
                        </label>

                        <input type="number"
                               id="result_quantity"
                               name="result_quantity"
                               value="{{ old('result_quantity', (float) ($productionPlan->result_quantity ?? 0) > 0 ? $productionPlan->result_quantity : '') }}"
                               min="0.01"
                               step="0.01"
                               required
                               class="w-full rounded-xl border-zinc-600 bg-zinc-800 text-sm text-white focus:border-teal-500 focus:ring-teal-500"
                               placeholder="Masukkan jumlah hasil produksi">

                        @error('result_quantity')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-500">
                        Simpan Jumlah Hasil
                    </button>
                </form>
            @elseif(!$allMaterialsAvailable)
                <div class="rounded-xl border border-red-700/60 bg-red-900/35 p-5">
                    <p class="font-semibold text-red-200">Stok bahan baku belum mencukupi.</p>
                    <p class="mt-1 text-sm text-red-300">
                        Pastikan jumlah bahan yang dibawa petugas sudah dicatat dengan benar dan stok tersedia.
                    </p>
                </div>
            @else
                <div class="rounded-xl border border-zinc-800 bg-zinc-800/55 p-5">
                    <p class="font-semibold text-zinc-200">Produksi tidak dapat diselesaikan.</p>
                    <p class="mt-1 text-sm text-zinc-300">
                        Status produksi saat ini: {{ $productionPlan->status }}.
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- QUALITY CONTROL --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
        <div class="border-b border-zinc-800 px-6 py-4">
            <h2 class="text-lg font-bold text-white">Quality Control</h2>
            <p class="mt-1 text-sm text-zinc-300">
                Pemeriksaan produk sebelum masuk ke stok produk jadi.
            </p>
        </div>

        <div class="space-y-6 p-6">

            @if($latestQC)
                @php
                    $qcColor = match ($latestQC->status) {
                        'sesuai' => 'emerald',
                        'sebagian_sesuai' => 'amber',
                        'tidak_sesuai' => 'red',
                        default => 'zinc',
                    };
                @endphp

                <div class="rounded-xl border border-zinc-800 bg-zinc-800/55 p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold text-white">Hasil Pemeriksaan QC</p>
                            <p class="mt-1 text-xs text-zinc-300">
                                {{ $latestQC->inspected_at?->format('d/m/Y H:i') ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-semibold
                            {{ $qcColor === 'emerald' ? 'bg-emerald-900/50 text-emerald-300' : '' }}
                            {{ $qcColor === 'amber' ? 'bg-amber-900/50 text-amber-300' : '' }}
                            {{ $qcColor === 'red' ? 'bg-red-900/50 text-red-300' : '' }}
                            {{ $qcColor === 'zinc' ? 'bg-zinc-800/55 text-zinc-300' : '' }}">
                            {{ $latestQC->status_label }}
                        </span>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-xl border border-emerald-700/60 bg-emerald-900/35 p-4">
                            <p class="text-sm text-emerald-300">Jumlah Lolos QC</p>
                            <p class="mt-2 text-2xl font-bold text-emerald-200">
                                {{ $formatQuantity($latestQC->passed_quantity) }} Kg
                            </p>
                        </div>

                        <div class="rounded-xl border border-red-700/60 bg-red-900/35 p-4">
                            <p class="text-sm text-red-300">Jumlah Tidak Lolos QC</p>
                            <p class="mt-2 text-2xl font-bold text-red-200">
                                {{ $formatQuantity($latestQC->failed_quantity) }} Kg
                            </p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <p class="text-sm font-semibold text-zinc-200">Catatan Pemeriksaan</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-zinc-300">
                            {{ $latestQC->notes ?: 'Tidak ada catatan.' }}
                        </p>
                    </div>

                    <p class="mt-4 text-xs text-slate-400">
                        Pemeriksa: {{ $latestQC->user?->name ?? 'Pengguna tidak tersedia' }}
                    </p>
                </div>

                @if($latestQC->status === 'sesuai')
                    <div class="rounded-xl border border-emerald-700/60 bg-emerald-900/35 p-4">
                        <p class="font-semibold text-emerald-200">Seluruh produk lolos QC.</p>
                        <p class="mt-1 text-sm text-emerald-300">
                            Produk yang lolos telah ditambahkan ke persediaan produk jadi.
                        </p>
                    </div>
                @elseif($latestQC->status === 'sebagian_sesuai')
                    <div class="rounded-xl border border-amber-700/60 bg-amber-900/35 p-4">
                        <p class="font-semibold text-amber-200">Sebagian produk lolos QC.</p>
                        <p class="mt-1 text-sm text-amber-300">
                            Hanya {{ $formatQuantity($latestQC->passed_quantity) }} Kg yang ditambahkan ke stok.
                            Produk gagal sebanyak {{ $formatQuantity($latestQC->failed_quantity) }} Kg tidak masuk persediaan produk jadi.
                        </p>
                    </div>
                @else
                    <div class="rounded-xl border border-red-700/60 bg-red-900/35 p-4">
                        <p class="font-semibold text-red-200">Seluruh produk tidak lolos QC.</p>
                        <p class="mt-1 text-sm text-red-300">
                            Tidak ada produk yang ditambahkan ke persediaan produk jadi.
                        </p>
                    </div>
                @endif

            @else
                <div class="rounded-xl border border-amber-700/60 bg-amber-900/35 p-5">
                    <p class="font-semibold text-amber-200">Belum ada pemeriksaan QC.</p>
                    <p class="mt-1 text-sm text-amber-300">
                        Hasil produksi harus diperiksa sebelum produk dapat masuk ke persediaan.
                    </p>
                </div>
            @endif

            {{-- FORM QC --}}
            @if($canInspect)
                <form action="{{ route('quality-controls.store', $productionPlan) }}"
                      method="POST"
                      id="qualityControlForm"
                      class="space-y-5">

                    @csrf

                    <div class="rounded-xl border border-teal-700 bg-teal-950/40 p-4">
                        <p class="font-semibold text-teal-200">Form Pemeriksaan Quality Control</p>
                        <p class="mt-1 text-sm text-teal-300">
                            Masukkan jumlah produk yang lolos QC. Jumlah produk gagal dihitung otomatis.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-xl border border-zinc-800 bg-zinc-800/55 p-4">
                            <p class="text-sm text-zinc-300">Total Hasil Produksi</p>
                            <p class="mt-2 text-2xl font-bold text-white">
                                {{ $formatQuantity($productionPlan->result_quantity) }} Kg
                            </p>
                        </div>

                        <div class="rounded-xl border border-emerald-700/60 bg-emerald-900/35 p-4">
                            <p class="text-sm text-emerald-300">Jumlah Lolos QC</p>
                            <p class="mt-2 text-2xl font-bold text-emerald-200" id="passedPreview">
                                0 Kg
                            </p>
                        </div>
                    </div>

                    <div class="max-w-md">
                        <label for="passed_quantity" class="mb-2 block text-sm font-semibold text-zinc-200">
                            Jumlah Produk Lolos QC (Kg)
                        </label>

                        <input type="number"
                               name="passed_quantity"
                               id="passed_quantity"
                               min="0"
                               max="{{ $productionPlan->result_quantity }}"
                               step="0.01"
                               value="{{ old('passed_quantity') }}"
                               required
                               class="w-full rounded-xl border-zinc-600 bg-zinc-800 text-sm text-white focus:border-teal-500 focus:ring-teal-500"
                               placeholder="Masukkan jumlah yang lolos">

                        @error('passed_quantity')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="mb-2 block text-sm font-semibold text-zinc-200">
                            Catatan QC
                        </label>

                        <textarea name="notes"
                                  id="notes"
                                  rows="4"
                                  class="w-full rounded-xl border-zinc-600 bg-zinc-800 text-sm text-white placeholder-zinc-500 focus:border-teal-500 focus:ring-teal-500"
                                  placeholder="Tuliskan kondisi produk, terutama jika ada produk yang tidak lolos QC...">{{ old('notes') }}</textarea>

                        <p class="mt-1 text-xs text-slate-400">
                            Catatan wajib diisi jika terdapat produk yang tidak lolos QC.
                        </p>

                        @error('notes')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-xl border border-amber-700/60 bg-amber-900/35 p-4">
                        <p class="text-sm leading-relaxed text-amber-300">
                            <strong class="text-amber-200">Perhatian:</strong>
                            Hanya jumlah produk yang lolos QC yang akan ditambahkan ke stok produk jadi.
                            Produk gagal tidak masuk stok.
                        </p>
                    </div>

                    <button type="submit"
                            onclick="return confirm('Simpan hasil pemeriksaan Quality Control?')"
                            class="rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-500">
                        Simpan Hasil QC
                    </button>
                </form>

            @elseif(!$latestQC && !$productStockAdded && $productionPlan->status !== 'pending_qc')
                <div class="rounded-xl border border-zinc-800 bg-zinc-800/55 p-4">
                    <p class="text-sm text-zinc-300">
                        Form pemeriksaan QC akan tersedia setelah hasil produksi dicatat.
                    </p>
                </div>
            @endif

            {{-- RIWAYAT QC --}}
            <div class="border-t border-zinc-800 pt-5">
                <h3 class="text-base font-bold text-white">Riwayat Quality Control</h3>
                <p class="mt-1 text-sm text-zinc-300">
                    Catatan pemeriksaan Quality Control untuk produksi ini.
                </p>

                @if($latestQC)
                    <div class="mt-4 rounded-xl border border-zinc-800 bg-zinc-800/55 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-white">
                                    Pemeriksaan #{{ $latestQC->id }}
                                </p>
                                <p class="mt-1 text-xs text-zinc-300">
                                    {{ $latestQC->inspected_at?->format('d/m/Y H:i') ?? '-' }}
                                    ·
                                    {{ $latestQC->user?->name ?? 'Pengguna tidak tersedia' }}
                                </p>
                            </div>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $latestQC->status === 'sesuai' ? 'bg-emerald-900/50 text-emerald-300' : '' }}
                                {{ $latestQC->status === 'sebagian_sesuai' ? 'bg-amber-900/50 text-amber-300' : '' }}
                                {{ $latestQC->status === 'tidak_sesuai' ? 'bg-red-900/50 text-red-300' : '' }}">
                                {{ $latestQC->status_label }}
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="rounded-lg bg-emerald-900/35 p-3">
                                <p class="text-xs text-emerald-300">Lolos QC</p>
                                <p class="mt-1 font-bold text-emerald-200">
                                    {{ $formatQuantity($latestQC->passed_quantity) }} Kg
                                </p>
                            </div>

                            <div class="rounded-lg bg-red-900/35 p-3">
                                <p class="text-xs text-red-300">Tidak Lolos QC</p>
                                <p class="mt-1 font-bold text-red-200">
                                    {{ $formatQuantity($latestQC->failed_quantity) }} Kg
                                </p>
                            </div>
                        </div>

                        <p class="mt-3 whitespace-pre-line text-sm text-zinc-300">
                            {{ $latestQC->notes ?: 'Tidak ada catatan.' }}
                        </p>
                    </div>
                @else
                    <div class="mt-4 rounded-xl border border-dashed border-zinc-600 p-6 text-center">
                        <p class="text-sm text-zinc-300">
                            Belum ada riwayat pemeriksaan QC.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const passedInput = document.getElementById('passed_quantity');
    const passedPreview = document.getElementById('passedPreview');

    if (!passedInput || !passedPreview) {
        return;
    }

    const totalProduction = Number(@json((float) ($productionPlan->result_quantity ?? 0)));

    function formatKg(value) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        }).format(value) + ' Kg';
    }

    function updatePreview() {
        let passed = Number(passedInput.value || 0);

        if (!Number.isFinite(passed) || passed < 0) {
            passed = 0;
        }

        if (passed > totalProduction) {
            passed = totalProduction;
        }

        passedPreview.textContent = formatKg(passed);
    }

    passedInput.addEventListener('input', updatePreview);
    updatePreview();
});
</script>

@endsection