@extends('layouts.app')

@section('title', 'Edit Instruksi Pembelian')

@section('content')

@php
    $existingItems = old('items');

    if (!is_array($existingItems)) {
        $existingItems = $purchaseRequest->items->map(function ($item) {
            return [
                'raw_material_id' => $item->raw_material_id,
                'requested_quantity' => $item->requested_quantity,
            ];
        })->toArray();
    }

    if (empty($existingItems)) {
        $existingItems = [
            ['raw_material_id' => '', 'requested_quantity' => '']
        ];
    }
@endphp

<div class="mx-auto max-w-5xl space-y-6">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-5 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <a href="{{ route('owner.purchase-requests.index') }}" class="transition hover:text-teal-400">
                    Pembelian Bahan Baku
                </a>
                <span>/</span>
                <a href="{{ route('owner.purchase-requests.show', $purchaseRequest->id) }}" class="transition hover:text-teal-400">
                    Detail
                </a>
                <span>/</span>
                <span class="text-slate-300">Edit</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        EDIT INSTRUKSI
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Edit Instruksi Pembelian
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Perbarui rincian instruksi
                        <span class="font-semibold text-teal-300">
                            {{ $purchaseRequest->request_code }}
                        </span>
                    </p>
                </div>

                <a href="{{ route('owner.purchase-requests.show', $purchaseRequest->id) }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm font-semibold text-slate-300 transition hover:border-teal-500/30 hover:bg-zinc-700 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </section>

    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
            <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>

            <ul class="mt-3 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI STATUS --}}
    <section class="rounded-2xl border border-teal-500/20 bg-teal-500/5 p-4 sm:p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
            </div>

            <div>
                <h2 class="text-sm font-bold text-teal-300">
                    Instruksi Masih Dapat Diedit
                </h2>

                <p class="mt-1 text-sm leading-relaxed text-slate-400">
                    Admin belum mengirim WhatsApp kepada Petugas Pembeli Bahan Baku. Setelah perubahan disimpan, Admin akan menerima notifikasi bahwa instruksi ini telah diperbarui.
                </p>
            </div>
        </div>
    </section>

    {{-- INFORMASI PENGAJUAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg sm:p-6">
        <h2 class="text-base font-bold text-white">
            Informasi Instruksi
        </h2>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Kode Instruksi
                </p>
                <p class="mt-2 font-semibold text-teal-300">
                    {{ $purchaseRequest->request_code }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Tanggal Dibuat
                </p>
                <p class="mt-2 font-semibold text-white">
                    {{ $purchaseRequest->created_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                    Status
                </p>
                <p class="mt-2">
                    <span class="inline-flex rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                        Disetujui
                    </span>
                </p>
            </div>

        </div>
    </section>

    {{-- FORM EDIT --}}
    <form action="{{ route('owner.purchase-requests.update', $purchaseRequest->id) }}"
          method="POST"
          id="purchaseRequestForm"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- RINCIAN BAHAN BAKU --}}
        <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

            <div class="flex flex-col gap-3 border-b border-zinc-800 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="text-lg font-bold text-white">
                        Rincian Bahan Baku
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Ubah bahan baku dan jumlah kebutuhan sesuai instruksi terbaru.
                    </p>
                </div>

                <button type="button"
                        id="addItemButton"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-teal-500/30 bg-teal-500/10 px-4 py-2.5 text-sm font-semibold text-teal-300 transition hover:bg-teal-500/20">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                    </svg>

                    Tambah Bahan
                </button>
            </div>

            <div class="space-y-4 p-5 sm:p-6" id="itemsContainer">

                @foreach($existingItems as $index => $oldItem)

                    <div class="item-row rounded-xl border border-zinc-800 bg-zinc-950/60 p-4"
                         data-index="{{ $index }}">

                        <div class="mb-4 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="item-number flex h-7 w-7 items-center justify-center rounded-lg bg-teal-500/10 text-xs font-bold text-teal-400">
                                    {{ $index + 1 }}
                                </span>

                                <span class="text-sm font-semibold text-slate-200">
                                    Bahan Baku
                                </span>
                            </div>

                            <button type="button"
                                    class="remove-item rounded-lg p-2 text-slate-500 transition hover:bg-red-500/10 hover:text-red-400"
                                    title="Hapus bahan baku">

                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            {{-- PILIH BAHAN --}}
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-300">
                                    Pilih Bahan Baku
                                    <span class="text-red-400">*</span>
                                </label>

                                <select name="items[{{ $index }}][raw_material_id]"
                                        required
                                        class="material-select w-full rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10">

                                    <option value="">-- Pilih Bahan Baku --</option>

                                    @foreach($rawMaterials as $material)
                                        <option value="{{ $material->id }}"
                                            {{ (string) ($oldItem['raw_material_id'] ?? '') === (string) $material->id ? 'selected' : '' }}>

                                            {{ $material->name }}

                                            @if($material->code)
                                                ({{ $material->code }})
                                            @endif

                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- JUMLAH --}}
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-300">
                                    Jumlah Kebutuhan
                                    <span class="text-red-400">*</span>
                                </label>

                                <div class="flex">

                                    <input type="number"
                                           name="items[{{ $index }}][requested_quantity]"
                                           value="{{ $oldItem['requested_quantity'] ?? '' }}"
                                           min="0.01"
                                           step="0.01"
                                           required
                                           placeholder="Contoh: 25"
                                           class="w-full rounded-l-xl border border-r-0 border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10">

                                    <span class="material-unit flex min-w-16 items-center justify-center rounded-r-xl border border-zinc-700 bg-zinc-800 px-3 text-xs font-semibold text-slate-400">
                                        Satuan
                                    </span>

                                </div>

                                <p class="mt-2 text-xs text-slate-500">
                                    Satuan mengikuti satuan bahan baku.
                                </p>
                            </div>

                        </div>
                    </div>

                @endforeach

            </div>

            <div class="border-t border-zinc-800 bg-zinc-950/30 px-5 py-3 sm:px-6">
                <p class="text-xs text-slate-500">
                    Bahan baku tidak boleh dipilih lebih dari satu kali.
                </p>
            </div>

        </section>

        {{-- CATATAN --}}
        <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

            <div class="border-b border-zinc-800 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-bold text-white">
                    Catatan Instruksi
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Perbarui catatan kebutuhan pembelian jika diperlukan.
                </p>
            </div>

            <div class="p-5 sm:p-6">

                <label for="request_notes" class="mb-2 block text-sm font-medium text-slate-300">
                    Catatan Owner
                    <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                </label>

                <textarea id="request_notes"
                          name="request_notes"
                          rows="4"
                          maxlength="2000"
                          placeholder="Masukkan catatan tambahan..."
                          class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm leading-relaxed text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10">{{ old('request_notes', $purchaseRequest->request_notes) }}</textarea>

                <div class="mt-2 flex justify-between text-xs text-slate-500">
                    <span>Maksimal 2.000 karakter.</span>
                    <span id="notesCounter">0/2000</span>
                </div>

            </div>
        </section>

        {{-- PERINGATAN --}}
        <section class="rounded-2xl border border-amber-500/20 bg-amber-500/5 p-4 sm:p-5">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                </svg>

                <div>
                    <h3 class="text-sm font-semibold text-amber-300">
                        Perhatian
                    </h3>

                    <p class="mt-1 text-sm leading-relaxed text-slate-400">
                        Perubahan akan menggantikan rincian bahan baku sebelumnya. Admin akan mendapatkan notifikasi untuk memeriksa instruksi yang telah diperbarui.
                    </p>
                </div>
            </div>
        </section>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-end">

            <a href="{{ route('owner.purchase-requests.show', $purchaseRequest->id) }}"
               class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-6 py-3 text-sm font-bold text-zinc-950 transition hover:bg-teal-400">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>

                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

{{-- TEMPLATE BARIS BAHAN BAKU --}}
<template id="itemTemplate">

    <div class="item-row rounded-xl border border-zinc-800 bg-zinc-950/60 p-4"
         data-index="__INDEX__">

        <div class="mb-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="item-number flex h-7 w-7 items-center justify-center rounded-lg bg-teal-500/10 text-xs font-bold text-teal-400">
                    1
                </span>

                <span class="text-sm font-semibold text-slate-200">
                    Bahan Baku
                </span>
            </div>

            <button type="button"
                    class="remove-item rounded-lg p-2 text-slate-500 transition hover:bg-red-500/10 hover:text-red-400"
                    title="Hapus bahan baku">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Pilih Bahan Baku
                    <span class="text-red-400">*</span>
                </label>

                <select name="items[__INDEX__][raw_material_id]"
                        required
                        class="material-select w-full rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10">

                    <option value="">-- Pilih Bahan Baku --</option>

                    @foreach($rawMaterials as $material)
                        <option value="{{ $material->id }}">
                            {{ $material->name }}
                            @if($material->code)
                                ({{ $material->code }})
                            @endif
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">
                    Jumlah Kebutuhan
                    <span class="text-red-400">*</span>
                </label>

                <div class="flex">
                    <input type="number"
                           name="items[__INDEX__][requested_quantity]"
                           min="0.01"
                           step="0.01"
                           required
                           placeholder="Contoh: 25"
                           class="w-full rounded-l-xl border border-r-0 border-zinc-700 bg-zinc-900 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10">

                    <span class="material-unit flex min-w-16 items-center justify-center rounded-r-xl border border-zinc-700 bg-zinc-800 px-3 text-xs font-semibold text-slate-400">
                        Satuan
                    </span>
                </div>

                <p class="mt-2 text-xs text-slate-500">
                    Satuan mengikuti satuan bahan baku.
                </p>
            </div>

        </div>
    </div>

</template>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('itemsContainer');
    const addButton = document.getElementById('addItemButton');
    const template = document.getElementById('itemTemplate');
    const notes = document.getElementById('request_notes');
    const notesCounter = document.getElementById('notesCounter');
    const form = document.getElementById('purchaseRequestForm');

    const materialUnits = @json(
        $rawMaterials->mapWithKeys(fn($material) => [
            $material->id => $material->unit
        ])
    );

    let nextIndex = Math.max(
        -1,
        ...Array.from(container.querySelectorAll('.item-row'))
            .map(row => Number(row.dataset.index))
    ) + 1;

    function updateRows() {

        const rows = Array.from(
            container.querySelectorAll('.item-row')
        );

        rows.forEach((row, index) => {

            row.querySelector('.item-number').textContent = index + 1;

            const removeButton = row.querySelector('.remove-item');

            if (rows.length > 1) {
                removeButton.classList.remove('hidden');
            } else {
                removeButton.classList.add('hidden');
            }
        });

        updateDuplicateOptions();
    }

    function updateDuplicateOptions() {

        const selects = Array.from(
            container.querySelectorAll('.material-select')
        );

        const selectedValues = selects
            .map(select => select.value)
            .filter(value => value !== '');

        selects.forEach(select => {

            Array.from(select.options).forEach(option => {

                if (!option.value) return;

                option.disabled =
                    selectedValues.includes(option.value)
                    && select.value !== option.value;

            });

        });
    }

    function updateUnit(select) {

        const row = select.closest('.item-row');
        const unitElement = row.querySelector('.material-unit');

        unitElement.textContent =
            materialUnits[select.value] || 'Satuan';
    }

    function addRow() {

        const html = template.innerHTML.replaceAll(
            '__INDEX__',
            nextIndex
        );

        container.insertAdjacentHTML('beforeend', html);

        nextIndex++;

        updateRows();
    }

    addButton.addEventListener('click', addRow);

    container.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-item');

        if (!removeButton) return;

        const rows = container.querySelectorAll('.item-row');

        if (rows.length <= 1) return;

        removeButton.closest('.item-row').remove();

        updateRows();
    });

    container.addEventListener('change', function (event) {

        if (!event.target.classList.contains('material-select')) {
            return;
        }

        updateUnit(event.target);
        updateDuplicateOptions();
    });

    container.querySelectorAll('.material-select').forEach(select => {
        updateUnit(select);
    });

    function updateNotesCounter() {
        notesCounter.textContent = `${notes.value.length}/2000`;
    }

    notes.addEventListener('input', updateNotesCounter);

    form.addEventListener('submit', function (event) {

        const rows = container.querySelectorAll('.item-row');
        const selected = [];

        if (rows.length === 0) {
            event.preventDefault();
            alert('Tambahkan minimal satu bahan baku.');
            return;
        }

        for (const row of rows) {

            const select = row.querySelector('.material-select');
            const quantity = row.querySelector('input[type="number"]');

            if (
                !select.value ||
                !quantity.value ||
                Number(quantity.value) <= 0
            ) {
                event.preventDefault();
                alert('Lengkapi pilihan bahan baku dan jumlah kebutuhannya.');
                return;
            }

            if (selected.includes(select.value)) {
                event.preventDefault();
                alert('Bahan baku tidak boleh dipilih lebih dari satu kali.');
                return;
            }

            selected.push(select.value);
        }

        if (!confirm('Simpan perubahan instruksi pembelian ini? Admin akan menerima notifikasi.')) {
            event.preventDefault();
        }
    });

    updateRows();
    updateNotesCounter();

});
</script>

@endsection
