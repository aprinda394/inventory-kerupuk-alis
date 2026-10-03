@extends('layouts.app')

@section('title', $rawMaterial->name . ' - Bahan Baku')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>

        <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">

            <a href="{{ route('dashboard') }}"
               class="hover:text-blue-600">
                Inventory
            </a>

            <span>/</span>

            <a href="{{ route('raw-materials.index') }}"
               class="hover:text-blue-600">
                Bahan Baku
            </a>

            <span>/</span>

            <span class="text-slate-500">
                Detail
            </span>

        </div>


        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Detail Bahan Baku
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi dan riwayat stok bahan baku.
                </p>

            </div>


            <div class="flex flex-wrap items-center gap-3">

                <a href="{{ route('raw-materials.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M15 19l-7-7 7-7"/>

                    </svg>

                    Kembali

                </a>


                <a href="{{ route('raw-materials.edit', $rawMaterial) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>

                    </svg>

                    Edit Data

                </a>

            </div>

        </div>

    </div>


    {{-- DETAIL CARD --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- BLUE HEADER --}}
        <div class="bg-blue-600 px-6 py-7 text-white">

            <p class="text-sm font-medium text-blue-100">
                Bahan Baku
            </p>

            <div class="mt-2 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">

                <div>

                    <h2 class="text-2xl font-bold">
                        {{ $rawMaterial->name }}
                    </h2>

                    <p class="mt-1 text-sm text-blue-100">
                        Kode: {{ $rawMaterial->code }}
                    </p>

                </div>


                <div class="rounded-lg bg-white/10 px-3 py-2 text-sm font-medium">
                    {{ $rawMaterial->unit }}
                </div>

            </div>

        </div>


        {{-- INFORMATION --}}
        <div class="p-6">

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                {{-- KODE --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <p class="text-sm font-medium text-slate-500">
                        Kode
                    </p>

                    <p class="mt-2 text-xl font-bold text-slate-800">
                        {{ $rawMaterial->code }}
                    </p>

                </div>


                {{-- NAMA --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <p class="text-sm font-medium text-slate-500">
                        Nama
                    </p>

                    <p class="mt-2 text-xl font-bold text-slate-800">
                        {{ $rawMaterial->name }}
                    </p>

                </div>


                {{-- STOK --}}
                <div class="rounded-xl border border-blue-100 bg-blue-50 p-5">

                    <p class="text-sm font-medium text-slate-500">
                        Stok Saat Ini
                    </p>

                    <p class="mt-2 text-2xl font-bold text-blue-600">

                        {{ number_format($rawMaterial->stock, 2, ',', '.') }}

                    </p>

                    <p class="mt-1 text-xs font-medium text-slate-500">
                        {{ $rawMaterial->unit }}
                    </p>

                </div>


                {{-- MINIMUM --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <p class="text-sm font-medium text-slate-500">
                        Stok Minimum
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-700">

                        {{ number_format($rawMaterial->minimum_stock, 2, ',', '.') }}

                    </p>

                    <p class="mt-1 text-xs font-medium text-slate-500">
                        {{ $rawMaterial->unit }}
                    </p>

                </div>

            </div>


            {{-- STATUS --}}
            <div class="mt-6">

                @if($rawMaterial->stock <= $rawMaterial->minimum_stock)

                    <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-100">

                            <svg class="h-5 w-5 text-amber-600"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 9v2m0 4h.01M10.29 3.86l-8.82 15a1 1 0 001.72 1.04L12 4.9l8.81 15a1 1 0 001.72 1.04l-8.82-15a2 2 0 00-3.42 0z"/>

                            </svg>

                        </div>


                        <div>

                            <p class="font-semibold text-amber-700">
                                Stok Menipis
                            </p>

                            <p class="mt-1 text-sm text-amber-600">
                                Stok bahan baku sudah berada pada atau di bawah batas minimum.
                            </p>

                        </div>

                    </div>

                @else

                    <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-100">

                            <svg class="h-5 w-5 text-emerald-600"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5 13l4 4L19 7"/>

                            </svg>

                        </div>


                        <div>

                            <p class="font-semibold text-emerald-700">
                                Stok Tersedia
                            </p>

                            <p class="mt-1 text-sm text-emerald-600">
                                Jumlah stok masih berada di atas batas minimum.
                            </p>

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- RIWAYAT TRANSAKSI --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- HEADER --}}
        <div class="border-b border-slate-200 p-5">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <h2 class="font-semibold text-slate-800">
                        Riwayat Transaksi Stok
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Daftar transaksi stok untuk bahan baku {{ $rawMaterial->name }}.
                    </p>

                </div>


                <a href="{{ route('stock-transactions.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 4v16m8-8H4"/>

                    </svg>

                    Tambah Transaksi

                </a>

            </div>

        </div>


        {{-- TRANSACTIONS --}}
        @if($rawMaterial->stockTransactions->count() > 0)

            <div class="overflow-x-auto">

                <table class="w-full min-w-[800px]">

                    <thead class="border-b border-slate-200 bg-slate-50">

                        <tr>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                No
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Tanggal
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Jenis
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Jumlah
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Keterangan
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @foreach($rawMaterial->stockTransactions as $transaction)

                            <tr class="transition hover:bg-slate-50">

                                {{-- NO --}}
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $loop->iteration }}
                                </td>


                                {{-- TANGGAL --}}
                                <td class="px-6 py-4 text-sm text-slate-700">

                                    {{ $transaction->transaction_date->format('d/m/Y') }}

                                </td>


                                {{-- JENIS --}}
                                <td class="px-6 py-4">

                                    @if($transaction->type === 'in')

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">

                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                            Stok Masuk

                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">

                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>

                                            Stok Keluar

                                        </span>

                                    @endif

                                </td>


                                {{-- JUMLAH --}}
                                <td class="px-6 py-4 text-right">

                                    @if($transaction->type === 'in')

                                        <span class="font-semibold text-emerald-600">
                                            +{{ number_format($transaction->quantity, 2, ',', '.') }}
                                        </span>

                                    @else

                                        <span class="font-semibold text-red-600">
                                            -{{ number_format($transaction->quantity, 2, ',', '.') }}
                                        </span>

                                    @endif

                                    <span class="ml-1 text-xs text-slate-400">
                                        {{ $rawMaterial->unit }}
                                    </span>

                                </td>


                                {{-- KETERANGAN --}}
                                <td class="px-6 py-4 text-sm text-slate-600">

                                    {{ $transaction->description ?: '-' }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            {{-- EMPTY --}}
            <div class="px-6 py-14 text-center">

                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">

                    <svg class="h-8 w-8 text-slate-400"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>

                    </svg>

                </div>


                <h3 class="font-semibold text-slate-800">
                    Belum Ada Transaksi
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Belum terdapat transaksi stok untuk bahan baku ini.
                </p>


                <a href="{{ route('stock-transactions.create') }}"
                   class="mt-4 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 4v16m8-8H4"/>

                    </svg>

                    Tambah Transaksi

                </a>

            </div>

        @endif

    </div>


    {{-- RINGKASAN TRANSAKSI --}}
    @php

        $totalIn = $rawMaterial->stockTransactions
            ->where('type', 'in')
            ->sum('quantity');

        $totalOut = $rawMaterial->stockTransactions
            ->where('type', 'out')
            ->sum('quantity');

        $totalTransactions = $rawMaterial->stockTransactions->count();

    @endphp


    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        {{-- TOTAL TRANSAKSI --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Transaksi
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $totalTransactions }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Seluruh transaksi stok
                    </p>

                </div>


                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100">

                    <svg class="h-5 w-5 text-slate-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 5a3 3 0 016 0v1H9V5z"/>

                    </svg>

                </div>

            </div>

        </div>


        {{-- TOTAL MASUK --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Stok Masuk
                    </p>

                    <p class="mt-2 text-3xl font-bold text-emerald-600">
                        +{{ number_format($totalIn, 2, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        {{ $rawMaterial->unit }}
                    </p>

                </div>


                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50">

                    <svg class="h-5 w-5 text-emerald-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 4v16m8-8H4"/>

                    </svg>

                </div>

            </div>

        </div>


        {{-- TOTAL KELUAR --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Stok Keluar
                    </p>

                    <p class="mt-2 text-3xl font-bold text-red-600">
                        -{{ number_format($totalOut, 2, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        {{ $rawMaterial->unit }}
                    </p>

                </div>


                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50">

                    <svg class="h-5 w-5 text-red-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M20 12H4"/>

                    </svg>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection