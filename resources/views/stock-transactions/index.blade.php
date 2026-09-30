<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transaksi Stok - Inventory Kerupuk Alis</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">

<div class="min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <div>
                <h1 class="text-xl font-bold text-slate-800">
                    Inventory Kerupuk Alis
                </h1>

                <p class="text-sm text-slate-500">
                    Sistem Inventory & Monitoring Produksi
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('raw-materials.index') }}"
                   class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-blue-600">
                    Bahan Baku
                </a>

                <a href="{{ route('stock-transactions.index') }}"
                   class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold">
                    Transaksi Stok
                </a>
            </div>

        </div>
    </nav>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                    <a href="{{ route('raw-materials.index') }}"
                       class="hover:text-blue-600">
                        Bahan Baku
                    </a>

                    <span>/</span>

                    <span>Transaksi Stok</span>
                </div>

                <h2 class="text-2xl font-bold text-slate-800">
                    Transaksi Stok
                </h2>

                <p class="text-slate-500 mt-1">
                    Kelola stok masuk dan stok keluar bahan baku.
                </p>
            </div>

            <a href="{{ route('stock-transactions.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold shadow-sm">

                <span class="text-lg">+</span>

                Tambah Transaksi
            </a>

        </div>

        <!-- Alert -->
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-sm text-slate-500">
                    Total Transaksi
                </p>

                <p class="text-3xl font-bold text-slate-800 mt-2">
                    {{ number_format($totalTransactions, 0, ',', '.') }}
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Seluruh transaksi stok
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-sm text-slate-500">
                    Total Stok Masuk
                </p>

                <p class="text-3xl font-bold text-green-600 mt-2">
                    {{ number_format($totalIn, 2, ',', '.') }}
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Akumulasi transaksi masuk
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-sm text-slate-500">
                    Total Stok Keluar
                </p>

                <p class="text-3xl font-bold text-red-600 mt-2">
                    {{ number_format($totalOut, 2, ',', '.') }}
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Akumulasi transaksi keluar
                </p>
            </div>

        </div>

        <!-- Filter -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm mb-6">

            <form method="GET"
                  action="{{ route('stock-transactions.index') }}"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div class="md:col-span-2">

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Cari Transaksi
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari kode, nama bahan, atau keterangan..."
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                </div>

                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Jenis Transaksi
                    </label>

                    <select
                        name="type"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">Semua</option>
                        <option value="in" {{ $type === 'in' ? 'selected' : '' }}>
                            Stok Masuk
                        </option>
                        <option value="out" {{ $type === 'out' ? 'selected' : '' }}>
                            Stok Keluar
                        </option>
                    </select>

                </div>

                <div class="flex items-end gap-2">

                    <button
                        type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold"
                    >
                        Cari
                    </button>

                    <a
                        href="{{ route('stock-transactions.index') }}"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 font-semibold"
                    >
                        Reset
                    </a>

                </div>

            </form>

        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-50 border-b border-slate-200">

                        <tr>

                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                Tanggal
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                Bahan Baku
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                Jenis
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase">
                                Jumlah
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                Keterangan
                            </th>

                            <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($transactions as $transaction)

                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4 whitespace-nowrap">

                                    <p class="font-medium text-slate-700">
                                        {{ $transaction->transaction_date->format('d/m/Y') }}
                                    </p>

                                </td>

                                <td class="px-6 py-4">

                                    <p class="font-semibold text-slate-800">
                                        {{ $transaction->rawMaterial->name }}
                                    </p>

                                    <p class="text-xs text-slate-500">
                                        {{ $transaction->rawMaterial->code }}
                                    </p>

                                </td>

                                <td class="px-6 py-4">

                                    @if($transaction->type === 'in')

                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Stok Masuk
                                        </span>

                                    @else

                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Stok Keluar
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4 text-right">

                                    <span class="font-bold {{ $transaction->type === 'in' ? 'text-green-600' : 'text-red-600' }}">

                                        {{ $transaction->type === 'in' ? '+' : '-' }}
                                        {{ number_format($transaction->quantity, 2, ',', '.') }}

                                    </span>

                                    <span class="text-xs text-slate-500">
                                        {{ $transaction->rawMaterial->unit }}
                                    </span>

                                </td>

                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $transaction->description ?: '-' }}
                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        <a
                                            href="{{ route('stock-transactions.show', $transaction) }}"
                                            class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold"
                                        >
                                            Detail
                                        </a>

                                        <form
                                            action="{{ route('stock-transactions.destroy', $transaction) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok bahan baku akan disesuaikan kembali.')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="px-3 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="px-6 py-16 text-center">

                                    <div class="text-5xl mb-4">
                                        📦
                                    </div>

                                    <h3 class="text-lg font-bold text-slate-700">
                                        Belum ada transaksi
                                    </h3>

                                    <p class="text-sm text-slate-500 mt-1 mb-5">
                                        Tambahkan transaksi stok masuk atau stok keluar.
                                    </p>

                                    <a
                                        href="{{ route('stock-transactions.create') }}"
                                        class="inline-flex px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold"
                                    >
                                        + Tambah Transaksi
                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($transactions->hasPages())

                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $transactions->links() }}
                </div>

            @endif

        </div>

    </main>

</div>

</body>
</html>