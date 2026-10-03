@extends('layouts.app')

@section('title', 'Edit Bahan Baku')

@section('content')

<div class="mx-auto max-w-4xl">

    {{-- HEADER --}}
    <div class="mb-6">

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
                Edit
            </span>

        </div>


        <div class="flex items-start gap-3">

            <a href="{{ route('raw-materials.index') }}"
               class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:bg-slate-50 hover:text-slate-700"
               title="Kembali">

                <svg class="h-5 w-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 19l-7-7 7-7"/>

                </svg>

            </a>


            <div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Edit Bahan Baku
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Perbarui informasi bahan baku yang tersimpan dalam sistem.
                </p>

            </div>

        </div>

    </div>


    {{-- ERROR VALIDATION --}}
    @if($errors->any())

        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">

            <div class="flex items-start gap-3">

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-100">

                    <svg class="h-5 w-5 text-red-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>

                    </svg>

                </div>


                <div>

                    <p class="font-semibold text-red-700">
                        Terdapat kesalahan pada data.
                    </p>

                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-600">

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


    {{-- FORM CARD --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- CARD HEADER --}}
        <div class="border-b border-slate-200 px-6 py-5">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50">

                    <svg class="h-5 w-5 text-blue-600"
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

                </div>


                <div>

                    <h2 class="font-semibold text-slate-800">
                        Informasi Bahan Baku
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Perbarui informasi bahan baku sesuai kondisi inventory saat ini.
                    </p>

                </div>

            </div>

        </div>


        {{-- FORM --}}
        <form action="{{ route('raw-materials.update', $rawMaterial) }}"
              method="POST"
              class="p-6">

            @csrf
            @method('PUT')


            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- KODE --}}
                <div>

                    <label for="code"
                           class="mb-2 block text-sm font-semibold text-slate-700">

                        Kode Bahan Baku
                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $rawMaterial->code) }}"
                        maxlength="50"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >


                    @error('code')

                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- NAMA --}}
                <div>

                    <label for="name"
                           class="mb-2 block text-sm font-semibold text-slate-700">

                        Nama Bahan Baku
                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $rawMaterial->name) }}"
                        maxlength="150"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >


                    @error('name')

                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- SATUAN --}}
                <div>

                    <label for="unit"
                           class="mb-2 block text-sm font-semibold text-slate-700">

                        Satuan
                        <span class="text-red-500">*</span>

                    </label>


                    <select
                        id="unit"
                        name="unit"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >

                        <option value="Kg"
                            {{ old('unit', $rawMaterial->unit) === 'Kg' ? 'selected' : '' }}>
                            Kg
                        </option>

                        <option value="Gram"
                            {{ old('unit', $rawMaterial->unit) === 'Gram' ? 'selected' : '' }}>
                            Gram
                        </option>

                        <option value="Liter"
                            {{ old('unit', $rawMaterial->unit) === 'Liter' ? 'selected' : '' }}>
                            Liter
                        </option>

                        <option value="Pcs"
                            {{ old('unit', $rawMaterial->unit) === 'Pcs' ? 'selected' : '' }}>
                            Pcs
                        </option>

                        <option value="Karung"
                            {{ old('unit', $rawMaterial->unit) === 'Karung' ? 'selected' : '' }}>
                            Karung
                        </option>

                    </select>


                    @error('unit')

                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- STOK --}}
                <div>

                    <label for="stock"
                           class="mb-2 block text-sm font-semibold text-slate-700">

                        Stok
                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="{{ old('stock', $rawMaterial->stock) }}"
                        min="0"
                        step="0.01"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >


                    <p class="mt-2 text-xs text-slate-400">
                        Perbarui jumlah stok sesuai kondisi aktual bahan baku.
                    </p>


                    @error('stock')

                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- STOK MINIMUM --}}
                <div>

                    <label for="minimum_stock"
                           class="mb-2 block text-sm font-semibold text-slate-700">

                        Stok Minimum
                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="number"
                        id="minimum_stock"
                        name="minimum_stock"
                        value="{{ old('minimum_stock', $rawMaterial->minimum_stock) }}"
                        min="0"
                        step="0.01"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >


                    <p class="mt-2 text-xs text-slate-400">
                        Status akan menjadi "Stok Menipis" apabila stok berada di bawah atau sama dengan nilai minimum.
                    </p>


                    @error('minimum_stock')

                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>


            {{-- CURRENT DATA INFO --}}
            <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">

                <div class="flex items-start gap-3">

                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-slate-500"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 100-18 9 9 0 000-18z"/>

                    </svg>


                    <div>

                        <p class="text-sm font-semibold text-slate-700">
                            Data Bahan Baku
                        </p>

                        <p class="mt-1 text-xs leading-5 text-slate-500">

                            Kamu sedang mengubah data

                            <span class="font-semibold text-slate-700">
                                {{ $rawMaterial->name }}
                            </span>

                            dengan kode

                            <span class="font-semibold text-slate-700">
                                {{ $rawMaterial->code }}
                            </span>.

                        </p>

                    </div>

                </div>

            </div>


            {{-- ACTION --}}
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('raw-materials.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-800">

                    Batal

                </a>


                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">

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