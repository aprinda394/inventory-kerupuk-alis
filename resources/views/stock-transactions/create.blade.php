@extends('layouts.app')

@section('title', 'Tambah Transaksi Stok')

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
                Tambah
            </span>

        </div>


        <div>

            <h1 class="text-2xl font-bold text-slate-800">
                Tambah Transaksi Stok
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Catat stok bahan baku yang masuk atau keluar.
            </p>

        </div>

    </div>


    {{-- ERROR VALIDATION --}}
    @if($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 p-4">

            <div class="flex items-start gap-3">

                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100">

                    <svg class="h-5 w-5 text-red-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>

                    </svg>

                </div>


                <div>

                    <p class="text-sm font-semibold text-red-700">
                        Terdapat kesalahan pada data
                    </p>

                    <ul class="mt-2 list-inside list-disc text-sm text-red-600">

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
    <form
        action="{{ route('stock-transactions.store') }}"
        method="POST"
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
    >

        @csrf


        {{-- FORM CONTENT --}}
        <div class="space-y-7 p-6 md:p-8">


            {{-- BAHAN BAKU --}}
            <div>

                <label
                    for="raw_material_id"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >
                    Bahan Baku
                    <span class="text-red-500">*</span>
                </label>


                <select
                    id="raw_material_id"
                    name="raw_material_id"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >

                    <option value="">
                        -- Pilih Bahan Baku --
                    </option>


                    @foreach($rawMaterials as $material)

                        <option
                            value="{{ $material->id }}"
                            {{ old('raw_material_id') == $material->id ? 'selected' : '' }}
                        >

                            {{ $material->code }}
                            -
                            {{ $material->name }}

                            | Stok saat ini:
                            {{ number_format($material->stock, 2, ',', '.') }}
                            {{ $material->unit }}

                        </option>

                    @endforeach

                </select>


                <p class="mt-2 text-xs text-slate-500">
                    Pilih bahan baku yang akan dicatat transaksinya.
                </p>

            </div>


            {{-- JENIS TRANSAKSI --}}
            <div>

                <label class="mb-3 block text-sm font-semibold text-slate-700">

                    Jenis Transaksi

                    <span class="text-red-500">*</span>

                </label>


                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">


                    {{-- STOK MASUK --}}
                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="type"
                            value="in"
                            class="peer sr-only"
                            {{ old('type', 'in') === 'in' ? 'checked' : '' }}
                        >


                        <div class="rounded-xl border-2 border-slate-200 p-5 transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-slate-300">

                            <div class="flex items-start gap-4">

                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100">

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


                                <div>

                                    <p class="font-bold text-emerald-700">
                                        Stok Masuk
                                    </p>

                                    <p class="mt-1 text-sm leading-5 text-slate-500">
                                        Menambah jumlah stok bahan baku.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </label>


                    {{-- STOK KELUAR --}}
                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="type"
                            value="out"
                            class="peer sr-only"
                            {{ old('type') === 'out' ? 'checked' : '' }}
                        >


                        <div class="rounded-xl border-2 border-slate-200 p-5 transition peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-slate-300">

                            <div class="flex items-start gap-4">

                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-100">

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


                                <div>

                                    <p class="font-bold text-red-700">
                                        Stok Keluar
                                    </p>

                                    <p class="mt-1 text-sm leading-5 text-slate-500">
                                        Mengurangi jumlah stok bahan baku.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </label>

                </div>

            </div>


            {{-- JUMLAH --}}
            <div>

                <label
                    for="quantity"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >

                    Jumlah

                    <span class="text-red-500">*</span>

                </label>


                <div class="relative">

                    <input
                        id="quantity"
                        type="number"
                        name="quantity"
                        value="{{ old('quantity') }}"
                        min="0.01"
                        step="0.01"
                        required
                        placeholder="Contoh: 50"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >

                </div>


                <p class="mt-2 text-xs text-slate-500">
                    Masukkan jumlah sesuai dengan satuan bahan baku yang dipilih.
                </p>

            </div>


            {{-- TANGGAL --}}
            <div>

                <label
                    for="transaction_date"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >

                    Tanggal Transaksi

                    <span class="text-red-500">*</span>

                </label>


                <input
                    id="transaction_date"
                    type="date"
                    name="transaction_date"
                    value="{{ old('transaction_date', date('Y-m-d')) }}"
                    required
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >


                <p class="mt-2 text-xs text-slate-500">
                    Tanggal pencatatan transaksi stok.
                </p>

            </div>


            {{-- KETERANGAN --}}
            <div>

                <label
                    for="description"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >
                    Keterangan
                </label>


                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Contoh: Penambahan stok bahan baku..."
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >{{ old('description') }}</textarea>


                <p class="mt-2 text-xs text-slate-500">
                    Keterangan bersifat opsional.
                </p>

            </div>

        </div>


        {{-- FOOTER FORM --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-5 sm:flex-row sm:justify-end md:px-8">

            <a
                href="{{ route('stock-transactions.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100"
            >
                Batal
            </a>


            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md"
            >

                <svg class="h-5 w-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"/>

                </svg>

                Simpan Transaksi

            </button>

        </div>

    </form>

</div>

@endsection