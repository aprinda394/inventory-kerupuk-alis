@extends('layouts.app')

@section('title', 'Edit Rencana Produksi')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="mb-2 flex flex-wrap items-center gap-2 text-sm text-slate-400">
            <a href="{{ route('dashboard') }}" class="transition hover:text-blue-600">
                Inventory
            </a>
            <span>/</span>
            <a href="{{ route('production-plans.index') }}" class="transition hover:text-blue-600">
                Produksi
            </a>
            <span>/</span>
            <span class="text-slate-500">Edit</span>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    Edit Rencana Produksi
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Perbarui informasi rencana produksi
                    {{ $productionPlan->production_code }}.
                </p>
            </div>

            <a href="{{ route('production-plans.show', $productionPlan) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Detail
            </a>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Perubahan belum dapat disimpan.</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5 md:px-8">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100">
                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Informasi Rencana Produksi
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Pastikan informasi yang diperbarui sudah benar.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('production-plans.update', $productionPlan) }}"
              method="POST"
              class="p-6 md:p-8">

            @csrf
            @method('PUT')

            {{-- NAMA PRODUK --}}
            <div class="mb-6">
                <label for="planned_product_name" class="mb-2 block text-sm font-semibold text-slate-700">
                    Nama Produk <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       id="planned_product_name"
                       name="planned_product_name"
                       value="{{ old('planned_product_name', $productionPlan->planned_product_name) }}"
                       placeholder="Contoh: Kerupuk Alis Original"
                       maxlength="255"
                       autocomplete="off"
                       required
                       class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

                <p class="mt-1.5 text-xs text-slate-400">
                    Nama produk yang akan dibuat melalui proses produksi.
                </p>

                @error('planned_product_name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- SATUAN PRODUKSI --}}
            <div class="mb-6">
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Satuan Produksi
                </label>

                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Kilogram (Kg)</p>
                        <p class="mt-1 text-xs text-slate-500">
                            Seluruh proses produksi menggunakan satuan Kg.
                        </p>
                    </div>

                    <span class="rounded-lg bg-blue-100 px-4 py-2 text-sm font-bold text-blue-700">
                        Kg
                    </span>
                </div>
            </div>

            {{-- TARGET PRODUKSI --}}
            <div class="mb-6">
                <label for="target_quantity" class="mb-2 block text-sm font-semibold text-slate-700">
                    Target Produksi <span class="text-red-500">*</span>
                </label>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <input type="number"
                           id="target_quantity"
                           name="target_quantity"
                           value="{{ old('target_quantity', $productionPlan->target_quantity) }}"
                           placeholder="Contoh: 100"
                           min="0.01"
                           step="0.01"
                           required
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 sm:flex-1">

                    <div class="flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-600 sm:min-w-28">
                        Kg
                    </div>
                </div>

                <p class="mt-1.5 text-xs text-slate-400">
                    Masukkan jumlah target produksi dalam kilogram.
                </p>

                @error('target_quantity')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- TANGGAL PRODUKSI --}}
            <div class="mb-6">
                <label for="production_date" class="mb-2 block text-sm font-semibold text-slate-700">
                    Tanggal Produksi <span class="text-red-500">*</span>
                </label>

                <input type="date"
                       id="production_date"
                       name="production_date"
                       value="{{ old('production_date', $productionPlan->production_date?->format('Y-m-d')) }}"
                       required
                       class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

                @error('production_date')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- STATUS --}}
            <div class="mb-8">
                <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                    Status Produksi <span class="text-red-500">*</span>
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

                    <option value="planned"
                        {{ old('status', $productionPlan->status) === 'planned' ? 'selected' : '' }}>
                        Direncanakan
                    </option>

                    <option value="in_progress"
                        {{ old('status', $productionPlan->status) === 'in_progress' ? 'selected' : '' }}>
                        Sedang Berjalan
                    </option>

                    <option value="cancelled"
                        {{ old('status', $productionPlan->status) === 'cancelled' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>

                <p class="mt-1.5 text-xs text-slate-400">
                    Status Menunggu QC dan Selesai ditentukan otomatis melalui proses produksi dan pemeriksaan QC.
                </p>

                @error('status')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('production-plans.show', $productionPlan) }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>

            </div>
        </form>
    </div>
</div>
@endsection
