<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\ProductStockTransaction;
use App\Models\MaterialPurchaseRequest;
use App\Models\ProductionPlan;
use App\Models\QualityControl;
use App\Support\DistributionChart;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OwnerDashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // RINGKASAN PRODUKSI
        // ==========================================

        $totalProductionPlans = ProductionPlan::count();

        $productionPlanned = ProductionPlan::where(
            'status',
            'planned'
        )->count();

        $productionInProgress = ProductionPlan::where(
            'status',
            'in_progress'
        )->count();

        $productionPendingQC = ProductionPlan::where(
            'status',
            'pending_qc'
        )->count();

        $productionCompleted = ProductionPlan::where(
            'status',
            'completed'
        )->count();


        // ==========================================
        // RINGKASAN PERSEDIAAN
        // ==========================================

        $totalRawMaterials = RawMaterial::count();

        $lowStock = RawMaterial::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        $totalProducts = Product::count();

        // Stok produk jadi disimpan dalam Kg.
        $totalFinishedStock = Product::sum('stock');


        // ==========================================
        // RINGKASAN PENGAJUAN PEMBELIAN
        // ==========================================

        $totalMaterialPurchaseRequests =
            MaterialPurchaseRequest::count();

        $purchaseRequestPending = MaterialPurchaseRequest::where(
            'status',
            'pending'
        )->count();

        $purchaseRequestApproved = MaterialPurchaseRequest::where(
            'status',
            'approved'
        )->count();

        $purchaseRequestRejected = MaterialPurchaseRequest::where(
            'status',
            'rejected'
        )->count();

        $purchaseRequestCompleted = MaterialPurchaseRequest::where(
            'status',
            'completed'
        )->count();


        // ==========================================
        // RINGKASAN QUALITY CONTROL
        // ==========================================

        $totalQualityControls = QualityControl::count();

        $qcSesuai = QualityControl::where(
            'status',
            'sesuai'
        )->count();

        $qcSebagianSesuai = QualityControl::where(
            'status',
            'sebagian_sesuai'
        )->count();

        $qcTidakSesuai = QualityControl::where(
            'status',
            'tidak_sesuai'
        )->count();


        // ==========================================
        // RENCANA PRODUKSI TERBARU
        // ==========================================

        $recentProductionPlans = ProductionPlan::with('product')
            ->orderByDesc('production_date')
            ->orderByDesc('id')
            ->take(5)
            ->get();


        // ==========================================
        // KUMPULKAN AKTIVITAS TERBARU
        // ==========================================

        $recentActivities = collect();


        // ==========================================
        // TRANSAKSI STOK BAHAN BAKU
        // ==========================================

        $rawMaterialTransactions = StockTransaction::with([
            'rawMaterial',
            'user',
        ])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        foreach ($rawMaterialTransactions as $transaction) {
            $recentActivities->push([
                'date' => $transaction->transaction_date,

                'title' => $transaction->type === 'in'
                    ? 'Barang Masuk'
                    : 'Barang Keluar',

                'description' =>
                    ($transaction->rawMaterial?->name ?? '-')
                    . ' | '
                    . ($transaction->description ?? '-'),

                'category' => 'Stok Bahan Baku',

                'user' => $transaction->user?->name ?? '-',

                'status' => $transaction->type === 'in'
                    ? 'Masuk'
                    : 'Keluar',
            ]);
        }


        // ==========================================
        // TRANSAKSI STOK PRODUK JADI
        // ==========================================

        $productTransactions = ProductStockTransaction::with([
            'product',
            'user',
        ])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        foreach ($productTransactions as $transaction) {
            $recentActivities->push([
                'date' => $transaction->transaction_date,

                'title' => $transaction->type === 'in'
                    ? 'Stok Produk Masuk'
                    : 'Distribusi Produk',

                'description' =>
                    ($transaction->product?->name ?? '-')
                    . ' | '
                    . ($transaction->description ?? '-'),

                'category' => 'Stok Produk Jadi',

                'user' => $transaction->user?->name ?? '-',

                'status' => $transaction->is_cancelled
                    ? 'Dibatalkan'
                    : (
                        $transaction->type === 'in'
                            ? 'Masuk'
                            : 'Keluar'
                    ),
            ]);
        }


        // ==========================================
        // PENGAJUAN DAN PENERIMAAN BAHAN BAKU
        // ==========================================

        $purchaseRequests = MaterialPurchaseRequest::with([
            'requestedBy',
            'receivedBy',
            'items.rawMaterial',
        ])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        foreach ($purchaseRequests as $purchaseRequest) {
            $itemNames = $purchaseRequest->items
                ->map(function ($item) {
                    return $item->rawMaterial?->name ?? '-';
                })
                ->unique()
                ->implode(', ');

            // Aktivitas pengajuan pembelian.
            $recentActivities->push([
                'date' => $purchaseRequest->updated_at,

                'title' => 'Pengajuan '
                    . $purchaseRequest->request_code,

                'description' =>
                    $itemNames ?: 'Pengajuan pembelian bahan baku',

                'category' => 'Pembelian Bahan Baku',

                'user' => $purchaseRequest->requestedBy?->name ?? '-',

                'status' => match ($purchaseRequest->status) {
                    'pending' => 'Menunggu Persetujuan',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    'completed' => 'Selesai',
                    default => ucfirst($purchaseRequest->status),
                },
            ]);

            // Aktivitas penerimaan bahan baku.
            foreach ($purchaseRequest->items as $item) {
                if ($item->received_quantity === null) {
                    continue;
                }

                $recentActivities->push([
                    'date' => $purchaseRequest->updated_at,

                    'title' => 'Penerimaan '
                        . $purchaseRequest->request_code,

                    'description' =>
                        ($item->rawMaterial?->name ?? '-')
                        . ' | '
                        . number_format(
                            (float) $item->received_quantity,
                            2,
                            ',',
                            '.'
                        )
                        . ' '
                        . ($item->unit ?? ''),

                    'category' => 'Penerimaan Bahan Baku',

                    // Admin yang mencatat penerimaan.
                    'user' => $purchaseRequest->receivedBy?->name
                        ?? $purchaseRequest->requestedBy?->name
                        ?? '-',

                    'status' =>
                        (float) ($item->shortage_quantity ?? 0) > 0
                            ? 'Ada Kekurangan'
                            : 'Selesai',
                ]);
            }
        }


        // ==========================================
        // RIWAYAT PRODUKSI
        // ==========================================

        $productionPlans = ProductionPlan::with([
            'product',
            'user',
        ])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        foreach ($productionPlans as $plan) {
            $recentActivities->push([
                'date' => $plan->updated_at,

                'title' => 'Produksi '
                    . $plan->production_code,

                'description' =>
                    (
                        $plan->product?->name
                        ?? $plan->planned_product_name
                        ?? '-'
                    )
                    . ' | Target: '
                    . number_format(
                        (float) $plan->target_quantity,
                        2,
                        ',',
                        '.'
                    )
                    . ' Kg',

                'category' => 'Produksi',

                'user' => $plan->user?->name ?? '-',

                'status' => match ($plan->status) {
                    'planned' => 'Direncanakan',
                    'in_progress' => 'Berlangsung',
                    'pending_qc' => 'Menunggu QC',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    default => ucfirst($plan->status),
                },
            ]);
        }


        // ==========================================
        // RIWAYAT QUALITY CONTROL
        // ==========================================

        $qualityControls = QualityControl::with([
            'productionPlan.product',
            'user',
        ])
            ->orderByDesc('inspected_at')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        foreach ($qualityControls as $qc) {
            $plan = $qc->productionPlan;

            $recentActivities->push([
                'date' => $qc->inspected_at,

                'title' => 'Pemeriksaan QC '
                    . ($plan?->production_code ?? ''),

                'description' =>
                    ($plan?->product?->name ?? '-')
                    . (
                        $qc->notes
                            ? ' | ' . $qc->notes
                            : ''
                    ),

                'category' => 'Quality Control',

                'user' => $qc->user?->name ?? '-',

                'status' => match ($qc->status) {
                    'sesuai' => 'Sesuai',
                    'sebagian_sesuai' => 'Sebagian Sesuai',
                    'tidak_sesuai' => 'Tidak Sesuai',
                    default => ucfirst($qc->status),
                },
            ]);
        }


        // ==========================================
        // URUTKAN AKTIVITAS TERBARU
        // ==========================================

        $recentActivities = $recentActivities
            ->sortByDesc(function ($activity) {
                return $activity['date']
                    ? Carbon::parse($activity['date'])->timestamp
                    : 0;
            })
            ->take(8)
            ->values();


        // ==========================================
        // TAMPILKAN DASHBOARD OWNER
        // ==========================================

        $dashboardData = compact(
            'totalProductionPlans',
            'productionPlanned',
            'productionInProgress',
            'productionPendingQC',
            'productionCompleted',

            'totalRawMaterials',
            'lowStock',
            'totalProducts',
            'totalFinishedStock',

            'totalMaterialPurchaseRequests',
            'purchaseRequestPending',
            'purchaseRequestApproved',
            'purchaseRequestRejected',
            'purchaseRequestCompleted',

            'totalQualityControls',
            'qcSesuai',
            'qcSebagianSesuai',
            'qcTidakSesuai',

            'recentProductionPlans',
            'recentActivities'
        );

        // Grafik distribusi produk (sama seperti dashboard Admin).
        return view(
            'owner.dashboard',
            array_merge($dashboardData, DistributionChart::build($request))
        );
    }
}