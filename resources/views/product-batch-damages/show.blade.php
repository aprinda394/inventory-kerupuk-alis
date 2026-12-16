@extends('layouts.app')

@section('title', 'Detail Kerusakan Produk Jadi')

@section('content')
<div class="min-h-screen bg-zinc-950 text-zinc-100 px-4 py-6 sm:px-6 lg:px-8">

    <div class="max-w-6xl mx-auto space-y-6">

        {{-- HEADER --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950 border border-zinc-800 p-6 sm:p-8">
            <div class="absolute -right-10 -top-10 w-48 h-48 bg-red-500/10 rounded-full blur-3xl"></div>

            <div class="relative z-10">
                <div class="flex flex-wrap items-center gap-2 text-xs text-zinc-400 mb-4">
                    <a href="{{ route('dashboard') }}" class="hover:text-white">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('product-batch-damages.index') }}" class="hover:text-white">Produk Rusak</a>
                    <span>/</span>
                    <span class="text-red-300">Detail Kerusakan</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-500/10 border border-red-500/20 text-red-300 text-xs font-semibold mb-3">
                            <span class="w-2 h-2 rounded-full bg-red-400"></span>
                            DETAIL PENCATATAN KERUSAKAN
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-bold text-white">
                            Detail Produk Rusak
                        </h1>

                        <p class="text-sm text-zinc-400 mt-2">
                            Informasi lengkap pencatatan kerusakan produk jadi.
                        </p>
                    </div>

                    <a href="{{ route('product-batch-damages.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-sm font-semibold text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        {{-- IDENTITAS KERUSAKAN --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="relative overflow-hidden rounded-xl bg-zinc-900 border border-zinc-800 p-5">
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-red-600 to-red-400"></div>
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                    Kode Kerusakan
                </p>
                <p class="text-lg font-bold text-red-300 mt-2 break-all">
                    {{ $damage->damage_code }}
                </p>
            </div>

            <div class="relative overflow-hidden rounded-xl bg-zinc-900 border border-zinc-800 p-5">
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-600 to-amber-400"></div>
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                    Jumlah Produk Rusak
                </p>
                <p class="text-2xl font-bold text-amber-300 mt-2">
                    {{ number_format((float) $damage->quantity, 2, ',', '.') }}
                    <span class="text-sm font-medium text-zinc-400">Kg</span>
                </p>
            </div>

            <div class="relative overflow-hidden rounded-xl bg-zinc-900 border border-zinc-800 p-5">
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-teal-600 to-teal-400"></div>
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                    Tanggal Kerusakan
                </p>
                <p class="text-lg font-bold text-teal-300 mt-2">
                    {{ $damage->damage_date?->format('d/m/Y') ?? '-' }}
                </p>
            </div>

        </div>

        {{-- INFORMASI PRODUK --}}
        <div class="rounded-2xl bg-zinc-900 border border-zinc-800 overflow-hidden">

            <div class="px-5 py-4 border-b border-zinc-800">
                <h2 class="text-base font-bold text-white">
                    Informasi Produk
                </h2>
                <p class="text-xs text-zinc-500 mt-1">
                    Identitas produk dan kelompok stok yang mengalami kerusakan.
                </p>
            </div>

            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-xs text-zinc-500 mb-1">Nama Produk</p>
                    <p class="text-sm font-semibold text-white">
                        {{ $damage->batch?->product?->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-zinc-500 mb-1">Kode Produk</p>
                    <p class="text-sm font-semibold text-zinc-200">
                        {{ $damage->batch?->product?->product_code ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-zinc-500 mb-1">Kode Batch</p>
                    <p class="text-sm font-semibold text-zinc-200">
                        {{ $damage->batch?->batch_code ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-zinc-500 mb-1">Jumlah Kerusakan</p>
                    <p class="text-sm font-semibold text-red-300">
                        {{ number_format((float) $damage->quantity, 2, ',', '.') }} Kg
                    </p>
                </div>

            </div>
        </div>

        {{-- INFORMASI SUMBER KERUSAKAN --}}
        <div class="rounded-2xl bg-zinc-900 border border-zinc-800 overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-800">
                <h2 class="text-base font-bold text-white">Sumber Kerusakan</h2>
                <p class="text-xs text-zinc-500 mt-1">Informasi asal pencatatan kerusakan produk.</p>
            </div>

            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <p class="text-xs text-zinc-500 mb-2">Jenis Pencatatan</p>
                    @if($damage->source === 'return')
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg border border-amber-500/20 bg-amber-500/10 text-xs font-semibold text-amber-300">
                            Pengembalian Distribusi
                        </span>
                    @elseif($damage->source === 'manual')
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg border border-teal-500/20 bg-teal-500/10 text-xs font-semibold text-teal-300">
                            Pencatatan Manual
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg border border-zinc-700 bg-zinc-800 text-xs font-semibold text-zinc-300">
                            Tidak diketahui
                        </span>
                    @endif
                </div>

                @if($damage->source === 'return')
                    <div>
                        <p class="text-xs text-zinc-500 mb-1">Kode Transaksi Distribusi</p>
                        <p class="text-sm font-semibold text-amber-300 break-all">
                            {{ $damage->returnedFromTransaction?->transaction_code ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500 mb-1">Tanggal Transaksi Distribusi</p>
                        <p class="text-sm font-semibold text-zinc-200">
                            {{ $damage->returnedFromTransaction?->transaction_date ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500 mb-1">Keterangan</p>
                        <p class="text-sm text-zinc-300">Produk dikembalikan dari transaksi distribusi dan dicatat sebagai kerusakan.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- INFORMASI KERUSAKAN --}}
        <div class="rounded-2xl bg-zinc-900 border border-zinc-800 overflow-hidden">

            <div class="px-5 py-4 border-b border-zinc-800">
                <h2 class="text-base font-bold text-white">
                    Informasi Kerusakan
                </h2>
                <p class="text-xs text-zinc-500 mt-1">
                    Alasan dan keterangan mengenai kerusakan produk.
                </p>
            </div>

            <div class="p-5 space-y-5">

                <div>
                    <p class="text-xs text-zinc-500 mb-2">Alasan Kerusakan</p>

                    @php
                        $reasonColors = [
                            'stale' => 'bg-amber-500/10 text-amber-300 border-amber-500/20',
                            'moldy' => 'bg-red-500/10 text-red-300 border-red-500/20',
                            'damaged_packaging' => 'bg-orange-500/10 text-orange-300 border-orange-500/20',
                            'unfit_for_sale' => 'bg-rose-500/10 text-rose-300 border-rose-500/20',
                            'other' => 'bg-zinc-700/50 text-zinc-300 border-zinc-600',
                        ];

                        $reasonClass = $reasonColors[$damage->reason] ?? $reasonColors['other'];
                    @endphp

                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg border text-xs font-semibold {{ $reasonClass }}">
                        {{ $damage->reason_label ?? ucfirst(str_replace('_', ' ', $damage->reason)) }}
                    </span>
                </div>

                <div>
                    <p class="text-xs text-zinc-500 mb-2">Deskripsi Kerusakan</p>

                    <div class="rounded-xl bg-zinc-950 border border-zinc-800 p-4">
                        <p class="text-sm text-zinc-300 leading-relaxed whitespace-pre-line">
                            {{ $damage->description ?: 'Tidak ada deskripsi tambahan.' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>

        {{-- INFORMASI PENCATATAN --}}
        <div class="rounded-2xl bg-zinc-900 border border-zinc-800 overflow-hidden">

            <div class="px-5 py-4 border-b border-zinc-800">
                <h2 class="text-base font-bold text-white">
                    Informasi Pencatatan
                </h2>
                <p class="text-xs text-zinc-500 mt-1">
                    Informasi pengguna yang melakukan pencatatan kerusakan.
                </p>
            </div>

            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-xs text-zinc-500 mb-1">Dicatat Oleh</p>
                    <p class="text-sm font-semibold text-white">
                        {{ $damage->user?->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-zinc-500 mb-1">Tanggal Pencatatan</p>
                    <p class="text-sm font-semibold text-zinc-200">
                        {{ $damage->created_at?->format('d/m/Y H:i') ?? '-' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- PERINGATAN STOK --}}
        <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-5">
            <div class="flex gap-3">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-amber-300">
                        Informasi Pengurangan Stok
                    </h3>
                    @if($damage->source === 'return')
                        <p class="text-xs text-zinc-400 leading-relaxed mt-1">
                            Produk ini berasal dari pengembalian transaksi distribusi dan telah dicatat sebagai produk rusak.
                            Produk tidak ditambahkan kembali ke persediaan produk layak jual karena stok telah dikurangi
                            ketika transaksi distribusi dilakukan. Pencatatan ini tidak boleh mengurangi stok untuk kedua kalinya.
                        </p>
                    @else
                        <p class="text-xs text-zinc-400 leading-relaxed mt-1">
                            Pencatatan kerusakan manual ini mengurangi jumlah stok pada batch terkait dan total persediaan produk jadi.
                            Data kerusakan disimpan sebagai catatan agar pengurangan stok dapat ditelusuri.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="text-center text-xs text-zinc-600 py-2">
            Detail Kerusakan Produk Jadi
        </div>

    </div>
</div>
@endsection
