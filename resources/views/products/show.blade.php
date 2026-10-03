@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')

<div class="mx-auto max-w-5xl space-y-6">

    {{-- BREADCRUMB & HEADER --}}
    <div>
        <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
            <a href="{{ route('dashboard') }}" class="transition hover:text-blue-600">
                Inventory
            </a>

            <span>/</span>

            <a href="{{ route('products.index') }}" class="transition hover:text-blue-600">
                Produk
            </a>

            <span>/</span>

            <span class="text-slate-500">Detail</span>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    {{ $product->name }}
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Detail informasi dan stok produk.
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">

                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">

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

                <a href="{{ route('products.edit', $product) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">

                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>

                    </svg>

                    Edit Produk
                </a>

            </div>

        </div>
    </div>


    {{-- INFORMASI PRODUK --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- DATA PRODUK --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">

                <div class="flex items-start gap-3">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100">

                        <svg class="h-5 w-5 text-blue-600"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>

                        </svg>

                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Informasi Produk
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Data utama produk yang tersimpan dalam sistem.
                        </p>
                    </div>

                </div>

            </div>


            <div class="divide-y divide-slate-100 px-6">

                {{-- KODE --}}
                <div class="py-4">

                    <p class="text-sm text-slate-500">
                        Kode Produk
                    </p>

                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $product->code }}
                    </p>

                </div>


                {{-- NAMA --}}
                <div class="py-4">

                    <p class="text-sm text-slate-500">
                        Nama Produk
                    </p>

                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $product->name }}
                    </p>

                </div>


                {{-- SATUAN --}}
                <div class="py-4">

                    <p class="text-sm text-slate-500">
                        Satuan
                    </p>

                    <span class="mt-1 inline-flex rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-semibold text-slate-700">
                        {{ strtoupper($product->unit) }}
                    </span>

                </div>

            </div>

        </div>


        {{-- INFORMASI STOK --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">

                <div class="flex items-start gap-3">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100">

                        <svg class="h-5 w-5 text-emerald-600"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>

                        </svg>

                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Informasi Stok
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Jumlah stok produk yang tersedia saat ini.
                        </p>
                    </div>

                </div>

            </div>


            <div class="p-6">

                <div class="rounded-2xl bg-emerald-50 p-8 text-center">

                    <p class="text-sm font-medium text-emerald-700">
                        Stok Produk Saat Ini
                    </p>

                    <p class="mt-3 text-4xl font-bold text-emerald-700">
                        {{ number_format($product->stock, 2, ',', '.') }}
                    </p>

                    <p class="mt-2 text-sm text-emerald-600">
                        {{ $product->unit }}
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- STATUS PRODUK --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-lg font-bold text-slate-800">
                    Status Produk
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Kondisi ketersediaan stok produk saat ini.
                </p>

            </div>


            @if($product->stock > 0)

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-700">

                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                    Tersedia

                </span>

            @else

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">

                    <span class="h-2 w-2 rounded-full bg-red-500"></span>

                    Stok Kosong

                </span>

            @endif

        </div>

    </div>


    {{-- AKSI PRODUK --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">

            <h2 class="text-lg font-bold text-slate-800">
                Aksi Produk
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Kelola data produk melalui tindakan berikut.
            </p>

        </div>


        <div class="flex flex-col gap-3 p-6 sm:flex-row">

            {{-- EDIT --}}
            <a href="{{ route('products.edit', $product) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">

                <svg class="h-5 w-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>

                </svg>

                Edit Produk

            </a>


            {{-- HAPUS --}}
            <form action="{{ route('products.destroy', $product) }}"
                  method="POST"
                  onsubmit="return confirm('Apakah produk ini benar-benar ingin dihapus?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 hover:shadow-md sm:w-auto">

                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>

                    </svg>

                    Hapus Produk

                </button>

            </form>

        </div>

    </div>

</div>

@endsection