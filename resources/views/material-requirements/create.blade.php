@extends('layouts.app')

@section('title', 'Tambah Kebutuhan Bahan Baku')

@section('content')

@php
    // Ambil ID bahan baku yang sudah dimasukkan ke rencana produksi.
    $existingMaterialIds = $productionPlan->materialRequirements
        ->pluck('raw_material_id')
        ->all();

    // Tampilkan hanya bahan baku yang belum dimasukkan.
    $availableRawMaterials = $rawMaterials
        ->whereNotIn('id', $existingMaterialIds)
        ->values();

    $productName = $productionPlan->product?->name
        ?? $productionPlan->planned_product_name
        ?? '-';
@endphp

<div class="mx-auto max-w-7xl space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">

        <div class="relative z-10">

            {{-- BREADCRUMB --}}
            <div class="mb-6 flex flex-wrap items-center gap-2 text-sm text-zinc-400">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <a href="{{ route('production-plans.index') }}" class="transition hover:text-teal-400">
                    Produksi
                </a>
                <span>/</span>
                <a href="{{ route('production-plans.show', $productionPlan) }}" class="transition hover:text-teal-400">
                    Detail Produksi
                </a>
                <span>/</span>
                <span class="font-medium text-teal-400">
                    Tambah Bahan Baku
                </span>
            </div>

            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                <div class="max-w-3xl">
                    <p class="text-sm font-bold uppercase tracking-wider text-teal-400">
                        Manajemen Produksi
                    </p>

                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Tambah Bahan Baku
                    </h1>

                    <p class="mt-3 text-sm leading-relaxed text-zinc-400 sm:text-base">
                        Catat bahan baku yang dibawa Petugas Produksi sesuai jumlah aktual.
                        Pilih bahan yang akan ditambahkan untuk produksi ini.
                    </p>
                </div>

                <a href="{{ route('production-plans.show', $productionPlan) }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800/80 px-4 py-3 text-sm font-semibold text-zinc-200 transition hover:border-zinc-600 hover:bg-zinc-800">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>

                    Kembali ke Detail
                </a>

            </div>
        </div>

        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-teal-500/5 blur-3xl"></div>
    </section>

    {{-- ERROR --}}
    @if($errors->any())
        <div class="rounded-2xl border border-red-900/60 bg-red-950/30 px-5 py-4 text-sm text-red-300">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v3m0 4h.01M5.5 20h13a2 2 0 001.73-3L13.73 5a2 2 0 00-3.46 0L3.77 17a2 2 0 001.73 3z"/>
                </svg>

                <div>
                    <p class="font-semibold text-red-200">
                        Ada data yang belum valid.
                    </p>

                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- INFORMASI PRODUKSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">

        <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-teal-400">
                    Informasi Produksi
                </p>

                <h2 class="mt-1 text-lg font-bold text-white">
                    {{ $productionPlan->production_code }}
                </h2>

                <p class="mt-1 text-sm text-zinc-400">
                    {{ $productName }}
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:min-w-[280px]">

                <div class="rounded-xl bg-zinc-800/70 px-4 py-3">
                    <p class="text-xs text-zinc-400">Target Produksi</p>
                    <p class="mt-1 text-lg font-bold text-white">
                        {{ number_format((float) $productionPlan->target_quantity, 2, ',', '.') }}
                        <span class="text-xs font-medium text-zinc-400">Kg</span>
                    </p>
                </div>

                <div class="rounded-xl bg-zinc-800/70 px-4 py-3">
                    <p class="text-xs text-zinc-400">Bahan Tersedia</p>
                    <p class="mt-1 text-lg font-bold text-teal-400">
                        {{ $availableRawMaterials->count() }}
                        <span class="text-xs font-medium text-zinc-400">Jenis</span>
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- FORM BAHAN BAKU --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-sm">

        {{-- JUDUL FORM --}}
        <div class="border-b border-zinc-800 px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h2 class="text-lg font-bold text-white">
                        Daftar Bahan Baku
                    </h2>

                    <p class="mt-1 text-sm text-zinc-400">
                        Masukkan jumlah aktual bahan baku yang dibawa Petugas Produksi.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-lg bg-teal-500/10 px-3 py-2 text-xs font-semibold text-teal-300">
                    <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                    {{ $availableRawMaterials->count() }} Bahan Tersedia
                </span>

            </div>
        </div>

        <form
            action="{{ route('material-requirements.store', $productionPlan) }}"
            method="POST"
            id="material-requirements-form"
            class="p-5 sm:p-6"
        >
            @csrf

            <div class="mb-4">
                <h3 class="text-sm font-bold text-zinc-200">
                    Pilih Bahan yang Digunakan
                </h3>

                <p class="mt-1 text-xs text-zinc-500">
                    Bahan yang tidak digunakan dapat dibiarkan kosong.
                </p>
            </div>

            {{-- TABEL BAHAN BAKU --}}
            <div class="overflow-hidden rounded-xl border border-zinc-800">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-800">

                        <thead class="bg-zinc-950">
                            <tr>
                                <th class="w-14 px-4 py-4 text-center text-xs font-semibold uppercase tracking-wider text-zinc-400">
                                    No
                                </th>

                                <th class="min-w-[220px] px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                                    Nama Bahan Baku
                                </th>

                                <th class="w-28 px-4 py-4 text-center text-xs font-semibold uppercase tracking-wider text-zinc-400">
                                    Satuan
                                </th>

                                <th class="min-w-[190px] px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                                    Jumlah Dibawa
                                </th>

                                <th class="min-w-[150px] px-4 py-4 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400">
                                    Stok Tersedia
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-zinc-800 bg-zinc-900">

                            @forelse($availableRawMaterials as $index => $material)

                                <tr class="transition hover:bg-zinc-800/40">

                                    <td class="px-4 py-4 text-center">
                                        <span class="text-sm font-semibold text-zinc-500">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4">
                                        <input
                                            type="hidden"
                                            name="materials[{{ $index }}][raw_material_id]"
                                            value="{{ $material->id }}"
                                        >

                                        <p class="text-sm font-semibold text-white">
                                            {{ $material->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-zinc-500">
                                            {{ $material->code ?? 'Bahan baku' }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <span class="inline-flex min-w-16 items-center justify-center rounded-lg bg-zinc-800 px-3 py-2 text-xs font-semibold text-zinc-300">
                                            {{ $material->unit }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4">
                                        <input
                                            type="number"
                                            name="materials[{{ $index }}][required_quantity]"
                                            value="{{ old('materials.'.$index.'.required_quantity') }}"
                                            step="0.01"
                                            min="0.01"
                                            placeholder="Masukkan jumlah"
                                            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-white placeholder-zinc-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                                        >
                                    </td>

                                    <td class="px-4 py-4 text-right">
                                        <span class="text-sm font-semibold text-zinc-300">
                                            {{ number_format($material->stock, 2, ',', '.') }}
                                            {{ $material->unit }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center">

                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-zinc-800 text-zinc-500">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>

                                        <p class="mt-3 text-sm font-semibold text-white">
                                            Tidak Ada Bahan Baku Tambahan
                                        </p>

                                        <p class="mx-auto mt-2 max-w-lg text-xs leading-relaxed text-zinc-400">
                                            Semua bahan baku yang terdaftar sudah dimasukkan ke kebutuhan produksi ini.
                                            Gunakan fitur Edit pada halaman Detail Produksi jika ingin mengubah jumlah kebutuhan.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            <p class="mt-3 text-xs leading-relaxed text-zinc-500">
                * Bahan yang tidak digunakan boleh dikosongkan. Minimal satu kebutuhan bahan baku harus diisi.
            </p>

            {{-- INFORMASI --}}
            <div class="mt-6 flex gap-3 rounded-xl border border-teal-900/50 bg-teal-950/20 p-4">

                <svg class="mt-0.5 h-5 w-5 shrink-0 text-teal-400"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>

                <div>
                    <p class="text-sm font-semibold text-teal-200">
                        Informasi Pengisian
                    </p>

                    <p class="mt-1 text-sm leading-relaxed text-teal-300/80">
                        Bahan yang sudah dimasukkan tidak akan ditampilkan kembali di halaman ini.
                        Jika ingin mengubah jumlah kebutuhan bahan yang sudah tercatat, gunakan fitur Edit.
                    </p>
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="mt-6 flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('production-plans.show', $productionPlan) }}"
                    class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-zinc-300 transition hover:border-zinc-600 hover:bg-zinc-700 hover:text-white"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    @if($availableRawMaterials->isEmpty()) disabled @endif
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-950/20 transition hover:bg-teal-500 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>

                    Simpan Bahan Baku
                </button>

            </div>

        </form>
    </section>

</div>

@endsection
