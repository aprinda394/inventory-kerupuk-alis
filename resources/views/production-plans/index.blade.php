@extends('layouts.app')

@section('title', 'Perencanaan Produksi')

@section('content')

<div class="mx-auto max-w-7xl space-y-6">

    {{-- BREADCRUMB & HEADER --}}
    <div>
        <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
            <a href="{{ route('dashboard') }}" class="transition hover:text-blue-600">
                Inventory
            </a>
            <span>/</span>
            <span class="text-slate-500">Produksi</span>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    Perencanaan Produksi
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola target, jadwal, dan proses produksi kerupuk.
                </p>
            </div>

            <a href="{{ route('production-plans.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Rencana Produksi
            </a>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.82 13.5A2 2 0 004.2 20h15.6a2 2 0 001.73-2.64l-7.82-13.5a2 2 0 00-3.42 0z"/>
                </svg>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">

        {{-- TOTAL --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Rencana</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">{{ $totalPlans }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100">
                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5h6"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- PLANNED --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Direncanakan</p>
                    <p class="mt-2 text-3xl font-bold text-blue-600">{{ $planned }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100">
                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- IN PROGRESS --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Sedang Berjalan</p>
                    <p class="mt-2 text-3xl font-bold text-amber-600">{{ $inProgress }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100">
                    <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- MONITORING COMPLETED --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Selesai Monitoring</p>
                    <p class="mt-2 text-3xl font-bold text-purple-600">{{ $monitoringCompleted }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100">
                    <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- COMPLETED --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Selesai</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $completed }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- SEARCH & FILTER --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('production-plans.index') }}">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">

                {{-- SEARCH --}}
                <div class="lg:col-span-6">
                    <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">
                        Cari Produksi
                    </label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>
                        <input type="text"
                               id="search"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari kode produksi atau nama produk..."
                               class="w-full rounded-xl border-slate-300 py-2.5 pl-10 pr-4 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="lg:col-span-4">
                    <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                        Status
                    </label>
                    <select id="status"
                            name="status"
                            class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        <option value="planned" {{ $status === 'planned' ? 'selected' : '' }}>Direncanakan</option>
                        <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>Sedang Berjalan</option>
                        <option value="monitoring_completed" {{ $status === 'monitoring_completed' ? 'selected' : '' }}>Selesai Monitoring</option>
                        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                {{-- BUTTON --}}
                <div class="flex items-end gap-2 lg:col-span-2">
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>
                        Cari
                    </button>

                    @if($search || $status)
                        <a href="{{ route('production-plans.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Daftar Rencana Produksi</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Data target, hasil aktual, dan jadwal produksi yang tersimpan.
                    </p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-slate-600">Kode Produksi</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-600">Produk</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-600">Target</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-600">Hasil Produksi</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-600">Tanggal</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-600">Status</th>
                        <th class="px-6 py-4 text-center font-semibold text-slate-600">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($productionPlans as $plan)
                        <tr class="transition hover:bg-slate-50">

                            {{-- KODE --}}
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-800">
                                    {{ $plan->production_code }}
                                </span>
                            </td>

                            {{-- PRODUK --}}
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">
                                    {{ $plan->product->name }}
                                </div>
                                <div class="mt-1 text-xs text-slate-500">
                                    {{ $plan->product->code }}
                                </div>
                            </td>

                            {{-- TARGET --}}
                            <td class="px-6 py-4">
                                <span class="font-medium text-slate-700">
                                    {{ number_format($plan->target_quantity, 2, ',', '.') }}
                                </span>
                                <span class="text-slate-500">
                                    {{ $plan->product->unit }}
                                </span>
                            </td>

                            {{-- HASIL PRODUKSI --}}
                            <td class="px-6 py-4">
                                @if($plan->result_quantity !== null)
                                    <span class="font-medium text-slate-700">
                                        {{ number_format($plan->result_quantity, 2, ',', '.') }}
                                    </span>
                                    <span class="text-slate-500">
                                        {{ $plan->product->unit }}
                                    </span>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>

                            {{-- TANGGAL --}}
                            <td class="px-6 py-4 text-slate-600">
                                {{ $plan->production_date->format('d/m/Y') }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4">
                                @if($plan->status === 'planned')
                                    <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                        Direncanakan
                                    </span>
                                @elseif($plan->status === 'in_progress')
                                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Sedang Berjalan
                                    </span>
                                @elseif($plan->status === 'monitoring_completed')
                                    <span class="inline-flex items-center gap-2 rounded-full bg-purple-100 px-3 py-1.5 text-xs font-semibold text-purple-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-purple-500"></span>
                                        Selesai Monitoring
                                    </span>
                                @elseif($plan->status === 'completed')
                                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Selesai
                                    </span>
                                @elseif($plan->status === 'cancelled')
                                    <span class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                        {{ $plan->status }}
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap justify-center gap-2">
                                    <a href="{{ route('production-plans.show', $plan) }}"
                                       class="inline-flex items-center justify-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">
                                        Detail
                                    </a>

                                    <a href="{{ route('production-plans.edit', $plan) }}"
                                       class="inline-flex items-center justify-center rounded-lg bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-200">
                                        Edit
                                    </a>

                                    <form action="{{ route('production-plans.destroy', $plan) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus rencana produksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-200">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
                                        <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5h6"/>
                                        </svg>
                                    </div>
                                    <p class="mt-4 font-semibold text-slate-700">
                                        Belum ada data perencanaan produksi.
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Tambahkan rencana produksi untuk mulai mengelola proses produksi.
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
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $productionPlans->links() }}
            </div>
        @endif
    </div>

</div>

@endsection