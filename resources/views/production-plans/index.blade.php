@extends('layouts.app')

@section('title', 'Produksi')

@section('content')
<div class="mx-auto max-w-7xl space-y-7">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-6 shadow-xl sm:p-8">
        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-teal-500/10 blur-3xl"></div>

        <div class="relative">
            <div class="mb-4 flex items-center gap-2 text-xs font-medium text-zinc-400">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <span class="text-teal-400">Produksi</span>
            </div>

            <p class="text-xs font-bold uppercase tracking-[0.2em] text-teal-400">
                MANAJEMEN PRODUKSI
            </p>

            <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-white sm:text-3xl">
                        Produksi
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-zinc-400">
                        Kelola instruksi produksi dari Owner, catat penggunaan bahan baku,
                        hasil produksi, dan pemeriksaan kualitas produk.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-teal-500/20 bg-teal-500/10 px-4 py-2.5 text-xs font-semibold text-teal-400">
                    <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                    Instruksi dari Owner
                </div>
            </div>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <section class="space-y-4">
        <div>
            <h2 class="text-lg font-bold text-white">Ringkasan Produksi</h2>
            <p class="mt-1 text-sm text-zinc-500">
                Statistik instruksi dan perkembangan produksi.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

            {{-- TOTAL --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-zinc-400">Total Produksi</p>
                    <div class="rounded-xl bg-teal-500/10 p-2.5 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-white">{{ $totalPlans }}</p>
                <p class="mt-1 text-xs text-zinc-500">Seluruh instruksi</p>
            </div>

            {{-- PLANNED --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-zinc-400">Direncanakan</p>
                    <div class="rounded-xl bg-sky-500/10 p-2.5 text-sky-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-sky-400">{{ $planned }}</p>
                <p class="mt-1 text-xs text-zinc-500">Menunggu diproses</p>
            </div>

            {{-- IN PROGRESS --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-zinc-400">Sedang Berjalan</p>
                    <div class="rounded-xl bg-amber-500/10 p-2.5 text-amber-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-amber-400">{{ $inProgress }}</p>
                <p class="mt-1 text-xs text-zinc-500">Dalam proses produksi</p>
            </div>

            {{-- PENDING QC --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-zinc-400">Menunggu QC</p>
                    <div class="rounded-xl bg-orange-500/10 p-2.5 text-orange-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5-4v6a8 8 0 11-16 0V6l8-3 8 3z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-orange-400">{{ $pendingQc }}</p>
                <p class="mt-1 text-xs text-zinc-500">Menunggu pemeriksaan</p>
            </div>

            {{-- COMPLETED --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-zinc-400">Selesai</p>
                    <div class="rounded-xl bg-emerald-500/10 p-2.5 text-emerald-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-3xl font-bold text-emerald-400">{{ $completed }}</p>
                <p class="mt-1 text-xs text-zinc-500">Produksi selesai</p>
            </div>

        </div>
    </section>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-sm sm:p-6">
        <div class="mb-5">
            <h2 class="text-base font-bold text-white">Pencarian Produksi</h2>
            <p class="mt-1 text-sm text-zinc-500">
                Cari instruksi berdasarkan kode, nama produk, atau status.
            </p>
        </div>

        <form method="GET" action="{{ route('production-plans.index') }}">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">

                <div class="lg:col-span-6">
                    <label for="search" class="mb-2 block text-sm font-semibold text-zinc-300">
                        Cari Instruksi
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Kode produksi atau nama produk..."
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800/70 px-4 py-3 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

                <div class="lg:col-span-4">
                    <label for="status" class="mb-2 block text-sm font-semibold text-zinc-300">
                        Status Produksi
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800/70 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                        <option value="">Semua Status</option>
                        <option value="planned" {{ $status === 'planned' ? 'selected' : '' }}>Direncanakan</option>
                        <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>Sedang Berjalan</option>
                        <option value="pending_qc" {{ $status === 'pending_qc' ? 'selected' : '' }}>Menunggu QC</option>
                        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="flex items-end gap-2 lg:col-span-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-teal-500 px-4 py-3 text-sm font-bold text-zinc-950 transition hover:bg-teal-400"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m20 20-4-4"/>
                        </svg>
                        Cari
                    </button>

                    @if($search || $status)
                        <a
                            href="{{ route('production-plans.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm font-semibold text-zinc-300 transition hover:bg-zinc-700 hover:text-white"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- DAFTAR PRODUKSI --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">

        <div class="flex flex-col gap-2 border-b border-zinc-800 px-5 py-5 sm:px-6">
            <h2 class="text-lg font-bold text-white">
                Daftar Instruksi Produksi
            </h2>
            <p class="text-sm text-zinc-500">
                Instruksi yang diterima dari Owner beserta perkembangan hasil produksi dan QC.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1200px] text-sm">

                <thead class="border-b border-zinc-800 bg-zinc-950/60">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-400">Kode Produksi</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-400">Produk</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-400">Target</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-400">Hasil Produksi</th>
                        <th class="px-6 py-4 text-left font-semibold text-emerald-400">QC Sesuai</th>
                        <th class="px-6 py-4 text-left font-semibold text-red-400">QC Tidak Sesuai</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-400">Tanggal</th>
                        <th class="px-6 py-4 text-left font-semibold text-zinc-400">Status</th>
                        <th class="px-6 py-4 text-center font-semibold text-zinc-400">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($productionPlans as $plan)

                        @php
                            $productName = $plan->product?->name
                                ?? $plan->planned_product_name
                                ?? 'Belum ditentukan';

                            $productCode = $plan->product?->code;
                            $qc = $plan->qualityControls;
                        @endphp

                        <tr class="transition hover:bg-zinc-800/40">

                            {{-- KODE --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="font-bold text-teal-400">
                                    {{ $plan->production_code }}
                                </span>
                            </td>

                            {{-- PRODUK --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-white">
                                    {{ $productName }}
                                </div>

                                @if($productCode)
                                    <div class="mt-1 text-xs text-zinc-500">
                                        Kode: {{ $productCode }}
                                    </div>
                                @else
                                    <div class="mt-1 text-xs text-zinc-500">
                                        Produk belum terhubung
                                    </div>
                                @endif
                            </td>

                            {{-- TARGET --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="font-semibold text-zinc-200">
                                    {{ number_format((float) $plan->target_quantity, 2, ',', '.') }}
                                </span>
                                <span class="text-zinc-500">Kg</span>
                            </td>

                            {{-- HASIL --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($plan->result_quantity !== null)
                                    <span class="font-semibold text-white">
                                        {{ number_format((float) $plan->result_quantity, 2, ',', '.') }}
                                    </span>
                                    <span class="text-zinc-500">Kg</span>
                                @else
                                    <span class="text-zinc-600">—</span>
                                @endif
                            </td>

                            {{-- QC SESUAI --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($qc)
                                    <span class="font-semibold text-emerald-400">
                                        {{ number_format((float) $qc->passed_quantity, 2, ',', '.') }}
                                    </span>
                                    <span class="text-zinc-500">Kg</span>
                                @else
                                    <span class="text-zinc-600">—</span>
                                @endif
                            </td>

                            {{-- QC TIDAK SESUAI --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($qc)
                                    <span class="font-semibold text-red-400">
                                        {{ number_format((float) $qc->failed_quantity, 2, ',', '.') }}
                                    </span>
                                    <span class="text-zinc-500">Kg</span>
                                @else
                                    <span class="text-zinc-600">—</span>
                                @endif
                            </td>

                            {{-- TANGGAL --}}
                            <td class="whitespace-nowrap px-6 py-4 text-zinc-400">
                                {{ $plan->production_date?->format('d/m/Y') ?? '—' }}
                            </td>

                            {{-- STATUS --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($plan->status === 'planned')
                                    <span class="inline-flex rounded-full border border-sky-500/20 bg-sky-500/10 px-3 py-1.5 text-xs font-semibold text-sky-400">
                                        Direncanakan
                                    </span>
                                @elseif($plan->status === 'in_progress')
                                    <span class="inline-flex rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-400">
                                        Sedang Berjalan
                                    </span>
                                @elseif($plan->status === 'pending_qc')
                                    <span class="inline-flex rounded-full border border-orange-500/20 bg-orange-500/10 px-3 py-1.5 text-xs font-semibold text-orange-400">
                                        Menunggu QC
                                    </span>
                                @elseif($plan->status === 'completed')
                                    <span class="inline-flex rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-400">
                                        Selesai
                                    </span>
                                @elseif($plan->status === 'cancelled')
                                    <span class="inline-flex rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-400">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-zinc-400">
                                        {{ $plan->status }}
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                <a
                                    href="{{ route('production-plans.show', $plan) }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-teal-500/20 bg-teal-500/10 px-4 py-2 text-xs font-bold text-teal-400 transition hover:border-teal-500/40 hover:bg-teal-500/20"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-16 text-center">
                                <div class="mx-auto flex max-w-md flex-col items-center">

                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-zinc-500">
                                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                                        </svg>
                                    </div>

                                    <p class="mt-4 font-semibold text-white">
                                        Belum Ada Instruksi Produksi
                                    </p>

                                    <p class="mt-1 text-sm leading-relaxed text-zinc-500">
                                        Instruksi produksi dari Owner akan muncul di halaman ini setelah dikirim melalui sistem.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($productionPlans->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $productionPlans->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
