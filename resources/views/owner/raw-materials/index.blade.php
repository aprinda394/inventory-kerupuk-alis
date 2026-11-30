@extends('layouts.app')

@section('title', 'Persediaan Bahan Baku')

@section('content')
<div class="space-y-7">

    {{-- HEADER HALAMAN --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                PANEL OWNER
            </span>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Persediaan Bahan Baku
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                Pantau jumlah persediaan, kondisi stok, dan ketersediaan bahan baku yang digunakan dalam proses produksi Kerupuk Alis.
            </p>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            <span class="font-bold">✓</span>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            <span class="font-bold">!</span>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4">
            <p class="font-semibold text-red-300">Terdapat kesalahan:</p>
            <ul class="mt-2 list-inside list-disc text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN UTAMA --}}
    <section>
        <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">
                    Ringkasan Persediaan
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Gambaran umum jumlah bahan baku dan kondisi stok saat ini.
                </p>
            </div>

            <span class="text-xs text-slate-500">
                Ringkasan Owner
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            {{-- TOTAL BAHAN BAKU --}}
            <div class="group relative overflow-hidden rounded-2xl border border-teal-500/20 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-500/50 hover:shadow-lg hover:shadow-teal-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-teal-500/5 transition group-hover:bg-teal-500/10"></div>

                <div class="relative flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            Total Jenis Bahan Baku
                        </p>

                        <p class="mt-4 text-3xl font-bold tracking-tight text-teal-300">
                            {{ number_format($totalMaterials, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs font-medium text-teal-400">
                            Bahan baku terdaftar
                        </p>
                    </div>

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-2xl">
                        📦
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-600 to-transparent"></div>
            </div>

            {{-- STOK MENIPIS --}}
            <div class="group relative overflow-hidden rounded-2xl border border-amber-500/20 bg-zinc-900 p-5 transition duration-300 hover:-translate-y-1 hover:border-amber-500/50 hover:shadow-lg hover:shadow-amber-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-amber-500/5 transition group-hover:bg-amber-500/10"></div>

                <div class="relative flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            Stok Menipis
                        </p>

                        <p class="mt-4 text-3xl font-bold tracking-tight text-amber-400">
                            {{ number_format($lowStock, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs font-medium text-amber-400">
                            Perlu segera diperhatikan
                        </p>
                    </div>

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-2xl">
                        ⚠️
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-amber-500 to-transparent"></div>
            </div>

        </div>
    </section>

    {{-- INFORMASI BATAS MINIMUM --}}
    <section class="rounded-2xl border border-sky-500/20 bg-zinc-900 p-5">
        <div class="flex items-start gap-4">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-sky-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
            </div>

            <div>
                <h3 class="font-semibold text-white">
                    Informasi Batas Minimum Stok
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                    Batas minimum merupakan jumlah persediaan terendah yang sebaiknya tersedia. Apabila stok sudah sama dengan atau berada di bawah batas minimum, bahan baku perlu segera diperhatikan agar proses produksi tidak terganggu.
                </p>
            </div>

        </div>
    </section>

    {{-- RINGKASAN STOK BERDASARKAN SATUAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">
                Jumlah Persediaan per Satuan
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Total stok bahan baku dikelompokkan berdasarkan satuan masing-masing.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            @forelse($stockByUnit as $stock)

                <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition duration-300 hover:border-teal-500/40">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <p class="text-sm font-medium text-slate-400">
                                Satuan {{ $stock->unit ?: 'Tidak ditentukan' }}
                            </p>

                            <p class="mt-3 text-2xl font-bold tracking-tight text-white">
                                {{ number_format((float) $stock->total_stock, 2, ',', '.') }}
                                <span class="text-base font-semibold text-teal-400">
                                    {{ $stock->unit }}
                                </span>
                            </p>

                            <p class="mt-2 text-xs text-slate-500">
                                Total persediaan {{ $stock->unit }}
                            </p>
                        </div>

                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-xl">
                            ⚖️
                        </span>

                    </div>

                    <div class="absolute bottom-0 left-0 h-0.5 w-full bg-gradient-to-r from-teal-500/60 to-transparent"></div>

                </div>

            @empty

                <div class="rounded-2xl border border-dashed border-zinc-700 bg-zinc-900 p-6 sm:col-span-2 xl:col-span-3">
                    <p class="text-center text-sm text-slate-400">
                        Belum ada data stok bahan baku.
                    </p>
                </div>

            @endforelse

        </div>
    </section>

    {{-- DAFTAR BAHAN BAKU --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        {{-- HEADER TABEL --}}
        <div class="border-b border-zinc-800 p-5 sm:p-6">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>
                    <h2 class="text-lg font-bold text-white">
                        Daftar Bahan Baku
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Informasi persediaan bahan baku yang digunakan dalam proses produksi.
                    </p>

                    <span class="mt-3 inline-flex items-center rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-medium text-slate-300">
                        {{ number_format($rawMaterials->total(), 0, ',', '.') }} Data Bahan Baku
                    </span>
                </div>

                <a href="{{ route('owner.raw-materials.create') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-bold text-zinc-950 shadow-lg shadow-teal-950/20 transition hover:bg-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                    </svg>
                    Tambah Bahan Baku
                </a>

                {{-- PENCARIAN --}}
                <form method="GET"
                      action="{{ route('owner.raw-materials.index') }}"
                      class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">

                    <div class="relative min-w-0 flex-1 lg:w-80">

                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari kode, nama, atau satuan..."
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>

                        Cari
                    </button>

                    @if($search !== '')
                        <a href="{{ route('owner.raw-materials.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                            Reset
                        </a>
                    @endif

                </form>

            </div>

            @if($search !== '')
                <div class="mt-4 flex items-center gap-2 text-xs text-slate-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                    Hasil pencarian untuk:
                    <span class="font-semibold text-teal-300">
                        {{ $search }}
                    </span>
                </div>
            @endif

        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px]">

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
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

                <tbody class="divide-y divide-zinc-800">

                    @forelse($rawMaterials as $material)

                        <tr class="transition duration-200 hover:bg-zinc-800/40">

                            {{-- NOMOR --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                {{ $rawMaterials->firstItem() + $loop->index }}
                            </td>

                            {{-- KODE --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-semibold text-teal-300">
                                    {{ $material->code }}
                                </span>
                            </td>

                            {{-- NAMA BAHAN BAKU --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-white">
                                    {{ $material->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Bahan baku produksi
                                </p>
                            </td>

                            {{-- SATUAN --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center text-sm text-slate-400">
                                {{ $material->unit }}
                            </td>

                            {{-- STOK --}}
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <span class="text-sm font-bold text-white">
                                    {{ number_format((float) $material->stock, 2, ',', '.') }}
                                </span>
                            </td>

                            {{-- STOK MINIMUM --}}
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-slate-400">
                                {{ number_format((float) $material->minimum_stock, 2, ',', '.') }}
                            </td>

                            {{-- STATUS --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">

                                @if((float) $material->stock <= 0)

                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                        Habis
                                    </span>

                                @elseif((float) $material->stock <= (float) $material->minimum_stock)

                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                        Stok Menipis
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Tersedia
                                    </span>

                                @endif

                            </td>

                            {{-- AKSI DETAIL --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">

                                <a href="{{ route('owner.raw-materials.show', $material) }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-lg border border-sky-500/20 bg-sky-500/10 px-3 py-2 text-xs font-semibold text-sky-300 transition hover:bg-sky-500/20"
                                   title="Lihat detail bahan baku">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                    </svg>

                                    Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-800 text-2xl">
                                    📦
                                </div>

                                <h4 class="mt-4 font-semibold text-white">
                                    Belum Ada Bahan Baku
                                </h4>

                                <p class="mt-1 text-sm text-slate-400">
                                    @if($search !== '')
                                        Tidak ditemukan bahan baku yang sesuai dengan pencarian.
                                    @else
                                        Belum terdapat data bahan baku dalam persediaan.
                                    @endif
                                </p>

                                @if($search !== '')
                                    <a href="{{ route('owner.raw-materials.index') }}"
                                       class="mt-4 inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                                        Tampilkan Semua Data
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($rawMaterials->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $rawMaterials->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
