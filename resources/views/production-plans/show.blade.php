@extends('layouts.app')

@section('title', 'Detail Produksi')

@section('content')

<div class="mx-auto max-w-7xl space-y-6">

    @php
        $product = $productionPlan->product;

        $totalStages = $productionPlan->productionStages->count();
        $completedStages = $productionPlan->productionStages
            ->where('status', 'completed')
            ->count();

        $progress = $totalStages > 0
            ? round(($completedStages / $totalStages) * 100)
            : 0;

        $stockAlreadyProcessed =
            $productionPlan->material_stock_deducted_at &&
            $productionPlan->product_stock_added_at;
    @endphp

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
            <span class="text-slate-500">Detail</span>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    {{ $productionPlan->production_code }}
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Detail rencana dan monitoring proses produksi.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('production-plans.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>

                @if(!$stockAlreadyProcessed)
                    <a href="{{ route('production-plans.edit', $productionPlan) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        Edit Produksi
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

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

    {{-- INFORMASI PRODUKSI DAN PRODUK --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- INFORMASI PRODUKSI --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-bold text-slate-800">
                    Informasi Produksi
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi utama rencana produksi.
                </p>
            </div>

            <div class="space-y-5 p-6">

                <div>
                    <p class="text-sm text-slate-500">Kode Produksi</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $productionPlan->production_code }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Produk</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $product?->name ?? '-' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $product?->code ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Target Produksi</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ number_format($productionPlan->target_quantity, 2, ',', '.') }}
                        {{ $product?->unit ?? '' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Tanggal Produksi</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $productionPlan->production_date?->format('d/m/Y') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Status Produksi</p>

                    @if($productionPlan->status === 'planned')
                        <span class="mt-2 inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                            Direncanakan
                        </span>
                    @elseif($productionPlan->status === 'in_progress')
                        <span class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                            Sedang Berjalan
                        </span>
                    @elseif($productionPlan->status === 'completed')
                        <span class="mt-2 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Selesai
                        </span>
                    @else
                        <span class="mt-2 inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                            Dibatalkan
                        </span>
                    @endif
                </div>

                @if($productionPlan->result_quantity !== null)
                    <div>
                        <p class="text-sm text-slate-500">Hasil Produksi</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ number_format($productionPlan->result_quantity, 2, ',', '.') }}
                            {{ $product?->unit ?? '' }}
                        </p>
                    </div>
                @endif

            </div>
        </div>

        {{-- INFORMASI PRODUK --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-bold text-slate-800">
                    Informasi Produk
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi produk yang akan diproduksi.
                </p>
            </div>

            <div class="space-y-5 p-6">

                <div>
                    <p class="text-sm text-slate-500">Kode Produk</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $product?->code ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Nama Produk</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $product?->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Satuan</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $product?->unit ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Stok Produk Saat Ini</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ number_format($product?->stock ?? 0, 2, ',', '.') }}
                        {{ $product?->unit ?? '' }}
                    </p>
                </div>

            </div>
        </div>
    </div>

    {{-- KEBUTUHAN BAHAN BAKU --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-4 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800">
                    Kebutuhan Bahan Baku
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar kebutuhan bahan untuk rencana produksi ini.
                </p>
            </div>

            @if(!$stockAlreadyProcessed)
                <a href="{{ route('material-requirements.create', $productionPlan) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                    </svg>
                    Tambah Bahan
                </a>
            @endif
        </div>

        @if($productionPlan->materialRequirements->count() > 0)

            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Bahan Baku</th>
                            <th class="px-6 py-4 text-left font-semibold">Kebutuhan</th>
                            <th class="px-6 py-4 text-left font-semibold">Stok Tersedia</th>
                            <th class="px-6 py-4 text-left font-semibold">Kekurangan</th>
                            <th class="px-6 py-4 text-left font-semibold">Status</th>
                            <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($productionPlan->materialRequirements as $requirement)
                            <tr class="transition hover:bg-slate-50">

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $requirement->rawMaterial?->name ?? 'Bahan tidak tersedia' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $requirement->rawMaterial?->code ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-slate-700">
                                    {{ number_format($requirement->required_quantity, 2, ',', '.') }}
                                    {{ $requirement->rawMaterial?->unit ?? '' }}
                                </td>

                                <td class="px-6 py-4 text-slate-700">
                                    {{ number_format($requirement->available_stock, 2, ',', '.') }}
                                    {{ $requirement->rawMaterial?->unit ?? '' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($requirement->shortage > 0)
                                        <span class="font-semibold text-red-600">
                                            {{ number_format($requirement->shortage, 2, ',', '.') }}
                                            {{ $requirement->rawMaterial?->unit ?? '' }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    @if($requirement->status === 'available')
                                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Kurang
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if(!$stockAlreadyProcessed)
                                        <form action="{{ route('material-requirements.destroy', $requirement) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kebutuhan bahan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Terkunci</span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- RINGKASAN BAHAN --}}
            <div class="grid grid-cols-1 gap-4 border-t border-slate-200 p-6 sm:grid-cols-3">

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Total Bahan</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">
                        {{ $productionPlan->materialRequirements->count() }}
                    </p>
                </div>

                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                    <p class="text-sm text-emerald-700">Bahan Tersedia</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-700">
                        {{ $productionPlan->materialRequirements->where('status', 'available')->count() }}
                    </p>
                </div>

                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="text-sm text-red-700">Bahan Kurang</p>
                    <p class="mt-1 text-2xl font-bold text-red-700">
                        {{ $productionPlan->materialRequirements->where('status', 'shortage')->count() }}
                    </p>
                </div>

            </div>

        @else
            <div class="p-10 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <p class="mt-4 font-semibold text-slate-700">
                    Belum ada kebutuhan bahan baku.
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    Klik tombol Tambah Bahan untuk menentukan kebutuhan bahan produksi.
                </p>
            </div>
        @endif

    </div>

    {{-- MONITORING TAHAPAN PRODUKSI --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Monitoring Tahapan Produksi
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Pantau perkembangan proses dari adonan hingga pengemasan.
                    </p>
                </div>

                <div class="text-left sm:text-right">
                    <p class="text-sm text-slate-500">Progress Produksi</p>
                    <p class="text-2xl font-bold text-blue-600">
                        {{ $progress }}%
                    </p>
                </div>
            </div>
        </div>

        <div class="p-6">

            {{-- PROGRESS BAR --}}
            <div class="mb-6">
                <div class="h-3 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-blue-600 transition-all duration-500"
                         style="width: {{ $progress }}%">
                    </div>
                </div>

                <div class="mt-2 flex justify-between text-xs text-slate-500">
                    <span>{{ $completedStages }} dari {{ $totalStages }} tahap selesai</span>
                    <span>{{ $progress }}%</span>
                </div>
            </div>

            {{-- DAFTAR TAHAP --}}
            @if($totalStages > 0)

                <div class="space-y-4">
                    @foreach($productionPlan->productionStages as $stage)

                        <div class="rounded-xl border border-slate-200 p-5">

                            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                                {{-- INFORMASI TAHAP --}}
                                <div class="flex gap-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-bold
                                        @if($stage->status === 'completed')
                                            bg-emerald-100 text-emerald-700
                                        @elseif($stage->status === 'in_progress')
                                            bg-amber-100 text-amber-700
                                        @else
                                            bg-slate-100 text-slate-600
                                        @endif">
                                        {{ $loop->iteration }}
                                    </div>

                                    <div>
                                        <h3 class="font-bold text-slate-800">
                                            {{ $stage->stage_label }}
                                        </h3>

                                        <div class="mt-1">
                                            @if($stage->status === 'completed')
                                                <span class="text-sm font-semibold text-emerald-700">
                                                    Selesai
                                                </span>
                                            @elseif($stage->status === 'in_progress')
                                                <span class="text-sm font-semibold text-amber-700">
                                                    Sedang Berjalan
                                                </span>
                                            @else
                                                <span class="text-sm font-semibold text-slate-500">
                                                    Belum Dimulai
                                                </span>
                                            @endif
                                        </div>

                                        @if($stage->start_time)
                                            <p class="mt-2 text-xs text-slate-500">
                                                Mulai: {{ $stage->start_time->format('d/m/Y H:i') }}
                                            </p>
                                        @endif

                                        @if($stage->end_time)
                                            <p class="mt-1 text-xs text-slate-500">
                                                Selesai: {{ $stage->end_time->format('d/m/Y H:i') }}
                                            </p>
                                        @endif

                                        @if($stage->notes)
                                            <div class="mt-3 rounded-lg bg-slate-50 px-3 py-2">
                                                <p class="text-xs font-semibold text-slate-500">Catatan</p>
                                                <p class="mt-1 whitespace-pre-line text-sm text-slate-700">
                                                    {{ $stage->notes }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- FORM UPDATE TAHAP --}}
                                @if(!$stockAlreadyProcessed)
                                    <form action="{{ route('production-stages.update', $stage) }}"
                                          method="POST"
                                          class="w-full space-y-3 lg:max-w-md">
                                        @csrf
                                        @method('PATCH')

                                        <div>
                                            <label for="status_{{ $stage->id }}"
                                                   class="mb-1 block text-xs font-semibold text-slate-600">
                                                Status Tahapan
                                            </label>

                                            <select id="status_{{ $stage->id }}"
                                                    name="status"
                                                    class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                                <option value="not_started" {{ $stage->status === 'not_started' ? 'selected' : '' }}>
                                                    Belum Dimulai
                                                </option>
                                                <option value="in_progress" {{ $stage->status === 'in_progress' ? 'selected' : '' }}>
                                                    Sedang Berjalan
                                                </option>
                                                <option value="completed" {{ $stage->status === 'completed' ? 'selected' : '' }}>
                                                    Selesai
                                                </option>
                                            </select>
                                        </div>

                                        <div>
                                            <label for="notes_{{ $stage->id }}"
                                                   class="mb-1 block text-xs font-semibold text-slate-600">
                                                Catatan Tahapan
                                            </label>

                                            <textarea id="notes_{{ $stage->id }}"
                                                      name="notes"
                                                      rows="2"
                                                      placeholder="Tambahkan catatan tahapan..."
                                                      class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">{{ $stage->notes }}</textarea>
                                        </div>

                                        <div class="flex justify-end">
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <div class="rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-500">
                                        Tahapan terkunci karena stok sudah diproses.
                                    </div>
                                @endif

                            </div>
                        </div>

                    @endforeach
                </div>

            @else
                <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center">
                    <p class="font-semibold text-slate-700">
                        Tahapan produksi belum tersedia.
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        Pastikan tahapan produksi dibuat saat rencana produksi disimpan.
                    </p>
                </div>
            @endif

        </div>
    </div>

    {{-- PENYELESAIAN PRODUKSI --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-lg font-bold text-slate-800">
                Penyelesaian Produksi
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Catat hasil produksi dan proses perubahan stok setelah seluruh tahapan selesai.
            </p>
        </div>

        <div class="p-6">

            @if($stockAlreadyProcessed)
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                    <p class="font-semibold text-emerald-800">
                        Produksi telah diselesaikan dan stok sudah diproses.
                    </p>
                    <p class="mt-1 text-sm text-emerald-700">
                        Bahan baku telah dikurangi dan hasil produksi telah ditambahkan ke stok produk.
                    </p>

                    @if($productionPlan->result_quantity !== null)
                        <p class="mt-3 text-sm font-semibold text-emerald-800">
                            Hasil produksi:
                            {{ number_format($productionPlan->result_quantity, 2, ',', '.') }}
                            {{ $product?->unit ?? '' }}
                        </p>
                    @endif
                </div>

            @elseif($totalStages > 0 && $completedStages === $totalStages)
                <form action="{{ route('production-plans.complete', $productionPlan) }}"
                      method="POST"
                      onsubmit="return confirm('Selesaikan produksi sekarang? Stok bahan baku akan dikurangi dan stok produk akan ditambahkan.')"
                      class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <p class="font-semibold text-emerald-800">
                            Semua tahapan produksi telah selesai.
                        </p>
                        <p class="mt-1 text-sm text-emerald-700">
                            Masukkan jumlah produk yang berhasil dihasilkan. Setelah diproses, stok bahan baku akan dikurangi sesuai kebutuhan dan stok produk akan bertambah.
                        </p>
                    </div>

                    <div class="max-w-md">
                        <label for="result_quantity" class="mb-2 block text-sm font-semibold text-slate-700">
                            Jumlah Hasil Produksi
                        </label>

                        <div class="flex items-center gap-3">
                            <input type="number"
                                   id="result_quantity"
                                   name="result_quantity"
                                   value="{{ old('result_quantity', $productionPlan->result_quantity) }}"
                                   min="0.01"
                                   step="0.01"
                                   required
                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Masukkan jumlah hasil produksi">

                            <span class="text-sm font-medium text-slate-500">
                                {{ $product?->unit ?? '' }}
                            </span>
                        </div>

                        @error('result_quantity')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>
                        Selesaikan Produksi dan Proses Stok
                    </button>
                </form>

            @else
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <p class="font-semibold text-amber-800">
                        Produksi belum dapat diselesaikan.
                    </p>
                    <p class="mt-1 text-sm text-amber-700">
                        Selesaikan seluruh tahapan produksi terlebih dahulu. Saat ini
                        {{ $completedStages }} dari {{ $totalStages }} tahapan telah selesai.
                    </p>
                </div>
            @endif

        </div>
    </div>

</div>

@endsection