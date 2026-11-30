@extends('layouts.app')

@section('content')
@include('partials.inventory-module-styles')

<div class="inventory-module max-w-4xl mx-auto space-y-6">

    <div>
        <div class="flex items-center gap-2 text-sm text-zinc-400 mb-2">
            <a href="{{ route('dashboard') }}" class="hover:text-teal-400">Dashboard</a>
            <span>/</span>
            <a href="{{ route('product-batch-damages.index') }}" class="hover:text-teal-400">Kerusakan Produk Jadi</a>
            <span>/</span>
            <span class="text-zinc-200">Edit Kerusakan</span>
        </div>

        <h1 class="text-2xl font-bold text-white">Edit Kerusakan Produk Jadi</h1>
        <p class="text-sm text-zinc-400 mt-1">
            Perbarui informasi kerusakan produk yang sudah dicatat.
        </p>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4">
            <p class="font-semibold text-red-300 mb-2">Periksa kembali data berikut:</p>
            <ul class="list-disc list-inside text-sm text-red-200 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 overflow-hidden">

        <div class="px-6 py-5 border-b border-zinc-800">
            <p class="font-semibold text-white">Informasi Kerusakan</p>
            <p class="text-sm text-zinc-400 mt-1">
                Kode: {{ $productBatchDamage->damage_code }}
            </p>
        </div>

        <form action="{{ route('product-batch-damages.update', $productBatchDamage->id) }}"
              method="POST"
              class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-zinc-200 mb-2">
                    Kelompok Stok Produk Jadi <span class="text-red-400">*</span>
                </label>

                <select name="product_batch_id" id="product_batch_id" required
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    @foreach ($batches as $batch)
                        <option value="{{ $batch->id }}"
                            data-product="{{ $batch->product->name }}"
                            data-code="{{ $batch->batch_code }}"
                            data-remaining="{{ $batch->remaining_quantity }}"
                            {{ old('product_batch_id', $productBatchDamage->product_batch_id) == $batch->id ? 'selected' : '' }}>

                            {{ $batch->product->name }}
                            | {{ $batch->batch_code }}
                            | Sisa: {{ number_format((float) $batch->remaining_quantity, 2, ',', '.') }} Kg
                        </option>
                    @endforeach
                </select>

                @error('product_batch_id')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div id="batch-information"
                class="rounded-xl border border-teal-500/20 bg-teal-500/5 p-5">
                <p class="text-sm font-semibold text-teal-300 mb-3">Informasi Kelompok Stok</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-xs text-zinc-500">Nama Produk</p>
                        <p id="product-name" class="font-semibold text-white">-</p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500">Kode Kelompok Stok</p>
                        <p id="batch-code" class="font-semibold text-white">-</p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500">Sisa Stok</p>
                        <p id="remaining-stock" class="font-semibold text-teal-300">-</p>
                    </div>
                </div>
            </div>

            <div>
                <label for="quantity" class="block text-sm font-medium text-zinc-200 mb-2">
                    Jumlah Produk Rusak (Kg) <span class="text-red-400">*</span>
                </label>

                <input type="number" name="quantity" id="quantity"
                    value="{{ old('quantity', $productBatchDamage->quantity) }}"
                    min="0.01" step="0.01" required
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                <p id="quantity-help" class="text-xs text-zinc-500 mt-2"></p>

                @error('quantity')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reason" class="block text-sm font-medium text-zinc-200 mb-2">
                    Alasan Kerusakan <span class="text-red-400">*</span>
                </label>

                <select name="reason" id="reason" required
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    @foreach ([
                        'stale' => 'Melempem atau Tidak Renyah',
                        'moldy' => 'Berjamur',
                        'damaged_packaging' => 'Kemasan Rusak',
                        'unfit_for_sale' => 'Tidak Layak Dijual',
                        'other' => 'Lainnya',
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            {{ old('reason', $productBatchDamage->reason) == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                @error('reason')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="damage_date" class="block text-sm font-medium text-zinc-200 mb-2">
                    Tanggal Kerusakan <span class="text-red-400">*</span>
                </label>

                <input type="date" name="damage_date" id="damage_date"
                    value="{{ old('damage_date', $productBatchDamage->damage_date->format('Y-m-d')) }}"
                    max="{{ now()->format('Y-m-d') }}" required
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                @error('damage_date')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-zinc-200 mb-2">
                    Keterangan Tambahan
                </label>

                <textarea name="description" id="description" rows="4" maxlength="2000"
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 text-zinc-100 px-4 py-3 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    placeholder="Tambahkan keterangan jika diperlukan">{{ old('description', $productBatchDamage->description) }}</textarea>

                @error('description')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-4">
                <p class="text-sm font-semibold text-amber-300">Perhatian</p>
                <p class="text-sm text-zinc-400 mt-1">
                    Perubahan jumlah atau kelompok stok akan menyesuaikan stok produk dan riwayat transaksi secara otomatis.
                </p>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-5 border-t border-zinc-800">
                <a href="{{ route('product-batch-damages.show', $productBatchDamage->id) }}"
                    class="px-5 py-3 text-center rounded-xl border border-zinc-700 bg-zinc-800 text-zinc-300 hover:bg-zinc-700 font-semibold">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-3 rounded-xl bg-teal-600 hover:bg-teal-500 text-white font-semibold">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('product_batch_id');
    const quantity = document.getElementById('quantity');

    function updateInformation() {
        const option = select.options[select.selectedIndex];

        if (!option || !option.value) return;

        const remaining = parseFloat(option.dataset.remaining || 0);

        document.getElementById('product-name').textContent = option.dataset.product;
        document.getElementById('batch-code').textContent = option.dataset.code;
        document.getElementById('remaining-stock').textContent =
            remaining.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' Kg';

        quantity.max = remaining;

        document.getElementById('quantity-help').textContent =
            'Sisa stok kelompok stok saat ini: ' +
            remaining.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' Kg.';
    }

    select.addEventListener('change', updateInformation);
    updateInformation();
});
</script>
@endsection
