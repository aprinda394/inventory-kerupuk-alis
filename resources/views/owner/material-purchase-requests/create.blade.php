@extends('layouts.app')

@section('title', 'Buat Instruksi Pembelian')

@section('content')

@push('styles')
<style>
    .purchase-material-search {
        position: relative;
        width: 100%;
    }

    .purchase-material-search input {
        display: block;
        width: 100%;
        min-height: 48px;
        box-sizing: border-box;
        padding: 12px 16px 12px 44px !important;
        border: 1px solid #3f4852 !important;
        border-radius: 12px !important;
        background: #0c1116 !important;
        color: #f4f6fa !important;
    }

    .purchase-material-search-icon {
        position: absolute;
        z-index: 2;
        left: 15px;
        top: 50%;
        width: 17px;
        height: 17px;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    .purchase-material-row {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) minmax(260px, 340px);
        align-items: center;
        gap: 24px;
        width: 100%;
        padding: 18px;
        border: 1px solid #303943;
        border-radius: 13px;
        background: #0c1116;
        box-sizing: border-box;
    }

    .purchase-material-info {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .purchase-material-icon {
        display: flex;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: rgba(8, 212, 197, .12);
        color: #08d4c5;
    }

    .purchase-material-icon svg {
        display: block;
        width: 21px;
        height: 21px;
    }

    .purchase-material-details {
        min-width: 0;
    }

    .purchase-material-title {
        display: block;
        margin: 0;
        color: #f4f6fa;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .purchase-material-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-top: 5px;
        color: #94a3b8;
        font-size: 12px;
        line-height: 1.5;
    }

    .purchase-material-code,
    .purchase-material-unit-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 6px;
        background: #202830;
        padding: 3px 8px;
        color: #aab6c5;
        font-size: 11px;
        line-height: 1.4;
    }

    .purchase-material-field {
        min-width: 0;
        width: 100%;
    }

    .purchase-material-field label {
        display: block;
        margin: 0 0 8px;
        color: #aab6c5;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
    }

    .purchase-material-input-wrap {
        display: flex;
        width: 100%;
        min-width: 0;
    }

    .purchase-material-input-wrap input {
        display: block;
        flex: 1 1 auto;
        width: 1%;
        min-width: 0;
        min-height: 46px;
        box-sizing: border-box;
        border: 1px solid #3f4852 !important;
        border-right: 0 !important;
        border-radius: 9px 0 0 9px !important;
        background: #111820 !important;
        padding: 10px 12px !important;
        color: #f4f6fa !important;
        font-size: 13px;
    }

    .purchase-material-input-wrap input::placeholder {
        color: #64748b;
    }

    .purchase-material-unit {
        display: flex;
        flex: 0 0 auto;
        min-width: 62px;
        align-items: center;
        justify-content: center;
        border: 1px solid #3f4852;
        border-radius: 0 9px 9px 0;
        background: #202830;
        padding: 0 12px;
        color: #cbd5e1;
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 700px) {
        .purchase-material-row {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
            padding: 15px;
        }

        .purchase-material-field {
            width: 100%;
        }
    }
</style>
@endpush

@php
    $oldItems = collect(old('items', []))->keyBy('raw_material_id');
@endphp

