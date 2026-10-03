<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\ProductionPlan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRawMaterials = RawMaterial::count();

        $lowStock = RawMaterial::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        $totalProducts = Product::count();

        $totalStockTransactions = StockTransaction::count();

        $totalProductionPlans = ProductionPlan::count();

        $productionInProgress = ProductionPlan::where(
            'status',
            'in_progress'
        )->count();

        $productionCompleted = ProductionPlan::where(
            'status',
            'completed'
        )->count();

        $recentTransactions = StockTransaction::with('rawMaterial')
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        $recentProductionPlans = ProductionPlan::with('product')
            ->latest('production_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalRawMaterials',
            'lowStock',
            'totalProducts',
            'totalStockTransactions',
            'totalProductionPlans',
            'productionInProgress',
            'productionCompleted',
            'recentTransactions',
            'recentProductionPlans'
        ));
    }
}