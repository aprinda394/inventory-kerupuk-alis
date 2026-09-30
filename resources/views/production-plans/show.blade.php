<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produksi</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800">

<nav class="bg-slate-900 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h1 class="text-xl font-bold">
                    Inventory Kerupuk Alis
                </h1>

                <p class="text-xs text-slate-400">
                    Sistem Inventory & Produksi
                </p>
            </div>

            <div class="flex flex-wrap gap-2 text-sm">

                <a
                    href="{{ route('raw-materials.index') }}"
                    class="px-4 py-2 rounded-lg hover:bg-slate-700"
                >
                    Bahan Baku
                </a>

                <a
                    href="{{ route('stock-transactions.index') }}"
                    class="px-4 py-2 rounded-lg hover:bg-slate-700"
                >
                    Transaksi Stok
                </a>

                <a
                    href="{{ route('products.index') }}"
                    class="px-4 py-2 rounded-lg hover:bg-slate-700"
                >
                    Produk
                </a>

                <a
                    href="{{ route('production-plans.index') }}"
                    class="px-4 py-2 rounded-lg bg-slate-700"
                >
                    Produksi
                </a>

            </div>

        </div>
    </div>
</nav>

<main class="max-w-6xl mx-auto px-6 py-8">

    {{-- Flash Message --}}
    @if(session('success'))

        <div class="mb-6 rounded-lg bg-green-100 border border-green-300 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="mb-6 rounded-lg bg-red-100 border border-red-300 px-4 py-3 text-red-800">
            {{ session('error') }}
        </div>

    @endif


    {{-- Header --}}
    <div class="mb-6">

        <a
            href="{{ route('production-plans.index') }}"
            class="text-sm text-slate-500 hover:text-slate-900"
        >
            ← Kembali ke Perencanaan Produksi
        </a>

        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mt-3">

            <div>

                <h2 class="text-2xl font-bold">
                    {{ $productionPlan->production_code }}
                </h2>

                <p class="text-slate-500">
                    Detail rencana produksi
                </p>

            </div>

            <div class="flex gap-2">

                <a
                    href="{{ route('production-plans.edit', $productionPlan) }}"
                    class="px-5 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700"
                >
                    Edit Produksi
                </a>

            </div>

        </div>

    </div>


    {{-- Informasi Produksi & Produk --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        {{-- Informasi Produksi --}}
        <div class="bg-white rounded-xl border shadow-sm p-6">

            <h3 class="font-bold text-lg mb-5">
                Informasi Produksi
            </h3>

            <div class="space-y-4">

                <div>

                    <p class="text-sm text-slate-500">
                        Kode Produksi
                    </p>

                    <p class="font-semibold">
                        {{ $productionPlan->production_code }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-slate-500">
                        Produk
                    </p>

                    <p class="font-semibold">
                        {{ $productionPlan->product->name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ $productionPlan->product->code }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-slate-500">
                        Target Produksi
                    </p>

                    <p class="font-semibold">

                        {{ number_format($productionPlan->target_quantity, 2, ',', '.') }}

                        {{ $productionPlan->product->unit }}

                    </p>

                </div>


                <div>

                    <p class="text-sm text-slate-500">
                        Tanggal Produksi
                    </p>

                    <p class="font-semibold">
                        {{ $productionPlan->production_date->format('d/m/Y') }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-slate-500">
                        Status
                    </p>


                    @if($productionPlan->status === 'planned')

                        <span class="inline-block mt-1 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
                            Direncanakan
                        </span>

                    @elseif($productionPlan->status === 'in_progress')

                        <span class="inline-block mt-1 px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">
                            Sedang Berjalan
                        </span>

                    @elseif($productionPlan->status === 'completed')

                        <span class="inline-block mt-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                            Selesai
                        </span>

                    @else

                        <span class="inline-block mt-1 px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-semibold">
                            Dibatalkan
                        </span>

                    @endif

                </div>

            </div>

        </div>


        {{-- Informasi Produk --}}
        <div class="bg-white rounded-xl border shadow-sm p-6">

            <h3 class="font-bold text-lg mb-5">
                Informasi Produk
            </h3>

            <div class="space-y-4">

                <div>

                    <p class="text-sm text-slate-500">
                        Kode Produk
                    </p>

                    <p class="font-semibold">
                        {{ $productionPlan->product->code }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-slate-500">
                        Nama Produk
                    </p>

                    <p class="font-semibold">
                        {{ $productionPlan->product->name }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-slate-500">
                        Satuan
                    </p>

                    <p class="font-semibold">
                        {{ $productionPlan->product->unit }}
                    </p>

                </div>


                <div>

                    <p class="text-sm text-slate-500">
                        Stok Produk Saat Ini
                    </p>

                    <p class="font-semibold">

                        {{ number_format($productionPlan->product->stock, 2, ',', '.') }}

                        {{ $productionPlan->product->unit }}

                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- Kebutuhan Bahan Baku --}}
    <div class="bg-white rounded-xl border shadow-sm p-6">

        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-5">

            <div>

                <h3 class="font-bold text-lg">
                    Kebutuhan Bahan Baku
                </h3>

                <p class="text-sm text-slate-500">
                    Kebutuhan bahan baku untuk rencana produksi ini.
                </p>

            </div>


            <a
                href="{{ route('material-requirements.create', $productionPlan) }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold hover:bg-slate-700"
            >
                + Tambah Bahan
            </a>

        </div>


        {{-- Success Message --}}
        @if(session('success'))

            <div class="mb-5 rounded-lg bg-green-100 border border-green-300 px-4 py-3 text-green-800">

                {{ session('success') }}

            </div>

        @endif


        {{-- Error Message --}}
        @if($errors->any())

            <div class="mb-5 rounded-lg bg-red-100 border border-red-300 px-4 py-3 text-red-800">

                <ul class="list-disc pl-5">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Jika Ada Kebutuhan Bahan --}}
        @if($productionPlan->materialRequirements->count() > 0)

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-50 border-b">

                        <tr>

                            <th class="px-4 py-3 text-left">
                                Bahan Baku
                            </th>

                            <th class="px-4 py-3 text-left">
                                Kebutuhan
                            </th>

                            <th class="px-4 py-3 text-left">
                                Stok Tersedia
                            </th>

                            <th class="px-4 py-3 text-left">
                                Kekurangan
                            </th>

                            <th class="px-4 py-3 text-left">
                                Status
                            </th>

                            <th class="px-4 py-3 text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y">

                        @foreach($productionPlan->materialRequirements as $requirement)

                            <tr class="hover:bg-slate-50">

                                {{-- Bahan --}}
                                <td class="px-4 py-4">

                                    <div class="font-semibold">
                                        {{ $requirement->rawMaterial->name }}
                                    </div>

                                    <div class="text-xs text-slate-500">
                                        {{ $requirement->rawMaterial->code }}
                                    </div>

                                </td>


                                {{-- Kebutuhan --}}
                                <td class="px-4 py-4">

                                    {{ number_format($requirement->required_quantity, 2, ',', '.') }}

                                    {{ $requirement->rawMaterial->unit }}

                                </td>


                                {{-- Stok --}}
                                <td class="px-4 py-4">

                                    {{ number_format($requirement->available_stock, 2, ',', '.') }}

                                    {{ $requirement->rawMaterial->unit }}

                                </td>


                                {{-- Kekurangan --}}
                                <td class="px-4 py-4">

                                    @if($requirement->shortage > 0)

                                        <span class="font-semibold text-red-600">

                                            {{ number_format($requirement->shortage, 2, ',', '.') }}

                                            {{ $requirement->rawMaterial->unit }}

                                        </span>

                                    @else

                                        <span class="text-slate-500">
                                            -
                                        </span>

                                    @endif

                                </td>


                                {{-- Status --}}
                                <td class="px-4 py-4">

                                    @if($requirement->status === 'available')

                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                            Tersedia
                                        </span>

                                    @else

                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                            Kurang
                                        </span>

                                    @endif

                                </td>


                                {{-- Aksi --}}
                                <td class="px-4 py-4 text-center">

                                    <form
                                        action="{{ route('material-requirements.destroy', $requirement) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kebutuhan bahan ini?')"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="px-3 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6 pt-6 border-t">

                <div class="rounded-lg bg-slate-50 border p-4">

                    <p class="text-sm text-slate-500">
                        Total Bahan
                    </p>

                    <p class="text-2xl font-bold mt-1">
                        {{ $productionPlan->materialRequirements->count() }}
                    </p>

                </div>


                <div class="rounded-lg bg-green-50 border border-green-200 p-4">

                    <p class="text-sm text-green-700">
                        Bahan Tersedia
                    </p>

                    <p class="text-2xl font-bold text-green-700 mt-1">

                        {{ $productionPlan->materialRequirements->where('status', 'available')->count() }}

                    </p>

                </div>


                <div class="rounded-lg bg-red-50 border border-red-200 p-4">

                    <p class="text-sm text-red-700">
                        Bahan Kurang
                    </p>

                    <p class="text-2xl font-bold text-red-700 mt-1">

                        {{ $productionPlan->materialRequirements->where('status', 'shortage')->count() }}

                    </p>

                </div>

            </div>

        @else

            {{-- Jika Belum Ada Bahan --}}
            <div class="border border-dashed rounded-lg p-8 text-center text-slate-500">

                <div class="text-4xl mb-3">
                    📦
                </div>

                <p class="font-semibold">
                    Belum ada kebutuhan bahan baku.
                </p>

                <p class="text-sm mt-1">
                    Klik tombol "Tambah Bahan" untuk menentukan kebutuhan bahan produksi.
                </p>

            </div>

        @endif

    </div>


    {{-- Monitoring Produksi --}}
    <div class="bg-white rounded-xl border shadow-sm p-6 mt-6">

        <div class="mb-5">

            <h3 class="font-bold text-lg">
                {{-- MONITORING TAHAPAN PRODUKSI --}}
<div class="bg-white rounded-xl border shadow-sm p-6 mt-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h3 class="font-bold text-lg text-slate-900">
                Monitoring Tahapan Produksi
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Pantau perkembangan proses produksi dari awal hingga pengemasan.
            </p>
        </div>

        @php
            $totalStages = $productionPlan->productionStages->count();

            $completedStages = $productionPlan->productionStages
                ->where('status', 'completed')
                ->count();

            $progress = $totalStages > 0
                ? round(($completedStages / $totalStages) * 100)
                : 0;
        @endphp

        <div class="text-right">

            <p class="text-sm text-slate-500">
                Progress Produksi
            </p>

            <p class="text-2xl font-bold text-blue-600">
                {{ $progress }}%
            </p>

        </div>

    </div>


    {{-- PROGRESS BAR --}}
    <div class="mb-8">

        <div class="w-full bg-slate-200 rounded-full h-3">

            <div
                class="bg-blue-600 h-3 rounded-full transition-all duration-500"
                style="width: {{ $progress }}%"
            ></div>

        </div>

        <div class="flex justify-between mt-2 text-xs text-slate-500">

            <span>
                {{ $completedStages }} dari {{ $totalStages }} tahap selesai
            </span>

            <span>
                {{ $progress }}%
            </span>

        </div>

    </div>


    {{-- STAGES --}}
    <div class="space-y-4">

        @foreach($productionPlan->productionStages as $stage)

            @php

                $stageNumber = $loop->iteration;

                $stageColor = match($stage->status) {
                    'completed' => 'green',
                    'in_progress' => 'yellow',
                    default => 'slate',
                };

            @endphp


            <div class="border border-slate-200 rounded-xl p-5">

                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">


                    {{-- LEFT --}}
                    <div class="flex gap-4">

                        <div
                            class="
                                flex-shrink-0
                                w-10
                                h-10
                                rounded-full
                                flex
                                items-center
                                justify-center
                                font-bold

                                @if($stage->status === 'completed')
                                    bg-green-100 text-green-700
                                @elseif($stage->status === 'in_progress')
                                    bg-yellow-100 text-yellow-700
                                @else
                                    bg-slate-100 text-slate-600
                                @endif
                            "
                        >
                            {{ $stageNumber }}
                        </div>


                        <div>

                            <h4 class="font-bold text-slate-900">
                                {{ $stage->stage_label }}
                            </h4>

                            <p class="text-sm mt-1">

                                @if($stage->status === 'completed')

                                    <span class="text-green-700 font-semibold">
                                        Selesai
                                    </span>

                                @elseif($stage->status === 'in_progress')

                                    <span class="text-yellow-700 font-semibold">
                                        Sedang Berjalan
                                    </span>

                                @else

                                    <span class="text-slate-500 font-semibold">
                                        Belum Dimulai
                                    </span>

                                @endif

                            </p>


                            @if($stage->start_time)

                                <p class="text-xs text-slate-500 mt-2">
                                    Mulai:
                                    {{ $stage->start_time->format('d/m/Y H:i') }}
                                </p>

                            @endif


                            @if($stage->end_time)

                                <p class="text-xs text-slate-500 mt-1">
                                    Selesai:
                                    {{ $stage->end_time->format('d/m/Y H:i') }}
                                </p>

                            @endif

                        </div>

                    </div>


                    {{-- FORM UPDATE --}}
                    <form
                        action="{{ route('production-stages.update', $stage) }}"
                        method="POST"
                        class="w-full lg:w-96"
                    >

                        @csrf
                        @method('PATCH')


                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <div>

                                <label class="block text-xs font-semibold text-slate-600 mb-1">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                                >

                                    <option
                                        value="not_started"
                                        {{ $stage->status === 'not_started' ? 'selected' : '' }}
                                    >
                                        Belum Dimulai
                                    </option>

                                    <option
                                        value="in_progress"
                                        {{ $stage->status === 'in_progress' ? 'selected' : '' }}
                                    >
                                        Sedang Berjalan
                                    </option>

                                    <option
                                        value="completed"
                                        {{ $stage->status === 'completed' ? 'selected' : '' }}
                                    >
                                        Selesai
                                    </option>

                                </select>

                            </div>


                            <div class="flex items-end">

                                <button
                                    type="submit"
                                    class="w-full px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700"
                                >
                                    Perbarui
                                </button>

                            </div>

                        </div>


                        <div class="mt-3">

                            <label class="block text-xs font-semibold text-slate-600 mb-1">
                                Catatan
                            </label>

                            <textarea
                                name="notes"
                                rows="2"
                                placeholder="Tambahkan catatan tahapan..."
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >{{ $stage->notes }}</textarea>

                        </div>

                    </form>

                </div>

            </div>

        @endforeach

    </div>

</div>
            </h3>

            <p class="text-sm text-slate-500">
                Monitoring proses produksi dari adonan sampai pengemasan.
            </p>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

            {{-- Adonan --}}
            <div class="border rounded-xl p-4">

                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold mb-3">
                    1
                </div>

                <h4 class="font-semibold">
                    Adonan
                </h4>

                <p class="text-xs text-slate-500 mt-1">
                    Belum dimulai
                </p>

            </div>


            {{-- Pencetakan --}}
            <div class="border rounded-xl p-4">

                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold mb-3">
                    2
                </div>

                <h4 class="font-semibold">
                    Pencetakan
                </h4>

                <p class="text-xs text-slate-500 mt-1">
                    Belum dimulai
                </p>

            </div>


            {{-- Penjemuran --}}
            <div class="border rounded-xl p-4">

                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold mb-3">
                    3
                </div>

                <h4 class="font-semibold">
                    Penjemuran
                </h4>

                <p class="text-xs text-slate-500 mt-1">
                    Belum dimulai
                </p>

            </div>


            {{-- Penggorengan --}}
            <div class="border rounded-xl p-4">

                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold mb-3">
                    4
                </div>

                <h4 class="font-semibold">
                    Penggorengan
                </h4>

                <p class="text-xs text-slate-500 mt-1">
                    Belum dimulai
                </p>

            </div>


            {{-- Pengemasan --}}
            <div class="border rounded-xl p-4">

                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold mb-3">
                    5
                </div>

                <h4 class="font-semibold">
                    Pengemasan
                </h4>

                <p class="text-xs text-slate-500 mt-1">
                    Belum dimulai
                </p>

            </div>

        </div>

    </div>

</main>

</body>
</html>