@extends('layouts.app')

@section('title', 'Pemantauan Produksi')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-4 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard Owner
                </a>
                <span>/</span>
                <span class="text-teal-400">Pemantauan Produksi</span>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                MONITORING PRODUKSI
            </span>

            <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Pemantauan Produksi
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Pantau seluruh instruksi, proses, dan hasil produksi Kerupuk Alis.
                    </p>
                </div>

                <a href="{{ route('owner.production.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 shadow-lg shadow-teal-950/30 transition hover:bg-teal-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Buat Instruksi Produksi
                </a>
            </div>
        </div>
    </section>

    {{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Produksi</h2>
            <p class="mt-1 text-sm text-slate-500">
                Rekapitulasi status seluruh produksi.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Total Rencana Produksi</p>
                <p class="mt-2 text-3xl font-bold text-white tabular-nums">
                    {{ $totalPlans }}
                </p>
                <p class="mt-2 text-xs text-slate-500">Seluruh instruksi produksi.</p>
            </div>

            <div class="rounded-2xl border border-sky-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Direncanakan</p>
                <p class="mt-2 text-3xl font-bold text-sky-400 tabular-nums">
                    {{ $planned }}
                </p>
                <p class="mt-2 text-xs text-slate-500">Belum dimulai oleh Admin.</p>
            </div>

            <div class="rounded-2xl border border-amber-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Sedang Berlangsung</p>
                <p class="mt-2 text-3xl font-bold text-amber-400 tabular-nums">
                    {{ $inProgress }}
                </p>
                <p class="mt-2 text-xs text-slate-500">Proses produksi berjalan.</p>
            </div>

            <div class="rounded-2xl border border-violet-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Menunggu QC</p>
                <p class="mt-2 text-3xl font-bold text-violet-400 tabular-nums">
                    {{ $pendingQC }}
                </p>
                <p class="mt-2 text-xs text-slate-500">Menunggu pemeriksaan kualitas.</p>
            </div>

            <div class="rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Selesai</p>
                <p class="mt-2 text-3xl font-bold text-emerald-400 tabular-nums">
                    {{ $completed }}
                </p>
                <p class="mt-2 text-xs text-slate-500">Produksi telah selesai.</p>
            </div>

            <div class="rounded-2xl border border-red-500/20 bg-zinc-900 p-5 shadow-lg">
                <p class="text-sm font-medium text-slate-400">Dibatalkan</p>
                <p class="mt-2 text-3xl font-bold text-red-400 tabular-nums">
                    {{ $cancelled }}
                </p>
                <p class="mt-2 text-xs text-slate-500">Instruksi produksi dibatalkan.</p>
            </div>

        </div>
    </section>

    {{-- FILTER --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">

        <div class="mb-4">
            <h2 class="font-semibold text-white">Filter Data Produksi</h2>
            <p class="mt-1 text-xs text-slate-500">
                Cari berdasarkan kode produksi atau nama produk.
            </p>
        </div>

        <form method="GET"
              action="{{ route('owner.production.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="md:col-span-2">
                <label for="search" class="mb-1.5 block text-sm font-medium text-slate-300">
                    Cari Produksi
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Kode produksi atau nama produk..."
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                >
            </div>

            <div>
                <label for="status" class="mb-1.5 block text-sm font-medium text-slate-300">
                    Filter Status
                </label>

                <select
                    id="status"
                    name="status"
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                >
                    <option value="">Semua Status</option>
                    <option value="planned" @selected($status === 'planned')>Direncanakan</option>
                    <option value="in_progress" @selected($status === 'in_progress')>Berlangsung</option>
                    <option value="pending_qc" @selected($status === 'pending_qc')>Menunggu QC</option>
                    <option value="completed" @selected($status === 'completed')>Selesai</option>
                    <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-3">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                    Terapkan Filter
                </button>

                <a href="{{ route('owner.production.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                    Reset
                </a>
            </div>

        </form>
    </section>

    {{-- TABEL PRODUKSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-800 px-5 py-4">
            <h2 class="font-semibold text-white">Daftar Rencana Produksi</h2>
            <p class="mt-1 text-xs text-slate-500">
                Pilih detail untuk melihat informasi lengkap produksi.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1250px] text-sm">

                <thead class="bg-zinc-950/70">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No.</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kode Produksi</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Produk</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Target</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Hasil Produksi</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-emerald-400">QC Lolos</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-red-400">QC Gagal</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse ($productionPlans as $plan)

                        @php
                            $qc = $plan->qualityControls;

                            $statusLabels = [
                                'planned' => [
                                    'label' => 'Direncanakan',
                                    'class' => 'border-sky-500/20 bg-sky-500/10 text-sky-400',
                                ],
                                'in_progress' => [
                                    'label' => 'Berlangsung',
                                    'class' => 'border-amber-500/20 bg-amber-500/10 text-amber-400',
                                ],
                                'pending_qc' => [
                                    'label' => 'Menunggu QC',
                                    'class' => 'border-violet-500/20 bg-violet-500/10 text-violet-400',
                                ],
                                'completed' => [
                                    'label' => 'Selesai',
                                    'class' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-400',
                                ],
                                'cancelled' => [
                                    'label' => 'Dibatalkan',
                                    'class' => 'border-red-500/20 bg-red-500/10 text-red-400',
                                ],
                            ];

                            $statusInfo = $statusLabels[$plan->status] ?? [
                                'label' => ucfirst(str_replace('_', ' ', $plan->status)),
                                'class' => 'border-zinc-700 bg-zinc-800 text-slate-400',
                            ];
                        @endphp

                        <tr class="transition hover:bg-zinc-800/50">

                            <td class="px-5 py-3 text-slate-500">
                                {{ $productionPlans->firstItem() + $loop->index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-3 font-semibold text-teal-400">
                                {{ $plan->production_code }}
                            </td>

                            <td class="px-5 py-3 text-slate-300">
                                <p class="font-medium text-white">
                                    {{ $plan->product?->name ?? $plan->planned_product_name ?? '-' }}
                                </p>
                                @if($plan->product?->code)
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $plan->product->code }}
                                    </p>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-300">
                                {{ number_format((float) $plan->target_quantity, 2, ',', '.') }} Kg
                            </td>

                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-300">
                                {{ $plan->result_quantity !== null
                                    ? number_format((float) $plan->result_quantity, 2, ',', '.') . ' Kg'
                                    : '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-3 text-right font-medium text-emerald-400">
                                {{ $qc
                                    ? number_format((float) $qc->passed_quantity, 2, ',', '.') . ' Kg'
                                    : '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-3 text-right font-medium text-red-400">
                                {{ $qc
                                    ? number_format((float) $qc->failed_quantity, 2, ',', '.') . ' Kg'
                                    : '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-3 text-slate-400">
                                {{ $plan->production_date
                                    ? \Carbon\Carbon::parse($plan->production_date)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold {{ $statusInfo['class'] }}">
                                    {{ $statusInfo['label'] }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                <a href="{{ route('owner.production.show', $plan) }}"
                                   class="inline-flex items-center rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-2 text-xs font-semibold text-teal-400 transition hover:bg-teal-500/20">
                                    Lihat Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-slate-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                    </svg>
                                </div>
                                <p class="mt-4 font-semibold text-white">
                                    Belum ada data rencana produksi.
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Instruksi produksi akan ditampilkan setelah Owner membuat instruksi baru.
                                </p>
                                <a href="{{ route('owner.production.create') }}"
                                   class="mt-4 inline-flex items-center gap-2 rounded-lg bg-teal-500 px-4 py-2 text-xs font-semibold text-zinc-950 transition hover:bg-teal-400">
                                    Buat Instruksi Produksi
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($productionPlans->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4">
                {{ $productionPlans->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
