@extends('layouts.app')

@section('title', 'Riwayat Stok Bahan Baku')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <span class="text-teal-400">Riwayat Stok Bahan Baku</span>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                MONITORING PERSEDIAAN
            </span>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Riwayat Stok Bahan Baku
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                Pantau seluruh perubahan stok masuk dan stok keluar bahan baku beserta rincian transaksinya.
            </p>
        </div>
    </section>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4">
            <p class="text-sm font-semibold text-emerald-400">Berhasil</p>
            <p class="mt-1 text-sm text-emerald-300">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4">
            <p class="text-sm font-semibold text-red-400">Terjadi Kesalahan</p>
            <p class="mt-1 text-sm text-red-300">{{ session('error') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4">
            <p class="text-sm font-semibold text-red-400">Terdapat Kesalahan</p>
            <ul class="mt-2 list-inside list-disc text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Transaksi</h2>
            <p class="mt-1 text-sm text-slate-400">
                Gambaran keseluruhan pergerakan stok bahan baku.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            {{-- TOTAL TRANSAKSI --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:border-teal-500/30">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-teal-500/5"></div>

                <div class="relative flex min-h-[125px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            Total Transaksi
                        </p>

                        <p class="mt-4 text-3xl font-bold tracking-tight text-white">
                            {{ number_format($totalTransactions, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-teal-400">
                            Seluruh transaksi stok
                        </p>
                    </div>

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>

            {{-- TOTAL STOK MASUK --}}
            <div class="group relative overflow-hidden rounded-2xl border border-emerald-500/20 bg-zinc-900 p-5 transition hover:border-emerald-500/40">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-emerald-500/5"></div>

                <div class="relative flex min-h-[125px] items-start justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-400">
                            Total Stok Masuk
                        </p>

                        @php
                            $incomingMovements = $movementByUnit->where('type', 'in');
                        @endphp

                        @forelse($incomingMovements as $movement)
                            <div class="mt-3 flex items-center justify-between gap-3 border-b border-zinc-800 pb-2 last:border-0 last:pb-0">
                                <span class="text-xs text-slate-500">
                                    {{ $movement->unit ?: 'Tanpa satuan' }}
                                </span>

                                <span class="text-sm font-bold tabular-nums text-emerald-400">
                                    +{{ number_format((float) $movement->total_quantity, 2, ',', '.') }}
                                    {{ $movement->unit }}
                                </span>
                            </div>
                        @empty
                            <p class="mt-4 text-sm text-slate-500">
                                Belum ada transaksi masuk.
                            </p>
                        @endforelse
                    </div>

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-emerald-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M12 19V5m-7 7 7-7 7 7"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-500 to-transparent"></div>
            </div>

            {{-- TOTAL STOK KELUAR --}}
            <div class="group relative overflow-hidden rounded-2xl border border-red-500/20 bg-zinc-900 p-5 transition hover:border-red-500/40">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-red-500/5"></div>

                <div class="relative flex min-h-[125px] items-start justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-400">
                            Total Stok Keluar
                        </p>

                        @php
                            $outgoingMovements = $movementByUnit->where('type', 'out');
                        @endphp

                        @forelse($outgoingMovements as $movement)
                            <div class="mt-3 flex items-center justify-between gap-3 border-b border-zinc-800 pb-2 last:border-0 last:pb-0">
                                <span class="text-xs text-slate-500">
                                    {{ $movement->unit ?: 'Tanpa satuan' }}
                                </span>

                                <span class="text-sm font-bold tabular-nums text-red-400">
                                    -{{ number_format((float) $movement->total_quantity, 2, ',', '.') }}
                                    {{ $movement->unit }}
                                </span>
                            </div>
                        @empty
                            <p class="mt-4 text-sm text-slate-500">
                                Belum ada transaksi keluar.
                            </p>
                        @endforelse
                    </div>

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-red-500/20 bg-red-500/10 text-red-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M12 5v14m7-7-7 7-7-7"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-red-500 to-transparent"></div>
            </div>

        </div>
    </section>

    {{-- FILTER --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 px-5 py-4">
            <h2 class="text-base font-bold text-white">
                Filter Riwayat Stok
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Cari transaksi berdasarkan kode, bahan baku, keterangan, atau jenis transaksi.
            </p>
        </div>

        <form method="GET"
              action="{{ route('stock-transactions.index') }}"
              class="p-5">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                {{-- PENCARIAN --}}
                <div class="md:col-span-2">
                    <label for="search" class="mb-2 block text-xs font-semibold text-slate-400">
                        Cari Transaksi
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ $search }}"
                        placeholder="Kode transaksi, nama bahan, atau keterangan..."
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-slate-200 placeholder:text-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

                {{-- JENIS TRANSAKSI --}}
                <div>
                    <label for="type" class="mb-2 block text-xs font-semibold text-slate-400">
                        Jenis Transaksi
                    </label>

                    <select
                        name="type"
                        id="type"
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-slate-200 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                        <option value="">Semua Transaksi</option>
                        <option value="in" {{ $type === 'in' ? 'selected' : '' }}>
                            Stok Masuk
                        </option>
                        <option value="out" {{ $type === 'out' ? 'selected' : '' }}>
                            Stok Keluar
                        </option>
                    </select>
                </div>

                {{-- TOMBOL --}}
                <div class="flex items-end gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg bg-teal-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0z"/>
                        </svg>
                        Cari
                    </button>

                    <a
                        href="{{ route('stock-transactions.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-zinc-700"
                    >
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </section>

    {{-- TABEL --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        {{-- HEADER TABEL --}}
        <div class="flex flex-col gap-2 border-b border-zinc-800 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-white">
                    Daftar Riwayat Stok Bahan Baku
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Arsip seluruh perubahan stok bahan baku.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-1.5 text-xs text-slate-400">
                {{ $transactions->total() }} transaksi
            </span>
        </div>

        {{-- ISI TABEL --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-sm">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No.</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode Transaksi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Bahan Baku</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Keterangan</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($transactions as $transaction)

                        <tr class="transition hover:bg-zinc-800/30">

                            {{-- NOMOR --}}
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-500">
                                {{ $transactions->firstItem() + $loop->index }}
                            </td>

                            {{-- KODE TRANSAKSI --}}
                            <td class="whitespace-nowrap px-4 py-3">
                                @if($transaction->transaction_code)
                                    <span class="inline-flex rounded-md border px-2.5 py-1 text-xs font-semibold
                                        {{ $transaction->type === 'in'
                                            ? 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300'
                                            : 'border-red-500/20 bg-red-500/10 text-red-300' }}">
                                        {{ $transaction->transaction_code }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-500">
                                        Belum tersedia
                                    </span>
                                @endif
                            </td>

                            {{-- TANGGAL --}}
                            <td class="whitespace-nowrap px-4 py-3">
                                <p class="text-sm text-slate-300">
                                    {{ $transaction->transaction_date?->format('d/m/Y') ?? '-' }}
                                </p>
                            </td>

                            {{-- BAHAN BAKU --}}
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-200">
                                    {{ $transaction->rawMaterial?->name ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $transaction->rawMaterial?->code ?? '-' }}
                                </p>
                            </td>

                            {{-- JENIS --}}
                            <td class="whitespace-nowrap px-4 py-3 text-center">
                                @if($transaction->type === 'in')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2.5 py-1 text-xs font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-2.5 py-1 text-xs font-semibold text-red-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                        Keluar
                                    </span>
                                @endif
                            </td>

                            {{-- JUMLAH --}}
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                @if($transaction->type === 'in')
                                    <span class="font-semibold tabular-nums text-emerald-400">
                                        +{{ number_format((float) $transaction->quantity, 2, ',', '.') }}
                                    </span>
                                @else
                                    <span class="font-semibold tabular-nums text-red-400">
                                        -{{ number_format((float) $transaction->quantity, 2, ',', '.') }}
                                    </span>
                                @endif

                                <span class="ml-1 text-xs text-slate-500">
                                    {{ $transaction->rawMaterial?->unit ?? '-' }}
                                </span>
                            </td>

                            {{-- KETERANGAN --}}
                            <td class="max-w-xs px-4 py-3">
                                <p class="line-clamp-2 text-sm leading-relaxed text-slate-400"
                                   title="{{ $transaction->description }}">
                                    {{ $transaction->description ?: '-' }}
                                </p>
                            </td>

                            {{-- AKSI --}}
                            <td class="whitespace-nowrap px-4 py-3 text-center">
                                <a
                                    href="{{ route('stock-transactions.show', $transaction) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-teal-500/30 bg-teal-500/10 px-3 py-2 text-xs font-semibold text-teal-300 transition hover:border-teal-500/50 hover:bg-teal-500/20 hover:text-teal-200"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268-2.943 9.542-7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7Z"/>
                                    </svg>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-4 py-16 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-950">
                                    <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6l5 5v11a2 2 0 0 1-2 2Z"/>
                                    </svg>
                                </div>

                                <h3 class="mt-4 text-sm font-semibold text-white">
                                    Belum Ada Riwayat Stok
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Belum terdapat transaksi yang sesuai dengan pencarian atau filter.
                                </p>

                                @if($search || $type)
                                    <a href="{{ route('stock-transactions.index') }}"
                                       class="mt-4 inline-flex rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-xs font-semibold text-slate-300 transition hover:border-teal-500/40 hover:text-teal-300">
                                        Reset Filter
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($transactions->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4">
                {{ $transactions->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
