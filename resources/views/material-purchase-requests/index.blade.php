@extends('layouts.app')

@section('title', 'Pembelian Bahan Baku')

@section('content')
<div class="space-y-5">

    {{-- HEADER --}}
    <section class="relative overf  low-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-4 flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('dashboard') }}" class="hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <span class="text-slate-300">Pembelian Bahan Baku</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-[11px] font-semibold tracking-wide text-teal-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                        MANAJEMEN PEMBELIAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white">
                        Pembelian Bahan Baku
                    </h1>

                    <p class="mt-1.5 text-sm text-slate-400">
                        Kelola pengajuan, persetujuan, dan penerimaan bahan baku.
                    </p>
                </div>

                <a href="{{ route('purchase-requests.create') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Pengajuan
                </a>
            </div>
        </div>
    </section>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if(session('info'))
        <div class="rounded-xl border border-sky-500/20 bg-sky-500/10 px-4 py-3 text-sm text-sky-300">
            {{ session('info') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <section class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">

        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-4">
            <p class="text-xs text-slate-400">Total Pengajuan</p>
            <p class="mt-2 text-2xl font-bold text-white">
                {{ number_format($totalRequests) }}
            </p>
        </div>

        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-4">
            <p class="text-xs text-slate-400">Belum Selesai</p>
            <p class="mt-2 text-2xl font-bold text-sky-400">
                {{ number_format($totalActive) }}
            </p>
        </div>

        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-4">
            <p class="text-xs text-slate-400">Menunggu</p>
            <p class="mt-2 text-2xl font-bold text-amber-400">
                {{ number_format($totalPending) }}
            </p>
        </div>

        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-4">
            <p class="text-xs text-slate-400">Disetujui</p>
            <p class="mt-2 text-2xl font-bold text-emerald-400">
                {{ number_format($totalApproved) }}
            </p>
        </div>

        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-4">
            <p class="text-xs text-slate-400">Ditolak</p>
            <p class="mt-2 text-2xl font-bold text-red-400">
                {{ number_format($totalRejected) }}
            </p>
        </div>

        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-4">
            <p class="text-xs text-slate-400">Selesai</p>
            <p class="mt-2 text-2xl font-bold text-violet-400">
                {{ number_format($totalCompleted) }}
            </p>
        </div>

    </section>

    {{-- DAFTAR PENGAJUAN --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">

        {{-- JUDUL, PENCARIAN, DAN FILTER --}}
        <div class="space-y-5 border-b border-zinc-800 p-5 sm:p-6">

            <div>
                <h2 class="text-lg font-bold text-white">
                    Daftar Pengajuan
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Cari dan pantau seluruh pengajuan pembelian bahan baku.
                </p>
            </div>

            {{-- PENCARIAN --}}
            <form action="{{ route('purchase-requests.index') }}"
                  method="GET"
                  class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_auto_auto]">

                <input type="hidden" name="status" value="{{ $status }}">

                <div class="min-w-0">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode pengajuan, pengaju, atau bahan baku..."
                        aria-label="Cari pengajuan pembelian"
                        class="block h-12 w-full min-w-0 rounded-xl border border-zinc-700 bg-zinc-950 px-4 text-sm text-white placeholder:text-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

                <button type="submit"
                        class="inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-teal-500 px-6 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         aria-hidden="true">
                        <circle cx="11" cy="11" r="8" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-width="2" d="m21 21-4.35-4.35"/>
                    </svg>
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('purchase-requests.index', ['status' => $status]) }}"
                       class="inline-flex h-12 items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 text-sm font-medium text-slate-300 transition hover:bg-zinc-700">
                        Reset
                    </a>
                @endif
            </form>

            {{-- FILTER STATUS --}}
            @php
                $filters = [
                    'all' => 'Semua',
                    'active' => 'Belum Selesai',
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    'completed' => 'Selesai',
                ];
            @endphp

            <div class="space-y-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Filter status
                </p>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach($filters as $key => $label)
                        <a href="{{ route('purchase-requests.index', array_filter([
                            'status' => $key,
                            'search' => request('search'),
                        ], fn ($value) => $value !== null && $value !== '')) }}"
                           class="inline-flex min-h-9 items-center justify-center gap-2 rounded-lg border px-4 py-2 text-xs font-semibold transition
                           {{ $status === $key
                                ? 'border-teal-500/40 bg-teal-500/10 text-teal-300'
                                : 'border-zinc-700 bg-zinc-950 text-slate-400 hover:border-teal-500/30 hover:text-white' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- TABEL UTAMA --}}
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[1120px] table-fixed text-left text-sm">

                <thead class="bg-zinc-950/80 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="w-[19%] px-5 py-4 font-semibold">
                            Kode / Tanggal
                        </th>
                        <th class="w-[25%] px-5 py-4 font-semibold">
                            Bahan Baku
                        </th>
                        <th class="w-[14%] px-5 py-4 font-semibold">
                            Pengaju
                        </th>
                        <th class="w-[16%] px-5 py-4 font-semibold">
                            Petugas
                        </th>
                        <th class="w-[16%] px-5 py-4 font-semibold">
                            Status
                        </th>
                        <th class="w-[10%] px-5 py-4 text-center font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($purchaseRequests as $purchaseRequest)

                        @php
                            $statusConfig = [
                                'pending' => [
                                    'label' => 'Menunggu',
                                    'class' => 'border-amber-500/20 bg-amber-500/10 text-amber-300',
                                ],
                                'approved' => [
                                    'label' => 'Disetujui',
                                    'class' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
                                ],
                                'rejected' => [
                                    'label' => 'Ditolak',
                                    'class' => 'border-red-500/20 bg-red-500/10 text-red-300',
                                ],
                                'completed' => [
                                    'label' => 'Selesai',
                                    'class' => 'border-violet-500/20 bg-violet-500/10 text-violet-300',
                                ],
                            ];

                            $currentStatus = $statusConfig[$purchaseRequest->status] ?? [
                                'label' => ucfirst($purchaseRequest->status),
                                'class' => 'border-zinc-700 bg-zinc-800 text-slate-300',
                            ];

                            $materialNames = $purchaseRequest->items
                                ->take(2)
                                ->map(fn ($item) => $item->rawMaterial->name ?? 'Bahan baku')
                                ->implode(', ');

                            $remainingMaterials = max(
                                $purchaseRequest->items->count() - 2,
                                0
                            );
                        @endphp

                        <tr class="transition hover:bg-zinc-800/30">

                            {{-- KODE --}}
                            <td class="px-5 py-4 align-middle">
                                <p class="break-words font-semibold leading-5 text-white">
                                    {{ $purchaseRequest->request_code }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $purchaseRequest->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                </p>
                            </td>

                            {{-- BAHAN BAKU --}}
                            <td class="px-5 py-4 align-middle">
                                <p class="truncate text-sm text-slate-200"
                                   title="{{ $purchaseRequest->items->map(fn ($item) => $item->rawMaterial->name ?? 'Bahan baku')->implode(', ') }}">
                                    {{ $materialNames ?: 'Tidak ada rincian' }}
                                </p>

                                @if($remainingMaterials > 0)
                                    <p class="mt-1 text-xs text-teal-400">
                                        +{{ $remainingMaterials }} bahan baku lainnya
                                    </p>
                                @else
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $purchaseRequest->items->count() }} jenis bahan
                                    </p>
                                @endif
                            </td>

                            {{-- PENGAJU --}}
                            <td class="px-5 py-4 align-middle">
                                <p class="truncate text-sm font-medium text-slate-200">
                                    {{ $purchaseRequest->requestedBy->name ?? '-' }}
                                </p>
                            </td>

                            {{-- PETUGAS --}}
                            <td class="px-5 py-4 align-middle">
                                <p class="truncate text-sm text-slate-300">
                                    {{ $purchaseRequest->contact_name ?: '-' }}
                                </p>
                                @if($purchaseRequest->whatsapp_number)
                                    <p class="mt-1 truncate text-xs text-slate-500">
                                        {{ $purchaseRequest->whatsapp_number }}
                                    </p>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4 align-middle">
                                @php
                                    $statusLabel = match ($purchaseRequest->status) {
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        'completed' => 'Selesai',
                                        default => ucfirst(str_replace('_', ' ', $purchaseRequest->status)),
                                    };

                                    $statusStyle = match ($purchaseRequest->status) {
                                        'pending' => 'border-amber-500/20 bg-amber-500/10 text-amber-300',
                                        'approved' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
                                        'rejected' => 'border-red-500/20 bg-red-500/10 text-red-300',
                                        'completed' => 'border-violet-500/20 bg-violet-500/10 text-violet-300',
                                        default => 'border-zinc-700 bg-zinc-800 text-slate-300',
                                    };

                                @endphp

                                <span class="inline-flex items-center whitespace-nowrap rounded-full border px-3 py-1.5 text-xs font-semibold {{ $statusStyle }}">
                                    {{ $statusLabel }}
                                </span>

                                @if(in_array($purchaseRequest->status, ['approved', 'completed']))
                                    <p class="mt-2 text-xs leading-4 {{ $purchaseRequest->whatsapp_sent_at ? 'text-emerald-400' : 'text-slate-500' }}">
                                        {{ $purchaseRequest->whatsapp_sent_at ? 'WhatsApp terkirim' : 'WhatsApp belum dikirim' }}
                                    </p>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-5 py-4 text-center align-middle">
                                <a href="{{ route('purchase-requests.show', $purchaseRequest) }}"
                                   title="Lihat detail"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-teal-500/20 bg-teal-500/10 text-teal-300 transition hover:border-teal-500/50 hover:bg-teal-500/20">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                    </svg>

                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">

                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl border border-zinc-700 bg-zinc-950 text-xl">
                                    📋
                                </div>

                                <h3 class="mt-3 text-sm font-semibold text-white">
                                    @if(request('search'))
                                        Pengajuan Tidak Ditemukan
                                    @elseif($status === 'all')
                                        Belum Ada Pengajuan
                                    @else
                                        Tidak Ada Pengajuan
                                    @endif
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    @if(request('search'))
                                        Coba gunakan kata kunci pencarian lainnya.
                                    @elseif($status === 'all')
                                        Pengajuan pembelian yang dibuat akan muncul di sini.
                                    @else
                                        Belum ada pengajuan dengan status tersebut.
                                    @endif
                                </p>

                                @if(request('search') || $status !== 'all')
                                    <a href="{{ route('purchase-requests.index') }}"
                                       class="mt-4 inline-flex rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-xs font-semibold text-slate-300 hover:bg-zinc-700">
                                        Tampilkan Semua
                                    </a>
                                @else
                                    <a href="{{ route('purchase-requests.create') }}"
                                       class="mt-4 inline-flex rounded-lg bg-teal-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-teal-400">
                                        Buat Pengajuan
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- FOOTER / PAGINATION --}}
        @if($purchaseRequests->hasPages())
            <div class="flex flex-col gap-3 border-t border-zinc-800 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <p class="text-xs text-slate-500">
                    Menampilkan
                    <span class="font-semibold text-slate-300">{{ $purchaseRequests->firstItem() }}</span>
                    sampai
                    <span class="font-semibold text-slate-300">{{ $purchaseRequests->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-slate-300">{{ $purchaseRequests->total() }}</span>
                    pengajuan
                </p>

                <div>
                    {{ $purchaseRequests->links() }}
                </div>
            </div>
        @endif

    </section>

</div>
@endsection
