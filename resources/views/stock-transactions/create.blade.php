<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Transaksi - Inventory Kerupuk Alis</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">

<div class="min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">

            <div>
                <h1 class="text-xl font-bold">
                    Inventory Kerupuk Alis
                </h1>

                <p class="text-sm text-slate-500">
                    Sistem Inventory & Monitoring Produksi
                </p>
            </div>

            <a
                href="{{ route('stock-transactions.index') }}"
                class="text-sm font-semibold text-slate-600 hover:text-blue-600"
            >
                ← Kembali
            </a>

        </div>
    </nav>


    <!-- Content -->
    <main class="max-w-5xl mx-auto px-6 py-8">

        <!-- Header -->
        <div class="mb-8">

            <p class="text-sm text-slate-500 mb-2">
                Transaksi Stok / Tambah
            </p>

            <h2 class="text-2xl font-bold">
                Tambah Transaksi Stok
            </h2>

            <p class="text-slate-500 mt-1">
                Catat stok bahan baku yang masuk atau keluar.
            </p>

        </div>


        <!-- Error -->
        @if($errors->any())

            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200">

                <p class="font-semibold text-red-700 mb-2">
                    Terdapat kesalahan:
                </p>

                <ul class="list-disc list-inside text-sm text-red-600">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <!-- Form -->
        <form
            action="{{ route('stock-transactions.store') }}"
            method="POST"
            class="bg-white rounded-2xl border border-slate-200 shadow-sm"
        >

            @csrf


            <div class="p-6 md:p-8 space-y-6">


                <!-- Bahan Baku -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Bahan Baku

                        <span class="text-red-500">*</span>

                    </label>


                    <select
                        name="raw_material_id"
                        required
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                        <option value="">
                            -- Pilih Bahan Baku --
                        </option>


                        @foreach($rawMaterials as $material)

                            <option
                                value="{{ $material->id }}"
                                {{ old('raw_material_id') == $material->id ? 'selected' : '' }}
                            >

                                {{ $material->code }}
                                -
                                {{ $material->name }}

                                | Stok saat ini:
                                {{ number_format($material->stock, 2, ',', '.') }}
                                {{ $material->unit }}

                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- Type -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Jenis Transaksi

                        <span class="text-red-500">*</span>

                    </label>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">


                        <!-- Stok Masuk -->
                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="type"
                                value="in"
                                class="peer sr-only"
                                {{ old('type', 'in') === 'in' ? 'checked' : '' }}
                            >

                            <div class="p-5 rounded-xl border-2 border-slate-200 peer-checked:border-green-500 peer-checked:bg-green-50">

                                <p class="font-bold text-green-700">
                                    Stok Masuk
                                </p>

                                <p class="text-sm text-slate-500 mt-1">
                                    Menambah jumlah stok bahan baku.
                                </p>

                            </div>

                        </label>


                        <!-- Stok Keluar -->
                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="type"
                                value="out"
                                class="peer sr-only"
                                {{ old('type') === 'out' ? 'checked' : '' }}
                            >

                            <div class="p-5 rounded-xl border-2 border-slate-200 peer-checked:border-red-500 peer-checked:bg-red-50">

                                <p class="font-bold text-red-700">
                                    Stok Keluar
                                </p>

                                <p class="text-sm text-slate-500 mt-1">
                                    Mengurangi jumlah stok bahan baku.
                                </p>

                            </div>

                        </label>

                    </div>

                </div>


                <!-- Quantity -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Jumlah

                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="number"
                        name="quantity"
                        value="{{ old('quantity') }}"
                        min="0.01"
                        step="0.01"
                        required
                        placeholder="Contoh: 50"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >


                    <p class="text-xs text-slate-500 mt-2">
                        Masukkan jumlah sesuai satuan bahan baku.
                    </p>

                </div>


                <!-- Date -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Tanggal Transaksi

                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="date"
                        name="transaction_date"
                        value="{{ old('transaction_date', date('Y-m-d')) }}"
                        required
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                </div>


                <!-- Description -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Keterangan
                    </label>


                    <textarea
                        name="description"
                        rows="4"
                        placeholder="Contoh: Pembelian bahan baku dari supplier..."
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >{{ old('description') }}</textarea>

                </div>

            </div>


            <!-- Footer -->
            <div class="px-6 md:px-8 py-5 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">

                <a
                    href="{{ route('stock-transactions.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 font-semibold"
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold"
                >
                    Simpan Transaksi
                </button>

            </div>

        </form>

    </main>

</div>

</body>

</html>