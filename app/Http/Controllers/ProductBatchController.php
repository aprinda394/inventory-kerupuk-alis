<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBatch;
use Illuminate\Http\Request;

class ProductBatchController extends Controller
{
    /**
     * Riwayat batch untuk Admin.
     */
    public function index(Request $request)
    {
        return $this->showBatchHistory($request, 'product-batches.index');
    }

    /**
     * Riwayat batch untuk Owner.
     */
    public function ownerIndex(Request $request)
    {
        return $this->showBatchHistory($request, 'owner.product-batches.index');
    }

    /**
     * Detail batch untuk Admin.
     */
    public function show(Request $request, ProductBatch $productBatch)
    {
        return $this->showBatchDetail(
            $request,
            $productBatch,
            'product-batches.show'
        );
    }

    /**
     * Detail batch untuk Owner.
     */
    public function ownerShow(Request $request, ProductBatch $productBatch)
    {
        return $this->showBatchDetail(
            $request,
            $productBatch,
            'owner.product-batches.show'
        );
    }

    /**
     * Menampilkan detail batch.
     */
    private function showBatchDetail(
        Request $request,
        ProductBatch $batch,
        string $view
    ) {
        $batch->load([
            'product',
            'productionPlan',
            'damages.user',
            'allocations.transaction.user',
            'allocations.transaction.cancelledBy',
        ]);

        // Ambil seluruh data distribusi.
        $allAllocations = $batch->allocations
            ->sortByDesc(function ($allocation) {
                return $allocation->transaction?->transaction_date;
            })
            ->values();

        // Ambil seluruh data kerusakan.
        $allDamages = $batch->damages
            ->sortByDesc('damage_date')
            ->values();

        // Total distribusi dihitung dari seluruh data aktif,
        // bukan hanya data yang cocok dengan pencarian.
        $totalDistributed = $allAllocations
            ->filter(function ($allocation) {
                return $allocation->transaction
                    && !$allocation->transaction->is_cancelled;
            })
            ->sum('quantity');

        // Total kerusakan juga tetap menggunakan seluruh data.
        $totalDamaged = $allDamages->sum('quantity');

        // Pencarian riwayat distribusi.
        $distributionSearch = trim((string) $request->input('distribution_search', ''));

        $allocations = $allAllocations;

        if ($distributionSearch !== '') {
            $search = mb_strtolower($distributionSearch);

            $allocations = $allocations->filter(function ($allocation) use ($search) {
                $transaction = $allocation->transaction;

                $searchable = [
                    $transaction?->transaction_date?->format('d-m-Y'),
                    $transaction?->transaction_date?->format('Y-m-d'),
                    $transaction?->description,
                    $transaction?->user?->name,
                    $allocation->quantity,
                ];

                foreach ($searchable as $value) {
                    if (
                        $value !== null &&
                        str_contains(mb_strtolower((string) $value), $search)
                    ) {
                        return true;
                    }
                }

                return false;
            })->values();
        }

        // Pencarian riwayat kerusakan.
        $damageSearch = trim((string) $request->input('damage_search', ''));

        $damages = $allDamages;

        if ($damageSearch !== '') {
            $search = mb_strtolower($damageSearch);

            $damageLabels = [
                'stale' => 'Melempem',
                'moldy' => 'Berjamur',
                'damaged_packaging' => 'Kemasan Rusak',
                'unfit_for_sale' => 'Tidak Layak Jual',
                'other' => 'Lainnya',
            ];

            $damages = $damages->filter(function ($damage) use ($search, $damageLabels) {
                $reasonLabel = $damageLabels[$damage->reason] ?? $damage->reason;

                $searchable = [
                    $damage->damage_date?->format('d-m-Y'),
                    $damage->damage_date?->format('Y-m-d'),
                    $damage->reason,
                    $reasonLabel,
                    $damage->description,
                    $damage->user?->name,
                    $damage->quantity,
                ];

                foreach ($searchable as $value) {
                    if (
                        $value !== null &&
                        str_contains(mb_strtolower((string) $value), $search)
                    ) {
                        return true;
                    }
                }

                return false;
            })->values();
        }

        return view($view, compact(
            'batch',
            'allocations',
            'damages',
            'totalDistributed',
            'totalDamaged',
            'distributionSearch',
            'damageSearch'
        ));
    }

    /**
     * Menampilkan data riwayat batch.
     */
    private function showBatchHistory(Request $request, string $view)
    {
        $query = ProductBatch::with([
            'product',
            'productionPlan',
        ]);

        // Pencarian batch dan produk.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('batch_code', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        // Filter produk.
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Filter status stok.
        if ($request->status === 'empty') {
            $query->where('remaining_quantity', '<=', 0);
        } elseif ($request->status === 'available') {
            $query->where('remaining_quantity', '>', 0);
        }

        // Filter sumber batch.
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        $batches = $query
            ->orderByRaw('CASE WHEN production_date IS NULL THEN 1 ELSE 0 END')
            ->orderByDesc('production_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $products = Product::orderBy('name')->get();

        // Ringkasan seluruh batch.
        $summary = [
            'total' => ProductBatch::count(),

            'available' => ProductBatch::where('remaining_quantity', '>', 0)
                ->count(),

            'empty' => ProductBatch::where('remaining_quantity', '<=', 0)
                ->count(),

            'remaining_stock' => ProductBatch::sum('remaining_quantity'),
        ];

        return view($view, compact(
            'batches',
            'products',
            'summary'
        ));
    }
}
