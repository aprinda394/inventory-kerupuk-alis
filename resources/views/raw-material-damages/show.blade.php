@extends('layouts.app')

@section('title', 'Detail Kerusakan Bahan Baku')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('raw-materials.index') }}" class="hover:text-teal-400">Persediaan Bahan Baku</a>
                <span>/</span>
                <a href="{{ route('raw-material-batch-damages.index') }}" class="hover:text-teal-400">Daftar Kerusakan</a>
                <span>/</span>
                <span class="text-teal-400">Detail</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-300">
                        <span class="h-2 w-2 rounded-full bg-red-400"></span>
                        CATATAN KERUSAKAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Detail Kerusakan Bahan Baku
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Informasi lengkap mengenai bahan baku yang mengalami kerusakan.
                    </p>
                </div>

                <a href="{{ route('raw-material-batch-damages.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                    <span>←</span>
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- KODE KERUSAKAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-400">Kode Catatan Kerusakan</p>
                <h2 class="mt-2 text-xl font-bold text-white">
                    {{ $rawMaterialBatchDamage->damage_code }}
                </h2>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-red-500/20 bg-red-500/10 px-4 py-2 text-xs font-semibold text-red-300">
                <span class="h-2 w-2 rounded-full bg-red-400"></span>
                Stok Telah Dikurangi
            </span>
        </div>
    </section>

    {{-- INFORMASI UTAMA --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Informasi Kerusakan</h2>
            <p class="mt-1 text-sm text-slate-400">
                Rincian bahan baku dan jumlah yang mengalami kerusakan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-xs font-medium text-slate-500">Nama Bahan Baku</p>
                <p class="mt-3 text-lg font-bold text-white">
                    {{ $rawMaterialBatchDamage->batch?->rawMaterial?->name ?? 'Bahan baku tidak ditemukan' }}
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    Kode: {{ $rawMaterialBatchDamage->batch?->rawMaterial?->code ?? '-' }}
                </p>
            </div>

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-xs font-medium text-slate-500">Kelompok Stok</p>
                <p class="mt-3 text-lg font-bold text-white">
                    {{ $rawMaterialBatchDamage->batch?->batch_code ?? '-' }}
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    Kelompok stok bahan baku yang terdampak
                </p>
            </div>

            <div class="rounded-2xl border border-red-500/20 bg-zinc-900 p-5">
                <p class="text-xs font-medium text-slate-500">Jumlah Bahan Rusak</p>
                <p class="mt-3 text-2xl font-bold text-red-400">
                    -{{ number_format((float) $rawMaterialBatchDamage->quantity, 2, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $rawMaterialBatchDamage->batch?->rawMaterial?->unit ?? '' }}
                </p>
            </div>

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-xs font-medium text-slate-500">Alasan Kerusakan</p>
                <p class="mt-3 font-semibold text-amber-300">
                    {{ $rawMaterialBatchDamage->reason_label }}
                </p>
            </div>

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-xs font-medium text-slate-500">Tanggal Kerusakan</p>
                <p class="mt-3 font-semibold text-white">
                    {{ $rawMaterialBatchDamage->damage_date?->format('d/m/Y') ?? '-' }}
                </p>
            </div>

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-xs font-medium text-slate-500">Dicatat Oleh</p>
                <p class="mt-3 font-semibold text-white">
                    {{ $rawMaterialBatchDamage->user?->name ?? 'Tidak diketahui' }}
                </p>
            </div>

        </div>
    </section>

    {{-- KETERANGAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 sm:p-6">
        <h2 class="font-bold text-white">Keterangan Kerusakan</h2>

        <div class="mt-4 rounded-xl border border-zinc-800 bg-zinc-950 p-4">
            <p class="whitespace-pre-line text-sm leading-relaxed text-slate-300">
                {{ $rawMaterialBatchDamage->description ?: 'Tidak ada keterangan tambahan.' }}
            </p>
        </div>
    </section>

    {{-- INFORMASI TRANSAKSI --}}
    <section class="rounded-2xl border border-teal-500/20 bg-zinc-900 p-5 sm:p-6">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <h2 class="font-bold text-white">Riwayat Pengurangan Stok</h2>

                <p class="mt-1 text-sm leading-relaxed text-slate-400">
                    Pencatatan kerusakan ini terhubung dengan transaksi stok keluar. Pengurangan stok kelompok stok dan total persediaan dilakukan otomatis ketika kerusakan dicatat.
                </p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-500">ID Transaksi Stok</p>
                        <p class="mt-1 font-semibold text-teal-300">
                            {{ $rawMaterialBatchDamage->stock_transaction_id ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Jenis Transaksi</p>
                        <p class="mt-1 font-semibold text-red-300">
                            Pengeluaran Stok
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- WAKTU PENCATATAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
        <h2 class="font-semibold text-white">Informasi Pencatatan</h2>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <p class="text-xs text-slate-500">Dibuat Pada</p>
                <p class="mt-1 text-sm font-medium text-slate-300">
                    {{ $rawMaterialBatchDamage->created_at?->format('d/m/Y H:i') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Terakhir Diperbarui</p>
                <p class="mt-1 text-sm font-medium text-slate-300">
                    {{ $rawMaterialBatchDamage->updated_at?->format('d/m/Y H:i') ?? '-' }}
                </p>
            </div>
        </div>
    </section>

</div>
@endsection
