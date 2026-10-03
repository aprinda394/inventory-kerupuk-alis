@extends('layouts.app')

@section('title', 'Bahan Baku')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">
                    Inventory
                </a>
                <span>/</span>
                <span class="text-slate-500">Bahan Baku</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Data Bahan Baku
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Kelola stok dan informasi bahan baku produksi kerupuk.
            </p>
        </div>

        <a href="{{ route('raw-materials.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">

            <svg class="h-5 w-5"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 4v16m8-8H4"/>
            </svg>

            Tambah Bahan Baku
        </a>
    </div>


    {{-- STAT CARDS --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

        {{-- TOTAL BAHAN BAKU --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between gap-4">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Bahan Baku
                    </p>

                    <p class="mt-2 text-3xl font-bold text-blue-600">
                        {{ $totalMaterials }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Jenis bahan terdaftar
                    </p>
                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50">
                    <svg class="h-6 w-6 text-blue-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>
                    </svg>
                </div>

            </div>
        </div>


        {{-- STOK MENIPIS --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between gap-4">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Stok Menipis
                    </p>

                    <p class="mt-2 text-3xl font-bold text-amber-600">
                        {{ $lowStock }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Perlu diperhatikan
                    </p>
                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-50">
                    <svg class="h-6 w-6 text-amber-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 9v2m0 4h.01M10.29 3.86l-8.82 15a1 1 0 001.72 1.04L12 4.9l8.81 15a1 1 0 001.72-1.04l-8.82-15a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>

            </div>
        </div>


        {{-- TOTAL STOK --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between gap-4">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Stok
                    </p>

                    <p class="mt-2 text-3xl font-bold text-emerald-600">
                        {{ number_format($totalStock, 2, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Akumulasi seluruh stok
                    </p>
                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50">
                    <svg class="h-6 w-6 text-emerald-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11v10a1 1 0 01-1 1h-3m-4-8v8"/>
                    </svg>
                </div>

            </div>
        </div>

    </div>


    {{-- TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- TABLE HEADER --}}
        <div class="border-b border-slate-200 p-5">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Daftar Bahan Baku
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Data bahan baku yang digunakan dalam proses produksi.
                    </p>
                </div>


                {{-- SEARCH --}}
                <form method="GET"
                      action="{{ route('raw-materials.index') }}"
                      class="relative w-full lg:w-80">

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari kode, nama, atau satuan..."
                        class="w-full rounded-xl border border-slate-200 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">

                    <svg class="absolute left-3 top-3 h-5 w-5 text-slate-400"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>

                </form>

            </div>

        </div>


        {{-- TABLE CONTENT --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px]">

                <thead class="border-b border-slate-200 bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            No
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Kode
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Bahan Baku
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Satuan
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Stok
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Minimum
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Status
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($rawMaterials as $material)

                        <tr class="transition hover:bg-slate-50">

                            {{-- NO --}}
                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $rawMaterials->firstItem() + $loop->index }}
                            </td>


                            {{-- KODE --}}
                            <td class="px-6 py-4">

                                <span class="inline-flex rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                    {{ $material->code }}
                                </span>

                            </td>


                            {{-- NAMA --}}
                            <td class="px-6 py-4">

                                <p class="text-sm font-semibold text-slate-800">
                                    {{ $material->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Bahan produksi
                                </p>

                            </td>


                            {{-- SATUAN --}}
                            <td class="px-6 py-4 text-center text-sm text-slate-600">
                                {{ $material->unit }}
                            </td>


                            {{-- STOK --}}
                            <td class="px-6 py-4 text-right">

                                <span class="text-sm font-bold text-slate-800">
                                    {{ number_format($material->stock, 2, ',', '.') }}
                                </span>

                            </td>


                            {{-- MINIMUM --}}
                            <td class="px-6 py-4 text-right text-sm text-slate-500">
                                {{ number_format($material->minimum_stock, 2, ',', '.') }}
                            </td>


                            {{-- STATUS --}}
                            <td class="px-6 py-4 text-center">

                                @if($material->stock <= $material->minimum_stock)

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">

                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>

                                        Stok Menipis

                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">

                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                        Tersedia

                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('raw-materials.show', $material) }}"
                                       class="rounded-lg bg-slate-100 p-2 text-slate-600 transition hover:bg-slate-200"
                                       title="Detail">

                                        <svg class="h-4 w-4"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7z"/>

                                        </svg>

                                    </a>


                                    {{-- EDIT --}}
                                    <a href="{{ route('raw-materials.edit', $material) }}"
                                       class="rounded-lg bg-blue-50 p-2 text-blue-600 transition hover:bg-blue-100"
                                       title="Edit">

                                        <svg class="h-4 w-4"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>

                                        </svg>

                                    </a>


                                    {{-- HAPUS --}}
                                    <form action="{{ route('raw-materials.destroy', $material) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg bg-red-50 p-2 text-red-600 transition hover:bg-red-100"
                                                title="Hapus">

                                            <svg class="h-4 w-4"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3m-4 0h14"/>

                                            </svg>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="px-6 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">

                                        <svg class="h-8 w-8 text-slate-400"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>

                                        </svg>

                                    </div>

                                    <h4 class="font-semibold text-slate-700">
                                        Belum ada bahan baku
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Silakan tambahkan data bahan baku.
                                    </p>

                                    <a href="{{ route('raw-materials.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">

                                        <svg class="h-4 w-4"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M12 4v16m8-8H4"/>
                                        </svg>

                                        Tambah Bahan Baku
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($rawMaterials->hasPages())

            <div class="border-t border-slate-200 px-6 py-4">
                {{ $rawMaterials->links() }}
            </div>

        @endif

    </div>

</div>

@endsection