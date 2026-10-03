@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">
            Dashboard
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Ringkasan inventory dan produksi Kerupuk Alis.
        </p>
    </div>


    {{-- STATISTIK UTAMA --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Bahan Baku --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Bahan Baku
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $totalRawMaterials }}
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M20 7.5L12 3 4 7.5m16 0v9L12 21l-8-4.5v-9m16 0L12 12 4 7.5M12 12v9"
                        />
                    </svg>
                </div>

            </div>

            <a
                href="{{ route('raw-materials.index') }}"
                class="mt-4 inline-flex items-center text-sm font-semibold text-blue-600 transition hover:text-blue-700"
            >
                Kelola bahan baku
                <span class="ml-1">→</span>
            </a>

        </div>


        {{-- Stok Menipis --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Stok Menipis
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $lowStock }}
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v4m0 4h.01M10.3 3.8L2.8 17a2 2 0 001.7 3h15a2 2 0 001.7-3L13.7 3.8a2 2 0 00-3.4 0z"
                        />
                    </svg>
                </div>

            </div>

            <a
                href="{{ route('raw-materials.index') }}"
                class="mt-4 inline-flex items-center text-sm font-semibold text-amber-600 transition hover:text-amber-700"
            >
                Periksa stok
                <span class="ml-1">→</span>
            </a>

        </div>


        {{-- Total Produk --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Produk
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $totalProducts }}
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M20 7.5L12 3 4 7.5m16 0v9L12 21l-8-4.5v-9m16 0L12 12 4 7.5M12 12v9"
                        />
                    </svg>
                </div>

            </div>

            <a
                href="{{ route('products.index') }}"
                class="mt-4 inline-flex items-center text-sm font-semibold text-emerald-600 transition hover:text-emerald-700"
            >
                Kelola produk
                <span class="ml-1">→</span>
            </a>

        </div>


        {{-- Rencana Produksi --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Rencana Produksi
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $totalProductionPlans }}
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"
                        />
                    </svg>
                </div>

            </div>

            <a
                href="{{ route('production-plans.index') }}"
                class="mt-4 inline-flex items-center text-sm font-semibold text-blue-600 transition hover:text-blue-700"
            >
                Lihat produksi
                <span class="ml-1">→</span>
            </a>

        </div>

    </div>


    {{-- STATUS PRODUKSI --}}
    <div>

        <div class="mb-4">
            <h2 class="text-lg font-semibold text-slate-800">
                Status Produksi
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Ringkasan kondisi produksi saat ini.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

            {{-- Produksi Berjalan --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 6v6l4 2"
                            />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">
                            Produksi Berjalan
                        </p>

                        <p class="mt-1 text-2xl font-bold text-slate-800">
                            {{ $productionInProgress }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- Produksi Selesai --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 13l4 4L19 7"
                            />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">
                            Produksi Selesai
                        </p>

                        <p class="mt-1 text-2xl font-bold text-slate-800">
                            {{ $productionCompleted }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- Total Transaksi --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M8 7h8M8 12h8M8 17h5"
                            />
                            <rect
                                x="4"
                                y="3"
                                width="16"
                                height="18"
                                rx="2"
                            />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">
                            Total Transaksi Stok
                        </p>

                        <p class="mt-1 text-2xl font-bold text-slate-800">
                            {{ $totalStockTransactions }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- AKTIVITAS TERBARU --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">


        {{-- TRANSAKSI STOK --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-5 py-4">

                <h2 class="font-semibold text-slate-800">
                    Transaksi Stok Terbaru
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Lima transaksi terakhir
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-50">

                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Bahan Baku
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Tipe
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Jumlah
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($recentTransactions as $transaction)

                            <tr class="transition hover:bg-slate-50">

                                <td class="px-5 py-3 font-medium text-slate-700">
                                    {{ $transaction->rawMaterial->name ?? '-' }}
                                </td>

                                <td class="px-5 py-3">

                                    @if ($transaction->type === 'in')

                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                            Masuk
                                        </span>

                                    @else

                                        <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-700">
                                            Keluar
                                        </span>

                                    @endif

                                </td>

                                <td class="px-5 py-3 text-right text-slate-600">
                                    {{ number_format($transaction->quantity, 2, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="3"
                                    class="px-5 py-10 text-center text-sm text-slate-500"
                                >
                                    Belum ada transaksi stok.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- PRODUKSI TERBARU --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-5 py-4">

                <h2 class="font-semibold text-slate-800">
                    Produksi Terbaru
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Lima rencana produksi terakhir
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-50">

                        <tr>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Kode
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Produk
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($recentProductionPlans as $plan)

                            <tr class="transition hover:bg-slate-50">

                                <td class="px-5 py-3 font-medium text-slate-700">
                                    {{ $plan->production_code }}
                                </td>

                                <td class="px-5 py-3 text-slate-600">
                                    {{ $plan->product->name ?? '-' }}
                                </td>

                                <td class="px-5 py-3">

                                    @if ($plan->status === 'planned')

                                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                            Direncanakan
                                        </span>

                                    @elseif ($plan->status === 'in_progress')

                                        <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-medium text-blue-700">
                                            Berjalan
                                        </span>

                                    @elseif ($plan->status === 'completed')

                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                            Selesai
                                        </span>

                                    @elseif ($plan->status === 'cancelled')

                                        <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-700">
                                            Dibatalkan
                                        </span>

                                    @else

                                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                            {{ ucfirst($plan->status) }}
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="3"
                                    class="px-5 py-10 text-center text-sm text-slate-500"
                                >
                                    Belum ada rencana produksi.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection