@extends('layouts.app')

@section('title', 'Detail Transaksi Stok')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>

        <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">

            <a href="{{ route('dashboard') }}"
               class="transition hover:text-blue-600">
                Inventory
            </a>

            <span>/</span>

            <a href="{{ route('stock-transactions.index') }}"
               class="transition hover:text-blue-600">
                Transaksi Stok
            </a>

            <span>/</span>

            <span class="text-slate-500">
                Detail
            </span>

        </div>


        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Detail Transaksi
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi lengkap transaksi stok bahan baku.
                </p>

            </div>


            <a
                href="{{ route('stock-transactions.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
            >

                <svg class="h-5 w-5"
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

        </div>

    </div>


    {{-- DETAIL CARD --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- CARD HEADER --}}
        <div class="border-b border-slate-200 p-6 md:p-8">

            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">

                {{-- BAHAN BAKU --}}
                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Bahan Baku
                    </p>

                    <h2 class="mt-1 text-2xl font-bold text-slate-800">

                        {{ $stockTransaction->rawMaterial->name ?? '-' }}

                    </h2>

                    <p class="mt-1 text-sm text-slate-500">

                        Kode:
                        <span class="font-semibold text-slate-600">
                            {{ $stockTransaction->rawMaterial->code ?? '-' }}
                        </span>

                    </p>

                </div>


                {{-- JENIS TRANSAKSI --}}
                <div>

                    @if($stockTransaction->type === 'in')

                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2.5 text-sm font-bold text-emerald-700">

                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                            STOK MASUK

                        </span>

                    @else

                        <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2.5 text-sm font-bold text-red-700">

                            <span class="h-2 w-2 rounded-full bg-red-500"></span>

                            STOK KELUAR

                        </span>

                    @endif

                </div>

            </div>

        </div>


        {{-- INFORMATION --}}
        <div class="p-6 md:p-8">

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">


                {{-- JUMLAH --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <p class="text-sm font-medium text-slate-500">
                                Jumlah Transaksi
                            </p>


                            <p class="mt-2 text-3xl font-bold
                                {{ $stockTransaction->type === 'in'
                                    ? 'text-emerald-600'
                                    : 'text-red-600' }}">

                                {{ $stockTransaction->type === 'in' ? '+' : '-' }}

                                {{ number_format($stockTransaction->quantity, 2, ',', '.') }}

                            </p>


                            <p class="mt-1 text-sm text-slate-500">

                                {{ $stockTransaction->rawMaterial->unit ?? '-' }}

                            </p>

                        </div>


                        <div class="flex h-11 w-11 items-center justify-center rounded-xl
                            {{ $stockTransaction->type === 'in'
                                ? 'bg-emerald-100'
                                : 'bg-red-100' }}">

                            @if($stockTransaction->type === 'in')

                                <svg class="h-5 w-5 text-emerald-600"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 4v16m8-8H4"/>

                                </svg>

                            @else

                                <svg class="h-5 w-5 text-red-600"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M20 12H4"/>

                                </svg>

                            @endif

                        </div>

                    </div>

                </div>


                {{-- TANGGAL --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <p class="text-sm font-medium text-slate-500">
                                Tanggal Transaksi
                            </p>

                            <p class="mt-2 text-xl font-bold text-slate-800">

                                {{ $stockTransaction->transaction_date->format('d F Y') }}

                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Tanggal pencatatan transaksi
                            </p>

                        </div>


                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100">

                            <svg class="h-5 w-5 text-blue-600"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>

                            </svg>

                        </div>

                    </div>

                </div>


                {{-- STOK SAAT INI --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <p class="text-sm font-medium text-slate-500">
                                Stok Saat Ini
                            </p>

                            <p class="mt-2 text-2xl font-bold text-slate-800">

                                {{ number_format($stockTransaction->rawMaterial->stock ?? 0, 2, ',', '.') }}

                            </p>

                            <p class="mt-1 text-sm text-slate-500">

                                {{ $stockTransaction->rawMaterial->unit ?? '-' }}

                            </p>

                        </div>


                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100">

                            <svg class="h-5 w-5 text-amber-600"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M20 7h-9m9 5h-9m9 5h-9M5 7h.01M5 12h.01M5 17h.01"/>

                            </svg>

                        </div>

                    </div>

                </div>


                {{-- KETERANGAN --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <p class="text-sm font-medium text-slate-500">
                                Keterangan
                            </p>

                            <p class="mt-2 text-sm font-medium leading-6 text-slate-700">

                                {{ $stockTransaction->description ?: 'Tidak ada keterangan.' }}

                            </p>

                        </div>


                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-200">

                            <svg class="h-5 w-5 text-slate-600"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M8 10h8M8 14h5m5 7H6a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z"/>

                            </svg>

                        </div>

                    </div>

                </div>

            </div>


            {{-- RINGKASAN --}}
            <div class="mt-6 rounded-xl border border-blue-100 bg-blue-50 p-5">

                <div class="flex items-start gap-3">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100">

                        <svg class="h-5 w-5 text-blue-600"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"/>

                        </svg>

                    </div>


                    <div>

                        <p class="text-sm font-semibold text-blue-800">
                            Ringkasan Transaksi
                        </p>

                        <p class="mt-1 text-sm leading-6 text-blue-700">

                            Transaksi ini mencatat

                            <span class="font-bold">

                                {{ $stockTransaction->type === 'in' ? 'penambahan' : 'pengurangan' }}

                            </span>

                            stok bahan baku

                            <span class="font-bold">

                                {{ $stockTransaction->rawMaterial->name ?? '-' }}

                            </span>

                            sebesar

                            <span class="font-bold">

                                {{ number_format($stockTransaction->quantity, 2, ',', '.') }}
                                {{ $stockTransaction->rawMaterial->unit ?? '' }}

                            </span>.

                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- FOOTER ACTION --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-5 sm:flex-row sm:justify-end md:px-8">

            <a
                href="{{ route('stock-transactions.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100"
            >
                Kembali
            </a>


            <form
                action="{{ route('stock-transactions.destroy', $stockTransaction) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok bahan baku akan disesuaikan kembali.')"
            >

                @csrf
                @method('DELETE')


                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 hover:shadow-md sm:w-auto"
                >

                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v-1a2 2 0 00-2-2H6a2 2 0 00-2 2v1m14 0H5m5 4v4m4-4v4"/>

                    </svg>

                    Hapus Transaksi

                </button>

            </form>

        </div>

    </div>

</div>

@endsection