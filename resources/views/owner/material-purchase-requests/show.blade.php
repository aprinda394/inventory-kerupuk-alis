@extends('layouts.app')

@section('title', 'Detail Pengajuan Pembelian')

@section('content')

@php
    $statusLabels = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'completed' => 'Selesai',
    ];

    $statusColors = [
        'pending' => 'border-amber-500/20 bg-amber-500/10 text-amber-300',
        'approved' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
        'rejected' => 'border-red-500/20 bg-red-500/10 text-red-300',
        'completed' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
    ];

    $status = $purchaseRequest->status;
    $items = $purchaseRequest->items;
@endphp

<div class="mx-auto max-w-6xl space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">

            <div class="mb-4 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <a href="{{ route('owner.purchase-requests.index') }}" class="transition hover:text-teal-400">
                    Pembelian Bahan Baku
                </a>
                <span>/</span>
                <span class="text-slate-300">Detail Pengajuan</span>
            </div>

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        DETAIL PENGAJUAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Pengajuan Pembelian
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Informasi lengkap pengajuan {{ $purchaseRequest->request_code }}.
                    </p>

                    <div class="mt-4">
                        <span class="inline-flex items-center rounded-full border px-3 py-1.5 text-xs font-semibold {{ $statusColors[$status] ?? 'border-zinc-700 bg-zinc-800 text-slate-300' }}">
                            {{ $statusLabels[$status] ?? ucfirst($status) }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('owner.purchase-requests.index') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm font-semibold text-slate-300 transition hover:border-teal-500/30 hover:bg-zinc-700 hover:text-white">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>

                    Kembali ke Pengajuan
                </a>
            </div>
        </div>
    </section>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-300">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
            <p class="font-semibold">Pengajuan belum dapat diproses.</p>

            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI UTAMA --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Informasi Pengajuan</h2>
            <p class="mt-1 text-sm text-slate-400">
                Identitas dan informasi dasar pengajuan pembelian.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {{-- KODE --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">Kode Pengajuan</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5l9 9-9 9-9-9V7a4 4 0 014-4z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 break-all text-xl font-bold text-white">
                    {{ $purchaseRequest->request_code }}
                </p>

                <p class="mt-1 text-xs text-slate-500">Identitas pengajuan pembelian</p>
            </div>

            {{-- TANGGAL --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">Tanggal Pengajuan</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-xl font-bold text-white">
                    {{ $purchaseRequest->created_at?->format('d-m-Y') ?? '-' }}
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Pukul {{ $purchaseRequest->created_at?->format('H:i') ?? '-' }}
                </p>
            </div>

            {{-- ADMIN --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-400">Diajukan Oleh</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500/10 text-violet-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M12 7a4 4 0 110 8 4 4 0 010-8zm8 4a4 4 0 00-3-3.87"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 break-words text-xl font-bold text-white">
                    {{ $purchaseRequest->requestedBy?->name ?? 'Pengguna tidak ditemukan' }}
                </p>

                <p class="mt-1 text-xs text-slate-500">Admin pembuat pengajuan</p>
            </div>

        </div>
    </section>

    {{-- INFORMASI PETUGAS PEMBELI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-800 px-5 py-5 sm:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.5a1 1 0 01-.5 1.21l-2.1 1.05a11 11 0 005.42 5.42l1.05-2.1a1 1 0 011.21-.5l4.5 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.16 21 3 14.84 3 7V5z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-white">Informasi Petugas Pembeli</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Kontak petugas yang ditugaskan melakukan pembelian.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Nama Petugas
                </p>
                <p class="mt-2 font-semibold text-white">
                    {{ $purchaseRequest->contact_name ?: 'Belum dipilih' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Nomor WhatsApp
                </p>
                <p class="mt-2 font-semibold text-white">
                    {{ $purchaseRequest->whatsapp_number ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Status Pengiriman WhatsApp
                </p>

                <div class="mt-2">
                    @if($purchaseRequest->whatsapp_sent_at)
                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Sudah Dikirim
                        </span>

                        <p class="mt-2 text-xs text-slate-500">
                            {{ $purchaseRequest->whatsapp_sent_at->format('d-m-Y H:i') }}
                        </p>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-slate-400">
                            <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                            Belum Dikirim
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Status Pengajuan
                </p>

                <div class="mt-2">
                    <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-semibold {{ $statusColors[$status] ?? 'border-zinc-700 bg-zinc-800 text-slate-300' }}">
                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                    </span>
                </div>
            </div>

        </div>
    </section>

    {{-- CATATAN ADMIN --}}
    @if($purchaseRequest->request_notes)
        <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-800 px-5 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-500/10 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8m-8 4h5m-9 7l3.5-3H18a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v13z"/>
                        </svg>
                    </div>

                    <h2 class="font-bold text-white">Catatan dari Admin</h2>
                </div>
            </div>

            <div class="p-5 sm:p-6">
                <p class="whitespace-pre-line text-sm leading-7 text-slate-300">
                    {{ $purchaseRequest->request_notes }}
                </p>
            </div>
        </section>
    @endif

    {{-- RINCIAN BAHAN BAKU --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-800 px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">Rincian Bahan Baku</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Jumlah pengajuan dan penerimaan berdasarkan satuan masing-masing bahan.
                    </p>
                </div>

                <span class="inline-flex w-fit rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-slate-300">
                    {{ $items->count() }} Jenis Bahan
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-sm">

                <thead class="bg-zinc-950/70">
                    <tr>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No.</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Bahan Baku</th>
                        <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Diajukan</th>
                        <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Diterima</th>
                        <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Kekurangan</th>
                        <th class="px-4 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Kelebihan</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Catatan Penerimaan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($items as $index => $item)

                        @php
                            $requestedQuantity = (float) $item->requested_quantity;

                            $receivedQuantity = $item->received_quantity !== null
                                ? (float) $item->received_quantity
                                : null;

                            $shortage = null;
                            $excess = null;

                            if ($receivedQuantity !== null) {
                                $shortage = max(
                                    (float) ($item->shortage_quantity ?? 0),
                                    $requestedQuantity - $receivedQuantity,
                                    0
                                );

                                $excess = max(
                                    (float) ($item->excess_quantity ?? 0),
                                    $receivedQuantity - $requestedQuantity,
                                    0
                                );
                            }
                        @endphp

                        <tr class="transition hover:bg-zinc-800/40">

                            <td class="px-4 py-4 text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-200">
                                    {{ $item->rawMaterial?->name ?? 'Bahan baku tidak ditemukan' }}
                                </p>

                                @if($item->rawMaterial?->code)
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $item->rawMaterial->code }}
                                    </p>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-right font-medium text-slate-200">
                                {{ number_format($requestedQuantity, 2, ',', '.') }}
                                {{ $item->unit }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-right font-semibold text-emerald-300">
                                @if($receivedQuantity !== null)
                                    {{ number_format($receivedQuantity, 2, ',', '.') }}
                                    {{ $item->unit }}
                                @else
                                    <span class="font-normal text-slate-500">Belum diterima</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-right font-semibold {{ ($shortage ?? 0) > 0 ? 'text-red-300' : 'text-slate-500' }}">
                                @if($shortage !== null)
                                    {{ number_format($shortage, 2, ',', '.') }}
                                    {{ $item->unit }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-right font-semibold {{ ($excess ?? 0) > 0 ? 'text-amber-300' : 'text-slate-500' }}">
                                @if($excess !== null)
                                    {{ number_format($excess, 2, ',', '.') }}
                                    {{ $item->unit }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="max-w-xs whitespace-normal break-words px-4 py-4 text-slate-400">
                                {{ $item->receiving_notes ?: '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                                Belum ada rincian bahan baku.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="border-t border-zinc-800 bg-zinc-950/30 px-5 py-3 sm:px-6">
            <p class="text-xs leading-relaxed text-slate-500">
                Jumlah diterima, kekurangan, dan kelebihan akan ditampilkan setelah Admin menyelesaikan pencatatan penerimaan bahan baku.
            </p>
        </div>
    </section>

    {{-- INFORMASI PEMERIKSAAN OWNER --}}
    @if($status !== 'pending')
        <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-800 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-white">Informasi Pemeriksaan Owner</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Riwayat keputusan atas pengajuan pembelian.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                        Diperiksa Oleh
                    </p>

                    <p class="mt-2 font-semibold text-white">
                        {{ $purchaseRequest->reviewedBy?->name ?? 'Owner' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                        Tanggal Pemeriksaan
                    </p>

                    <p class="mt-2 font-semibold text-white">
                        {{ $purchaseRequest->reviewed_at?->format('d-m-Y H:i') ?? '-' }}
                    </p>
                </div>

            </div>

            @if($purchaseRequest->review_notes)
                <div class="border-t border-zinc-800 p-5 sm:p-6">
                    <div class="rounded-xl border border-zinc-700 bg-zinc-950/70 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Catatan Owner
                        </p>

                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-300">
                            {{ $purchaseRequest->review_notes }}
                        </p>
                    </div>
                </div>
            @endif

        </section>
    @endif

    {{-- INFORMASI PENERIMAAN --}}
    @if($status === 'completed')
        <section class="overflow-hidden rounded-2xl border border-emerald-500/20 bg-zinc-900 shadow-lg">

            <div class="flex items-start gap-4 p-5 sm:p-6">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-emerald-300">
                        Penerimaan Bahan Baku Selesai
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Penerimaan bahan baku telah dicatat oleh Admin.
                    </p>

                    <p class="mt-3 text-sm text-slate-300">
                        Dicatat oleh:
                        <span class="font-semibold text-white">
                            {{ $purchaseRequest->receivedBy?->name ?? 'Admin tidak ditemukan' }}
                        </span>
                    </p>

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        Stok bahan baku bertambah berdasarkan jumlah yang benar-benar diterima dan dicatat dalam sistem.
                    </p>
                </div>
            </div>

        </section>
    @endif

    {{-- FORM KEPUTUSAN OWNER --}}
    @if($status === 'pending')
        <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-800 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-white">Keputusan Pengajuan</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Periksa seluruh rincian sebelum memberikan keputusan.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('owner.purchase-requests.review', $purchaseRequest) }}"
                  method="POST"
                  class="space-y-5 p-5 sm:p-6">

                @csrf
                @method('PATCH')

                <div>
                    <label for="review_notes" class="mb-2 block text-sm font-semibold text-slate-200">
                        Catatan Pemeriksaan Owner
                    </label>

                    <textarea
                        id="review_notes"
                        name="review_notes"
                        rows="4"
                        maxlength="2000"
                        placeholder="Isi alasan jika menolak pengajuan. Catatan ketika menyetujui bersifat opsional."
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >{{ old('review_notes') }}</textarea>

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        Catatan wajib diisi jika memilih Tolak Pengajuan. Jika memilih Setujui Pengajuan, catatan boleh dikosongkan.
                    </p>

                    @error('review_notes')
                        <p class="mt-2 text-sm font-medium text-red-400">
                            {{ $message }}
                        </p>
                    @enderror

                    @error('status')
                        <p class="mt-2 text-sm font-medium text-red-400">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-4">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>

                        <div>
                            <p class="text-sm font-semibold text-amber-300">
                                Perhatian sebelum memberikan keputusan
                            </p>

                            <p class="mt-1 text-xs leading-relaxed text-slate-400">
                                Pastikan jumlah bahan baku, petugas pembeli, dan catatan pengajuan sudah sesuai. Keputusan persetujuan atau penolakan akan mengubah status pengajuan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-end">

                    <button
                        type="submit"
                        name="status"
                        value="rejected"
                        onclick="return confirm('Apakah Anda yakin ingin MENOLAK pengajuan ini? Pastikan alasan penolakan sudah diisi.')"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-500/30 bg-red-500/10 px-5 py-3 text-sm font-semibold text-red-300 transition hover:bg-red-500/20"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Tolak Pengajuan
                    </button>

                    <button
                        type="submit"
                        name="status"
                        value="approved"
                        onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI pengajuan ini?')"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-bold text-zinc-950 transition hover:bg-teal-400"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Setujui Pengajuan
                    </button>

                </div>
            </form>
        </section>
    @endif

    {{-- KEMBALI --}}
    <div class="flex justify-start">
        <a href="{{ route('owner.purchase-requests.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-400 transition hover:text-teal-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Daftar Pengajuan
        </a>
    </div>

</div>
@endsection
