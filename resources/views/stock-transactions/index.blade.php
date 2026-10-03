@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">

            <a href="{{ route('dashboard') }}"
               class="transition hover:text-blue-600">
                Inventory
            </a>

            <span>/</span>

            <span class="text-slate-500">
                Transaksi Stok
            </span>

        </div>


        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Transaksi Stok
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Kelola stok masuk dan stok keluar bahan baku.
                </p>

            </div>


            <a href="{{ route('stock-transactions.create') }}"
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

                Tambah Transaksi

            </a>

        </div>

    </div>


    {{-- ALERT SUCCESS --}}
    @if(session('success'))

        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">

            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100">

                <svg class="h-5 w-5 text-emerald-600"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"/>

                </svg>

            </div>

            <div>

                <p class="text-sm font-semibold text-emerald-700">
                    Berhasil
                </p>

                <p class="mt-0.5 text-sm text-emerald-600">
                    {{ session('success') }}
                </p>

            </div>

        </div>

    @endif


    {{-- ALERT ERROR --}}
    @if(session('error'))

        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4">

            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100">

                <svg class="h-5 w-5 text-red-600"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>

                </svg>

            </div>

            <div>

                <p class="text-sm font-semibold text-red-700">
                    Terjadi Kesalahan
                </p>

                <p class="mt-0.5 text-sm text-red-600">
                    {{ session('error') }}
                </p>

            </div>

        </div>

    @endif


    {{-- VALIDATION ERROR --}}
    @if($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 p-4">

            <p class="text-sm font-semibold text-red-700">
                Terdapat kesalahan:
            </p>

            <ul class="mt-2 list-inside list-disc text-sm text-red-600">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        {{-- TOTAL TRANSAKSI --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Transaksi
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ number_format($totalTransactions, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Seluruh transaksi stok
                    </p>

                </div>


                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100">

                    <svg class="h-6 w-6 text-slate-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 5a3 3 0 016 0v1H9V5z"/>

                    </svg>

                </div>

            </div>

        </div>


        {{-- STOK MASUK --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Stok Masuk
                    </p>

                    <p class="mt-2 text-3xl font-bold text-emerald-600">
                        +{{ number_format($totalIn, 2, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Akumulasi transaksi masuk
                    </p>

                </div>


                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">

                    <svg class="h-6 w-6 text-emerald-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 4v16m8-8H4"/>

                    </svg>

                </div>

            </div>

        </div>


        {{-- STOK KELUAR --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Stok Keluar
                    </p>

                    <p class="mt-2 text-3xl font-bold text-red-600">
                        -{{ number_format($totalOut, 2, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Akumulasi transaksi keluar
                    </p>

                </div>


                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50">

                    <svg class="h-6 w-6 text-red-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M20 12H4"/>

                    </svg>

                </div>

            </div>

        </div>

    </div>


    {{-- FILTER --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-4">

            <h2 class="font-semibold text-slate-800">
                Filter Transaksi
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Gunakan pencarian atau jenis transaksi untuk menemukan data.
            </p>

        </div>


        <form method="GET"
              action="{{ route('stock-transactions.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-4">

            {{-- SEARCH --}}
            <div class="md:col-span-2">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Cari Transaksi
                </label>

                <div class="relative">

                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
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
                        placeholder="Cari kode, nama bahan, atau keterangan..."
                        class="w-full rounded-xl border border-slate-200 py-3 pl-10 pr-4 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >

                </div>

            </div>


            {{-- TYPE --}}
            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Jenis Transaksi
                </label>

                <select
                    name="type"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >

                    <option value="">
                        Semua Transaksi
                    </option>

                    <option value="in" {{ $type === 'in' ? 'selected' : '' }}>
                        Stok Masuk
                    </option>

                    <option value="out" {{ $type === 'out' ? 'selected' : '' }}>
                        Stok Keluar
                    </option>

                </select>

            </div>


            {{-- BUTTON --}}
            <div class="flex items-end gap-2">

                <button
                    type="submit"
                    class="flex-1 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Cari
                </button>


                <a
                    href="{{ route('stock-transactions.index') }}"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 p-5">

            <h2 class="font-semibold text-slate-800">
                Daftar Transaksi Stok
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Riwayat transaksi stok bahan baku.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px]">

                <thead class="border-b border-slate-200 bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            No
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Tanggal
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Bahan Baku
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Jenis
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Jumlah
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Keterangan
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($transactions as $transaction)

                        <tr class="transition hover:bg-slate-50">

                            {{-- NO --}}
                            <td class="px-6 py-4 text-sm text-slate-500">

                                {{ $transactions->firstItem() + $loop->index }}

                            </td>


                            {{-- TANGGAL --}}
                            <td class="whitespace-nowrap px-6 py-4">

                                <p class="text-sm font-medium text-slate-700">

                                    {{ $transaction->transaction_date->format('d/m/Y') }}

                                </p>

                            </td>


                            {{-- BAHAN --}}
                            <td class="px-6 py-4">

                                <p class="text-sm font-semibold text-slate-800">

                                    {{ $transaction->rawMaterial->name ?? '-' }}

                                </p>

                                <p class="mt-1 text-xs text-slate-400">

                                    {{ $transaction->rawMaterial->code ?? '-' }}

                                </p>

                            </td>


                            {{-- JENIS --}}
                            <td class="px-6 py-4">

                                @if($transaction->type === 'in')

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">

                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                        Stok Masuk

                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">

                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>

                                        Stok Keluar

                                    </span>

                                @endif

                            </td>


                            {{-- JUMLAH --}}
                            <td class="px-6 py-4 text-right">

                                @if($transaction->type === 'in')

                                    <span class="font-bold text-emerald-600">
                                        +{{ number_format($transaction->quantity, 2, ',', '.') }}
                                    </span>

                                @else

                                    <span class="font-bold text-red-600">
                                        -{{ number_format($transaction->quantity, 2, ',', '.') }}
                                    </span>

                                @endif

                                <span class="ml-1 text-xs text-slate-400">

                                    {{ $transaction->rawMaterial->unit ?? '-' }}

                                </span>

                            </td>


                            {{-- KETERANGAN --}}
                            <td class="max-w-xs px-6 py-4 text-sm text-slate-600">

                                {{ $transaction->description ?: '-' }}

                            </td>


                            {{-- AKSI --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    {{-- DETAIL --}}
                                    <a
                                        href="{{ route('stock-transactions.show', $transaction) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200"
                                        title="Lihat detail"
                                    >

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

                                        Detail

                                    </a>


                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('stock-transactions.destroy', $transaction) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok bahan baku akan disesuaikan kembali.')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100"
                                            title="Hapus transaksi"
                                        >

                                            <svg class="h-4 w-4"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3m-4 0h14"/>

                                            </svg>

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="px-6 py-16 text-center">

                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">

                                    <svg class="h-8 w-8 text-slate-400"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v11a2 2 0 01-2 2z"/>

                                    </svg>

                                </div>


                                <h3 class="font-semibold text-slate-800">
                                    Belum Ada Transaksi
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Belum terdapat transaksi stok yang sesuai dengan pencarian.
                                </p>


                                <a
                                    href="{{ route('stock-transactions.create') }}"
                                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                                >

                                    <svg class="h-4 w-4"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M12 4v16m8-8H4"/>

                                    </svg>

                                    Tambah Transaksi

                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($transactions->hasPages())

            <div class="border-t border-slate-200 px-6 py-4">

                {{ $transactions->links() }}

            </div>

        @endif

    </div>

</div>

@endsection