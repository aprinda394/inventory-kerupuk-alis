@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm text-teal-400 font-medium">
                Perencanaan Produksi / {{ $productionPlan->production_code }}
            </p>

            <h1 class="text-2xl font-bold text-white mt-1">
                Edit Kebutuhan Bahan Baku
            </h1>

            <p class="text-sm text-zinc-400 mt-2">
                Perbarui jumlah kebutuhan bahan baku untuk rencana produksi ini.
            </p>
        </div>

        <a href="{{ route('production-plans.show', $productionPlan) }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-zinc-700 text-zinc-300 hover:bg-zinc-800 transition">
            Kembali
        </a>
    </div>

    {{-- Informasi Produksi --}}
    <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5">
        <h2 class="text-sm font-semibold text-zinc-300 mb-4">
            Informasi Produksi
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-zinc-500">Kode Produksi</p>
                <p class="text-white font-medium mt-1">
                    {{ $productionPlan->production_code }}
                </p>
            </div>

            <div>
                <p class="text-xs text-zinc-500">Nama Produk</p>
                <p class="text-white font-medium mt-1">
                    {{ $productionPlan->product->name ?? $productionPlan->planned_product_name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-zinc-500">Target Produksi</p>
                <p class="text-white font-medium mt-1">
                    {{ number_format((float) $productionPlan->target_quantity, 2, ',', '.') }} Kg
                </p>
            </div>

            <div>
                <p class="text-xs text-zinc-500">Tanggal Produksi</p>
                <p class="text-white font-medium mt-1">
                    {{ $productionPlan->production_date?->format('d/m/Y') ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Form Edit --}}
    <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="text-lg font-semibold text-white">
                Data Kebutuhan Bahan
            </h2>

            <p class="text-sm text-zinc-400 mt-1">
                Bahan baku:
                <span class="text-teal-400 font-medium">
                    {{ $materialRequirement->rawMaterial->name ?? '-' }}
                </span>
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-500/30 bg-red-500/10 p-4">
                <p class="text-sm font-semibold text-red-400 mb-2">
                    Periksa kembali data berikut:
                </p>

                <ul class="list-disc list-inside text-sm text-red-300 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('material-requirements.update', $materialRequirement) }}"
              method="POST"
              class="space-y-5"
              id="edit-material-form">
            @csrf
            @method('PUT')

            <div>
                <label for="required_quantity"
                       class="block text-sm font-medium text-zinc-300 mb-2">
                    Jumlah Kebutuhan
                </label>

                <div class="flex gap-3">
                    <input
                        type="text"
                        inputmode="decimal"
                        name="required_quantity"
                        id="required_quantity"
                        required
                        autocomplete="off"
                        value="{{ old('required_quantity', number_format((float) $materialRequirement->required_quantity, 2, '.', '')) }}"
                        class="w-full rounded-lg bg-zinc-950 border border-zinc-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                    >

                    <div class="min-w-20 flex items-center justify-center rounded-lg bg-zinc-800 border border-zinc-700 px-4 text-zinc-300">
                        {{ $materialRequirement->unit }}
                    </div>
                </div>

                <p class="text-xs text-zinc-500 mt-2">
                    Masukkan angka desimal menggunakan koma atau titik.
                    Contoh: 0,30 atau 0.30.
                </p>
            </div>

            {{-- Informasi Stok --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="rounded-lg bg-zinc-950 border border-zinc-800 p-4">
                    <p class="text-xs text-zinc-500">Stok Tersedia</p>
                    <p class="text-lg font-semibold text-white mt-1">
                        {{ number_format((float) $materialRequirement->rawMaterial->stock, 2, ',', '.') }}
                    </p>
                    <p class="text-xs text-zinc-500">
                        {{ $materialRequirement->unit }}
                    </p>
                </div>

                <div class="rounded-lg bg-zinc-950 border border-zinc-800 p-4">
                    <p class="text-xs text-zinc-500">Kebutuhan Saat Ini</p>
                    <p class="text-lg font-semibold text-white mt-1">
                        {{ number_format((float) $materialRequirement->required_quantity, 2, ',', '.') }}
                    </p>
                    <p class="text-xs text-zinc-500">
                        {{ $materialRequirement->unit }}
                    </p>
                </div>

                <div class="rounded-lg bg-zinc-950 border border-zinc-800 p-4">
                    <p class="text-xs text-zinc-500">Kekurangan Saat Ini</p>
                    <p class="text-lg font-semibold {{ (float) $materialRequirement->shortage > 0 ? 'text-red-400' : 'text-teal-400' }} mt-1">
                        {{ number_format((float) $materialRequirement->shortage, 2, ',', '.') }}
                    </p>
                    <p class="text-xs text-zinc-500">
                        {{ $materialRequirement->unit }}
                    </p>
                </div>
            </div>

            <div class="rounded-lg border border-amber-500/30 bg-amber-500/10 p-4">
                <p class="text-sm text-amber-300">
                    Perubahan jumlah akan menghitung ulang stok tersedia dan kekurangan bahan baku.
                    Stok fisik tidak berubah hanya karena jumlah kebutuhan diedit.
                </p>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">
                <a href="{{ route('production-plans.show', $productionPlan) }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-lg border border-zinc-700 text-zinc-300 hover:bg-zinc-800 transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-teal-500 hover:bg-teal-400 text-zinc-950 font-semibold transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const quantityInput = document.getElementById('required_quantity');
    const form = document.getElementById('edit-material-form');

    if (!quantityInput || !form) return;

    quantityInput.addEventListener('input', function () {
        this.value = this.value.replace(',', '.').replace(/[^0-9.]/g, '');

        const parts = this.value.split('.');
        if (parts.length > 2) {
            this.value = parts[0] + '.' + parts.slice(1).join('');
        }
    });

    form.addEventListener('submit', function () {
        quantityInput.value = quantityInput.value.replace(',', '.').trim();
    });
});
</script>
@endsection
