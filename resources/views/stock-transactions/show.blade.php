<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Transaksi - Inventory Kerupuk Alis</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">

<div class="min-h-screen">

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

    <main class="max-w-5xl mx-auto px-6 py-8">

        <div class="mb-8">

            <p class="text-sm text-slate-500 mb-2">
                Transaksi Stok / Detail
            </p>

            <h2 class="text-2xl font-bold">
                Detail Transaksi
            </h2>

        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-6 md:p-8">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

                    <div>

                        <p class="text-sm text-slate-500">
                            Bahan Baku
                        </p>

                        <h3 class="text-2xl font-bold mt-1">
                            {{ $stockTransaction->rawMaterial->name }}
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $stockTransaction->rawMaterial->code }}
                        </p>

                    </div>

                    <div>

                        @if($stockTransaction->type === 'in')

                            <span class="inline-flex px-4 py-2 rounded-full bg-green-100 text-green-700 font-bold">
                                STOK MASUK
                            </span>

                        @else

                            <span class="inline-flex px-4 py-2 rounded-full bg-red-100 text-red-700 font-bold">
                                STOK KELUAR
                            </span>

                        @endif

                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="p-5 rounded-xl bg-slate-50 border border-slate-200">

                        <p class="text-sm text-slate-500">
                            Jumlah Transaksi
                        </p>

                        <p class="text-3xl font-bold mt-2 {{ $stockTransaction->type === 'in' ? 'text-green-600' : 'text-red-600' }}">

                            {{ $stockTransaction->type === 'in' ? '+' : '-' }}
                            {{ number_format($stockTransaction->quantity, 2, ',', '.') }}

                            <span class="text-base text-slate-500">
                                {{ $stockTransaction->rawMaterial->unit }}
                            </span>

                        </p>

                    </div>

                    <div class="p-5 rounded-xl bg-slate-50 border border-slate-200">

                        <p class="text-sm text-slate-500">
                            Tanggal Transaksi
                        </p>

                        <p class="text-xl font-bold mt-2">
                            {{ $stockTransaction->transaction_date->format('d F Y') }}
                        </p>

                    </div>

                    <div class="p-5 rounded-xl bg-slate-50 border border-slate-200">

                        <p class="text-sm text-slate-500">
                            Stok Saat Ini
                        </p>

                        <p class="text-xl font-bold mt-2">
                            {{ number_format($stockTransaction->rawMaterial->stock, 2, ',', '.') }}
                            {{ $stockTransaction->rawMaterial->unit }}
                        </p>

                    </div>

                    <div class="p-5 rounded-xl bg-slate-50 border border-slate-200">

                        <p class="text-sm text-slate-500">
                            Keterangan
                        </p>

                        <p class="font-medium mt-2">
                            {{ $stockTransaction->description ?: 'Tidak ada keterangan.' }}
                        </p>

                    </div>

                </div>

            </div>

            <div class="px-6 md:px-8 py-5 bg-slate-50 border-t border-slate-200 flex justify-end">

                <form
                    action="{{ route('stock-transactions.destroy', $stockTransaction) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok akan disesuaikan kembali.')"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold"
                    >
                        Hapus Transaksi
                    </button>

                </form>

            </div>

        </div>

    </main>

</div>

</body>
</html>