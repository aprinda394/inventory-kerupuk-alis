@extends('layouts.app')

@section('title', 'Tambah Distribusi Produk')

@section('content')
<div class="mx-auto w-full max-w-3xl space-y-6">

    {{-- NAVIGASI --}}
    <div class="flex items-center gap-2 text-sm text-zinc-400">
        <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
        <span>/</span>
        <a href="{{ route('product-stock-transactions.index') }}" class="transition hover:text-teal-400">Distribusi Produk</a>
        <span>/</span>
        <span class="font-medium text-zinc-200">Tambah Distribusi</span>
    </div>

    <div>
        <a href="{{ route('product-stock-transactions.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-zinc-400 transition hover:text-teal-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Distribusi Produk
        </a>

        <h1 class="mt-3 text-2xl font-bold tracking-tight text-zinc-100">
            Tambah Distribusi Produk
        </h1>
        <p class="mt-1 text-sm text-zinc-400">
            Catat produk jadi yang keluar dari gudang.
        </p>
    </div>

    {{-- INFORMASI KONVERSI --}}
    <div class="rounded-xl border border-teal-500/20 bg-teal-500/5 p-4">
        <div class="flex items-start gap-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-teal-500/10 text-teal-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-teal-300">Standar Konversi Produk</p>

                <div class="mt-3 grid grid-cols-3 gap-2 text-sm text-zinc-300">
                    <div class="rounded-lg border border-zinc-700 bg-zinc-900 p-3 text-center">
                        <p class="font-bold text-zinc-100">1 Pcs</p>
                        <p class="mt-1 text-teal-400">0,2 Kg</p>
                    </div>
                    <div class="rounded-lg border border-zinc-700 bg-zinc-900 p-3 text-center">
                        <p class="font-bold text-zinc-100">1 Kg</p>
                        <p class="mt-1 text-teal-400">1 Kg</p>
                    </div>
                    <div class="rounded-lg border border-zinc-700 bg-zinc-900 p-3 text-center">
                        <p class="font-bold text-zinc-100">1 Bal</p>
                        <p class="mt-1 text-teal-400">5 Kg</p>
                    </div>
                </div>

                <p class="mt-3 text-xs leading-relaxed text-zinc-400">
                    Stok produk selalu disimpan dalam Kg. Jumlah distribusi otomatis dikonversi ke Kg sebelum mengurangi stok.
                </p>
            </div>
        </div>
    </div>

    {{-- FORM --}}
    <div class="overflow-hidden rounded-xl border border-zinc-700 bg-[#18181b] shadow-sm">
        <div class="border-b border-zinc-700 px-5 py-4 sm:px-6">
            <h2 class="text-base font-semibold text-zinc-100">Formulir Distribusi</h2>
            <p class="mt-1 text-sm text-zinc-400">Lengkapi informasi produk yang akan didistribusikan.</p>
        </div>

        <form action="{{ route('product-stock-transactions.store') }}"
              method="POST"
              id="transaction-form"
              class="space-y-6 p-5 sm:p-6">
            @csrf

            <input type="hidden" name="type" value="out">

            {{-- PRODUK --}}
            <div>
                <label for="product_id" class="mb-2 block text-sm font-semibold text-zinc-200">
                    Produk <span class="text-red-400">*</span>
                </label>

                <select name="product_id"
                        id="product_id"
                        required
                        class="w-full rounded-lg border border-zinc-700 bg-[#111114] px-3 py-2.5 text-sm text-zinc-200 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 @error('product_id') border-red-500 @enderror">
                    <option value="">Pilih produk</option>

                    @foreach ($products as $product)
                        <option value="{{ $product->id }}"
                                data-stock="{{ $product->stock }}"
                                {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} ({{ $product->code ?? 'Tanpa kode' }})
                        </option>
                    @endforeach
                </select>

                @error('product_id')
                    <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                @enderror

                @if ($products->isEmpty())
                    <div class="mt-3 rounded-lg border border-amber-500/20 bg-amber-500/5 p-3 text-sm text-amber-300">
                        Belum ada produk. Tambahkan produk terlebih dahulu sebelum melakukan distribusi.
                    </div>
                @endif
            </div>

            {{-- STOK TERSEDIA --}}
            <div class="rounded-xl border border-zinc-700 bg-[#111114] p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-teal-500/10 text-teal-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-zinc-400">Stok Produk Saat Ini</p>
                        <p id="current-stock" class="mt-0.5 text-xl font-bold tabular-nums text-zinc-100">
                            Pilih produk terlebih dahulu
                        </p>
                    </div>
                </div>

                <p class="mt-3 border-t border-zinc-700 pt-3 text-xs text-zinc-500">
                    Stok utama produk menggunakan satuan Kg.
                </p>
            </div>

            {{-- SATUAN --}}
            <div>
                <label for="unit" class="mb-2 block text-sm font-semibold text-zinc-200">
                    Satuan Distribusi <span class="text-red-400">*</span>
                </label>

                <select name="unit"
                        id="unit"
                        required
                        class="w-full rounded-lg border border-zinc-700 bg-[#111114] px-3 py-2.5 text-sm text-zinc-200 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 @error('unit') border-red-500 @enderror">
                    <option value="Kg" {{ old('unit', 'Kg') === 'Kg' ? 'selected' : '' }}>Kilogram (Kg)</option>
                    <option value="Pcs" {{ old('unit') === 'Pcs' ? 'selected' : '' }}>Pieces (Pcs)</option>
                    <option value="Bal" {{ old('unit') === 'Bal' ? 'selected' : '' }}>Bal</option>
                </select>

                @error('unit')
                    <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- JUMLAH --}}
            <div>
                <label for="quantity" class="mb-2 block text-sm font-semibold text-zinc-200">
                    Jumlah Distribusi <span class="text-red-400">*</span>
                </label>

                <input type="number"
                       name="quantity"
                       id="quantity"
                       value="{{ old('quantity') }}"
                       min="0.01"
                       step="0.01"
                       required
                       placeholder="Masukkan jumlah distribusi"
                       class="w-full rounded-lg border border-zinc-700 bg-[#111114] px-3 py-2.5 text-sm text-zinc-200 outline-none transition placeholder:text-zinc-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 @error('quantity') border-red-500 @enderror">

                @error('quantity')
                    <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                @enderror

                <p id="quantity-hint" class="mt-1.5 text-xs text-zinc-500">
                    Masukkan jumlah distribusi dalam Kg.
                </p>

                <div class="mt-3 rounded-lg border border-teal-500/20 bg-teal-500/5 p-3">
                    <p class="text-xs font-medium text-teal-400">Hasil Konversi ke Stok Kg</p>
                    <p id="conversion-result" class="mt-1 text-lg font-bold text-teal-300">0 Kg</p>
                </div>

                <p id="stock-warning" class="mt-2 hidden rounded-lg border border-red-500/20 bg-red-500/5 px-3 py-2 text-sm text-red-400" role="alert"></p>
            </div>

            {{-- TANGGAL --}}
            <div>
                <label for="transaction_date" class="mb-2 block text-sm font-semibold text-zinc-200">
                    Tanggal Distribusi <span class="text-red-400">*</span>
                </label>

                <input type="date"
                       name="transaction_date"
                       id="transaction_date"
                       value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                       required
                       class="w-full rounded-lg border border-zinc-700 bg-[#111114] px-3 py-2.5 text-sm text-zinc-200 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 @error('transaction_date') border-red-500 @enderror">

                @error('transaction_date')
                    <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- CATATAN --}}
            <div>
                <label for="description" class="mb-2 block text-sm font-semibold text-zinc-200">
                    Catatan Distribusi
                </label>

                <textarea name="description"
                          id="description"
                          rows="4"
                          maxlength="1000"
                          placeholder="Contoh: Didistribusikan ke Toko Barokah, Pasar Haurwangi, atau pesanan pelanggan..."
                          class="w-full rounded-lg border border-zinc-700 bg-[#111114] px-3 py-2.5 text-sm text-zinc-200 outline-none transition placeholder:text-zinc-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                @enderror

                <p class="mt-1 text-xs text-zinc-500">
                    Opsional. Isi tujuan distribusi atau informasi tambahan, maksimal 1.000 karakter.
                </p>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse gap-3 border-t border-zinc-700 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('product-stock-transactions.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-zinc-600 bg-transparent px-5 py-2.5 text-sm font-semibold text-zinc-300 transition hover:bg-zinc-800">
                    Batal
                </a>

                <button type="submit"
                        id="submit-button"
                        {{ $products->isEmpty() ? 'disabled' : '' }}
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 focus:ring-offset-[#18181b] disabled:cursor-not-allowed disabled:opacity-40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Distribusi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const productSelect = document.getElementById('product_id');
    const unitSelect = document.getElementById('unit');
    const quantityInput = document.getElementById('quantity');
    const currentStock = document.getElementById('current-stock');
    const conversionResult = document.getElementById('conversion-result');
    const quantityHint = document.getElementById('quantity-hint');
    const stockWarning = document.getElementById('stock-warning');
    const submitButton = document.getElementById('submit-button');

    const conversion = {
        Kg: 1,
        Pcs: 0.2,
        Bal: 5
    };

    let availableStock = null;

    function formatNumber(number) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        }).format(number);
    }

    function updateStock() {
        const selectedOption = productSelect.options[productSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            availableStock = null;
            currentStock.textContent = 'Pilih produk terlebih dahulu';
        } else {
            availableStock = Number(selectedOption.dataset.stock || 0);
            currentStock.textContent = formatNumber(availableStock) + ' Kg';
        }

        checkQuantity();
    }

    function updateUnit() {
        const unit = unitSelect.value;

        if (unit === 'Pcs') {
            quantityInput.step = '1';
            quantityInput.min = '1';
            quantityHint.textContent = 'Masukkan jumlah Pcs dalam bilangan bulat. 1 Pcs = 0,2 Kg.';
        } else if (unit === 'Bal') {
            quantityInput.step = '1';
            quantityInput.min = '1';
            quantityHint.textContent = 'Masukkan jumlah Bal dalam bilangan bulat. 1 Bal = 5 Kg.';
        } else {
            quantityInput.step = '0.01';
            quantityInput.min = '0.01';
            quantityHint.textContent = 'Masukkan jumlah Kg. Angka desimal diperbolehkan, maksimal 2 angka di belakang koma.';
        }

        checkQuantity();
    }

    function checkQuantity() {
        const quantityText = quantityInput.value;
        const quantity = Number(quantityText);
        const unit = unitSelect.value;
        const factor = conversion[unit] || 1;
        const convertedQuantity = quantity * factor;

        const hasProduct = availableStock !== null;
        const hasQuantity = quantityText !== '' &&
            Number.isFinite(quantity) &&
            quantity > 0;

        const isWholeUnit = unit === 'Kg' || Number.isInteger(quantity);

        const hasValidDecimal = unit !== 'Kg' ||
            Math.abs(
                quantity * 100 - Math.round(quantity * 100)
            ) < 0.0000001;

        const exceedsStock = hasProduct &&
            hasQuantity &&
            convertedQuantity > availableStock + 0.0000001;

        conversionResult.textContent = hasQuantity
            ? formatNumber(convertedQuantity) + ' Kg'
            : '0 Kg';

        let warning = '';

        if (hasQuantity && !isWholeUnit) {
            warning = 'Jumlah Pcs dan Bal harus berupa bilangan bulat.';
        } else if (hasQuantity && !hasValidDecimal) {
            warning = 'Jumlah Kg maksimal menggunakan 2 angka di belakang koma.';
        } else if (exceedsStock) {
            warning = 'Stok tidak mencukupi. Stok tersedia ' +
                formatNumber(availableStock) + ' Kg, sedangkan kebutuhan ' +
                formatNumber(convertedQuantity) + ' Kg.';
        }

        stockWarning.textContent = warning;
        stockWarning.classList.toggle('hidden', warning === '');

        submitButton.disabled =
            !hasProduct ||
            !hasQuantity ||
            !isWholeUnit ||
            !hasValidDecimal ||
            exceedsStock;
    }

    productSelect.addEventListener('change', updateStock);
    unitSelect.addEventListener('change', updateUnit);
    quantityInput.addEventListener('input', checkQuantity);

    updateStock();
    updateUnit();
});
</script>
@endsection