<div class="mx-auto max-w-5xl space-y-6">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-5 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('owner.purchase-requests.index') }}" class="transition hover:text-teal-400">Pembelian Bahan Baku</a>
                <span>/</span>
                <span class="text-slate-300">Buat Instruksi</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        INSTRUKSI PEMBELIAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Buat Instruksi Pembelian
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Seluruh bahan baku tersedia di bawah ini. Owner cukup mengisi jumlah bahan yang ingin dibeli.
                    </p>
                </div>

                <a href="{{ route('owner.purchase-requests.index') }}"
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
            <div class="flex items-center gap-2 font-semibold">
                Periksa kembali data yang dimasukkan.
            </div>

            <ul class="mt-3 list-disc space-y-1 pl-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI ALUR --}}
    <section class="rounded-2xl border border-teal-500/20 bg-teal-500/5 p-4 sm:p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
            </div>

            <div>
                <h2 class="text-sm font-bold text-teal-300">Cara Mengisi Instruksi</h2>
                <p class="mt-1 text-sm leading-relaxed text-slate-400">
                    Isi jumlah pada bahan baku yang ingin dibeli. Bahan baku yang tidak ingin dibeli cukup dikosongkan. Hanya bahan baku yang memiliki jumlah akan dimasukkan ke instruksi pembelian.
                </p>
            </div>
        </div>
    </section>

    {{-- FORM --}}
    <form action="{{ route('owner.purchase-requests.store') }}"
          method="POST"
          id="purchaseRequestForm"
          class="space-y-6">

        @csrf

        {{-- DAFTAR SELURUH BAHAN BAKU --}}
        <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

            <div class="border-b border-zinc-800 p-5 sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-white">Daftar Bahan Baku</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Masukkan jumlah untuk bahan baku yang ingin dibeli.
                        </p>
                    </div>

                    <div class="flex items-center gap-2 rounded-xl border border-teal-500/20 bg-teal-500/10 px-3 py-2">
                        <svg class="h-4 w-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span class="text-xs font-semibold text-teal-300">
                            <span id="selectedCount">0</span> bahan dipilih
                        </span>
                    </div>
                </div>

                {{-- PENCARIAN --}}
                <div class="purchase-material-search mt-5">
                    <svg class="purchase-material-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.2-5.2m2.2-5.3a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                    </svg>

                    <input type="text"
                           id="materialSearch"
                           placeholder="Cari nama bahan baku...">
                </div>
            </div>

            <div class="p-5 sm:p-6">
                @if($rawMaterials->isEmpty())
                    <div class="rounded-xl border border-dashed border-zinc-700 bg-zinc-950/50 p-8 text-center">
                        <p class="text-sm font-semibold text-slate-300">Belum ada bahan baku</p>
                        <p class="mt-1 text-xs text-slate-500">Data bahan baku belum tersedia di sistem.</p>
                    </div>
                @else
                    <div class="space-y-3" id="materialsList">

                        @foreach($rawMaterials as $material)
                            @php
                                $oldItem = $oldItems->get($material->id);
                                $oldQuantity = data_get($oldItem, 'requested_quantity');
                            @endphp

                            <div class="material-row purchase-material-row"
                                 data-name="{{ strtolower($material->name) }}">

                                <div class="purchase-material-info">
                                    <div class="purchase-material-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>

                                    <div class="purchase-material-details">
                                        <h3 class="purchase-material-title">{{ $material->name }}</h3>

                                        <div class="purchase-material-meta">
                                            @if($material->code)
                                                <span class="purchase-material-code">{{ $material->code }}</span>
                                            @endif

                                            <span class="purchase-material-unit-badge">
                                                Satuan: {{ $material->unit ?: '-' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="purchase-material-field">
                                    <label for="material_quantity_{{ $material->id }}">
                                        Jumlah yang ingin dibeli
                                    </label>

                                    <div class="purchase-material-input-wrap">
                                        <input type="number"
                                               id="material_quantity_{{ $material->id }}"
                                               class="material-quantity"
                                               data-material-id="{{ $material->id }}"
                                               value="{{ $oldQuantity }}"
                                               min="0"
                                               step="0.01"
                                               placeholder="Kosongkan jika tidak dibeli">

                                        <span class="purchase-material-unit">
                                            {{ $material->unit ?: '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    <div id="emptySearch" class="hidden rounded-xl border border-dashed border-zinc-700 p-6 text-center">
                        <p class="text-sm text-slate-400">Bahan baku tidak ditemukan.</p>
                    </div>
                @endif
            </div>

            <div class="border-t border-zinc-800 bg-zinc-950/30 px-5 py-3 sm:px-6">
                <p class="text-xs text-slate-500">
                    Kosongkan jumlah untuk bahan baku yang tidak ingin dibeli. Jumlah harus lebih dari 0.
                </p>
            </div>
        </section>

        {{-- INPUT TERPILIH --}}
        <div id="selectedItemsInputs"></div>

        {{-- CATATAN --}}
        <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">
            <div class="border-b border-zinc-800 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-bold text-white">Catatan Instruksi</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Tambahkan informasi jika ada kebutuhan khusus.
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
                          placeholder="Contoh: Bahan baku dibutuhkan untuk memenuhi kebutuhan produksi minggu ini."
                          class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm leading-relaxed text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10">{{ old('request_notes') }}</textarea>

                <div class="mt-2 flex justify-between text-xs text-slate-500">
                    <span>Maksimal 2.000 karakter.</span>
                    <span id="notesCounter">0/2000</span>
                </div>
            </div>
        </section>

        {{-- KONFIRMASI --}}
        <section class="rounded-2xl border border-amber-500/20 bg-amber-500/5 p-4 sm:p-5">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                </svg>

                <div>
                    <h3 class="text-sm font-semibold text-amber-300">
                        Periksa kembali instruksi pembelian
                    </h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-400">
                        Setelah disimpan, instruksi akan langsung berstatus disetujui dan notifikasi dikirim kepada Admin. Owner masih dapat mengubah instruksi selama Admin belum mengirim WhatsApp kepada petugas pembeli.
                    </p>
                </div>
            </div>
        </section>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-end">

            <a href="{{ route('owner.purchase-requests.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                Batal
            </a>

            <button type="submit"
                    id="submitButton"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-6 py-3 text-sm font-bold text-zinc-950 transition hover:bg-teal-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Instruksi Pembelian
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('purchaseRequestForm');
    const searchInput = document.getElementById('materialSearch');
    const emptySearch = document.getElementById('emptySearch');
    const selectedCount = document.getElementById('selectedCount');
    const selectedInputs = document.getElementById('selectedItemsInputs');
    const notes = document.getElementById('request_notes');
    const notesCounter = document.getElementById('notesCounter');

    const quantityInputs = Array.from(
        document.querySelectorAll('.material-quantity')
    );

    function updateSelectedCount() {
        const count = quantityInputs.filter(input => {
            return input.value.trim() !== '' && Number(input.value) > 0;
        }).length;

        selectedCount.textContent = count;
    }

    quantityInputs.forEach(input => {
        input.addEventListener('input', function () {
            updateSelectedCount();

            if (this.value !== '' && Number(this.value) < 0) {
                this.value = '';
            }
        });
    });

    // PENCARIAN BAHAN BAKU
    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const rows = Array.from(
            document.querySelectorAll('.material-row')
        );

        let visibleCount = 0;

        rows.forEach(row => {
            const name = row.dataset.name || '';
            const visible = name.includes(keyword);

            row.classList.toggle('hidden', !visible);

            if (visible) visibleCount++;
        });

        if (emptySearch) {
            emptySearch.classList.toggle('hidden', visibleCount !== 0);
        }
    });

    // HITUNG KARAKTER CATATAN
    function updateNotesCounter() {
        notesCounter.textContent = `${notes.value.length}/2000`;
    }

    notes.addEventListener('input', updateNotesCounter);

    // KIRIM HANYA BAHAN BAKU YANG JUMLAHNYA DIISI
    form.addEventListener('submit', function (event) {
        selectedInputs.innerHTML = '';

        let index = 0;
        let hasInvalidQuantity = false;

        quantityInputs.forEach(input => {
            const value = input.value.trim();

            if (value === '') return;

            const quantity = Number(value);

            if (!Number.isFinite(quantity) || quantity <= 0) {
                hasInvalidQuantity = true;
                return;
            }

            const materialInput = document.createElement('input');
            materialInput.type = 'hidden';
            materialInput.name = `items[${index}][raw_material_id]`;
            materialInput.value = input.dataset.materialId;

            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = `items[${index}][requested_quantity]`;
            quantityInput.value = value;

            selectedInputs.appendChild(materialInput);
            selectedInputs.appendChild(quantityInput);

            index++;
        });

        if (hasInvalidQuantity) {
            event.preventDefault();
            alert('Periksa kembali jumlah bahan baku. Jumlah harus lebih dari 0.');
            return;
        }

        if (index === 0) {
            event.preventDefault();
            alert('Isi jumlah minimal satu bahan baku yang ingin dibeli.');
            return;
        }

        const confirmed = confirm(
            `Simpan instruksi pembelian untuk ${index} bahan baku? Notifikasi akan dikirim kepada Admin.`
        );

        if (!confirmed) {
            event.preventDefault();
        }
    });

    updateSelectedCount();
    updateNotesCounter();
});
</script>

@endsection
