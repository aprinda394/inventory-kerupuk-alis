<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kebutuhan Bahan Baku</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<nav class="bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <h1 class="text-xl font-bold">
            Inventory Kerupuk Alis
        </h1>
    </div>
</nav>

<main class="max-w-4xl mx-auto px-6 py-8">

    <div class="mb-6">

        <a
            href="{{ route('production-plans.show', $productionPlan) }}"
            class="text-sm text-slate-500 hover:text-slate-900"
        >
            ← Kembali ke Detail Produksi
        </a>

        <h2 class="text-2xl font-bold mt-3">
            Tambah Kebutuhan Bahan Baku
        </h2>

        <p class="text-slate-500 mt-1">
            {{ $productionPlan->production_code }}
            -
            {{ $productionPlan->product->name }}
        </p>

    </div>

    @if($errors->any())

        <div class="mb-6 bg-red-100 border border-red-300 text-red-800 rounded-lg p-4">

            <ul class="list-disc pl-5">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <div class="bg-white rounded-xl shadow-sm border p-6">

        <form
            action="{{ route('material-requirements.store', $productionPlan) }}"
            method="POST"
            class="space-y-6"
        >

            @csrf

            <div>

                <label class="block text-sm font-semibold mb-2">
                    Bahan Baku
                </label>

                <select
                    name="raw_material_id"
                    required
                    class="w-full rounded-lg border-slate-300"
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
                            (Stok:
                            {{ number_format($material->stock, 2, ',', '.') }}
                            {{ $material->unit }})
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="block text-sm font-semibold mb-2">
                    Jumlah Kebutuhan
                </label>

                <input
                    type="number"
                    name="required_quantity"
                    step="0.01"
                    min="0.01"
                    value="{{ old('required_quantity') }}"
                    placeholder="Contoh: 25"
                    required
                    class="w-full rounded-lg border-slate-300"
                >

                <p class="text-xs text-slate-500 mt-2">
                    Sistem akan otomatis membandingkan kebutuhan
                    dengan stok bahan baku saat ini.
                </p>

            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">

                <a
                    href="{{ route('production-plans.show', $productionPlan) }}"
                    class="px-5 py-3 rounded-lg border hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-3 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-700"
                >
                    Simpan Kebutuhan
                </button>

            </div>

        </form>

    </div>

</main>

</body>
</html>