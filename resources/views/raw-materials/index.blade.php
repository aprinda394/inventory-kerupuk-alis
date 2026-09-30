<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bahan Baku | Inventory Kerupuk Alis</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui']
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-slate-100 font-sans text-slate-800">

    <!-- NAVBAR -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">

        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex items-center justify-between">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-600/20">
                        <svg class="w-6 h-6 text-white"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="font-bold text-lg text-slate-900">
                            Inventory Kerupuk Alis
                        </h1>

                        <p class="text-xs text-slate-500">
                            Sistem Inventory & Produksi
                        </p>
                    </div>

                </div>

                <div class="flex items-center gap-3">

                    <div class="hidden md:block text-right">
                        <p class="text-sm font-semibold text-slate-700">
                            Administrator
                        </p>

                        <p class="text-xs text-slate-400">
                            Admin Sistem
                        </p>
                    </div>

                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <span class="font-bold text-blue-600">
                            A
                        </span>
                    </div>

                </div>

            </div>

        </div>

    </header>


    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- BREADCRUMB -->

        <div class="mb-6">

            <p class="text-sm text-slate-400 mb-2">
                Inventory
                <span class="mx-2">/</span>
                Bahan Baku
            </p>

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>

                    <h2 class="text-2xl font-bold text-slate-900">
                        Data Bahan Baku
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Kelola stok dan informasi bahan baku produksi kerupuk.
                    </p>

                </div>

                <a href="{{ route('raw-materials.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-lg shadow-blue-600/20 transition">

                    <svg class="w-5 h-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>

                    Tambah Bahan Baku

                </a>

            </div>

        </div>


        <!-- ALERT -->

        @if(session('success'))

            <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700">

                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"/>

                </svg>

                <span class="text-sm font-medium">
                    {{ session('success') }}
                </span>

            </div>

        @endif


        <!-- STAT CARDS -->

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-7">

            <!-- TOTAL -->

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Total Bahan Baku
                        </p>

                        <h3 class="text-3xl font-bold text-slate-900 mt-2">
                            {{ $totalMaterials }}
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            Jenis bahan terdaftar
                        </p>

                    </div>

                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">

                        <svg class="w-6 h-6 text-blue-600"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>

                        </svg>

                    </div>

                </div>

            </div>


            <!-- LOW STOCK -->

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Stok Menipis
                        </p>

                        <h3 class="text-3xl font-bold text-amber-600 mt-2">
                            {{ $lowStock }}
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            Perlu diperhatikan
                        </p>

                    </div>

                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">

                        <svg class="w-6 h-6 text-amber-600"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 9v2m0 4h.01M10.29 3.86l-8.82 15a1 1 0 001.72 1.04L12 4.9l8.81 15a1 1 0 001.72-1.04l-8.82-15a2 2 0 00-3.42 0z"/>

                        </svg>

                    </div>

                </div>

            </div>


            <!-- TOTAL STOCK -->

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-slate-500">
                            Total Stok
                        </p>

                        <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                            {{ number_format($totalStock, 2, ',', '.') }}
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            Akumulasi seluruh stok
                        </p>

                    </div>

                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">

                        <svg class="w-6 h-6 text-emerald-600"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11v10a1 1 0 01-1 1h-3m-4-8v8"/>

                        </svg>

                    </div>

                </div>

            </div>

        </div>


        <!-- TABLE CARD -->

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <!-- TABLE HEADER -->

            <div class="p-5 border-b border-slate-200">

                <div class="flex flex-col lg:flex-row gap-4 lg:items-center lg:justify-between">

                    <div>

                        <h3 class="font-bold text-slate-900">
                            Daftar Bahan Baku
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            Data bahan baku yang digunakan dalam proses produksi.
                        </p>

                    </div>


                    <!-- SEARCH -->

                    <form method="GET"
                          action="{{ route('raw-materials.index') }}"
                          class="relative">

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari bahan baku..."
                            class="w-full lg:w-72 pl-10 pr-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">

                        <svg class="absolute left-3 top-3 w-5 h-5 text-slate-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="m21 21-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>

                        </svg>

                    </form>

                </div>

            </div>


            <!-- TABLE -->

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-50 border-b border-slate-200">

                        <tr>

                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                No
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Kode
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Bahan Baku
                            </th>

                            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Satuan
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Stok
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Minimum
                            </th>

                            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Status
                            </th>

                            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse($rawMaterials as $material)

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $rawMaterials->firstItem() + $loop->index }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                        {{ $material->code }}
                                    </span>

                                </td>

                                <td class="px-6 py-4">

                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $material->name }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        Bahan produksi
                                    </p>

                                </td>

                                <td class="px-6 py-4 text-center text-sm text-slate-600">
                                    {{ $material->unit }}
                                </td>

                                <td class="px-6 py-4 text-right">

                                    <span class="text-sm font-bold text-slate-800">
                                        {{ number_format($material->stock, 2, ',', '.') }}
                                    </span>

                                </td>

                                <td class="px-6 py-4 text-right text-sm text-slate-500">
                                    {{ number_format($material->minimum_stock, 2, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-center">

                                    @if($material->stock <= $material->minimum_stock)

                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">

                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>

                                            Stok Menipis

                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">

                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>

                                            Tersedia

                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('raw-materials.show', $material) }}"
                                           class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition"
                                           title="Detail">

                                            <svg class="w-4 h-4"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7z"/>

                                            </svg>

                                        </a>


                                        <a href="{{ route('raw-materials.edit', $material) }}"
                                           class="p-2 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 transition"
                                           title="Edit">

                                            <svg class="w-4 h-4"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>

                                            </svg>

                                        </a>


                                        <form action="{{ route('raw-materials.destroy', $material) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="p-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition"
                                                    title="Hapus">

                                                <svg class="w-4 h-4"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">

                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3m-4 0h14"/>

                                                </svg>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="px-6 py-16 text-center">

                                    <div class="flex flex-col items-center">

                                        <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">

                                            <svg class="w-8 h-8 text-slate-400"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>

                                            </svg>

                                        </div>

                                        <h4 class="font-semibold text-slate-700">
                                            Belum ada bahan baku
                                        </h4>

                                        <p class="text-sm text-slate-400 mt-1">
                                            Silakan tambahkan data bahan baku.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->

            @if($rawMaterials->hasPages())

                <div class="px-6 py-4 border-t border-slate-200">

                    {{ $rawMaterials->links() }}

                </div>

            @endif

        </div>

    </main>


    <!-- FOOTER -->

    <footer class="max-w-7xl mx-auto px-6 py-8">

        <p class="text-center text-xs text-slate-400">
            © {{ date('Y') }} Inventory Kerupuk Alis. Sistem Inventory & Monitoring Produksi.
        </p>

    </footer>

</body>

</html>