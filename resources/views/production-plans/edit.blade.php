<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rencana Produksi</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<nav class="bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <h1 class="text-xl font-bold">Inventory Kerupuk Alis</h1>
    </div>
</nav>

<main class="max-w-4xl mx-auto px-6 py-8">

    <div class="mb-6">
        <a href="{{ route('production-plans.index') }}"
           class="text-sm text-slate-500 hover:text-slate-900">
            ← Kembali
        </a>

        <h2 class="text-2xl font-bold mt-3">
            Edit Rencana Produksi
        </h2>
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
            action="{{ route('production-plans.update', $productionPlan) }}"
            method="POST"
            class="space-y-6"
        >

            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Produk
                </label>

                <select
                    name="product_id"
                    required
                    class="w-full rounded-lg border-slate-300"
                >

                    @foreach($products as $product)

                        <option
                            value="{{ $product->id }}"
                            {{ old('product_id', $productionPlan->product_id) == $product->id ? 'selected' : '' }}
                        >
                            {{ $product->code }} - {{ $product->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Kode Produksi
                </label>

                <input
                    type="text"
                    name="production_code"
                    value="{{ old('production_code', $productionPlan->production_code) }}"
                    required
                    class="w-full rounded-lg border-slate-300"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Target Produksi
                </label>

                <input
                    type="number"
                    step="0.01"
                    min="0.01"
                    name="target_quantity"
                    value="{{ old('target_quantity', $productionPlan->target_quantity) }}"
                    required
                    class="w-full rounded-lg border-slate-300"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Tanggal Produksi
                </label>

                <input
                    type="date"
                    name="production_date"
                    value="{{ old('production_date', $productionPlan->production_date->format('Y-m-d')) }}"
                    required
                    class="w-full rounded-lg border-slate-300"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Status
                </label>

                <select
                    name="status"
                    required
                    class="w-full rounded-lg border-slate-300"
                >
                    <option value="planned" {{ $productionPlan->status === 'planned' ? 'selected' : '' }}>
                        Direncanakan
                    </option>

                    <option value="in_progress" {{ $productionPlan->status === 'in_progress' ? 'selected' : '' }}>
                        Sedang Berjalan
                    </option>

                    <option value="completed" {{ $productionPlan->status === 'completed' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="cancelled" {{ $productionPlan->status === 'cancelled' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">

                <a href="{{ route('production-plans.index') }}"
                   class="px-5 py-3 rounded-lg border hover:bg-slate-50">
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-3 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-700">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</main>

</body>
</html>