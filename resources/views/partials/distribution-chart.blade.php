{{--
    GRAFIK DISTRIBUSI PRODUK (dipakai Dashboard Owner)
    Gaya sama dengan grafik di Dashboard Admin.

    Variabel:
      $distributionChartLabels, $distributionChartData,
      $distributionChartPeriod, $distributionChartAmount
      $historyUrl (opsional) : tautan "Riwayat Distribusi"
--}}
@php
    $historyUrl = $historyUrl ?? route('owner.history.index', ['category' => 'produk_jadi']);

    $distributionMax = max($distributionChartData ?: [0]);
    $chartCount = count($distributionChartData);

    $periodDescription = [
        'daily' => 'hari terakhir',
        'weekly' => 'minggu terakhir',
        'monthly' => 'bulan terakhir',
        'yearly' => 'tahun terakhir',
    ][$distributionChartPeriod] ?? 'periode terakhir';

    $periodMaximum = [
        'daily' => 365,
        'weekly' => 104,
        'monthly' => 120,
        'yearly' => 50,
    ][$distributionChartPeriod] ?? 365;
@endphp

<section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">
    <div class="flex flex-col gap-4 border-b border-zinc-800 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div>
            <div class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-500/10 text-lg text-teal-400">📊</span>
                <h2 class="text-lg font-bold text-white">Grafik Distribusi Produk</h2>
            </div>
            <p class="mt-2 text-sm text-slate-400">
                Pantau jumlah produk jadi yang telah didistribusikan.
            </p>
        </div>

        <a href="{{ $historyUrl }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-teal-500/30 bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-teal-950/20 transition hover:bg-teal-500">
            Riwayat Aktivitas <span>→</span>
        </a>
    </div>

    <div class="p-5 sm:p-6">

        {{-- FILTER GRAFIK --}}
        <form method="GET" action="{{ request()->url() }}"
              class="mb-6 flex flex-col gap-3 rounded-xl border border-zinc-800 bg-zinc-950/70 p-4 sm:flex-row sm:items-end">

            <div class="w-full sm:w-48">
                <label for="distribution-period" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Periode Grafik
                </label>
                <select id="distribution-period"
                        name="period"
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2.5 text-sm text-slate-200 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    <option value="daily" {{ $distributionChartPeriod === 'daily' ? 'selected' : '' }}>Harian</option>
                    <option value="weekly" {{ $distributionChartPeriod === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                    <option value="monthly" {{ $distributionChartPeriod === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                    <option value="yearly" {{ $distributionChartPeriod === 'yearly' ? 'selected' : '' }}>Tahunan</option>
                </select>
            </div>

            <div class="w-full sm:w-36">
                <label for="distribution-amount" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Jumlah Periode
                </label>
                <input id="distribution-amount"
                       type="number"
                       name="amount"
                       value="{{ $distributionChartAmount }}"
                       min="1"
                       max="{{ $periodMaximum }}"
                       required
                       class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2.5 text-sm text-slate-200 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-500">
                <span>✓</span> Terapkan Filter
            </button>
        </form>

        {{-- AREA GRAFIK --}}
        @if ($distributionMax > 0)
            <div class="rounded-xl border border-zinc-800 bg-zinc-950/50 p-4 sm:p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-sm font-semibold text-slate-200">Distribusi Produk</p>
                        <p class="mt-1 text-xs text-slate-500">Jumlah produk yang keluar dalam periode terpilih</p>
                    </div>
                    <span class="rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-semibold text-teal-300">
                        Satuan Kg
                    </span>
                </div>

                <div class="overflow-x-auto pb-2">
                    <div
                        class="grid items-end gap-3"
                        style="height: 260px; min-width: {{ max(100, $chartCount * 55) }}px; grid-template-columns: repeat({{ max(1, $chartCount) }}, minmax(0, 1fr));"
                    >
                        @foreach ($distributionChartData as $index => $quantity)
                            @php
                                $barHeight = $distributionMax > 0
                                    ? max(4, ($quantity / $distributionMax) * 100)
                                    : 4;
                            @endphp

                            <div class="flex h-full min-w-0 flex-col items-center justify-end gap-2">
                                <span class="whitespace-nowrap text-center text-[10px] font-semibold text-slate-300 sm:text-xs">
                                    {{ number_format((float) $quantity, 1, ',', '.') }}
                                </span>

                                <div class="flex w-full flex-1 items-end justify-center">
                                    <div
                                        class="w-full max-w-12 rounded-t-lg border border-teal-300/20 bg-gradient-to-t from-teal-700 via-teal-500 to-teal-300 shadow-lg shadow-teal-950/30 transition-all duration-500 hover:brightness-125"
                                        style="height: {{ $barHeight }}%; min-height: 4px;"
                                        title="{{ $distributionChartLabels[$index] }}: {{ number_format((float) $quantity, 2, ',', '.') }} Kg">
                                    </div>
                                </div>

                                <span class="whitespace-nowrap text-[10px] text-slate-400 sm:text-xs">
                                    {{ $distributionChartLabels[$index] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="flex min-h-56 flex-col items-center justify-center rounded-xl border border-dashed border-zinc-700 bg-zinc-950/50 px-4 text-center">
                <span class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-700 bg-zinc-900 text-2xl">📈</span>
                <p class="font-semibold text-slate-200">Belum ada data distribusi</p>
                <p class="mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                    Belum ada transaksi distribusi dalam {{ $distributionChartAmount }} {{ $periodDescription }}.
                </p>
            </div>
        @endif

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-zinc-800 pt-4">
            <span class="text-xs text-slate-500">
                Menampilkan {{ $distributionChartAmount }} {{ $periodDescription }}
            </span>
            <span class="inline-flex items-center gap-2 text-xs font-medium text-teal-300">
                <span class="h-2.5 w-2.5 rounded-sm bg-teal-400"></span>
                Distribusi (Kg)
            </span>
        </div>
    </div>
</section>