<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perencanaan Produksi</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800">

<nav class="bg-slate-900 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold">Inventory Kerupuk Alis</h1>
            <p class="text-xs text-slate-400">Sistem Inventory & Produksi</p>
        </div>

        <div class="flex gap-2 text-sm">
            <a href="{{ route('raw-materials.index') }}"
               class="px-4 py-2 rounded-lg hover:bg-slate-700">
                Bahan Baku
            </a>

            <a href="{{ route('stock-transactions.index') }}"
               class="px-4 py-2 rounded-lg hover:bg-slate-700">
                Transaksi Stok
            </a>

            <a href="{{ route('products.index') }}"
               class="px-4 py-2 rounded-lg hover:bg-slate-700">
                Produk
            </a>

            <a href="{{ route('production-plans.index') }}"
               class="px-4 py-2 rounded-lg bg-slate-700">
                Produksi
            </a>
        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto px-6 py-8">

    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-100 border border-green-300 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-lg bg-red-100 border border-red-300 px-4 py-3 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold">Perencanaan Produksi</h2>
            <p class="text-slate-500 mt-1">
                Kelola target dan jadwal produksi kerupuk.
            </p>
        </div>

        <a href="{{ route('production-plans.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-5 py-3 text-white font-semibold hover:bg-slate-700">
            + Tambah Rencana Produksi
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">

        <div class="bg-white rounded-xl shadow-sm border p-5">
            <p class="text-sm text-slate-500">Total Rencana</p>
            <p class="text-3xl font-bold mt-2">{{ $totalPlans }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-5">
            <p class="text-sm text-slate-500">Direncanakan</p>
            <p class="text-3xl font-bold mt-2">{{ $planned }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-5">
            <p class="text-sm text-slate-500">Sedang Berjalan</p>
            <p class="text-3xl font-bold mt-2">{{ $inProgress }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-5">
            <p class="text-sm text-slate-500">Selesai</p>
            <p class="text-3xl font-bold mt-2">{{ $completed }}</p>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow-sm border p-5 mb-6">

        <form method="GET"
              action="{{ route('production-plans.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari kode produksi / produk..."
                class="rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500"
            >

            <select
                name="status"
                class="rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500"
            >
                <option value="">Semua Status</option>
                <option value="planned" {{ $status === 'planned' ? 'selected' : '' }}>
                    Direncanakan
                </option>
                <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>
                    Sedang Berjalan
                </option>
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>
                    Selesai
                </option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>
                    Dibatalkan
                </option>
            </select>

            <button
                type="submit"
                class="rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-700">
                Cari
            </button>

        </form>

    </div>

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left">Kode Produksi</th>
                        <th class="px-6 py-4 text-left">Produk</th>
                        <th class="px-6 py-4 text-left">Target</th>
                        <th class="px-6 py-4 text-left">Tanggal</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($productionPlans as $plan)

                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4 font-semibold">
                                {{ $plan->production_code }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-medium">
                                    {{ $plan->product->name }}
                                </div>

                                <div class="text-xs text-slate-500">
                                    {{ $plan->product->code }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                {{ number_format($plan->target_quantity, 2, ',', '.') }}
                                {{ $plan->product->unit }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $plan->production_date->format('d/m/Y') }}
                            </td>

                            <td class="px-6 py-4">

                                @if($plan->status === 'planned')
                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                        Direncanakan
                                    </span>

                                @elseif($plan->status === 'in_progress')
                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                                        Sedang Berjalan
                                    </span>

                                @elseif($plan->status === 'completed')
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        Selesai
                                    </span>

                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Dibatalkan
                                    </span>
                                @endif

                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('production-plans.show', $plan) }}"
                                       class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200">
                                        Detail
                                    </a>

                                    <a href="{{ route('production-plans.edit', $plan) }}"
                                       class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('production-plans.destroy', $plan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus rencana produksi ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="px-3 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200">
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                Belum ada data perencanaan produksi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="px-6 py-4 border-t">
            {{ $productionPlans->links() }}
        </div>

    </div>

</main>

</body>
</html>