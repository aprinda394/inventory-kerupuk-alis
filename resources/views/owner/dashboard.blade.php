@extends('layouts.app')

@section('title', 'Dashboard Owner')

@section('content')
<div class="space-y-7">

    {{-- HEADER DASHBOARD --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                PANEL OWNER
            </span>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Dashboard Owner
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                Selamat datang, {{ auth()->user()->name ?? 'Owner' }}. Pantau persetujuan pembelian, stok, produksi, dan distribusi produk Kerupuk Alis dalam satu halaman.
            </p>
        </div>
    </section>

    {{-- RINGKASAN UTAMA --}}
    <section>
        <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Ringkasan Utama</h2>
                <p class="mt-1 text-sm text-slate-400">Hal terpenting yang perlu Anda ketahui saat ini.</p>
            </div>
            <span class="text-xs text-slate-500">Ringkasan Owner</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- PENGAJUAN MENUNGGU PERSETUJUAN --}}
            <a href="{{ route('owner.purchase-requests.index', ['status' => 'pending']) }}"
               class="group relative overflow-hidden rounded-2xl border border-teal-500/20 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-500/50 hover:shadow-lg hover:shadow-teal-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-teal-500/5 transition group-hover:bg-teal-500/10"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Menunggu Persetujuan</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-teal-300">
                            {{ $purchaseRequestPending }}
                        </p>
                        <p class="mt-2 text-xs font-medium text-teal-400">Periksa pengajuan <span class="transition group-hover:ml-1">→</span></p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-2xl text-teal-400">🛒</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-600 to-transparent"></div>
            </a>

            {{-- STOK MENIPIS --}}
            <a href="{{ route('owner.raw-materials.index') }}"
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

            {{-- TOTAL STOK PRODUK JADI --}}
            <a href="{{ route('owner.products.index') }}"
               class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-violet-500/50 hover:shadow-lg hover:shadow-violet-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-violet-500/5 transition group-hover:bg-violet-500/10"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Stok Produk Jadi</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-violet-300">
                            {{ number_format((float) $totalFinishedStock, 2, ',', '.') }}
                            <span class="text-base font-semibold">Kg</span>
                        </p>
                        <p class="mt-2 text-xs font-medium text-violet-400">Lihat produk jadi <span class="transition group-hover:ml-1">→</span></p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 text-2xl text-violet-400">⚖</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-violet-500 to-transparent"></div>
            </a>

            {{-- PRODUKSI BERLANGSUNG --}}
            <a href="{{ route('owner.production.index', ['status' => 'in_progress']) }}"
               class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-sky-500/50 hover:shadow-lg hover:shadow-sky-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-sky-500/5 transition group-hover:bg-sky-500/10"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Produksi Berlangsung</p>
                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">
                            {{ $productionInProgress }}
                        </p>
                        <p class="mt-2 text-xs font-medium text-sky-400">Pantau produksi <span class="transition group-hover:ml-1">→</span></p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-2xl text-sky-400">🏭</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-sky-500 to-transparent"></div>
            </a>

        </div>
    </section>

    {{-- PERHATIAN: PENGAJUAN MENUNGGU KEPUTUSAN OWNER --}}
    @if ($purchaseRequestPending > 0)
        <a href="{{ route('owner.purchase-requests.index', ['status' => 'pending']) }}"
           class="group flex flex-col gap-3 rounded-2xl border border-amber-500/20 bg-gradient-to-r from-amber-500/10 to-zinc-900 p-4 transition hover:border-amber-500/40 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-xl text-amber-400">🛒</span>
                <div>
                    <p class="font-semibold text-amber-300">Perhatian: Ada Pengajuan Menunggu Keputusan Anda</p>
                    <p class="mt-1 text-sm text-slate-400">
                        Terdapat {{ $purchaseRequestPending }} pengajuan pembelian bahan baku yang belum Anda setujui atau tolak.
                    </p>
                </div>
            </div>
            <span class="whitespace-nowrap text-sm font-semibold text-amber-400 transition group-hover:translate-x-1">Periksa sekarang →</span>
        </a>
    @endif

    {{-- GRAFIK DISTRIBUSI --}}
    @include('partials.distribution-chart', [
        'historyUrl' => route('owner.history.index', ['category' => 'produk_jadi']),
    ])

    {{-- STATUS OPERASIONAL --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Status Operasional</h2>
            <p class="mt-1 text-sm text-slate-400">
                Pantau pekerjaan yang sedang berjalan dan hasil pemeriksaan kualitas.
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
                        <p class="text-xs leading-5 text-slate-500">Direncanakan</p>
                        <p class="mt-2 text-2xl font-bold text-blue-400">{{ $productionPlanned }}</p>
                    </div>
                    <div class="min-w-0 rounded-xl bg-zinc-950/70 p-3">
                        <p class="text-xs leading-5 text-slate-500">Menunggu QC</p>
                        <p class="mt-2 text-2xl font-bold text-orange-400">{{ $productionPendingQC }}</p>
                    </div>
                </div>

                <div class="mt-auto pt-4">
                    <div class="min-h-[42px] border-t border-zinc-800 pt-3">
                        <p class="text-xs leading-5 text-slate-500">
                            Selesai: <span class="font-semibold text-emerald-400">{{ $productionCompleted }}</span>
                            <span class="mx-1">·</span>
                            Total: <span class="font-semibold text-slate-300">{{ $totalProductionPlans }}</span>
                        </p>
                    </div>
                    <a href="{{ route('owner.production.index') }}"
                       class="mt-3 inline-flex text-xs font-semibold text-teal-400 transition hover:text-teal-300">
                        Buka produksi →
                    </a>
                </div>
            </div>

            {{-- PEMBELIAN BAHAN BAKU --}}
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
                    <a href="{{ route('owner.purchase-requests.index') }}"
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
                        <h3 class="min-w-0 text-sm font-semibold leading-5 text-white">Quality Control</h3>
                    </div>
                    <span class="shrink-0 whitespace-nowrap rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        {{ $totalQualityControls }} Pemeriksaan
                    </span>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="min-w-0 rounded-xl bg-zinc-950/70 p-3">
                        <p class="text-xs leading-5 text-slate-500">Sesuai</p>
                        <p class="mt-2 text-2xl font-bold text-emerald-400">{{ $qcSesuai }}</p>
                    </div>
                    <div class="min-w-0 rounded-xl bg-zinc-950/70 p-3">
                        <p class="text-xs leading-5 text-slate-500">Sebagian Sesuai</p>
                        <p class="mt-2 text-2xl font-bold text-amber-400">{{ $qcSebagianSesuai }}</p>
                    </div>
                </div>

                <div class="mt-auto pt-4">
                    <div class="min-h-[42px] border-t border-zinc-800 pt-3">
                        <p class="text-xs leading-5 text-slate-500">
                            Tidak sesuai: <span class="font-semibold text-red-400">{{ $qcTidakSesuai }}</span>
                        </p>
                    </div>
                    <a href="{{ route('owner.quality-controls.index') }}"
                       class="mt-3 inline-flex text-xs font-semibold text-teal-400 transition hover:text-teal-300">
                        Buka riwayat QC →
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- AKTIVITAS TERBARU --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">
        <div class="flex items-center justify-between gap-3 border-b border-zinc-800 px-5 py-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-500/10">🕒</span>
                    <h2 class="font-semibold text-white">Aktivitas Terbaru</h2>
                </div>
                <p class="mt-2 text-xs text-slate-500">Stok, pembelian, produksi, dan pemeriksaan QC terakhir.</p>
            </div>

            <a href="{{ route('owner.history.index') }}"
               class="shrink-0 text-xs font-semibold text-teal-400 transition hover:text-teal-300">
                Lihat semua →
            </a>
        </div>

        <div class="divide-y divide-zinc-800">
            @forelse ($recentActivities as $activity)
                @php
                    $activityBadge = match ($activity['status'] ?? '') {
                        'Masuk', 'Sesuai', 'Disetujui', 'Selesai', 'Selesai Diterima', 'Diterima'
                            => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-400',
                        'Keluar', 'Ditolak', 'Dibatalkan', 'Tidak Sesuai'
                            => 'border-red-500/20 bg-red-500/10 text-red-400',
                        'Menunggu Persetujuan', 'Menunggu QC', 'Berlangsung',
                        'Sebagian Sesuai', 'Ada Kekurangan'
                            => 'border-amber-500/20 bg-amber-500/10 text-amber-400',
                        default => 'border-zinc-700 bg-zinc-800 text-slate-300',
                    };
                @endphp

                <div class="flex flex-col gap-3 px-5 py-4 transition hover:bg-zinc-800/40 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-semibold text-slate-200">
                                {{ $activity['title'] ?? 'Aktivitas' }}
                            </p>
                            <span class="rounded-full border border-teal-500/20 bg-teal-500/10 px-2.5 py-0.5 text-xs font-medium text-teal-400">
                                {{ $activity['category'] ?? '-' }}
                            </span>
                        </div>

                        <p class="mt-1 break-words text-sm text-slate-400">
                            {{ $activity['description'] ?? '-' }}
                        </p>

                        <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                            <span>Oleh: {{ $activity['user'] ?? '-' }}</span>
                            <span>
                                {{ !empty($activity['date']) ? \Carbon\Carbon::parse($activity['date'])->format('d/m/Y') : '-' }}
                            </span>
                        </div>
                    </div>

                    <span class="inline-flex shrink-0 self-start rounded-full border px-3 py-1 text-xs font-semibold sm:self-center {{ $activityBadge }}">
                        {{ $activity['status'] ?? '-' }}
                    </span>
                </div>
            @empty
                <p class="px-5 py-10 text-center text-sm text-slate-500">
                    Belum ada aktivitas yang tercatat.
                </p>
            @endforelse
        </div>
    </section>

</div>
@endsection