<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk - Inventory Kerupuk Alis</title>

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

                    <a
                        href="{{ route('raw-materials.index') }}"
                        class="px-3 py-2 rounded-lg hover:bg-slate-800"
                    >
                        Bahan Baku
                    </a>

                    <a
                        href="{{ route('stock-transactions.index') }}"
                        class="px-3 py-2 rounded-lg hover:bg-slate-800"
                    >
                        Transaksi Stok
                    </a>

                    <a
                        href="{{ route('products.index') }}"
                        class="px-3 py-2 rounded-lg bg-slate-700"
                    >
                        Produk
                    </a>

                    <a
                        href="{{ route('production-plans.index') }}"
                        class="px-3 py-2 rounded-lg hover:bg-slate-800"
                    >
                        Produksi
                    </a>

                </div>

            </div>

        </div>
    </nav>


    {{-- CONTENT --}}
    <main class="max-w-4xl mx-auto px-6 py-8">

        {{-- BACK --}}
        <div class="mb-6">

            <a
                href="{{ route('products.index') }}"
                class="text-sm text-slate-500 hover:text-slate-900"
            >
                ← Kembali ke Data Produk
            </a>

            <h2 class="text-2xl font-bold text-slate-900 mt-3">
                Tambah Produk
            </h2>

            <p class="text-slate-500 mt-1">
                Tambahkan data produk hasil produksi ke dalam sistem.
            </p>

        </div>


        {{-- FORM --}}
        <div class="bg-white rounded-xl border shadow-sm">

            <div class="px-6 py-5 border-b">

                <h3 class="font-bold text-lg text-slate-900">
                    Informasi Produk
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Lengkapi data produk dengan benar.
                </p>

            </div>


            <form
                action="{{ route('products.store') }}"
                method="POST"
                class="p-6"
            >

                @csrf


                {{-- KODE PRODUK --}}
                <div class="mb-5">

                    <label
                        for="code"
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Kode Produk
                    </label>

                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        placeholder="Contoh: KRK-001"
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        required
                    >

                    @error('code')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- NAMA PRODUK --}}
                <div class="mb-5">

                    <label
                        for="name"
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Nama Produk
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Kerupuk Alis Original"
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        required
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- SATUAN --}}
                <div class="mb-5">

                    <label
                        for="unit"
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Satuan
                    </label>

                    <select
                        id="unit"
                        name="unit"
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        required
                    >

                        <option value="">
                            -- Pilih Satuan --
                        </option>

                        <option
                            value="pcs"
                            {{ old('unit') == 'pcs' ? 'selected' : '' }}
                        >
                            Pcs
                        </option>

                        <option
                            value="kg"
                            {{ old('unit') == 'kg' ? 'selected' : '' }}
                        >
                            Kg
                        </option>

                        <option
                            value="pack"
                            {{ old('unit') == 'pack' ? 'selected' : '' }}
                        >
                            Pack
                        </option>

                        <option
                            value="dus"
                            {{ old('unit') == 'dus' ? 'selected' : '' }}
                        >
                            Dus
                        </option>

                    </select>

                    @error('unit')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- STOK AWAL --}}
                <div class="mb-6">

                    <label
                        for="stock"
                        class="block text-sm font-semibold text-slate-700 mb-2"
                    >
                        Stok Awal
                    </label>

                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="{{ old('stock', 0) }}"
                        min="0"
                        step="0.01"
                        placeholder="0"
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        required
                    >

                    <p class="text-xs text-slate-500 mt-1">
                        Isi dengan jumlah stok produk yang tersedia saat ini.
                    </p>

                    @error('stock')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- BUTTON --}}
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-5 border-t">

                    <a
                        href="{{ route('products.index') }}"
                        class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 text-center"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700"
                    >
                        Simpan Produk
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>
</html>