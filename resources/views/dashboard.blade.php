@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-7">

    {{-- HEADER DASHBOARD --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                PANEL ADMINISTRATOR
            </span>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Dashboard Admin
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                Pantau persediaan bahan baku, persediaan produk, instruksi produksi, pembelian, Quality Control, dan distribusi Kerupuk Alis dalam satu halaman.
            </p>
        </div>
    </section>

    {{-- RINGKASAN UTAMA --}}
    <section>
        <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Ringkasan Utama</h2>
                <p class="mt-1 text-sm text-slate-400">Gambaran umum kondisi persediaan saat ini.</p>
            </div>
            <span class="text-xs text-slate-500">Informasi persediaan</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL BAHAN BAKU --}}
            <a href="{{ route('raw-materials.index') }}"
               class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-500/50 hover:shadow-lg hover:shadow-teal-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-teal-500/5 transition group-hover:bg-teal-500/10"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Bahan Baku</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">
                            {{ $totalRawMaterials }}
                        </p>
                        <p class="mt-2 text-xs font-medium text-teal-400">Lihat bahan baku <span class="transition group-hover:ml-1">→</span></p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-2xl text-teal-400">📦</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-600 to-transparent"></div>
            </a>

            {{-- STOK MENIPIS --}}
            <a href="{{ route('raw-materials.index') }}"
               class="group relative overflow-hidden rounded-2xl border border-amber-500/20 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-amber-500/50 hover:shadow-lg hover:shadow-amber-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-amber-500/5 transition group-hover:bg-amber-500/10"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Stok Menipis</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-amber-400">
                            {{ $lowStock }}
                        </p>
                        <p class="mt-2 text-xs font-medium text-amber-400">Periksa persediaan <span class="transition group-hover:ml-1">→</span></p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-2xl text-amber-400">⚠</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-amber-500 to-transparent"></div>
            </a>

            {{-- TOTAL PRODUK --}}
            <a href="{{ route('products.index') }}"
               class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-sky-500/50 hover:shadow-lg hover:shadow-sky-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-sky-500/5 transition group-hover:bg-sky-500/10"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Produk Jadi</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">
                            {{ $totalProducts }}
                        </p>
                        <p class="mt-2 text-xs font-medium text-sky-400">Lihat produk <span class="transition group-hover:ml-1">→</span></p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-2xl text-sky-400">🏷</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-sky-500 to-transparent"></div>
            </a>

            {{-- TOTAL STOK PRODUK --}}
            <a href="{{ route('products.index') }}"
               class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-violet-500/50 hover:shadow-lg hover:shadow-violet-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-violet-500/5 transition group-hover:bg-violet-500/10"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Stok Produk Jadi</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-violet-300">
                            {{ number_format((float) $totalProductStock, 2, ',', '.') }}
                            <span class="text-base font-semibold">Kg</span>
                        </p>
                        <p class="mt-2 text-xs font-medium text-violet-400">Lihat persediaan <span class="transition group-hover:ml-1">→</span></p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 text-2xl text-violet-400">⚖</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-violet-500 to-transparent"></div>
            </a>

        </div>
    </section>

    {{-- PERINGATAN STOK BAHAN BAKU --}}
    @if ($lowStock > 0)
        <a href="{{ route('raw-materials.index') }}"
           class="group flex flex-col gap-3 rounded-2xl border border-amber-500/20 bg-gradient-to-r from-amber-500/10 to-zinc-900 p-4 transition hover:border-amber-500/40 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-xl text-amber-400">⚠</span>
                <div>
                    <p class="font-semibold text-amber-300">Perhatian: Stok Bahan Baku Menipis</p>
                    <p class="mt-1 text-sm text-slate-400">
                        Terdapat {{ $lowStock }} bahan baku yang stoknya sudah mencapai atau di bawah batas minimum.
                    </p>
                </div>
            </div>
            <span class="whitespace-nowrap text-sm font-semibold text-amber-400 transition group-hover:translate-x-1">Periksa sekarang →</span>
        </a>
    @endif

    {{-- GRAFIK DISTRIBUSI --}}
    @php
        $chartCount = count($distributionChartData);
        $distributionTotal = array_sum($distributionChartData);
        $distributionMax = max($distributionChartData ?: [0]);
        $chartCeiling = max(4, ceil($distributionMax / 25) * 25);
        $chartWidth = 1000;
        $chartHeight = 190;
        $chartLeft = 42;
        $chartRight = 12;
        $chartTop = 12;
        $chartBottom = 28;
        $plotWidth = $chartWidth - $chartLeft - $chartRight;
        $plotHeight = $chartHeight - $chartTop - $chartBottom;
        $chartPoints = [];

        foreach ($distributionChartData as $index => $quantity) {
            $x = $chartCount > 1
                ? $chartLeft + ($index / ($chartCount - 1)) * $plotWidth
                : $chartLeft + ($plotWidth / 2);
            $y = $chartTop + $plotHeight - (((float) $quantity / $chartCeiling) * $plotHeight);
            $chartPoints[] = [
                'x' => round($x, 2),
                'y' => round($y, 2),
                'value' => (float) $quantity,
                'label' => $distributionChartLabels[$index] ?? '',
            ];
        }

        $chartPolyline = collect($chartPoints)
            ->map(fn ($point) => $point['x'] . ',' . $point['y'])
            ->implode(' ');

        $chartArea = $chartCount > 0
            ? $chartLeft . ',' . ($chartTop + $plotHeight) . ' ' . $chartPolyline . ' ' . ($chartPoints[count($chartPoints) - 1]['x'] ?? $chartLeft) . ',' . ($chartTop + $plotHeight)
            : '';

        $periodDescription = [
            'daily' => 'hari terakhir',
            'weekly' => 'minggu terakhir',
            'monthly' => 'bulan terakhir',
            'yearly' => 'tahun terakhir',
        ][$distributionChartPeriod] ?? 'periode terakhir';

        $periodTabs = [
            'daily' => 'Harian',
            'weekly' => 'Mingguan',
            'monthly' => 'Bulanan',
            'yearly' => 'Tahunan',
        ];
    @endphp

    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">
        <div class="flex flex-col gap-4 border-b border-zinc-800 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-xl text-teal-400">⌁</span>
                    <div>
                        <h2 class="text-lg font-bold text-white">Grafik Distribusi Produk</h2>
                        <p class="mt-1 text-sm text-slate-400">Jumlah produk yang keluar berdasarkan periode yang dipilih.</p>
                    </div>
                </div>
            </div>

            <form method="GET" action="{{ request()->url() }}" class="grid grid-cols-2 overflow-hidden rounded-xl border border-zinc-700 bg-zinc-950 sm:grid-cols-4">
                @foreach ($periodTabs as $periodKey => $periodLabel)
                    <button type="submit"
                            name="period"
                            value="{{ $periodKey }}"
                            class="min-w-[82px] px-4 py-3 text-xs font-semibold transition sm:text-sm {{ $distributionChartPeriod === $periodKey ? 'border border-teal-400 bg-teal-500/15 text-teal-300 shadow-[inset_0_0_0_1px_rgba(45,212,191,.15)]' : 'text-slate-300 hover:bg-zinc-800 hover:text-white' }}">
                        {{ $periodLabel }}
                    </button>
                @endforeach
            </form>
        </div>

        <div class="grid grid-cols-1 gap-5 p-4 sm:p-5 lg:grid-cols-[minmax(0,1fr)_190px] lg:items-stretch">
            <div class="min-w-0">
                @if ($distributionTotal > 0)
                    <div class="h-full min-h-[230px] rounded-xl bg-zinc-950/35 px-1 py-3 sm:px-3">
                        <div class="overflow-x-auto">
                            <div class="min-w-[520px]">
                                <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}"
                                     class="h-[220px] w-full overflow-visible"
                                     role="img"
                                     aria-label="Grafik distribusi produk dalam satuan kilogram">
                                    <defs>
                                        <linearGradient id="distributionAreaGradient" x1="0" x2="0" y1="0" y2="1">
                                            <stop offset="0%" stop-color="#14b8a6" stop-opacity=".30" />
                                            <stop offset="100%" stop-color="#14b8a6" stop-opacity=".025" />
                                        </linearGradient>
                                        <filter id="distributionLineGlow" x="-20%" y="-20%" width="140%" height="140%">
                                            <feGaussianBlur stdDeviation="3" result="blur" />
                                            <feMerge>
                                                <feMergeNode in="blur" />
                                                <feMergeNode in="SourceGraphic" />
                                            </feMerge>
                                        </filter>
                                    </defs>

                                    @foreach ([0, 1, 2, 3, 4] as $tick)
                                        @php
                                            $tickValue = $chartCeiling - (($chartCeiling / 4) * $tick);
                                            $tickY = $chartTop + ($plotHeight / 4) * $tick;
                                        @endphp
                                        <line x1="{{ $chartLeft }}" y1="{{ $tickY }}" x2="{{ $chartWidth - $chartRight }}" y2="{{ $tickY }}" stroke="#303943" stroke-width="1" />
                                        <text x="{{ $chartLeft - 10 }}" y="{{ $tickY + 4 }}" text-anchor="end" fill="#cbd5e1" font-size="13">{{ number_format($tickValue, 0, ',', '.') }}</text>
                                    @endforeach

                                    @foreach ($chartPoints as $point)
                                        <line x1="{{ $point['x'] }}" y1="{{ $chartTop }}" x2="{{ $point['x'] }}" y2="{{ $chartTop + $plotHeight }}" stroke="#26313a" stroke-width="1" opacity=".55" />
                                    @endforeach

                                    <polygon points="{{ $chartArea }}" fill="url(#distributionAreaGradient)" />
                                    <polyline points="{{ $chartPolyline }}" fill="none" stroke="#12d6c8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" filter="url(#distributionLineGlow)" />

                                    @foreach ($chartPoints as $point)
                                        <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5.5" fill="#14cfc3" stroke="#082f35" stroke-width="2">
                                            <title>{{ $point['label'] }}: {{ number_format($point['value'], 2, ',', '.') }} Kg</title>
                                        </circle>
                                        <text x="{{ $point['x'] }}" y="{{ $chartHeight - 4 }}" text-anchor="middle" fill="#cbd5e1" font-size="13">{{ $point['label'] }}</text>
                                    @endforeach
                                </svg>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex min-h-[230px] flex-col items-center justify-center rounded-xl border border-dashed border-zinc-700 bg-zinc-950/50 px-4 text-center">
                        <span class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-900 text-2xl">📈</span>
                        <p class="font-semibold text-slate-200">Belum ada data distribusi</p>
                        <p class="mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                            Belum ada transaksi distribusi dalam {{ $distributionChartAmount }} {{ $periodDescription }}.
                        </p>
                        <a href="{{ route('product-stock-transactions.index', ['type' => 'out']) }}"
                           class="mt-4 inline-flex items-center gap-2 rounded-lg border border-zinc-700 px-3 py-2 text-xs font-semibold text-teal-400 transition hover:border-teal-500/40 hover:bg-teal-500/5">
                            Buka riwayat distribusi →
                        </a>
                    </div>
                @endif
            </div>

            <aside class="flex flex-col justify-center rounded-xl border border-zinc-800 bg-zinc-950/60 p-5">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-lg text-teal-300">📦</span>
                    <span class="text-sm font-medium text-slate-200">Total Distribusi</span>
                </div>
                <p class="mt-3 text-3xl font-bold tracking-tight text-teal-400">
                    {{ number_format((float) $distributionTotal, 2, ',', '.') }} <span class="text-xl">Kg</span>
                </p>
                <div class="mt-3 inline-flex w-fit items-center gap-1 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2 py-1 text-xs font-semibold text-emerald-400">
                    <span>↗</span> Total periode
                </div>
                <p class="mt-4 text-xs leading-relaxed text-slate-400">
                    Periode: {{ $distributionChartAmount }} {{ $periodDescription }}
                </p>
                <a href="{{ route('product-stock-transactions.index', ['type' => 'out']) }}"
                   class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-teal-300 transition hover:text-teal-200">
                    Lihat transaksi <span>→</span>
                </a>
            </aside>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-zinc-800 px-5 py-4">
            <span class="text-xs text-slate-500">Menampilkan {{ $distributionChartAmount }} {{ $periodDescription }}</span>
            <span class="inline-flex items-center gap-2 text-xs font-medium text-teal-300">
                <span class="h-2.5 w-2.5 rounded-full bg-teal-400"></span>
                Distribusi (Kg)
            </span>
        </div>
    </section>

    {{-- PERSEDIAAN BAHAN BAKU --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg sm:p-6">
        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-500/10 text-lg">📦</span>
                    <h2 class="text-lg font-bold text-white">Persediaan Bahan Baku</h2>
                </div>
                <p class="mt-2 text-sm text-slate-400">
                    Ringkasan jumlah stok berdasarkan satuan.
                </p>
            </div>
            <a href="{{ route('raw-materials.index') }}"
               class="text-sm font-semibold text-teal-400 transition hover:text-teal-300">
                Lihat seluruh persediaan →
            </a>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($rawMaterialStockByUnit as $stockUnit)
                <div class="group rounded-xl border border-zinc-800 bg-zinc-950/60 p-4 transition hover:border-sky-500/30 hover:bg-zinc-950">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-slate-400">
                            Satuan {{ $stockUnit->unit ?: 'Tanpa satuan' }}
                        </p>
                        <span class="h-2 w-2 rounded-full bg-sky-400"></span>
                    </div>
                    <p class="mt-3 text-2xl font-bold tracking-tight text-white">
                        {{ number_format((float) $stockUnit->total_stock, 2, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs font-medium text-sky-400">
                        {{ $stockUnit->unit }}
                    </p>
                </div>
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-zinc-700 p-8 text-center text-sm text-slate-500">
                    Belum ada data stok bahan baku.
                </div>
            @endforelse
        </div>
    </section>

    {{-- STATUS OPERASIONAL --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Status Operasional</h2>
            <p class="mt-1 text-sm text-slate-400">
                Pantau pekerjaan yang sedang berjalan dan membutuhkan perhatian.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

            {{-- PRODUKSI --}}
            <div class="flex h-full flex-col rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:border-amber-500/30">
                <div class="flex min-h-10 items-center justify-between gap-2">
                    <div class="flex min-w-0 items-center gap-2">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-500/10">🏭</span>
                        <h3 class="text-sm font-semibold leading-5 text-white">Produksi</h3>
                    </div>
                    <span class="shrink-0 whitespace-nowrap rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-400">
                        {{ $productionInProgress }} Berlangsung
                    </span>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="min-w-0 rounded-xl bg-zinc-950/70 p-3">
                        <p class="text-xs leading-5 text-slate-500">Menunggu Dimulai</p>
                        <p class="mt-2 text-2xl font-bold text-blue-400">{{ $productionPlanned }}</p>
                    </div>
                    <div class="min-w-0 rounded-xl bg-zinc-950/70 p-3">
                        <p class="text-xs leading-5 text-slate-500">Menunggu QC</p>
                        <p class="mt-2 text-2xl font-bold text-orange-400">{{ $productionPendingQc }}</p>
                    </div>
                </div>

                <div class="mt-auto pt-4">
                    <div class="min-h-[42px] border-t border-zinc-800 pt-3">
                        <p class="text-xs leading-5 text-slate-500">
                            Selesai: <span class="font-semibold text-emerald-400">{{ $productionCompleted }}</span>
                            <span class="mx-1">·</span>
                            Dibatalkan: <span class="font-semibold text-red-400">{{ $productionCancelled }}</span>
                        </p>
                    </div>
                    <a href="{{ route('production-plans.index') }}"
                       class="mt-3 inline-flex text-xs font-semibold text-teal-400 transition hover:text-teal-300">
                        Buka produksi →
                    </a>
                </div>
            </div>

            {{-- PEMBELIAN --}}
            <div class="flex h-full flex-col rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:border-blue-500/30">
                <div class="flex min-h-10 items-center justify-between gap-2">
                    <div class="flex min-w-0 items-center gap-2">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-500/10">🛒</span>
                        <h3 class="min-w-0 text-sm font-semibold leading-5 text-white">Pembelian Bahan Baku</h3>
                    </div>
                    <span class="shrink-0 whitespace-nowrap rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-400">
                        {{ $purchaseRequestPending }} Menunggu
                    </span>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="min-w-0 rounded-xl bg-zinc-950/70 p-3">
                        <p class="text-xs leading-5 text-slate-500">Disetujui</p>
                        <p class="mt-2 text-2xl font-bold text-emerald-400">{{ $purchaseRequestApproved }}</p>
                    </div>
                    <div class="min-w-0 rounded-xl bg-zinc-950/70 p-3">
                        <p class="text-xs leading-5 text-slate-500">Selesai</p>
                        <p class="mt-2 text-2xl font-bold text-teal-400">{{ $purchaseRequestCompleted }}</p>
                    </div>
                </div>

                <div class="mt-auto pt-4">
                    <div class="min-h-[42px] border-t border-zinc-800 pt-3">
                        <p class="text-xs leading-5 text-slate-500">
                            Total: <span class="font-semibold text-slate-300">{{ $totalMaterialPurchaseRequests }}</span>
                            <span class="mx-1">·</span>
                            Ditolak: <span class="font-semibold text-red-400">{{ $purchaseRequestRejected }}</span>
                        </p>
                    </div>
                    <a href="{{ route('purchase-requests.index') }}"
                       class="mt-3 inline-flex text-xs font-semibold text-teal-400 transition hover:text-teal-300">
                        Buka pengajuan pembelian →
                    </a>
                </div>
            </div>

            {{-- QUALITY CONTROL --}}
            <div class="flex h-full flex-col rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:border-teal-500/30">
                <div class="flex min-h-10 items-center justify-between gap-2">
                    <div class="flex min-w-0 items-center gap-2">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-500/10">✓</span>
                        <h3 class="min-w-0 text-sm font-semibold leading-5 text-white">Pemeriksaan QC</h3>
                    </div>
                    <span class="shrink-0 whitespace-nowrap rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        {{ $totalQualityControls }} Pemeriksaan
                    </span>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="min-w-0 rounded-xl bg-zinc-950/70 p-3">
                        <p class="text-xs leading-5 text-slate-500">Sesuai</p>
                        <p class="mt-2 text-2xl font-bold text-emerald-400">{{ $totalQcPassed }}</p>
                    </div>
                    <div class="min-w-0 rounded-xl bg-zinc-950/70 p-3">
                        <p class="text-xs leading-5 text-slate-500">Sebagian Sesuai</p>
                        <p class="mt-2 text-2xl font-bold text-amber-400">{{ $totalQcPartiallyPassed }}</p>
                    </div>
                </div>

                <div class="mt-auto pt-4">
                    <div class="min-h-[42px] border-t border-zinc-800 pt-3">
                        <p class="text-xs leading-5 text-slate-500">
                            Tidak sesuai: <span class="font-semibold text-red-400">{{ $totalQcFailed }}</span>
                        </p>
                    </div>
                    <a href="{{ route('production-plans.index') }}"
                       class="mt-3 inline-flex text-xs font-semibold text-teal-400 transition hover:text-teal-300">
                        Buka data produksi →
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- RINGKASAN OPERASIONAL TERKINI --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Operasional Terkini</h2>
            <p class="mt-1 text-sm text-slate-400">
                Pergerakan stok bahan baku dan instruksi produksi terbaru.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

            {{-- TRANSAKSI BAHAN BAKU --}}
            <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">
                <div class="flex items-center justify-between border-b border-zinc-800 px-5 py-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-500/10">📦</span>
                            <h3 class="font-semibold text-white">Transaksi Bahan Baku</h3>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Lima transaksi terakhir</p>
                    </div>
                    <a href="{{ route('stock-transactions.index') }}"
                       class="text-xs font-semibold text-teal-400 transition hover:text-teal-300">
                        Lihat semua →
                    </a>
                </div>

                <div class="divide-y divide-zinc-800">
                    @forelse ($recentTransactions as $transaction)
                        <a href="{{ route('stock-transactions.show', $transaction->id) }}"
                           class="flex items-center justify-between gap-3 px-5 py-4 transition hover:bg-zinc-800/40">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-zinc-800 text-sm">📋</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-slate-200">
                                        {{ $transaction->rawMaterial->name ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $transaction->transaction_date
                                            ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y')
                                            : '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0 text-right">
                                @if ($transaction->type === 'in')
                                    <span class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400">
                                        Masuk
                                    </span>
                                @else
                                    <span class="rounded-full border border-red-500/20 bg-red-500/10 px-2.5 py-1 text-xs font-medium text-red-400">
                                        Keluar
                                    </span>
                                @endif

                                <p class="mt-2 text-sm font-semibold text-slate-300">
                                    {{ number_format((float) $transaction->quantity, 2, ',', '.') }}
                                    {{ $transaction->rawMaterial->unit ?? '' }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <p class="px-5 py-10 text-center text-sm text-slate-500">
                            Belum ada transaksi bahan baku.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- INSTRUKSI PRODUKSI TERBARU --}}
            <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">
                <div class="flex items-center justify-between border-b border-zinc-800 px-5 py-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-500/10">🏭</span>
                            <h3 class="font-semibold text-white">Instruksi Produksi</h3>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Lima instruksi produksi terakhir</p>
                    </div>
                    <a href="{{ route('production-plans.index') }}"
                       class="text-xs font-semibold text-teal-400 transition hover:text-teal-300">
                        Lihat semua →
                    </a>
                </div>

                <div class="divide-y divide-zinc-800">
                    @forelse ($recentProductionPlans as $plan)
                        <a href="{{ route('production-plans.show', $plan->id) }}"
                           class="flex items-center justify-between gap-3 px-5 py-4 transition hover:bg-zinc-800/40">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-zinc-800 text-sm">📝</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-slate-200">
                                        {{ $plan->production_code }}
                                    </p>
                                    <p class="mt-1 truncate text-xs text-slate-500">
                                        {{ $plan->product?->name ?? $plan->planned_product_name ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0">
                                @if ($plan->status === 'planned')
                                    <span class="rounded-full border border-blue-500/20 bg-blue-500/10 px-2.5 py-1 text-xs text-blue-400">
                                        Menunggu Dimulai
                                    </span>
                                @elseif ($plan->status === 'in_progress')
                                    <span class="rounded-full border border-amber-500/20 bg-amber-500/10 px-2.5 py-1 text-xs text-amber-400">
                                        Berlangsung
                                    </span>
                                @elseif ($plan->status === 'pending_qc')
                                    <span class="rounded-full border border-orange-500/20 bg-orange-500/10 px-2.5 py-1 text-xs text-orange-400">
                                        Menunggu QC
                                    </span>
                                @elseif ($plan->status === 'completed')
                                    <span class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2.5 py-1 text-xs text-emerald-400">
                                        Selesai
                                    </span>
                                @elseif ($plan->status === 'cancelled')
                                    <span class="rounded-full border border-red-500/20 bg-red-500/10 px-2.5 py-1 text-xs text-red-400">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="rounded-full border border-zinc-700 bg-zinc-800 px-2.5 py-1 text-xs text-slate-300">
                                        {{ ucfirst($plan->status) }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <p class="px-5 py-10 text-center text-sm text-slate-500">
                            Belum ada instruksi produksi.
                        </p>
                    @endforelse
                </div>
            </div>

        </div>
    </section>

</div>
@endsection