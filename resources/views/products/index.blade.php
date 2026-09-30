<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produk - Inventory Kerupuk Alis</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-slate-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>
                    <h1 class="text-xl font-bold">
                        Inventory Kerupuk Alis
                    </h1>

                    <p class="text-xs text-slate-400">
                        Sistem Inventory & Monitoring Produksi
                    </p>
                </div>

                <div class="flex flex-wrap gap-2 text-sm">

                    <a href="{{ route('raw-materials.index') }}"
                       class="px-3 py-2 rounded-lg hover:bg-slate-800">
                        Bahan Baku
                    </a>

                    <a href="{{ route('stock-transactions.index') }}"
                       class="px-3 py-2 rounded-lg hover:bg-slate-800">
                        Transaksi Stok
                    </a>

                    <a href="{{ route('products.index') }}"
                       class="px-3 py-2 rounded-lg bg-slate-700">
                        Produk
                    </a>

                    <a href="{{ route('production-plans.index') }}"
                       class="px-3 py-2 rounded-lg hover:bg-slate-800">
                        Produksi
                    </a>

                </div>

            </div>

        </div>
    </nav>


    {{-- CONTENT --}}
    <main class="max-w-7xl mx-auto px-6 py-8">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

            <div>
                <h2 class="text-2xl font-bold text-slate-900">
                    Data Produk
                </h2>

                <p class="text-slate-500 mt-1">
                    Kelola data produk hasil produksi pabrik.
                </p>
            </div>

            <a href="{{ route('products.create') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700">
                + Tambah Produk
            </a>

        </div>


        {{-- FLASH SUCCESS --}}
        @if(session('success'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif


        {{-- FLASH ERROR --}}
        @if(session('error'))
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-700">
                {{ session('error') }}
            </div>
        @endif


        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

            <div class="bg-white rounded-xl border shadow-sm p-5">
                <p class="text-sm text-slate-500">
                    Total Produk
                </p>

                <p class="text-3xl font-bold text-slate-900 mt-2">
                    {{ $totalProducts }}
                </p>

                <p class="text-xs text-slate-400 mt-1">
                    Jenis produk terdaftar
                </p>
            </div>


            <div class="bg-white rounded-xl border shadow-sm p-5">
                <p class="text-sm text-slate-500">
                    Total Stok Produk
                </p>

                <p class="text-3xl font-bold text-slate-900 mt-2">
                    {{ number_format($totalStock, 2, ',', '.') }}
                </p>

                <p class="text-xs text-slate-400 mt-1">
                    Akumulasi stok seluruh produk
                </p>
            </div>

        </div>


        {{-- SEARCH --}}
        <div class="bg-white rounded-xl border shadow-sm p-5 mb-6">

            <form method="GET"
                  action="{{ route('products.index') }}"
                  class="flex flex-col md:flex-row gap-3">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari kode, nama, atau satuan produk..."
                    class="flex-1 rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                >

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800"
                >
                    Cari
                </button>

                @if($search)
                    <a
                        href="{{ route('products.index') }}"
                        class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 text-center"
                    >
                        Reset
                    </a>
                @endif

            </form>

        </div>


        {{-- TABLE --}}
        <div class="bg-white rounded-xl border shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b">
                <h3 class="font-bold text-lg text-slate-900">
                    Daftar Produk
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Data produk yang tersedia dalam sistem.
                </p>
            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-50 border-b">

                        <tr>

                            <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                No
                            </th>

                            <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                Kode Produk
                            </th>

                            <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                Nama Produk
                            </th>

                            <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                Satuan
                            </th>

                            <th class="px-6 py-4 text-right font-semibold text-slate-600">
                                Stok
                            </th>

                            <th class="px-6 py-4 text-center font-semibold text-slate-600">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y">

                        @forelse($products as $index => $product)

                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4 text-slate-500">
                                    {{ $products->firstItem() + $index }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="font-semibold text-slate-900">
                                        {{ $product->code }}
                                    </span>

                                </td>

                                <td class="px-6 py-4">

                                    <p class="font-medium text-slate-900">
                                        {{ $product->name }}
                                    </p>

                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $product->unit }}
                                </td>

                                <td class="px-6 py-4 text-right">

                                    <span class="font-semibold text-slate-900">
                                        {{ number_format($product->stock, 2, ',', '.') }}
                                    </span>

                                    <span class="text-slate-500">
                                        {{ $product->unit }}
                                    </span>

                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        <a
                                            href="{{ route('products.show', $product) }}"
                                            class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('products.edit', $product) }}"
                                            class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah produk ini benar-benar ingin dihapus?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="px-3 py-2 rounded-lg bg-red-50 text-red-700 hover:bg-red-100"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="px-6 py-12 text-center"
                                >

                                    <div class="text-slate-400">

                                        <p class="text-lg font-semibold">
                                            Belum ada data produk
                                        </p>

                                        <p class="text-sm mt-1">
                                            Silakan tambahkan produk terlebih dahulu.
                                        </p>

                                        <a
                                            href="{{ route('products.create') }}"
                                            class="inline-block mt-4 px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700"
                                        >
                                            + Tambah Produk
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if($products->hasPages())

                <div class="px-6 py-4 border-t">
                    {{ $products->links() }}
                </div>

            @endif

        </div>

    </main>

</body>
</html>