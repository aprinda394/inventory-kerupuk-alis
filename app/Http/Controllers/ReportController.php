<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBatchDamage;
use App\Models\ProductStockTransaction;
use App\Models\ProductionPlan;
use App\Models\QualityControl;
use App\Models\RawMaterial;
use App\Models\RawMaterialBatchDamage;
use App\Models\StockTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2020,2100'],
        ]);

        $period = $this->resolvePeriod($validated);
        $report = $this->buildReport($period['start'], $period['end']);

        return view('reports.index', [
            'report' => $report,
            'month' => $period['start']->month,
            'year' => $period['start']->year,
            'monthLabel' => $period['start']->translatedFormat('F Y'),
            'years' => range(max(2020, now()->year - 5), max(now()->year, $period['start']->year)),
        ]);
    }

    public function pdf(Request $request)
    {
        [$start, $end, $report, $monthLabel] = $this->validatedReport($request);

        return Pdf::loadView('reports.pdf', compact(
            'report',
            'start',
            'end',
            'monthLabel'
        ))
            ->setPaper('a4', 'portrait')
            ->download('laporan-inventory-' . $start->format('Y-m') . '.pdf');
    }

    public function excel(Request $request)
    {
        [$start, $end, $report, $monthLabel] = $this->validatedReport($request);

        $sheets = [
            'Ringkasan Persediaan' => [
                ['Jenis', 'Nama', 'Satuan', 'Stok Akhir Bulan'],
                ...$report['rawMaterials']->map(fn ($item) => ['Bahan Baku', $item->name, $item->unit, (float) $item->stock_at_period_end])->all(),
                ...$report['products']->map(fn ($item) => ['Produk Jadi', $item->name, 'Kg', (float) $item->stock_at_period_end])->all(),
            ],
            'Hasil Produksi' => [
                ['Keterangan', 'Jumlah', 'Satuan'],
                ['Total Produksi', (float) $report['production']['total'], 'Kg'],
                ['Lolos QC', (float) $report['production']['passed'], 'Kg'],
                ['Tidak Lolos QC', (float) $report['production']['failed'], 'Kg'],
                ['Jumlah Kegiatan Produksi', (int) $report['production']['count'], 'Kegiatan'],
            ],
            'Distribusi' => [
                ['Produk', 'Total Distribusi', 'Satuan'],
                ...$report['distribution']['items']->map(fn ($item) => [$item['name'], (float) $item['quantity'], 'Kg'])->all(),
                ['TOTAL', (float) $report['distribution']['total'], 'Kg'],
            ],
            'Kerusakan' => [
                ['Jenis', 'Nama Bahan/Produk', 'Jumlah Rusak', 'Satuan'],
                ...$report['damages']['rawItems']->map(fn ($item) => ['Bahan Baku', $item['name'], (float) $item['quantity'], $item['unit']])->all(),
                ...$report['damages']['productItems']->map(fn ($item) => ['Produk Jadi', $item['name'], (float) $item['quantity'], 'Kg'])->all(),
                ...$report['damages']['rawTotalsByUnit']->map(fn ($total, $unit) => ['TOTAL BAHAN BAKU (' . $unit . ')', '', (float) $total, $unit])->all(),
                ['TOTAL PRODUK JADI', '', (float) $report['damages']['productTotal'], 'Kg'],
            ],
        ];

        $xml = $this->spreadsheetXml($sheets, $monthLabel);
        $filename = 'laporan-inventory-' . $start->format('Y-m') . '.xls';

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    private function validatedReport(Request $request): array
    {
        $validated = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2020,2100'],
        ]);

        $period = $this->resolvePeriod($validated);

        return [
            $period['start'],
            $period['end'],
            $this->buildReport($period['start'], $period['end']),
            $period['start']->translatedFormat('F Y'),
        ];
    }

    private function resolvePeriod(array $validated): array
    {
        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);
        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();

        return [
            'start' => $start,
            'end' => $start->copy()->endOfMonth(),
        ];
    }

    private function buildReport(Carbon $start, Carbon $end): array
    {
        $endDate = $end->toDateString();

        // Mengembalikan stok berjalan ke posisi akhir bulan yang dipilih.
        $rawFuture = StockTransaction::query()
            ->whereDate('transaction_date', '>', $endDate)
            ->selectRaw('raw_material_id, type, SUM(quantity) as total')
            ->groupBy('raw_material_id', 'type')
            ->get()
            ->groupBy('raw_material_id');

        $rawMaterials = RawMaterial::query()
            ->orderBy('name')
            ->get()
            ->map(function (RawMaterial $material) use ($rawFuture) {
                $futureIn = (float) ($rawFuture->get($material->id, collect())->firstWhere('type', 'in')->total ?? 0);
                $futureOut = (float) ($rawFuture->get($material->id, collect())->firstWhere('type', 'out')->total ?? 0);
                $material->stock_at_period_end = max(0, (float) $material->stock - $futureIn + $futureOut);
                return $material;
            });

        $productFuture = ProductStockTransaction::query()
            ->where('is_cancelled', false)
            ->whereDate('transaction_date', '>', $endDate)
            ->selectRaw('product_id, type, SUM(stock_quantity) as total')
            ->groupBy('product_id', 'type')
            ->get()
            ->groupBy('product_id');

        $products = Product::query()
            ->orderBy('name')
            ->get()
            ->map(function (Product $product) use ($productFuture) {
                $futureIn = (float) ($productFuture->get($product->id, collect())->firstWhere('type', 'in')->total ?? 0);
                $futureOut = (float) ($productFuture->get($product->id, collect())->firstWhere('type', 'out')->total ?? 0);
                $product->stock_at_period_end = max(0, (float) $product->stock - $futureIn + $futureOut);
                return $product;
            });

        $productionPlans = ProductionPlan::query()
            ->with('qualityControls')
            ->whereBetween('production_date', [$start->toDateString(), $endDate])
            ->where('status', '!=', 'cancelled')
            ->get();

        $production = [
            'count' => $productionPlans->count(),
            'total' => (float) $productionPlans->sum(fn ($plan) => (float) ($plan->result_quantity ?? 0)),
            'passed' => (float) $productionPlans->sum(fn ($plan) => (float) ($plan->qualityControls?->passed_quantity ?? 0)),
            'failed' => (float) $productionPlans->sum(fn ($plan) => (float) ($plan->qualityControls?->failed_quantity ?? 0)),
        ];

        $distributionRows = ProductStockTransaction::query()
            ->distribution()
            ->with('product:id,name')
            ->whereBetween('transaction_date', [$start->toDateString(), $endDate])
            ->get();

        $distributionItems = $distributionRows
            ->groupBy('product_id')
            ->map(fn (Collection $rows) => [
                'name' => $rows->first()->product?->name ?? 'Produk tidak ditemukan',
                'quantity' => (float) $rows->sum(fn ($row) => (float) $row->stock_quantity),
            ])
            ->values();

        $rawDamageRows = RawMaterialBatchDamage::query()
            ->with('batch.rawMaterial:id,name,unit')
            ->whereBetween('damage_date', [$start->toDateString(), $endDate])
            ->get();

        $rawDamageItems = $rawDamageRows
            ->groupBy(fn ($damage) => $damage->batch?->rawMaterial?->id ?? 'unknown')
            ->map(fn (Collection $rows) => [
                'name' => $rows->first()->batch?->rawMaterial?->name ?? 'Bahan baku tidak ditemukan',
                'unit' => $rows->first()->batch?->rawMaterial?->unit ?? 'Satuan',
                'quantity' => (float) $rows->sum('quantity'),
            ])
            ->values();

        $productDamageRows = ProductBatchDamage::query()
            ->with('batch.product:id,name')
            ->whereBetween('damage_date', [$start->toDateString(), $endDate])
            ->get();

        $productDamageItems = $productDamageRows
            ->groupBy(fn ($damage) => $damage->batch?->product?->id ?? 'unknown')
            ->map(fn (Collection $rows) => [
                'name' => $rows->first()->batch?->product?->name ?? 'Produk tidak ditemukan',
                'quantity' => (float) $rows->sum('quantity'),
            ])
            ->values();

        return [
            'rawMaterials' => $rawMaterials,
            'products' => $products,
            'production' => $production,
            'distribution' => [
                'items' => $distributionItems,
                'total' => (float) $distributionRows->sum(fn ($row) => (float) $row->stock_quantity),
            ],
            'damages' => [
                'rawItems' => $rawDamageItems,
                'productItems' => $productDamageItems,
                // Jangan menjumlahkan kuantitas dengan satuan yang berbeda.
                'rawTotalsByUnit' => $rawDamageItems->groupBy('unit')->map(
                    fn (Collection $items) => (float) $items->sum('quantity')
                ),
                'productTotal' => (float) $productDamageRows->sum('quantity'),
            ],
        ];
    }

    private function spreadsheetXml(array $sheets, string $monthLabel): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" '
            . 'xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        $xml .= '<Styles><Style ss:ID="Header"><Font ss:Bold="1"/><Interior ss:Color="#DCEFEF" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Title"><Font ss:Bold="1" ss:Size="14"/></Style></Styles>';

        foreach ($sheets as $sheetName => $rows) {
            $xml .= '<Worksheet ss:Name="' . e(Str::limit($sheetName, 31, '')) . '"><Table>';
            $xml .= '<Row><Cell ss:StyleID="Title" ss:MergeAcross="3"><Data ss:Type="String">Laporan Inventory - '
                . e($monthLabel) . '</Data></Cell></Row>';
            foreach ($rows as $rowIndex => $row) {
                $xml .= '<Row>';
                foreach ($row as $value) {
                    $isNumber = is_int($value) || is_float($value);
                    $xml .= '<Cell' . ($rowIndex === 0 ? ' ss:StyleID="Header"' : '') . '><Data ss:Type="'
                        . ($isNumber ? 'Number' : 'String') . '">' . e((string) $value) . '</Data></Cell>';
                }
                $xml .= '</Row>';
            }
            $xml .= '</Table></Worksheet>';
        }

        return $xml . '</Workbook>';
    }
}
