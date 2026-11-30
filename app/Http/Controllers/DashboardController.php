<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\ProductionPlan;
use App\Models\ProductStockTransaction;
use App\Models\QualityControl;
use App\Models\MaterialPurchaseRequest;
use App\Support\DistributionChart;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // WAKTU INDONESIA (WIB)
        // ==========================================

        $now = Carbon::now('Asia/Jakarta');

        $dashboardDate = $now->translatedFormat('l, d F Y');

        // ==========================================
        // BAHAN BAKU
        // ==========================================

        $totalRawMaterials = RawMaterial::count();

        $lowStock = RawMaterial::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        $rawMaterialStockByUnit = RawMaterial::selectRaw(
            'unit, SUM(stock) as total_stock'
        )
            ->groupBy('unit')
            ->orderBy('unit')
            ->get();

        $recentRawMaterials = RawMaterial::latest('id')
            ->take(10)
            ->get();

        // ==========================================
        // TRANSAKSI STOK BAHAN BAKU
        // ==========================================

        $totalStockTransactions = StockTransaction::count();

        $totalRawMaterialInTransactions = StockTransaction::where(
            'type',
            'in'
        )->count();

        $totalRawMaterialOutTransactions = StockTransaction::where(
            'type',
            'out'
        )->count();

        $rawMaterialMovementByUnit = StockTransaction::query()
            ->join(
                'raw_materials',
                'stock_transactions.raw_material_id',
                '=',
                'raw_materials.id'
            )
            ->selectRaw(
                'raw_materials.unit as unit,
                stock_transactions.type as type,
                SUM(stock_transactions.quantity) as total_quantity'
            )
            ->groupBy(
                'raw_materials.unit',
                'stock_transactions.type'
            )
            ->orderBy('raw_materials.unit')
            ->get();

        $recentTransactions = StockTransaction::with('rawMaterial')
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        // ==========================================
        // PRODUK JADI
        // ==========================================

        $totalProducts = Product::count();

        // Semua stok produk jadi menggunakan Kg.
        $totalProductStock = Product::sum('stock');

        $recentProducts = Product::latest('id')
            ->take(10)
            ->get();

        // ==========================================
        // TRANSAKSI STOK PRODUK JADI
        // ==========================================

        $totalProductStockTransactions = ProductStockTransaction::count();

        $totalProductStockInTransactions = ProductStockTransaction::where(
            'type',
            'in'
        )
            ->where('is_cancelled', false)
            ->count();

        // Hanya pengiriman ke pembeli; produk rusak tidak dihitung distribusi.
        $totalProductStockOutTransactions = ProductStockTransaction::distribution()
            ->count();

        // Semua pergerakan stok produk jadi dikonversi ke Kg.
        $totalProductStockIn = ProductStockTransaction::where(
            'type',
            'in'
        )
            ->where('is_cancelled', false)
            ->selectRaw(
                'COALESCE(SUM(COALESCE(stock_quantity, quantity)), 0) as total'
            )
            ->value('total');

        $totalProductStockOut = ProductStockTransaction::distribution()
            ->selectRaw(
                'COALESCE(SUM(COALESCE(stock_quantity, quantity)), 0) as total'
            )
            ->value('total');

        $totalCancelledProductTransactions = ProductStockTransaction::where(
            'is_cancelled',
            true
        )->count();

        $recentProductStockOuts = ProductStockTransaction::with([
            'product',
            'user',
            'cancelledBy',
        ])
            ->where('type', 'out')
            ->where(function ($query) {
                $query->whereNull('description')
                    ->orWhere(
                        'description',
                        'not like',
                        ProductStockTransaction::DAMAGE_PREFIX . '%'
                    );
            })
            ->latest('transaction_date')
            ->latest('id')
            ->take(10)
            ->get();

        // ==========================================
        // GRAFIK DISTRIBUSI PRODUK
        // ==========================================

        $distributionChart = DistributionChart::build($request);

        // ==========================================
        // QUALITY CONTROL
        // ==========================================

        $totalQualityControls = QualityControl::count();

        $totalQcPassed = QualityControl::where(
            'status',
            'sesuai'
        )->count();

        $totalQcPartiallyPassed = QualityControl::where(
            'status',
            'sebagian_sesuai'
        )->count();

        $totalQcFailed = QualityControl::where(
            'status',
            'tidak_sesuai'
        )->count();

        // ==========================================
        // PENGAJUAN PEMBELIAN BAHAN BAKU
        // ==========================================

        $totalMaterialPurchaseRequests = MaterialPurchaseRequest::count();

        $totalActiveMaterialPurchaseRequests = MaterialPurchaseRequest::whereIn(
            'status',
            ['pending', 'approved']
        )->count();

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
        // PRODUKSI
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

        $productionPendingQc = ProductionPlan::where(
            'status',
            'pending_qc'
        )->count();

        $productionCompleted = ProductionPlan::where(
            'status',
            'completed'
        )->count();

        $productionCancelled = ProductionPlan::where(
            'status',
            'cancelled'
        )->count();

        $recentProductionPlans = ProductionPlan::with('product')
            ->latest('production_date')
            ->latest('id')
            ->take(5)
            ->get();

        // ==========================================
        // TAMPILKAN DASHBOARD
        // ==========================================

        $dashboardData = compact(
            // Waktu
            'dashboardDate',

            // Bahan baku
            'totalRawMaterials',
            'lowStock',
            'rawMaterialStockByUnit',
            'recentRawMaterials',

            // Transaksi bahan baku
            'totalStockTransactions',
            'totalRawMaterialInTransactions',
            'totalRawMaterialOutTransactions',
            'rawMaterialMovementByUnit',
            'recentTransactions',

            // Produk jadi
            'totalProducts',
            'totalProductStock',
            'recentProducts',

            // Transaksi produk jadi
            'totalProductStockTransactions',
            'totalProductStockInTransactions',
            'totalProductStockOutTransactions',
            'totalProductStockIn',
            'totalProductStockOut',
            'totalCancelledProductTransactions',
            'recentProductStockOuts',

            // Quality Control
            'totalQualityControls',
            'totalQcPassed',
            'totalQcPartiallyPassed',
            'totalQcFailed',

            // Pengajuan pembelian
            'totalMaterialPurchaseRequests',
            'totalActiveMaterialPurchaseRequests',
            'purchaseRequestPending',
            'purchaseRequestApproved',
            'purchaseRequestRejected',
            'purchaseRequestCompleted',

            // Produksi
            'totalProductionPlans',
            'productionPlanned',
            'productionInProgress',
            'productionPendingQc',
            'productionCompleted',
            'productionCancelled',
            'recentProductionPlans'
        );

        return view(
            'dashboard',
            array_merge($dashboardData, $distributionChart)
        );
    }
}