<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Bahan Baku | Inventory Kerupuk Alis</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800">

    <header class="bg-white border-b border-slate-200">

        <div class="max-w-4xl mx-auto px-6 py-5">

            <div class="flex items-center gap-4">

                <a href="{{ route('raw-materials.index') }}"
                   class="p-2 rounded-lg hover:bg-slate-100">

                    ←

                </a>

                <div>

                    <h1 class="text-xl font-bold">
                        Edit Bahan Baku
                    </h1>

                    <p class="text-sm text-slate-500">
                        Perbarui informasi bahan baku.
                    </p>

                </div>

            </div>

        </div>

    </header>


    <main class="max-w-4xl mx-auto px-6 py-8">

        @if($errors->any())

            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">

                <ul class="list-disc ml-5 text-sm text-red-600">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">

            <form action="{{ route('raw-materials.update', $rawMaterial) }}"
                  method="POST"
                  class="p-6">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Kode Bahan Baku
                        </label>

                        <input type="text"
                               name="code"
                               value="{{ old('code', $rawMaterial->code) }}"
                               required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>


                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Nama Bahan Baku
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name', $rawMaterial->name) }}"
                               required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>


                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Satuan
                        </label>

                        <select name="unit"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">

                            <option value="Kg" {{ $rawMaterial->unit == 'Kg' ? 'selected' : '' }}>
                                Kg
                            </option>

                            <option value="Gram" {{ $rawMaterial->unit == 'Gram' ? 'selected' : '' }}>
                                Gram
                            </option>

                            <option value="Liter" {{ $rawMaterial->unit == 'Liter' ? 'selected' : '' }}>
                                Liter
                            </option>

                            <option value="Pcs" {{ $rawMaterial->unit == 'Pcs' ? 'selected' : '' }}>
                                Pcs
                            </option>

                            <option value="Karung" {{ $rawMaterial->unit == 'Karung' ? 'selected' : '' }}>
                                Karung
                            </option>

                        </select>

                    </div>


                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Stok
                        </label>

                        <input type="number"
                               name="stock"
                               value="{{ old('stock', $rawMaterial->stock) }}"
                               min="0"
                               step="0.01"
                               required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>


                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold mb-2">
                            Stok Minimum
                        </label>

                        <input type="number"
                               name="minimum_stock"
                               value="{{ old('minimum_stock', $rawMaterial->minimum_stock) }}"
                               min="0"
                               step="0.01"
                               required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>

                </div>


                <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-200">

                    <a href="{{ route('raw-materials.index') }}"
                       class="px-5 py-3 rounded-xl border border-slate-200 text-sm font-semibold hover:bg-slate-50">

                        Batal

                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </main>

</body>

</html>