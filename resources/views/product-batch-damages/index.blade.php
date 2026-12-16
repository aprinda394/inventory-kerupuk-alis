@extends('layouts.app')

@section('title', 'Riwayat Kerusakan Produk Jadi')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="transition hover:text-teal-400">Persediaan Produk</a>
                <span>/</span>
                <span class="text-teal-400">Produk Rusak</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-300">
                        <span class="h-2 w-2 rounded-full bg-red-400"></span>
                        PENCATATAN KERUSAKAN
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Riwayat Kerusakan Produk Jadi
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Catatan produk jadi yang rusak, mengalami penurunan kualitas, atau tidak layak dijual.
                    </p>
                </div>

                {{-- TOMBOL CATAT KHUSUS ADMIN --}}
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('product-batch-damages.create') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-red-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-red-950/20 transition hover:bg-red-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                        Catat Kerusakan
                    </a>
                @endif
            </div>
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

    {{-- RINGKASAN --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-white">Ringkasan Kerusakan</h2>
            <p class="mt-1 text-sm text-slate-400">
                Gambaran jumlah kejadian dan total produk jadi yang mengalami kerusakan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            {{-- TOTAL CATATAN --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:-translate-y-1 hover:border-red-500/30">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-red-500/5"></div>

                <div class="relative flex min-h-[125px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            Total Catatan Kerusakan
                        </p>

                        <p class="mt-4 text-3xl font-bold text-red-400">
                            {{ number_format($totalDamages, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500">
                            Jumlah kejadian kerusakan
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-red-500/20 bg-red-500/10 text-red-400">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-red-500 to-transparent"></div>
            </div>

            {{-- TOTAL KUANTITAS --}}
            <div class="group relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 p-5 transition hover:-translate-y-1 hover:border-amber-500/30">
                <div class="absolute -right-5 -top-5 h-28 w-28 rounded-full bg-amber-500/5"></div>

                <div class="relative flex min-h-[125px] items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-400">
                            Total Kuantitas Rusak
                        </p>

                        <p class="mt-4 text-3xl font-bold text-amber-400">
                            {{ number_format((float) $totalDamagedQuantity, 2, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500">
                            Akumulasi jumlah produk jadi rusak
                        </p>
                    </div>

                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-amber-400">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>
                        </svg>
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-amber-500 to-transparent"></div>
            </div>

        </div>
    </section>

    {{-- INFORMASI PENGELOLAAN --}}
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
                    Informasi Pengelolaan Kerusakan
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                    Kerusakan yang dicatat secara manual akan mengurangi stok pada batch terkait dan total persediaan produk jadi. Sementara itu, produk yang dikembalikan dari transaksi distribusi dicatat sebagai kerusakan tanpa menambah kembali stok persediaan, karena stok telah dikurangi saat distribusi dilakukan. Seluruh catatan dapat diperiksa kembali oleh Owner dan Admin.
                </p>
            </div>
        </div>
    </section>

    {{-- DAFTAR RIWAYAT --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        {{-- HEADER DAN PENCARIAN --}}
        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">
                        Daftar Riwayat Kerusakan
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Seluruh kerusakan produk jadi yang telah dicatat oleh Admin.
                    </p>
                </div>

                <form action="{{ route('product-batch-damages.index') }}"
                      method="GET"
                      class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">

                    <div class="relative flex-1 lg:w-96">
                        <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>

                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Cari kode, produk, atau batch..."
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-10 pr-4 text-sm text-white outline-none transition placeholder:text-slate-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                        >
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>
                            </svg>
                            Cari
                        </button>

                        @if(!empty($search))
                            <a href="{{ route('product-batch-damages.index') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if(!empty($search))
                <div class="mt-4 flex items-center gap-2 text-xs text-slate-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                    Hasil pencarian untuk:
                    <span class="font-semibold text-teal-300">{{ $search }}</span>
                </div>
            @endif
        </div>

        {{-- TABEL --}}
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[1450px] table-fixed border-collapse">

                <colgroup>
                    <col style="width: 4%">
                    <col style="width: 13%">
                    <col style="width: 14%">
                    <col style="width: 10%">
                    <col style="width: 11%">
                    <col style="width: 10%">
                    <col style="width: 15%">
                    <col style="width: 8%">
                    <col style="width: 9%">
                    <col style="width: 6%">
                </colgroup>

                <thead class="border-b border-zinc-800 bg-zinc-950/70">
                    <tr>
                        <th class="px-2 py-4 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-500">No</th>
                        <th class="px-3 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Kode Kerusakan</th>
                        <th class="px-3 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Produk Jadi</th>
                        <th class="px-3 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Batch</th>
                        <th class="px-3 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Sumber Kerusakan</th>
                        <th class="px-3 py-4 text-right text-[10px] font-semibold uppercase tracking-wide text-slate-500">Jumlah Rusak</th>
                        <th class="px-3 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Alasan</th>
                        <th class="px-2 py-4 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
                        <th class="px-2 py-4 text-left text-[10px] font-semibold uppercase tracking-wide text-slate-500">Dicatat Oleh</th>
                        <th class="px-2 py-4 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse($damages as $damage)
                        <tr class="transition hover:bg-zinc-800/50">

                            {{-- NOMOR --}}
                            <td class="px-2 py-5 text-center text-xs text-slate-500">
                                {{ $damages->firstItem() + $loop->index }}
                            </td>

                            {{-- KODE KERUSAKAN --}}
                            <td class="px-3 py-5">
                                <p class="truncate text-xs font-semibold text-red-300"
                                   title="{{ $damage->damage_code }}">
                                    {{ $damage->damage_code }}
                                </p>
                            </td>

                            {{-- PRODUK --}}
                            <td class="px-3 py-5">
                                <p class="truncate text-xs font-semibold text-white"
                                   title="{{ $damage->batch?->product?->name ?? 'Produk tidak ditemukan' }}">
                                    {{ $damage->batch?->product?->name ?? 'Produk tidak ditemukan' }}
                                </p>

                                <p class="mt-2 truncate text-[10px] text-slate-500">
                                    {{ $damage->batch?->product?->code ?? '-' }}
                                </p>
                            </td>

                            {{-- BATCH --}}
                            <td class="px-3 py-5">
                                <p class="truncate text-xs text-slate-300"
                                   title="{{ $damage->batch?->batch_code ?? '-' }}">
                                    {{ $damage->batch?->batch_code ?? '-' }}
                                </p>
                            </td>

                            {{-- SUMBER KERUSAKAN --}}
                            <td class="px-3 py-5">
                                @if($damage->source === 'return')
                                    <span class="inline-flex whitespace-nowrap items-center rounded-lg border border-amber-500/20 bg-amber-500/10 px-2.5 py-1 text-[10px] font-semibold text-amber-300">
                                        Pengembalian Distribusi
                                    </span>

                                    <p class="mt-2 text-[10px] leading-4 text-slate-500">
                                        Transaksi:
                                        {{ $damage->returnedFromTransaction?->transaction_code ?? '-' }}
                                    </p>
                                @else
                                    <span class="inline-flex whitespace-nowrap items-center rounded-lg border border-teal-500/20 bg-teal-500/10 px-2.5 py-1 text-[10px] font-semibold text-teal-300">
                                        Pencatatan Manual
                                    </span>
                                @endif
                            </td>

                            {{-- JUMLAH RUSAK --}}
                            <td class="px-3 py-5 text-right">
                                <p class="whitespace-nowrap text-xs font-bold tabular-nums text-red-400">
                                    -{{ number_format((float) $damage->quantity, 2, ',', '.') }}
                                </p>

                                <p class="mt-2 text-[10px] text-slate-500">
                                    Kg
                                </p>
                            </td>

                            {{-- ALASAN --}}
                            <td class="px-3 py-5 text-left">
                                <p class="line-clamp-2 text-xs font-semibold leading-5 text-amber-300"
                                   title="{{ $damage->reason_label }}">
                                    {{ $damage->reason_label }}
                                </p>

                                @if($damage->description)
                                    <p class="mt-2 line-clamp-2 text-[10px] leading-4 text-slate-500"
                                       title="{{ $damage->description }}">
                                        {{ $damage->description }}
                                    </p>
                                @endif
                            </td>

                            {{-- TANGGAL --}}
                            <td class="px-2 py-5 text-center">
                                <span class="whitespace-nowrap text-xs text-slate-300">
                                    {{ $damage->damage_date?->format('d/m/Y') ?? '-' }}
                                </span>
                            </td>

                            {{-- DICATAT OLEH --}}
                            <td class="px-2 py-5">
                                <p class="truncate text-xs text-slate-300"
                                   title="{{ $damage->user?->name ?? 'Tidak diketahui' }}">
                                    {{ $damage->user?->name ?? 'Tidak diketahui' }}
                                </p>
                            </td>

                            {{-- AKSI / SHOW --}}
                            <td class="px-2 py-5">
                                <div class="flex items-center justify-center">
                                    <a href="{{ route('product-batch-damages.show', $damage->id) }}"
                                       title="Lihat Detail Kerusakan"
                                       aria-label="Lihat Detail Kerusakan"
                                       class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-teal-500/20 bg-teal-500/10 text-teal-400 transition hover:border-teal-400/40 hover:bg-teal-500/20 hover:text-teal-300">

                                        {{-- ICON MATA --}}
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                                            <circle cx="12" cy="12" r="3" stroke-width="2"/>
                                        </svg>

                                    </a>
                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-12 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800">
                                    <svg class="h-7 w-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                    </svg>
                                </div>

                                <h3 class="mt-3 text-sm font-semibold text-white">
                                    @if(!empty($search))
                                        Data Kerusakan Tidak Ditemukan
                                    @else
                                        Belum Ada Riwayat Kerusakan
                                    @endif
                                </h3>

                                <p class="mt-1 text-xs text-slate-400">
                                    @if(!empty($search))
                                        Tidak ada data yang cocok dengan pencarian "{{ $search }}".
                                    @else
                                        Belum ada produk jadi rusak yang dicatat.
                                    @endif
                                </p>

                                {{-- TOMBOL KOSONG HANYA UNTUK ADMIN --}}
                                @if(empty($search) && auth()->user()->isAdmin())
                                    <a href="{{ route('product-batch-damages.create') }}"
                                       class="mt-4 inline-flex items-center rounded-lg bg-red-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-red-400">
                                        Catat Kerusakan
                                    </a>
                                @elseif(!empty($search))
                                    <a href="{{ route('product-batch-damages.index') }}"
                                       class="mt-4 inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-xs font-semibold text-slate-300 transition hover:bg-zinc-700">
                                        Hapus Pencarian
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($damages->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $damages->links() }}
            </div>
        @endif

    </section>

    {{-- KETERANGAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
        <h3 class="font-semibold text-white">Hal yang Perlu Diperhatikan</h3>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-red-400"></span>
                <div>
                    <p class="text-sm font-semibold text-red-300">Stok Berkurang</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Kerusakan yang dicatat secara manual mengurangi stok batch dan total stok produk. Pengembalian dari distribusi tidak menambah stok kembali karena stok sudah dikurangi saat distribusi.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-teal-400"></span>
                <div>
                    <p class="text-sm font-semibold text-teal-300">Riwayat Tersimpan</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Setiap kejadian kerusakan tetap tersimpan dan dapat dicari kembali melalui fitur pencarian.
                    </p>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
