@extends('layouts.app')

@section('title', 'Laporan Bulanan')

@section('content')
<div class="space-y-7">
    {{-- HEADER LAPORAN --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                    <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                    REKAPITULASI BULANAN
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">Laporan Inventory</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">Ringkasan persediaan, hasil produksi, distribusi, dan kerusakan Kerupuk Alis.</p>
            </div>
            <div class="relative flex flex-wrap gap-2">
                <a href="{{ route(request()->routeIs('owner.*') ? 'owner.reports.pdf' : 'reports.pdf', ['month' => $month, 'year' => $year]) }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:border-zinc-600 hover:bg-zinc-700">
                    <span>↓</span> Unduh PDF
                </a>
                <a href="{{ route(request()->routeIs('owner.*') ? 'owner.reports.excel' : 'reports.excel', ['month' => $month, 'year' => $year]) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-teal-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                    <span>↓</span> Unduh Excel
                </a>
            </div>
        </div>
    </section>

    {{-- FILTER PERIODE --}}
    <section>
        <div class="mb-3">
            <h2 class="text-lg font-bold text-white">Periode Laporan</h2>
            <p class="mt-1 text-sm text-slate-400">Pilih bulan dan tahun untuk melihat rekapitulasi.</p>
        </div>
        <form method="GET" action="{{ route(request()->routeIs('owner.*') ? 'owner.reports.index' : 'reports.index') }}"
              class="grid grid-cols-1 gap-4 rounded-2xl border border-zinc-800 bg-zinc-900 p-4 sm:grid-cols-2 xl:grid-cols-[1fr_1fr_auto] xl:items-end">
            <div>
                <label for="month" class="mb-2 block text-sm font-semibold text-slate-300">Bulan</label>
                <select id="month" name="month" class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-white shadow-sm outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    @foreach(range(1, 12) as $number)
                        <option value="{{ $number }}" @selected($month === $number)>{{ \Carbon\Carbon::create()->month($number)->translatedFormat('F') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="year" class="mb-2 block text-sm font-semibold text-slate-300">Tahun</label>
                <select id="year" name="year" class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-white shadow-sm outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    @foreach($years as $optionYear)
                        <option value="{{ $optionYear }}" @selected($year === $optionYear)>{{ $optionYear }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-teal-500 px-6 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">Tampilkan Laporan</button>
        </form>
    </section>

    {{-- RINGKASAN UTAMA --}}
    <section>
        <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Ringkasan Utama</h2>
                <p class="mt-1 text-sm text-slate-400">Gambaran kegiatan selama {{ $monthLabel }}.</p>
            </div>
            <span class="text-xs text-slate-500">{{ $monthLabel }}</span>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="group relative overflow-hidden rounded-2xl border border-teal-500/20 bg-zinc-900 p-5 transition hover:-translate-y-1 hover:border-teal-500/50 hover:shadow-lg hover:shadow-teal-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-teal-500/5"></div>
                <div class="relative">
                    <p class="text-sm font-medium text-slate-400">Total Kegiatan Produksi</p>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-white">{{ number_format($report['production']['count'], 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs font-medium text-teal-400">Kegiatan produksi</p>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-500 to-transparent"></div>
            </div>
            <div class="group relative overflow-hidden rounded-2xl border border-sky-500/20 bg-zinc-900 p-5 transition hover:-translate-y-1 hover:border-sky-500/50 hover:shadow-lg hover:shadow-sky-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-sky-500/5"></div>
                <div class="relative">
                    <p class="text-sm font-medium text-slate-400">Hasil Produksi</p>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-white">{{ number_format($report['production']['total'], 2, ',', '.') }} <span class="text-base font-semibold">Kg</span></p>
                    <p class="mt-2 text-xs font-medium text-sky-400">Berdasarkan tanggal produksi</p>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-sky-500 to-transparent"></div>
            </div>
            <div class="group relative overflow-hidden rounded-2xl border border-violet-500/20 bg-zinc-900 p-5 transition hover:-translate-y-1 hover:border-violet-500/50 hover:shadow-lg hover:shadow-violet-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-violet-500/5"></div>
                <div class="relative">
                    <p class="text-sm font-medium text-slate-400">Total Distribusi</p>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-violet-300">{{ number_format($report['distribution']['total'], 2, ',', '.') }} <span class="text-base font-semibold">Kg</span></p>
                    <p class="mt-2 text-xs font-medium text-violet-400">Distribusi tercatat</p>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-violet-500 to-transparent"></div>
            </div>
            <div class="group relative overflow-hidden rounded-2xl border border-amber-500/20 bg-zinc-900 p-5 transition hover:-translate-y-1 hover:border-amber-500/50 hover:shadow-lg hover:shadow-amber-950/20">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-amber-500/5"></div>
                <div class="relative">
                    <p class="text-sm font-medium text-slate-400">Total Kerusakan</p>
                    <p class="mt-4 text-sm font-semibold text-amber-300">Bahan baku:</p>
                    @forelse($report['damages']['rawTotalsByUnit'] as $unit => $total)
                        <p class="mt-1 text-sm text-slate-300">{{ number_format($total, 2, ',', '.') }} {{ $unit }}</p>
                    @empty
                        <p class="mt-1 text-sm text-slate-400">Tidak ada kerusakan</p>
                    @endforelse
                    <p class="mt-3 text-xs font-medium text-amber-400">Produk jadi: {{ number_format($report['damages']['productTotal'], 2, ',', '.') }} Kg</p>
                </div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-amber-500 to-transparent"></div>
            </div>
        </div>
    </section>

    {{-- 1. RINGKASAN PERSEDIAAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
        <div class="mb-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-teal-400">Bagian 01</span>
            <h2 class="mt-1 text-lg font-bold text-white">Ringkasan Persediaan</h2>
            <p class="mt-1 text-sm text-slate-400">Posisi stok pada akhir {{ $monthLabel }}.</p>
        </div>
        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <h3 class="mb-3 text-sm font-semibold text-slate-200">Persediaan Bahan Baku</h3>
                <div class="overflow-x-auto rounded-xl border border-zinc-800">
                    <table class="min-w-full text-sm">
                        <thead class="bg-zinc-950/80"><tr class="text-left text-xs uppercase tracking-wide text-slate-400"><th class="px-4 py-3">Bahan Baku</th><th class="px-4 py-3 text-right">Stok Akhir</th></tr></thead>
                        <tbody class="divide-y divide-zinc-800">
                        @forelse($report['rawMaterials'] as $item)
                            <tr class="transition hover:bg-zinc-800/40"><td class="px-4 py-3 text-slate-300">{{ $item->name }}</td><td class="px-4 py-3 text-right font-semibold text-white">{{ number_format($item->stock_at_period_end, 2, ',', '.') }} {{ $item->unit }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-5 text-center text-slate-500">Belum ada data bahan baku.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div>
                <h3 class="mb-3 text-sm font-semibold text-slate-200">Persediaan Produk Jadi</h3>
                <div class="overflow-x-auto rounded-xl border border-zinc-800">
                    <table class="min-w-full text-sm">
                        <thead class="bg-zinc-950/80"><tr class="text-left text-xs uppercase tracking-wide text-slate-400"><th class="px-4 py-3">Produk</th><th class="px-4 py-3 text-right">Stok Akhir</th></tr></thead>
                        <tbody class="divide-y divide-zinc-800">
                        @forelse($report['products'] as $item)
                            <tr class="transition hover:bg-zinc-800/40"><td class="px-4 py-3 text-slate-300">{{ $item->name }}</td><td class="px-4 py-3 text-right font-semibold text-white">{{ number_format($item->stock_at_period_end, 2, ',', '.') }} Kg</td></tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-5 text-center text-slate-500">Belum ada data produk.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. HASIL PRODUKSI --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
        <div class="mb-4"><span class="text-xs font-semibold uppercase tracking-wider text-sky-400">Bagian 02</span><h2 class="mt-1 text-lg font-bold text-white">Hasil Produksi</h2><p class="mt-1 text-sm text-slate-400">Rekap hasil produksi dan pemeriksaan Quality Control.</p></div>
        <div class="grid gap-3 sm:grid-cols-3">
            @foreach([['Total Produksi', $report['production']['total'], 'text-white', 'border-zinc-700'], ['Lolos QC', $report['production']['passed'], 'text-teal-400', 'border-teal-500/20'], ['Tidak Lolos QC', $report['production']['failed'], 'text-amber-400', 'border-amber-500/20']] as $metric)
                <div class="rounded-xl border {{ $metric[3] }} bg-zinc-950/60 p-4"><p class="text-sm text-slate-400">{{ $metric[0] }}</p><p class="mt-2 text-2xl font-bold {{ $metric[2] }}">{{ number_format($metric[1], 2, ',', '.') }} <span class="text-sm font-semibold">Kg</span></p></div>
            @endforeach
        </div>
    </section>

    {{-- 3. DISTRIBUSI --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
        <div class="mb-4"><span class="text-xs font-semibold uppercase tracking-wider text-violet-400">Bagian 03</span><h2 class="mt-1 text-lg font-bold text-white">Distribusi</h2><p class="mt-1 text-sm text-slate-400">Jumlah produk yang didistribusikan selama periode laporan.</p></div>
        <div class="overflow-x-auto rounded-xl border border-zinc-800">
            <table class="min-w-full text-sm">
                <thead class="bg-zinc-950/80"><tr class="text-left text-xs uppercase tracking-wide text-slate-400"><th class="px-4 py-3">Produk</th><th class="px-4 py-3 text-right">Jumlah Distribusi</th></tr></thead>
                <tbody class="divide-y divide-zinc-800">
                @forelse($report['distribution']['items'] as $item)
                    <tr class="transition hover:bg-zinc-800/40"><td class="px-4 py-3 text-slate-300">{{ $item['name'] }}</td><td class="px-4 py-3 text-right font-semibold text-white">{{ number_format($item['quantity'], 2, ',', '.') }} Kg</td></tr>
                @empty
                    <tr><td colspan="2" class="px-4 py-5 text-center text-slate-500">Tidak ada distribusi pada bulan ini.</td></tr>
                @endforelse
                </tbody>
                <tfoot class="bg-zinc-950/60"><tr class="font-bold text-white"><td class="px-4 py-3">Total</td><td class="px-4 py-3 text-right text-teal-400">{{ number_format($report['distribution']['total'], 2, ',', '.') }} Kg</td></tr></tfoot>
            </table>
        </div>
    </section>

    {{-- 4. KERUSAKAN --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-6">
        <div class="mb-4"><span class="text-xs font-semibold uppercase tracking-wider text-amber-400">Bagian 04</span><h2 class="mt-1 text-lg font-bold text-white">Kerusakan</h2><p class="mt-1 text-sm text-slate-400">Rekap bahan baku dan produk jadi yang mengalami kerusakan.</p></div>
        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <h3 class="mb-3 text-sm font-semibold text-slate-200">Kerusakan Bahan Baku</h3>
                <div class="rounded-xl border border-zinc-800 bg-zinc-950/40 px-4">
                    @forelse($report['damages']['rawItems'] as $item)
                        <div class="flex justify-between gap-3 border-b border-zinc-800 py-3 text-sm last:border-0"><span class="text-slate-300">{{ $item['name'] }}</span><strong class="text-amber-400">{{ number_format($item['quantity'], 2, ',', '.') }} {{ $item['unit'] }}</strong></div>
                    @empty
                        <p class="py-4 text-sm text-slate-500">Tidak ada bahan baku rusak.</p>
                    @endforelse
                </div>
            </div>
            <div>
                <h3 class="mb-3 text-sm font-semibold text-slate-200">Kerusakan Produk Jadi</h3>
                <div class="rounded-xl border border-zinc-800 bg-zinc-950/40 px-4">
                    @forelse($report['damages']['productItems'] as $item)
                        <div class="flex justify-between gap-3 border-b border-zinc-800 py-3 text-sm last:border-0"><span class="text-slate-300">{{ $item['name'] }}</span><strong class="text-amber-400">{{ number_format($item['quantity'], 2, ',', '.') }} Kg</strong></div>
                    @empty
                        <p class="py-4 text-sm text-slate-500">Tidak ada produk jadi rusak.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <p class="text-xs leading-relaxed text-slate-500">Stok akhir dihitung dari stok saat ini yang disesuaikan dengan transaksi setelah akhir bulan yang dipilih.</p>
</div>
@endsection
