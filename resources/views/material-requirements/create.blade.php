@extends('layouts.app')

@section('title', 'Tambah Kebutuhan Bahan Baku')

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
            <a href="{{ route('production-plans.show', $productionPlan) }}" class="transition hover:text-blue-600">
                Detail Produksi
            </a>
            <span>/</span>
            <span class="text-slate-500">Tambah Bahan</span>
        </div>

        <h1 class="text-2xl font-bold text-slate-800">
            Tambah Kebutuhan Bahan Baku
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Tentukan kebutuhan bahan untuk rencana produksi
            <span class="font-semibold text-slate-700">
                {{ $productionPlan->production_code }}
            </span>
            —
            {{ $productionPlan->product?->name ?? '-' }}
        </p>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Ada data yang belum valid.</p>

            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-lg font-bold text-slate-800">
                Form Kebutuhan Bahan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Pilih bahan baku dan masukkan jumlah yang dibutuhkan.
            </p>
        </div>

        <form
            action="{{ route('material-requirements.store', $productionPlan) }}"
            method="POST"
            class="space-y-6 p-6"
        >
            @csrf

            {{-- BAHAN BAKU --}}
            <div>
                <label for="raw_material_id" class="mb-2 block text-sm font-semibold text-slate-700">
                    Bahan Baku
                    <span class="text-red-500">*</span>
                </label>

                <select
                    id="raw_material_id"
                    name="raw_material_id"
                    required
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                >
                    <option value="">-- Pilih Bahan Baku --</option>

                    @foreach($rawMaterials as $material)
                        <option
                            value="{{ $material->id }}"
                            {{ old('raw_material_id') == $material->id ? 'selected' : '' }}
                        >
                            {{ $material->code }} - {{ $material->name }}
                            (Stok:
                            {{ number_format($material->stock, 2, ',', '.') }}
                            {{ $material->unit }})
                        </option>
                    @endforeach
                </select>

                @error('raw_material_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @if($rawMaterials->isEmpty())
                    <p class="mt-2 text-sm text-amber-600">
                        Belum ada bahan baku. Tambahkan bahan baku terlebih dahulu melalui menu Bahan Baku.
                    </p>
                @endif
            </div>

            {{-- JUMLAH KEBUTUHAN --}}
            <div>
                <label for="required_quantity" class="mb-2 block text-sm font-semibold text-slate-700">
                    Jumlah Kebutuhan
                    <span class="text-red-500">*</span>
                </label>

                <input
                    id="required_quantity"
                    type="number"
                    name="required_quantity"
                    step="0.01"
                    min="0.01"
                    value="{{ old('required_quantity') }}"
                    placeholder="Contoh: 25"
                    required
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                >

                @error('required_quantity')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-slate-500">
                    Sistem akan membandingkan jumlah kebutuhan dengan stok bahan baku saat ini.
                </p>
            </div>

            {{-- INFORMASI --}}
            <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                <div class="flex gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                    </svg>

                    <div>
                        <p class="text-sm font-semibold text-blue-800">
                            Informasi Perhitungan
                        </p>
                        <p class="mt-1 text-sm text-blue-700">
                            Stok tersedia, kekurangan, dan status ketersediaan akan dicatat berdasarkan stok saat kebutuhan bahan disimpan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('production-plans.show', $productionPlan) }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    @if($rawMaterials->isEmpty()) disabled @endif
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Simpan Kebutuhan
                </button>

            </div>
        </form>
    </div>

</div>

@endsection