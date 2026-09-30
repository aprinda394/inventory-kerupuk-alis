<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Produk - Inventory Kerupuk Alis</title>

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
    <main class="max-w-5xl mx-auto px-6 py-8">

        <div class="mb-6">

            <a href="{{ route('products.index') }}"
               class="text-sm text-slate-500 hover:text-slate-900">
                ← Kembali ke Data Produk
            </a>

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mt-3">

                <div>

                    <h2 class="text-2xl font-bold text-slate-900">
                        {{ $product->name }}
                    </h2>

                    <p class="text-slate-500 mt-1">
                        Detail informasi produk
                    </p>

                </div>

                <a
                    href="{{ route('products.edit', $product) }}"
                    class="px-5 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 text-center"
                >
                    Edit Produk
                </a>

            </div>

        </div>


        {{-- INFORMATION --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- DATA PRODUK --}}
            <div class="bg-white rounded-xl border shadow-sm p-6">

                <h3 class="text-lg font-bold text-slate-900 mb-5">
                    Informasi Produk
                </h3>

                <div class="space-y-5">

                    <div>
                        <p class="text-sm text-slate-500">
                            Kode Produk
                        </p>

                        <p class="font-semibold text-slate-900 mt-1">
                            {{ $product->code }}
                        </p>
                    </div>


                    <div>
                        <p class="text-sm text-slate-500">
                            Nama Produk
                        </p>

                        <p class="font-semibold text-slate-900 mt-1">
                            {{ $product->name }}
                        </p>
                    </div>


                    <div>
                        <p class="text-sm text-slate-500">
                            Satuan
                        </p>

                        <p class="font-semibold text-slate-900 mt-1">
                            {{ $product->unit }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- STOK --}}
            <div class="bg-white rounded-xl border shadow-sm p-6">

                <h3 class="text-lg font-bold text-slate-900 mb-5">
                    Informasi Stok
                </h3>

                <div class="bg-slate-50 rounded-xl p-6 text-center">

                    <p class="text-sm text-slate-500">
                        Stok Produk Saat Ini
                    </p>

                    <p class="text-4xl font-bold text-slate-900 mt-3">
                        {{ number_format($product->stock, 2, ',', '.') }}
                    </p>

                    <p class="text-sm text-slate-500 mt-1">
                        {{ $product->unit }}
                    </p>

                </div>

            </div>

        </div>


        {{-- ACTION --}}
        <div class="bg-white rounded-xl border shadow-sm p-6 mt-6">

            <h3 class="font-bold text-lg text-slate-900">
                Aksi Produk
            </h3>

            <p class="text-sm text-slate-500 mt-1 mb-5">
                Kelola data produk melalui tindakan berikut.
            </p>

            <div class="flex flex-col sm:flex-row gap-3">

                <a
                    href="{{ route('products.edit', $product) }}"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 text-center"
                >
                    Edit Produk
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
                        class="w-full px-5 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700"
                    >
                        Hapus Produk
                    </button>

                </form>

            </div>

        </div>

    </main>

</body>
</html>