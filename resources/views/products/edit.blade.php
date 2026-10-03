@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">

    {{-- BREADCRUMB & HEADER --}}
    <div>

        <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">

            <a href="{{ route('dashboard') }}"
               class="transition hover:text-blue-600">
                Inventory
            </a>

            <span>/</span>

            <a href="{{ route('products.index') }}"
               class="transition hover:text-blue-600">
                Produk
            </a>

            <span>/</span>

            <span class="text-slate-500">
                Edit
            </span>

        </div>


        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Edit Produk
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Perbarui informasi produk yang sudah terdaftar.
                </p>

            </div>


            <a href="{{ route('products.show', $product) }}"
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

                Kembali ke Detail

            </a>

        </div>

    </div>


    {{-- ERROR VALIDATION --}}
    @if($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

            <div class="flex items-start gap-3">

                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 9v4m0 4h.01M10.29 3.86l-7.82 13.5A2 2 0 004.2 20h15.6a2 2 0 001.73-2.64l-7.82-13.5a2 2 0 00-3.42 0z"/>

                </svg>


                <div>

                    <p class="font-semibold">
                        Data belum dapat diperbarui.
                    </p>

                    <ul class="mt-2 list-disc space-y-1 pl-5">

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- FORM --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- FORM HEADER --}}
        <div class="border-b border-slate-200 px-6 py-5 md:px-8">

            <div class="flex items-start gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100">

                    <svg class="h-5 w-5 text-blue-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>

                    </svg>

                </div>


                <div>

                    <h2 class="text-lg font-bold text-slate-800">
                        Informasi Produk
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Periksa kembali data sebelum menyimpan perubahan.
                    </p>

                </div>

            </div>

        </div>


        {{-- FORM --}}
        <form action="{{ route('products.update', $product) }}"
              method="POST"
              class="p-6 md:p-8">

            @csrf

            @method('PUT')


            {{-- KODE PRODUK --}}
            <div class="mb-6">

                <label for="code"
                       class="mb-2 block text-sm font-semibold text-slate-700">

                    Kode Produk
                    <span class="text-red-500">*</span>

                </label>


                <input type="text"
                       id="code"
                       name="code"
                       value="{{ old('code', $product->code) }}"
                       maxlength="50"
                       autocomplete="off"
                       class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>


                <p class="mt-1.5 text-xs text-slate-400">
                    Kode produk harus unik dan digunakan sebagai identitas produk.
                </p>


                @error('code')

                    <p class="mt-1.5 text-sm text-red-600">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- NAMA PRODUK --}}
            <div class="mb-6">

                <label for="name"
                       class="mb-2 block text-sm font-semibold text-slate-700">

                    Nama Produk
                    <span class="text-red-500">*</span>

                </label>


                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $product->name) }}"
                       maxlength="150"
                       autocomplete="off"
                       class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>


                @error('name')

                    <p class="mt-1.5 text-sm text-red-600">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- SATUAN --}}
            <div class="mb-6">

                <label for="unit"
                       class="mb-2 block text-sm font-semibold text-slate-700">

                    Satuan
                    <span class="text-red-500">*</span>

                </label>


                <select id="unit"
                        name="unit"
                        class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500"
                        required>

                    <option value="">
                        -- Pilih Satuan --
                    </option>

                    <option value="pcs"
                        {{ old('unit', $product->unit) === 'pcs' ? 'selected' : '' }}>
                        Pcs
                    </option>

                    <option value="kg"
                        {{ old('unit', $product->unit) === 'kg' ? 'selected' : '' }}>
                        Kg
                    </option>

                    <option value="pack"
                        {{ old('unit', $product->unit) === 'pack' ? 'selected' : '' }}>
                        Pack
                    </option>

                    <option value="dus"
                        {{ old('unit', $product->unit) === 'dus' ? 'selected' : '' }}>
                        Dus
                    </option>

                </select>


                @error('unit')

                    <p class="mt-1.5 text-sm text-red-600">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- STOK --}}
            <div class="mb-8">

                <label for="stock"
                       class="mb-2 block text-sm font-semibold text-slate-700">

                    Stok Produk
                    <span class="text-red-500">*</span>

                </label>


                <input type="number"
                       id="stock"
                       name="stock"
                       value="{{ old('stock', $product->stock) }}"
                       min="0"
                       step="0.01"
                       class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>


                <p class="mt-1.5 text-xs text-slate-400">
                    Stok tidak boleh bernilai negatif.
                </p>


                @error('stock')

                    <p class="mt-1.5 text-sm text-red-600">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- BUTTON --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('products.show', $product) }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">

                    Batal

                </a>


                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">

                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 13l4 4L19 7"/>

                    </svg>

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection