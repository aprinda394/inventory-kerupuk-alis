@extends('layouts.app')

@section('title', 'Edit Pengajuan Pembelian')

@section('content')

@php
    $oldItems = old('items');

    if ($oldItems === null) {
        $oldItems = $purchaseRequest->items->map(function ($item) {
            return [
                'raw_material_id' => $item->raw_material_id,
                'requested_quantity' => $item->requested_quantity,
            ];
        })->toArray();
    }

    $selectedMaterialIds = collect($oldItems)
        ->pluck('raw_material_id')
        ->map(fn ($id) => (string) $id)
        ->all();

    $materialLookup = $rawMaterials->keyBy('id');

    $existingItemLookup = $purchaseRequest->items->keyBy('raw_material_id');

    $numericIndexes = collect(array_keys($oldItems))
        ->filter(fn ($key) => is_numeric($key));

    $nextIndex = $numericIndexes->isNotEmpty()
        ? ((int) $numericIndexes->max() + 1)
        : 0;

    $selectedContactId = old(
        'material_purchase_contact_id',
        $purchaseRequest->material_purchase_contact_id
    );
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-r from-zinc-900 via-zinc-900 to-teal-950 p-6 shadow-xl">
        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-teal-500/10 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 flex flex-wrap items-center gap-2 text-sm text-zinc-400">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">
                    Inventory
                </a>
                <span>/</span>
                <a href="{{ route('purchase-requests.index') }}" class="transition hover:text-teal-400">
                    Pengajuan Pembelian
                </a>
                <span>/</span>
                <a href="{{ route('purchase-requests.show', $purchaseRequest->id) }}" class="transition hover:text-teal-400">
                    Detail Pengajuan
                </a>
                <span>/</span>
                <span class="text-zinc-300">Edit</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-teal-400">
                        Manajemen Pembelian
                    </p>

                    <h1 class="text-2xl font-bold text-white sm:text-3xl">
                        Edit Pengajuan Pembelian
                    </h1>

                    <p class="mt-2 text-sm text-zinc-400">
                        Perbarui daftar bahan baku dan jumlah pembelian yang diajukan.
                    </p>
                </div>

                <a
                    href="{{ route('purchase-requests.show', $purchaseRequest->id) }}"
                    class="inline-flex w-fit items-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800/70 px-4 py-2.5 text-sm font-semibold text-zinc-300 transition hover:border-teal-500/40 hover:bg-zinc-700 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- INFORMASI PENGAJUAN --}}
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">
                    Kode Pengajuan
                </p>

                <p class="mt-1 text-lg font-bold text-white">
                    {{ $purchaseRequest->request_code }}
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-300">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                Menunggu Persetujuan
            </span>
        </div>
    </div>

    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4">
            <p class="mb-2 text-sm font-semibold text-red-400">
                Pengajuan belum dapat diperbarui:
            </p>

            <ul class="list-inside list-disc space-y-1 text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT --}}
    <form
        action="{{ route('purchase-requests.update', $purchaseRequest->id) }}"
        method="POST"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        {{-- PILIH KONTAK PETUGAS --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6 shadow-lg">

            <div class="mb-5 flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.69l1.5 4.5a1 1 0 01-.5 1.21l-2.13 1.06a11.04 11.04 0 005.42 5.42l1.06-2.13a1 1 0 011.21-.5l4.5 1.5a1 1 0 01.69.95V19a2 2 0 01-2 2h-1C9.16 21 3 14.84 3 7V5z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">
                        Kontak Petugas Pembeli Bahan Baku
                    </h2>

                    <p class="mt-1 text-sm text-zinc-400">
                        Pilih petugas yang akan menerima pengajuan melalui WhatsApp.
                    </p>
                </div>
            </div>

            <div>
                <label
                    for="material_purchase_contact_id"
                    class="mb-2 block text-sm font-semibold text-zinc-300"
                >
                    Pilih Kontak WhatsApp
                </label>

                <select
                    name="material_purchase_contact_id"
                    id="material_purchase_contact_id"
                    required
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                >
                    <option value="" class="bg-zinc-800">Pilih petugas</option>

                    @foreach($contacts as $contact)
                        <option
                            value="{{ $contact->id }}"
                            class="bg-zinc-800"
                            @selected((string) $selectedContactId === (string) $contact->id)
                        >
                            {{ $contact->name }}
                            - {{ $contact->whatsapp_number }}
                            @if(!$contact->is_active)
                                (Nonaktif - Kontak Lama)
                            @endif
                        </option>
                    @endforeach
                </select>

                @if($contacts->isEmpty())
                    <div class="mt-3 rounded-xl border border-red-500/30 bg-red-500/10 p-3">
                        <p class="text-sm text-red-300">
                            Belum ada kontak aktif.
                            Silakan tambahkan kontak terlebih dahulu.

                            <a
                                href="{{ route('material-purchase-contacts.create') }}"
                                class="font-semibold text-teal-400 underline hover:text-teal-300"
                            >
                                Tambah Kontak
                            </a>
                        </p>
                    </div>
                @endif

                @if($contacts->contains(fn ($contact) => !$contact->is_active))
                    <p class="mt-3 text-xs text-amber-400">
                        Kontak bertanda Nonaktif merupakan kontak lama yang masih digunakan oleh pengajuan ini.
                    </p>
                @endif
            </div>
        </div>

        {{-- DAFTAR BAHAN BAKU --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-800 px-6 py-5">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-white">
                            Daftar Bahan Baku
                        </h2>

                        <p class="mt-1 text-sm text-zinc-400">
                            Pilih beberapa bahan baku sekaligus, kemudian perbarui jumlah pembeliannya.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6 p-6">

                {{-- CATATAN --}}
                <div class="rounded-xl border border-teal-500/20 bg-teal-500/10 p-4">
                    <p class="text-sm leading-6 text-teal-200">
                        <span class="font-semibold text-teal-300">Catatan:</span>
                        Jumlah pembelian harus mengikuti satuan setiap bahan baku.
                        Contohnya, tepung menggunakan kg, minyak menggunakan liter,
                        dan plastik menggunakan satuan yang telah ditentukan.
                    </p>
                </div>

                {{-- PILIH BAHAN --}}
                <div>
                    <h3 class="mb-3 text-sm font-semibold text-white">
                        Pilih Bahan Baku
                    </h3>

                    @if($rawMaterials->isEmpty())
                        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">
                            Belum ada data bahan baku.
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                            @foreach($rawMaterials as $material)
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-zinc-700 bg-zinc-800/60 p-4 transition hover:border-teal-500/50 hover:bg-teal-500/5">

                                    <input
                                        type="checkbox"
                                        class="material-checkbox h-4 w-4 rounded border-zinc-600 bg-zinc-700 text-teal-500 focus:ring-teal-500 focus:ring-offset-zinc-900"
                                        value="{{ $material->id }}"
                                        data-code="{{ $material->code }}"
                                        data-name="{{ $material->name }}"
                                        data-unit="{{ $material->unit }}"
                                        data-stock="{{ $material->stock }}"
                                        @checked(in_array((string) $material->id, $selectedMaterialIds, true))
                                    >

                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-white">
                                            {{ $material->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-zinc-400">
                                            {{ $material->code }}
                                            <span class="mx-1 text-zinc-600">|</span>
                                            Stok:
                                            <span class="font-medium text-zinc-300">
                                                {{ $material->stock }} {{ $material->unit }}
                                            </span>
                                        </p>
                                    </div>

                                    <span class="text-xs text-zinc-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </span>

                                </label>
                            @endforeach

                        </div>
                    @endif
                </div>

                {{-- BAHAN TERPILIH --}}
                <div>
                    <div class="mb-3">
                        <h3 class="text-sm font-semibold text-white">
                            Bahan Baku Terpilih
                        </h3>

                        <p class="mt-1 text-xs text-zinc-400">
                            Perbarui jumlah pembelian atau hapus bahan yang tidak diperlukan.
                        </p>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-zinc-700">

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">

                                <thead class="bg-zinc-800 text-zinc-300">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold">Bahan Baku</th>
                                        <th class="px-4 py-3 font-semibold">Stok Saat Ini</th>
                                        <th class="px-4 py-3 font-semibold">Jumlah Pembelian</th>
                                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody id="selected-materials" class="divide-y divide-zinc-800">

                                    @foreach($oldItems as $index => $oldItem)

                                        @php
                                            $materialId = $oldItem['raw_material_id'] ?? null;

                                            $material = $materialLookup->get($materialId);

                                            $existingItem = $existingItemLookup->get($materialId);

                                            $materialName = $material
                                                ? $material->name
                                                : ($existingItem?->rawMaterial?->name ?? 'Bahan Baku Tidak Ditemukan');

                                            $materialCode = $material
                                                ? $material->code
                                                : ($existingItem?->rawMaterial?->code ?? 'Data tidak tersedia');

                                            $materialUnit = $material
                                                ? $material->unit
                                                : ($existingItem?->unit ?? '-');

                                            $materialStock = $material
                                                ? $material->stock
                                                : null;
                                        @endphp

                                        <tr
                                            class="border-t border-zinc-800"
                                            data-material-id="{{ $materialId }}"
                                        >

                                            <td class="px-4 py-3">
                                                <p class="font-semibold text-white">
                                                    {{ $materialName }}
                                                </p>

                                                <p class="text-xs text-zinc-400">
                                                    {{ $materialCode }}
                                                </p>

                                                @if(!$material)
                                                    <p class="mt-1 text-xs font-medium text-red-400">
                                                        Data bahan baku tidak tersedia. Hapus item ini sebelum menyimpan.
                                                    </p>
                                                @endif

                                                <input
                                                    type="hidden"
                                                    name="items[{{ $index }}][raw_material_id]"
                                                    value="{{ $materialId }}"
                                                >
                                            </td>

                                            <td class="px-4 py-3 text-zinc-300">
                                                @if($material)
                                                    {{ $materialStock }} {{ $materialUnit }}
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td class="px-4 py-3">
                                                <div class="flex min-w-36">

                                                    <input
                                                        type="number"
                                                        name="items[{{ $index }}][requested_quantity]"
                                                        value="{{ $oldItem['requested_quantity'] ?? '' }}"
                                                        min="0.01"
                                                        step="0.01"
                                                        required
                                                        placeholder="Masukkan jumlah"
                                                        class="w-full rounded-l-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-white outline-none placeholder:text-zinc-500 focus:border-teal-500"
                                                    >

                                                    <span class="flex items-center rounded-r-lg border border-l-0 border-zinc-700 bg-zinc-800 px-3 text-xs text-zinc-400">
                                                        {{ $materialUnit }}
                                                    </span>

                                                </div>
                                            </td>

                                            <td class="px-4 py-3 text-center">
                                                <button
                                                    type="button"
                                                    class="remove-material rounded-lg border border-red-500/20 bg-red-500/10 px-3 py-2 text-xs font-semibold text-red-400 transition hover:bg-red-500/20"
                                                >
                                                    Hapus
                                                </button>
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>
                        </div>

                        <div
                            id="empty-material"
                            class="p-6 text-center text-sm text-zinc-500"
                        >
                            Belum ada bahan baku yang dipilih.
                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- CATATAN PENGAJUAN --}}
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6 shadow-lg">

            <div class="mb-5 flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h8M8 14h5m-8 7l3-3h10a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v13l1 3z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">
                        Catatan Pengajuan
                    </h2>

                    <p class="mt-1 text-sm text-zinc-400">
                        Perbarui alasan atau informasi tambahan untuk Owner.
                    </p>
                </div>
            </div>

            <div>
                <label
                    for="request_notes"
                    class="mb-2 block text-sm font-semibold text-zinc-300"
                >
                    Keterangan (Opsional)
                </label>

                <textarea
                    name="request_notes"
                    id="request_notes"
                    rows="4"
                    maxlength="2000"
                    placeholder="Tambahkan keterangan pengajuan."
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                >{{ old('request_notes', $purchaseRequest->request_notes) }}</textarea>
            </div>

        </div>

        {{-- INFORMASI --}}
        <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-4">
            <div class="flex items-start gap-3">

                <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>

                <div>
                    <p class="text-sm font-semibold text-amber-300">
                        Informasi Pengajuan
                    </p>

                    <p class="mt-1 text-sm leading-6 text-amber-200/80">
                        Perubahan hanya dapat dilakukan selama pengajuan
                        masih berstatus <span class="font-bold text-amber-300">Menunggu Persetujuan</span>.
                        Stok bahan baku tidak berubah karena pengajuan ini.
                    </p>
                </div>

            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-end">

            <a
                href="{{ route('purchase-requests.show', $purchaseRequest->id) }}"
                class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-zinc-300 transition hover:bg-zinc-700 hover:text-white"
            >
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-950/30 transition hover:bg-teal-500"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 13l4 4L19 7"/>
                </svg>

                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

{{-- JAVASCRIPT MULTI SELECT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = document.querySelectorAll('.material-checkbox');
    const tableBody = document.getElementById('selected-materials');
    const emptyMessage = document.getElementById('empty-material');

    let nextIndex = {{ $nextIndex }};

    function updateEmptyMessage() {
        const totalRows = tableBody.querySelectorAll('tr').length;
        emptyMessage.style.display = totalRows === 0 ? 'block' : 'none';
    }

    function addMaterial(checkbox) {

        const materialId = checkbox.value;

        // Mencegah bahan yang sama ditambahkan dua kali
        if (tableBody.querySelector(
            `tr[data-material-id="${materialId}"]`
        )) {
            return;
        }

        const row = document.createElement('tr');

        row.className = 'border-t border-zinc-800';
        row.dataset.materialId = materialId;

        // KOLOM NAMA BAHAN
        const nameCell = document.createElement('td');
        nameCell.className = 'px-4 py-3';

        const materialName = document.createElement('p');
        materialName.className = 'font-semibold text-white';
        materialName.textContent = checkbox.dataset.name;

        const materialCode = document.createElement('p');
        materialCode.className = 'text-xs text-zinc-400';
        materialCode.textContent = checkbox.dataset.code;

        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = `items[${nextIndex}][raw_material_id]`;
        hiddenInput.value = materialId;

        nameCell.append(
            materialName,
            materialCode,
            hiddenInput
        );

        // KOLOM STOK
        const stockCell = document.createElement('td');
        stockCell.className = 'px-4 py-3 text-zinc-300';

        stockCell.textContent =
            Number(checkbox.dataset.stock).toLocaleString('id-ID')
            + ' ' + checkbox.dataset.unit;

        // KOLOM JUMLAH
        const quantityCell = document.createElement('td');
        quantityCell.className = 'px-4 py-3';

        const quantityWrapper = document.createElement('div');
        quantityWrapper.className = 'flex min-w-36';

        const quantityInput = document.createElement('input');

        quantityInput.type = 'number';
        quantityInput.name = `items[${nextIndex}][requested_quantity]`;
        quantityInput.min = '0.01';
        quantityInput.step = '0.01';
        quantityInput.required = true;
        quantityInput.placeholder = 'Masukkan jumlah';

        quantityInput.className =
            'w-full rounded-l-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-white outline-none placeholder:text-zinc-500 focus:border-teal-500';

        const unitElement = document.createElement('span');

        unitElement.className =
            'flex items-center rounded-r-lg border border-l-0 border-zinc-700 bg-zinc-800 px-3 text-xs text-zinc-400';

        unitElement.textContent = checkbox.dataset.unit;

        quantityWrapper.append(quantityInput, unitElement);
        quantityCell.appendChild(quantityWrapper);

        // KOLOM HAPUS
        const actionCell = document.createElement('td');
        actionCell.className = 'px-4 py-3 text-center';

        const removeButton = document.createElement('button');

        removeButton.type = 'button';
        removeButton.className =
            'rounded-lg border border-red-500/20 bg-red-500/10 px-3 py-2 text-xs font-semibold text-red-400 transition hover:bg-red-500/20';

        removeButton.textContent = 'Hapus';

        removeButton.addEventListener('click', function () {
            checkbox.checked = false;
            row.remove();
            updateEmptyMessage();
        });

        actionCell.appendChild(removeButton);

        // MASUKKAN SEMUA KOLOM
        row.append(
            nameCell,
            stockCell,
            quantityCell,
            actionCell
        );

        tableBody.appendChild(row);

        nextIndex++;

        updateEmptyMessage();
    }

    // EVENT CHECKBOX
    checkboxes.forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            if (checkbox.checked) {
                addMaterial(checkbox);
            } else {

                const row = tableBody.querySelector(
                    `tr[data-material-id="${checkbox.value}"]`
                );

                if (row) {
                    row.remove();
                }

                updateEmptyMessage();
            }

        });

    });

    // EVENT TOMBOL HAPUS UNTUK DATA LAMA
    tableBody.querySelectorAll('.remove-material').forEach(function (button) {

        button.addEventListener('click', function () {

            const row = button.closest('tr');
            const materialId = row.dataset.materialId;

            const checkbox = document.querySelector(
                `.material-checkbox[value="${materialId}"]`
            );

            if (checkbox) {
                checkbox.checked = false;
            }

            row.remove();

            updateEmptyMessage();

        });

    });

    updateEmptyMessage();

});
</script>

@endsection