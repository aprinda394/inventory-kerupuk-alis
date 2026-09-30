<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $rawMaterial->name }} | Bahan Baku</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800">

    <header class="bg-white border-b border-slate-200">

        <div class="max-w-5xl mx-auto px-6 py-5">

            <a href="{{ route('raw-materials.index') }}"
               class="text-sm text-blue-600 hover:text-blue-700">

                ← Kembali ke Bahan Baku

            </a>

        </div>

    </header>


    <main class="max-w-5xl mx-auto px-6 py-8">

        {{-- DETAIL BAHAN BAKU --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="bg-blue-600 px-6 py-8 text-white">

                <p class="text-blue-100 text-sm mb-2">
                    Detail Bahan Baku
                </p>

                <h1 class="text-3xl font-bold">
                    {{ $rawMaterial->name }}
                </h1>

                <p class="mt-2 text-blue-100">
                    {{ $rawMaterial->code }}
                </p>

            </div>


            <div class="p-6">

                {{-- INFORMASI BAHAN BAKU --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="p-5 rounded-xl bg-slate-50">

                        <p class="text-sm text-slate-500">
                            Kode
                        </p>

                        <p class="text-xl font-bold mt-2">
                            {{ $rawMaterial->code }}
                        </p>

                    </div>


                    <div class="p-5 rounded-xl bg-slate-50">

                        <p class="text-sm text-slate-500">
                            Nama
                        </p>

                        <p class="text-xl font-bold mt-2">
                            {{ $rawMaterial->name }}
                        </p>

                    </div>


                    <div class="p-5 rounded-xl bg-slate-50">

                        <p class="text-sm text-slate-500">
                            Stok Saat Ini
                        </p>

                        <p class="text-2xl font-bold text-blue-600 mt-2">

                            {{ number_format($rawMaterial->stock, 2, ',', '.') }}

                            <span class="text-sm text-slate-500">
                                {{ $rawMaterial->unit }}
                            </span>

                        </p>

                    </div>


                    <div class="p-5 rounded-xl bg-slate-50">

                        <p class="text-sm text-slate-500">
                            Stok Minimum
                        </p>

                        <p class="text-2xl font-bold text-slate-700 mt-2">

                            {{ number_format($rawMaterial->minimum_stock, 2, ',', '.') }}

                            <span class="text-sm text-slate-500">
                                {{ $rawMaterial->unit }}
                            </span>

                        </p>

                    </div>

                </div>


                {{-- STATUS STOK --}}
                <div class="mt-6">

                    @if($rawMaterial->stock <= $rawMaterial->minimum_stock)

                        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-700">

                            <p class="font-semibold">
                                ⚠ Stok Menipis
                            </p>

                            <p class="text-sm mt-1">
                                Stok bahan baku sudah berada pada atau di bawah batas minimum.
                            </p>

                        </div>

                    @else

                        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700">

                            <p class="font-semibold">
                                ✓ Stok Tersedia
                            </p>

                            <p class="text-sm mt-1">
                                Jumlah stok masih berada di atas batas minimum.
                            </p>

                        </div>

                    @endif

                </div>


                {{-- TOMBOL --}}
                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('raw-materials.edit', $rawMaterial) }}"
                       class="px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700">

                        Edit Data

                    </a>

                </div>

            </div>

        </div>


        {{-- RIWAYAT TRANSAKSI STOK --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm mt-6 overflow-hidden">

            <div class="px-6 py-5 border-b border-slate-200">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                    <div>

                        <h2 class="text-xl font-bold text-slate-900">
                            Riwayat Transaksi Stok
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Daftar transaksi stok untuk bahan baku {{ $rawMaterial->name }}.
                        </p>

                    </div>

                    <a href="{{ route('stock-transactions.create') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">

                        + Tambah Transaksi

                    </a>

                </div>

            </div>


            @if($rawMaterial->stockTransactions->count() > 0)

                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead class="bg-slate-50 border-b border-slate-200">

                            <tr>

                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    No
                                </th>

                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    Tanggal
                                </th>

                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    Jenis
                                </th>

                                <th class="px-6 py-4 text-right font-semibold text-slate-600">
                                    Jumlah
                                </th>

                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    Keterangan
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100">

                            @foreach($rawMaterial->stockTransactions as $transaction)

                                <tr class="hover:bg-slate-50">

                                    <td class="px-6 py-4 text-slate-500">
                                        {{ $loop->iteration }}
                                    </td>


                                    <td class="px-6 py-4 text-slate-700">

                                        {{ $transaction->transaction_date->format('d/m/Y') }}

                                    </td>


                                    <td class="px-6 py-4">

                                        @if($transaction->type === 'in')

                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">

                                                Stok Masuk

                                            </span>

                                        @else

                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">

                                                Stok Keluar

                                            </span>

                                        @endif

                                    </td>


                                    <td class="px-6 py-4 text-right font-semibold">

                                        @if($transaction->type === 'in')

                                            <span class="text-emerald-600">
                                                +{{ number_format($transaction->quantity, 2, ',', '.') }}
                                            </span>

                                        @else

                                            <span class="text-red-600">
                                                -{{ number_format($transaction->quantity, 2, ',', '.') }}
                                            </span>

                                        @endif

                                        <span class="text-slate-500 text-xs ml-1">
                                            {{ $rawMaterial->unit }}
                                        </span>

                                    </td>


                                    <td class="px-6 py-4 text-slate-600">

                                        {{ $transaction->description ?: '-' }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="px-6 py-12 text-center">

                    <div class="text-4xl mb-3">
                        📦
                    </div>

                    <h3 class="font-semibold text-slate-900">
                        Belum Ada Transaksi
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Belum terdapat transaksi stok untuk bahan baku ini.
                    </p>

                </div>

            @endif

        </div>


        {{-- RINGKASAN TRANSAKSI --}}
        @php

            $totalIn = $rawMaterial->stockTransactions
                ->where('type', 'in')
                ->sum('quantity');

            $totalOut = $rawMaterial->stockTransactions
                ->where('type', 'out')
                ->sum('quantity');

            $totalTransactions = $rawMaterial->stockTransactions->count();

        @endphp


        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">

            <div class="bg-white rounded-xl border border-slate-200 p-5">

                <p class="text-sm text-slate-500">
                    Total Transaksi
                </p>

                <p class="text-2xl font-bold text-slate-900 mt-2">
                    {{ $totalTransactions }}
                </p>

            </div>


            <div class="bg-white rounded-xl border border-slate-200 p-5">

                <p class="text-sm text-slate-500">
                    Total Stok Masuk
                </p>

                <p class="text-2xl font-bold text-emerald-600 mt-2">

                    +{{ number_format($totalIn, 2, ',', '.') }}

                    <span class="text-sm text-slate-500">
                        {{ $rawMaterial->unit }}
                    </span>

                </p>

            </div>


            <div class="bg-white rounded-xl border border-slate-200 p-5">

                <p class="text-sm text-slate-500">
                    Total Stok Keluar
                </p>

                <p class="text-2xl font-bold text-red-600 mt-2">

                    -{{ number_format($totalOut, 2, ',', '.') }}

                    <span class="text-sm text-slate-500">
                        {{ $rawMaterial->unit }}
                    </span>

                </p>

            </div>

        </div>

    </main>

</body>

</html>