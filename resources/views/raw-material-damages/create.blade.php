@extends('layouts.app')

@section('content')

@include('partials.inventory-module-styles')

<div class="inventory-module space-y-6 max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-zinc-400 mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('raw-materials.index') }}" class="hover:text-teal-400">Persediaan Bahan Baku</a>
                <span>/</span>
                <a href="{{ route('raw-material-batch-damages.index') }}" class="hover:text-teal-400">Daftar Kerusakan</a>
                <span>/</span>
                <span class="text-zinc-200">Catat Kerusakan</span>
            </div>

            <h1 class="text-2xl font-bold text-white">
                Catat Kerusakan Bahan Baku
            </h1>
            <p class="text-sm text-zinc-400 mt-1">
                Masukkan informasi bahan baku yang rusak atau tidak layak digunakan.
            </p>
        </div>

        <a href="{{ route('raw-material-batch-damages.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-zinc-700 bg-zinc-800 text-zinc-200 hover:bg-zinc-700 text-sm font-semibold transition">
            <span>←</span>
            Kembali
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4">
            <p class="font-semibold text-red-300 mb-2">
                Periksa kembali data berikut:
            </p>
            <ul class="list-disc list-inside text-sm text-red-200 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 overflow-hidden shadow-sm">

        <div class="px-6 py-5 border-b border-zinc-800">
            <h2 class="text-base font-semibold text-white">
                Informasi Kerusakan
            </h2>
            <p class="text-sm text-zinc-400 mt-1">
                Lengkapi data kelompok stok, jumlah, dan alasan kerusakan.
            </p>
        </div>

        <form action="{{ route('raw-material-batch-damages.store') }}"
              method="POST"
              class="p-6 space-y-6">

            @csrf

            {{-- Kelompok Stok --}}
            <div>
                <label for="raw_material_batch_id"
                       class="block text-sm font-medium text-zinc-200 mb-2">
                    Kelompok Stok Bahan Baku
                    <span class="text-red-400">*</span>
                </label>

                <select name="raw_material_batch_id"
                        id="raw_material_batch_id"
                        required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    <option value="">-- Pilih Kelompok Stok --</option>

                    @forelse ($batches as $batch)
                        <option value="{{ $batch->id }}"
                            data-material="{{ $batch->rawMaterial->name }}"
                            data-unit="{{ $batch->rawMaterial->unit }}"
                            data-remaining="{{ $batch->remaining_quantity }}"
                            {{ old('raw_material_batch_id') == $batch->id ? 'selected' : '' }}>

                            {{ $batch->rawMaterial->name }}
                            | {{ $batch->batch_code }}
                            | Sisa:
                            {{ number_format((float) $batch->remaining_quantity, 2, ',', '.') }}
                            {{ $batch->rawMaterial->unit }}

                        </option>
                    @empty
                        <option value="" disabled>
                            Tidak ada kelompok stok dengan persediaan tersedia.
                        </option>
                    @endforelse
                </select>

                @error('raw_material_batch_id')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror

                <p class="text-xs text-zinc-500 mt-2">
                    Pilih kelompok stok bahan baku yang mengalami kerusakan.
                </p>
            </div>

            {{-- Informasi Stok --}}
            <div id="batch-information"
                 class="hidden rounded-xl border border-teal-500/20 bg-teal-500/5 p-5">

                <div class="flex items-center gap-2 mb-4">
                    <span class="text-teal-400">ⓘ</span>
                    <p class="text-sm font-semibold text-teal-300">
                        Informasi Kelompok Stok
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-zinc-500 mb-1">Nama Bahan Baku</p>
                        <p id="material-name" class="font-semibold text-white">-</p>
                    </div>

                    <div>
                        <p class="text-xs text-zinc-500 mb-1">Sisa Persediaan</p>
                        <p id="remaining-stock" class="font-semibold text-teal-300">-</p>
                    </div>
                </div>
            </div>

            {{-- Jumlah --}}
            <div>
                <label for="quantity"
                       class="block text-sm font-medium text-zinc-200 mb-2">
                    Jumlah Bahan Rusak
                    <span class="text-red-400">*</span>
                </label>

                <input type="number"
                       name="quantity"
                       id="quantity"
                       value="{{ old('quantity') }}"
                       min="0.01"
                       max="9999999999.99"
                       step="0.01"
                       required
                       placeholder="Masukkan jumlah bahan yang rusak"
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 placeholder:text-zinc-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                <p id="quantity-help" class="text-xs text-zinc-500 mt-2">
                    Pilih kelompok stok terlebih dahulu untuk melihat batas jumlah kerusakan.
                </p>

                @error('quantity')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alasan --}}
            <div>
                <label for="reason"
                       class="block text-sm font-medium text-zinc-200 mb-2">
                    Alasan Kerusakan
                    <span class="text-red-400">*</span>
                </label>

                <select name="reason"
                        id="reason"
                        required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    <option value="">-- Pilih Alasan Kerusakan --</option>

                    <option value="rotten" {{ old('reason') == 'rotten' ? 'selected' : '' }}>
                        Busuk atau Berbau Tengik
                    </option>

                    <option value="contaminated" {{ old('reason') == 'contaminated' ? 'selected' : '' }}>
                        Tercemar atau Kotor
                    </option>

                    <option value="wet" {{ old('reason') == 'wet' ? 'selected' : '' }}>
                        Terkena Air atau Basah
                    </option>

                    <option value="clumped" {{ old('reason') == 'clumped' ? 'selected' : '' }}>
                        Menggumpal
                    </option>

                    <option value="poor_quality" {{ old('reason') == 'poor_quality' ? 'selected' : '' }}>
                        Tidak Layak Digunakan
                    </option>

                    <option value="other" {{ old('reason') == 'other' ? 'selected' : '' }}>
                        Lainnya
                    </option>
                </select>

                @error('reason')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal --}}
            <div>
                <label for="damage_date"
                       class="block text-sm font-medium text-zinc-200 mb-2">
                    Tanggal Kerusakan
                    <span class="text-red-400">*</span>
                </label>

                <input type="date"
                       name="damage_date"
                       id="damage_date"
                       value="{{ old('damage_date', now()->format('Y-m-d')) }}"
                       max="{{ now()->format('Y-m-d') }}"
                       required
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                @error('damage_date')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keterangan --}}
            <div>
                <label for="description"
                       class="block text-sm font-medium text-zinc-200 mb-2">
                    Keterangan Tambahan
                </label>

                <textarea name="description"
                          id="description"
                          rows="4"
                          maxlength="2000"
                          placeholder="Contoh: Bahan ditemukan dalam kondisi basah dan berbau tidak normal."
                          class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 placeholder:text-zinc-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Peringatan --}}
            <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-4">
                <div class="flex gap-3">
                    <span class="text-amber-400 text-lg">⚠</span>
                    <div>
                        <p class="text-sm font-semibold text-amber-300">
                            Perhatian
                        </p>
                        <p class="text-sm text-zinc-400 mt-1 leading-relaxed">
                            Setelah disimpan, jumlah kerusakan akan langsung mengurangi stok kelompok stok dan total persediaan bahan baku. Pastikan jumlah yang dicatat sesuai kondisi sebenarnya.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-5 border-t border-zinc-800">

                <a href="{{ route('raw-material-batch-damages.index') }}"
                   class="px-5 py-3 text-center rounded-xl border border-zinc-700 bg-zinc-800 text-zinc-300 hover:bg-zinc-700 font-semibold transition">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-3 rounded-xl bg-red-600 hover:bg-red-500 text-white font-semibold transition shadow-lg shadow-red-950/20">
                    Simpan Kerusakan
                </button>

            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const batchSelect = document.getElementById('raw_material_batch_id');
    const quantityInput = document.getElementById('quantity');
    const information = document.getElementById('batch-information');
    const materialName = document.getElementById('material-name');
    const remainingStock = document.getElementById('remaining-stock');
    const quantityHelp = document.getElementById('quantity-help');

    function updateBatchInformation() {
        const selectedOption = batchSelect.options[batchSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            information.classList.add('hidden');
            quantityInput.removeAttribute('max');
            quantityHelp.textContent =
                'Pilih kelompok stok terlebih dahulu untuk melihat batas jumlah kerusakan.';
            return;
        }

        const name = selectedOption.dataset.material;
        const unit = selectedOption.dataset.unit;
        const remaining = parseFloat(selectedOption.dataset.remaining);

        materialName.textContent = name;
        remainingStock.textContent =
            remaining.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' ' + unit;

        quantityInput.max = remaining;
        quantityHelp.textContent =
            'Jumlah kerusakan maksimal ' +
            remaining.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' ' + unit + '.';

        information.classList.remove('hidden');
    }

    batchSelect.addEventListener('change', updateBatchInformation);
    updateBatchInformation();
});
</script>

@endsection
