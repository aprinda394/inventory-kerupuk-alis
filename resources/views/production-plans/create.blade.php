@extends('layouts.app')

@section('title', 'Tambah Rencana Produksi')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">

    {{-- BREADCRUMB & HEADER --}}
    <div>
        <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
            <a href="{{ route('dashboard') }}" class="transition hover:text-blue-600">
                Inventory
            </a>
            <span>/</span>
            <a href="{{ route('production-plans.index') }}" class="transition hover:text-blue-600">
                Produksi
            </a>
            <span>/</span>
            <span class="text-slate-500">Tambah</span>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    Tambah Rencana Produksi
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Masukkan informasi target dan jadwal produksi.
                </p>
            </div>

            <a href="{{ route('production-plans.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.82 13.5A2 2 0 004.2 20h15.6a2 2 0 001.73-2.64l-7.82-13.5a2 2 0 00-3.42 0z"/>
                </svg>

                <div>
                    <p class="font-semibold">Rencana produksi belum dapat disimpan.</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- FORM --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5 md:px-8">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100">
                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Informasi Rencana Produksi
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Lengkapi seluruh informasi yang diperlukan.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('production-plans.store') }}"
              method="POST"
              class="p-6 md:p-8">

            @csrf

            {{-- PRODUK --}}
            <div class="mb-6">
                <label for="product_id" class="mb-2 block text-sm font-semibold text-slate-700">
                    Produk <span class="text-red-500">*</span>
                </label>

                <select id="product_id"
                        name="product_id"
                        class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500"
                        required>
                    <option value="">-- Pilih Produk --</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}>
                            {{ $product->code }} - {{ $product->name }}
                        </option>
                    @endforeach
                </select>

                @error('product_id')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- KODE PRODUKSI --}}
            <div class="mb-6">
                <label for="production_code" class="mb-2 block text-sm font-semibold text-slate-700">
                    Kode Produksi <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       id="production_code"
                       name="production_code"
                       value="{{ old('production_code') }}"
                       placeholder="Contoh: PRD-2026-001"
                       maxlength="50"
                       autocomplete="off"
                       class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>

                <p class="mt-1.5 text-xs text-slate-400">
                    Gunakan kode unik untuk setiap rencana produksi.
                </p>

                @error('production_code')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- TARGET PRODUKSI --}}
            <div class="mb-6">
                <label for="target_quantity" class="mb-2 block text-sm font-semibold text-slate-700">
                    Target Produksi <span class="text-red-500">*</span>
                </label>

                <input type="number"
                       id="target_quantity"
                       name="target_quantity"
                       value="{{ old('target_quantity') }}"
                       placeholder="Contoh: 100"
                       min="0.01"
                       step="0.01"
                       class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>

                <p class="mt-1.5 text-xs text-slate-400">
                    Masukkan jumlah produk yang ditargetkan untuk diproduksi.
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
                       value="{{ old('production_date', date('Y-m-d')) }}"
                       class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>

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
                        class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500"
                        required>

                    <option value="planned"
                        {{ old('status', 'planned') === 'planned' ? 'selected' : '' }}>
                        Direncanakan
                    </option>

                    <option value="in_progress"
                        {{ old('status') === 'in_progress' ? 'selected' : '' }}>
                        Sedang Berjalan
                    </option>

                    <option value="completed"
                        {{ old('status') === 'completed' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="cancelled"
                        {{ old('status') === 'cancelled' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>

                @error('status')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('production-plans.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Rencana
                </button>
            </div>

        </form>
    </div>

</div>

@endsection