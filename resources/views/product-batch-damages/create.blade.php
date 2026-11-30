@extends('layouts.app')

@section('title', 'Catat Kerusakan Produk Jadi')

@section('content')
<div class="mx-auto max-w-5xl space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="transition hover:text-teal-400">Persediaan Produk</a>
                <span>/</span>
                <a href="{{ route('product-batch-damages.index') }}" class="transition hover:text-teal-400">Produk Rusak</a>
                <span>/</span>
                <span class="text-teal-400">Catat Kerusakan</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-300">
                        <span class="h-2 w-2 rounded-full bg-red-400"></span>
                        FORM PENCATATAN KERUSAKAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Catat Kerusakan Produk Jadi
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Catat produk jadi yang rusak, mengalami penurunan kualitas, atau sudah tidak layak dijual.
                    </p>
                </div>

                <a href="{{ route('product-batch-damages.index') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </section>

    {{-- VALIDASI --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-4">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>

                <div>
                    <p class="font-semibold text-red-300">Periksa kembali data berikut:</p>

                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-300">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- INFORMASI FORM --}}
    <section class="rounded-2xl border border-sky-500/20 bg-zinc-900 p-5">
        <div class="flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-sky-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
            </div>

            <div>
                <h3 class="font-semibold text-white">Petunjuk Pencatatan</h3>

                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                    Pilih batch produk yang mengalami kerusakan, masukkan jumlah produk yang rusak,
                    kemudian lengkapi alasan dan tanggal kerusakan. Pastikan jumlah yang dicatat
                    tidak melebihi sisa stok batch.
                </p>
            </div>
        </div>
    </section>

    {{-- FORM --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-red-500/20 bg-red-500/10 text-red-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">Informasi Kerusakan</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Lengkapi informasi produk jadi yang mengalami kerusakan.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('product-batch-damages.store') }}"
              method="POST"
              class="space-y-6 p-5 sm:p-6">

            @csrf

            {{-- BATCH PRODUK --}}
            <div>
                <label for="product_batch_id" class="mb-2 block text-sm font-semibold text-slate-300">
                    Batch Produk Jadi <span class="text-red-400">*</span>
                </label>

                <select name="product_batch_id"
                        id="product_batch_id"
                        required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    <option value="">-- Pilih Batch Produk Jadi --</option>

                    @forelse ($batches as $batch)
                        <option value="{{ $batch->id }}"
                                data-product="{{ $batch->product->name }}"
                                data-code="{{ $batch->batch_code }}"
                                data-remaining="{{ $batch->remaining_quantity }}"
                                {{ (string) old('product_batch_id') === (string) $batch->id ? 'selected' : '' }}>

                            {{ $batch->product->name }}
                            | {{ $batch->batch_code }}
                            | Sisa: {{ number_format((float) $batch->remaining_quantity, 2, ',', '.') }} Kg

                        </option>
                    @empty
                        <option value="" disabled>
                            Tidak ada batch produk dengan stok tersedia.
                        </option>
                    @endforelse

                </select>

                @error('product_batch_id')
                    <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- INFORMASI BATCH --}}
            <div id="batch-information"
                 class="hidden rounded-xl border border-teal-500/20 bg-teal-500/5 p-4">

                <div class="mb-4 flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-500/10 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-teal-300">Informasi Stok Batch</h3>
                        <p class="text-xs text-slate-500">Informasi berdasarkan batch yang dipilih.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-3">
                        <p class="text-xs text-slate-500">Nama Produk</p>
                        <p id="product-name" class="mt-2 break-words text-sm font-semibold text-white">-</p>
                    </div>

                    <div class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-3">
                        <p class="text-xs text-slate-500">Kode Batch</p>
                        <p id="batch-code" class="mt-2 break-words text-sm font-semibold text-white">-</p>
                    </div>

                    <div class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-3">
                        <p class="text-xs text-slate-500">Sisa Stok Batch</p>
                        <p id="remaining-stock" class="mt-2 text-sm font-bold text-teal-400">-</p>
                    </div>

                </div>
            </div>

            {{-- JUMLAH KERUSAKAN --}}
            <div>
                <label for="quantity" class="mb-2 block text-sm font-semibold text-slate-300">
                    Jumlah Produk Rusak (Kg) <span class="text-red-400">*</span>
                </label>

                <input type="number"
                       name="quantity"
                       id="quantity"
                       value="{{ old('quantity') }}"
                       min="0.01"
                       max="9999999999.99"
                       step="0.01"
                       required
                       placeholder="Masukkan jumlah produk yang rusak"
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                <p id="quantity-help" class="mt-2 text-xs text-slate-500">
                    Pilih batch terlebih dahulu untuk melihat batas jumlah kerusakan.
                </p>

                @error('quantity')
                    <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- ALASAN KERUSAKAN --}}
            <div>
                <label for="reason" class="mb-2 block text-sm font-semibold text-slate-300">
                    Alasan Kerusakan <span class="text-red-400">*</span>
                </label>

                <select name="reason"
                        id="reason"
                        required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    <option value="">-- Pilih Alasan Kerusakan --</option>

                    <option value="stale" {{ old('reason') === 'stale' ? 'selected' : '' }}>
                        Melempem atau Tidak Renyah
                    </option>

                    <option value="moldy" {{ old('reason') === 'moldy' ? 'selected' : '' }}>
                        Berjamur
                    </option>

                    <option value="damaged_packaging" {{ old('reason') === 'damaged_packaging' ? 'selected' : '' }}>
                        Kemasan Rusak
                    </option>

                    <option value="unfit_for_sale" {{ old('reason') === 'unfit_for_sale' ? 'selected' : '' }}>
                        Tidak Layak Dijual
                    </option>

                    <option value="other" {{ old('reason') === 'other' ? 'selected' : '' }}>
                        Lainnya
                    </option>

                </select>

                @error('reason')
                    <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- TANGGAL KERUSAKAN --}}
            <div>
                <label for="damage_date" class="mb-2 block text-sm font-semibold text-slate-300">
                    Tanggal Kerusakan <span class="text-red-400">*</span>
                </label>

                <input type="date"
                       name="damage_date"
                       id="damage_date"
                       value="{{ old('damage_date', now()->format('Y-m-d')) }}"
                       max="{{ now()->format('Y-m-d') }}"
                       required
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                @error('damage_date')
                    <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- KETERANGAN --}}
            <div>
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-300">
                    Keterangan Tambahan
                </label>

                <textarea name="description"
                          id="description"
                          rows="4"
                          maxlength="2000"
                          placeholder="Contoh: Produk ditemukan dalam kondisi melempem dan tidak layak dijual."
                          class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('description') }}</textarea>

                <p class="mt-2 text-xs text-slate-500">Maksimal 2.000 karakter.</p>

                @error('description')
                    <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- PERINGATAN --}}
            <div class="rounded-2xl border border-amber-500/20 bg-amber-500/5 p-4">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-amber-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-amber-300">Perhatian Sebelum Menyimpan</h3>

                        <p class="mt-2 text-sm leading-relaxed text-slate-400">
                            Setelah disimpan, jumlah kerusakan akan langsung mengurangi stok batch
                            dan total stok produk jadi. Pastikan batch, alasan, tanggal, dan jumlah
                            yang dicatat sudah sesuai dengan kondisi sebenarnya.
                        </p>
                    </div>
                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('product-batch-damages.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-red-950/20 transition hover:bg-red-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Kerusakan
                </button>

            </div>

        </form>
    </section>

    {{-- KETERANGAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
        <h3 class="font-semibold text-white">Hal yang Perlu Diperhatikan</h3>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-red-400"></span>

                <div>
                    <p class="text-sm font-semibold text-red-300">Pengurangan Stok Otomatis</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Jumlah produk rusak akan mengurangi stok batch dan total persediaan produk setelah pencatatan berhasil.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-teal-400"></span>

                <div>
                    <p class="text-sm font-semibold text-teal-300">Riwayat Tersimpan</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Data kerusakan akan tersimpan dan dapat diperiksa kembali melalui halaman riwayat Produk Rusak.
                    </p>
                </div>
            </div>

        </div>
    </section>

</div>

{{-- SCRIPT INFORMASI BATCH --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const batchSelect = document.getElementById('product_batch_id');
    const quantityInput = document.getElementById('quantity');
    const information = document.getElementById('batch-information');
    const productName = document.getElementById('product-name');
    const batchCode = document.getElementById('batch-code');
    const remainingStock = document.getElementById('remaining-stock');
    const quantityHelp = document.getElementById('quantity-help');

    function formatQuantity(value) {
        return Number(value).toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function validateQuantity() {
        const max = parseFloat(quantityInput.max);
        const value = parseFloat(quantityInput.value);

        if (!isNaN(max) && !isNaN(value) && value > max) {
            quantityInput.setCustomValidity(
                'Jumlah kerusakan tidak boleh melebihi sisa stok batch.'
            );
            return;
        }

        quantityInput.setCustomValidity('');
    }

    function updateBatchInformation() {
        const selectedOption = batchSelect.options[batchSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            information.classList.add('hidden');
            quantityInput.removeAttribute('max');

            quantityHelp.textContent =
                'Pilih batch terlebih dahulu untuk melihat batas jumlah kerusakan.';

            quantityInput.setCustomValidity('');
            return;
        }

        const name = selectedOption.dataset.product;
        const code = selectedOption.dataset.code;
        const remaining = parseFloat(selectedOption.dataset.remaining);

        productName.textContent = name;
        batchCode.textContent = code;
        remainingStock.textContent = formatQuantity(remaining) + ' Kg';

        quantityInput.max = remaining;

        quantityHelp.textContent =
            'Jumlah kerusakan maksimal ' + formatQuantity(remaining) + ' Kg.';

        information.classList.remove('hidden');

        validateQuantity();
    }

    batchSelect.addEventListener('change', updateBatchInformation);
    quantityInput.addEventListener('input', validateQuantity);

    // Menampilkan informasi batch yang sudah dipilih,
    // termasuk ketika halaman kembali setelah validasi gagal.
    updateBatchInformation();

});
</script>

@endsection
