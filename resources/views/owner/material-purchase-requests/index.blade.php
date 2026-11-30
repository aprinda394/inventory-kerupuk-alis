@extends('layouts.app')

@section('title', 'Pengajuan Pembelian Bahan Baku')

@section('content')
@php
    $filters = [
        'all' => 'Semua',
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'completed' => 'Selesai',
    ];

    $statusStyles = [
        'pending' => 'bg-amber-500/10 text-amber-300 border-amber-500/20',
        'approved' => 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20',
        'rejected' => 'bg-red-500/10 text-red-300 border-red-500/20',
        'completed' => 'bg-sky-500/10 text-sky-300 border-sky-500/20',
    ];

    $statusLabels = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'completed' => 'Selesai',
    ];
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-5 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <span class="text-slate-300">Pengajuan Pembelian</span>
            </div>

            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        MANAJEMEN PEMBELIAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Pengajuan Pembelian Bahan Baku
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Pantau pengajuan pembelian bahan baku dan buat instruksi pembelian untuk Admin.
                    </p>
                </div>

                {{-- TOMBOL BUAT INSTRUKSI --}}
                <a href="{{ route('owner.purchase-requests.create') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-bold text-zinc-950 shadow-lg shadow-teal-500/10 transition hover:bg-teal-400 hover:shadow-teal-500/20">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 5v14m-7-7h14"/>
                    </svg>

                    Buat Instruksi Pembelian
                </a>
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-300">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Pengajuan</h2>
            <p class="mt-1 text-sm text-slate-400">
                Gambaran keseluruhan proses pembelian bahan baku.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Total Pengajuan</p>
                        <p class="mt-3 text-3xl font-bold tracking-tight text-white">
                            {{ number_format($totalRequests) }}
                        </p>
                        <p class="mt-1 text-xs text-teal-400">Seluruh pengajuan</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-xl">📋</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-amber-500/20 bg-zinc-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Menunggu Persetujuan</p>
                        <p class="mt-3 text-3xl font-bold tracking-tight text-amber-400">
                            {{ number_format($totalPending) }}
                        </p>
                        <p class="mt-1 text-xs text-amber-400">Perlu diperiksa Owner</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-xl">⌛</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-amber-500 to-transparent"></div>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Disetujui</p>
                        <p class="mt-3 text-3xl font-bold tracking-tight text-emerald-400">
                            {{ number_format($totalApproved) }}
                        </p>
                        <p class="mt-1 text-xs text-emerald-400">Menunggu pembelian</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-xl">✓</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-500 to-transparent"></div>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-sky-500/20 bg-zinc-900 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-400">Selesai</p>
                        <p class="mt-3 text-3xl font-bold tracking-tight text-sky-400">
                            {{ number_format($totalCompleted) }}
                        </p>
                        <p class="mt-1 text-xs text-sky-400">Pembelian selesai</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-xl">📦</span>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-sky-500 to-transparent"></div>
            </div>

        </div>
    </section>

    {{-- DAFTAR PENGAJUAN --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        {{-- HEADER DAFTAR --}}
        <div class="border-b border-zinc-800 p-5">
            <h2 class="text-lg font-bold text-white">Daftar Pengajuan</h2>
            <p class="mt-1 text-sm text-slate-400">
                Informasi pengajuan pembelian bahan baku dari Admin.
            </p>
        </div>

        {{-- PENCARIAN --}}
        <form action="{{ route('owner.purchase-requests.index') }}"
              method="GET"
              class="border-b border-zinc-800 p-5">

            <input type="hidden" name="status" value="{{ $status }}">

            <div class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0z"/>
                    </svg>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari kode pengajuan, Admin, atau bahan baku..."
                           class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder:text-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </div>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('owner.purchase-requests.index', ['status' => $status]) }}"
                       class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- FILTER STATUS --}}
        <div class="border-b border-zinc-800 px-5 py-4">
            <div class="mb-3">
                <p class="text-sm font-semibold text-slate-200">Filter Status</p>
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach($filters as $key => $label)
                    <a href="{{ route('owner.purchase-requests.index', array_filter([
                        'status' => $key,
                        'search' => request('search'),
                    ], fn($value) => $value !== null && $value !== '')) }}"
                       class="rounded-lg border px-4 py-2 text-xs font-semibold transition
                       {{ $status === $key
                            ? 'border-teal-500 bg-teal-500 text-zinc-950'
                            : 'border-zinc-700 bg-zinc-950 text-slate-400 hover:border-teal-500/50 hover:text-teal-400' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- INFORMASI DATA --}}
        <div class="flex flex-col gap-1 border-b border-zinc-800 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-slate-400">
                Menampilkan
                <span class="font-semibold text-slate-200">{{ $purchaseRequests->count() }}</span>
                dari
                <span class="font-semibold text-slate-200">{{ $purchaseRequests->total() }}</span>
                pengajuan
            </p>

            <p class="text-xs text-slate-500">
                Diurutkan berdasarkan pengajuan terbaru
            </p>
        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-sm">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            No.
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Kode Pengajuan
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Diajukan Oleh
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Bahan Baku
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Status
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($purchaseRequests as $purchaseRequest)

                        <tr class="transition hover:bg-zinc-800/30">

                            {{-- NOMOR --}}
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-500">
                                {{ $purchaseRequests->firstItem() + $loop->index }}
                            </td>

                            {{-- KODE PENGAJUAN --}}
                            <td class="px-4 py-3">
                                <span class="inline-flex max-w-full rounded-lg border border-teal-500/20 bg-teal-500/10 px-2.5 py-1.5 text-xs font-semibold text-teal-300">
                                    {{ $purchaseRequest->request_code }}
                                </span>

                                <p class="mt-1.5 text-xs text-slate-500">
                                    {{ $purchaseRequest->created_at?->format('d M Y, H:i') ?? '-' }}
                                </p>
                            </td>

                            {{-- ADMIN --}}
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-200">
                                    {{ $purchaseRequest->requestedBy->name ?? 'Pengguna tidak ditemukan' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Admin pengaju
                                </p>
                            </td>

                            {{-- BAHAN BAKU --}}
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-200">
                                    {{ $purchaseRequest->items->count() }} jenis bahan baku
                                </p>

                                <p class="mt-1 max-w-[260px] truncate text-xs text-slate-500"
                                   title="{{ $purchaseRequest->items->map(fn($item) => $item->rawMaterial->name ?? 'Bahan baku tidak ditemukan')->implode(', ') }}">
                                    {{ $purchaseRequest->items->take(3)->map(fn($item) => $item->rawMaterial->name ?? 'Bahan baku tidak ditemukan')->implode(', ') }}

                                    @if($purchaseRequest->items->count() > 3)
                                        <span class="text-teal-400">
                                            +{{ $purchaseRequest->items->count() - 3 }} lainnya
                                        </span>
                                    @endif
                                </p>
                            </td>

                            {{-- STATUS --}}
                            <td class="whitespace-nowrap px-4 py-3 text-center">
                                <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-semibold {{ $statusStyles[$purchaseRequest->status] ?? 'border-zinc-700 bg-zinc-800 text-slate-300' }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    {{ $statusLabels[$purchaseRequest->status] ?? ucfirst($purchaseRequest->status) }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="whitespace-nowrap px-4 py-3 text-center">
                                <a href="{{ route('owner.purchase-requests.show', $purchaseRequest->id) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-teal-500/30 bg-teal-500/10 px-3 py-2 text-xs font-semibold text-teal-300 transition hover:border-teal-400/50 hover:bg-teal-500/20 hover:text-teal-200">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                    </svg>

                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-4 py-14 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-950 text-2xl text-slate-500">
                                    📋
                                </div>

                                <h3 class="mt-4 text-sm font-semibold text-white">
                                    @if(request('search'))
                                        Pengajuan Tidak Ditemukan
                                    @elseif($status === 'all')
                                        Belum Ada Pengajuan
                                    @else
                                        Tidak Ada Pengajuan
                                    @endif
                                </h3>

                                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                                    @if(request('search'))
                                        Tidak ditemukan pengajuan yang sesuai dengan kata kunci pencarian.
                                    @elseif($status === 'pending')
                                        Saat ini tidak ada pengajuan yang menunggu persetujuan Owner.
                                    @elseif($status === 'all')
                                        Pengajuan pembelian bahan baku dari Admin akan muncul di sini.
                                    @else
                                        Belum ada pengajuan dengan status yang dipilih.
                                    @endif
                                </p>

                                @if(request('search') || $status !== 'all')
                                    <a href="{{ route('owner.purchase-requests.index') }}"
                                       class="mt-4 inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-xs font-semibold text-slate-300 transition hover:border-teal-500/40 hover:text-teal-300">
                                        Tampilkan Semua Pengajuan
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($purchaseRequests->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4">
                {{ $purchaseRequests->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
