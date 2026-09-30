<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionPlanController;
use App\Http\Controllers\MaterialRequirementController;
use App\Http\Controllers\ProductionStageController;


/*
|--------------------------------------------------------------------------
| Dashboard / Halaman Awal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('raw-materials.index');
});


/*
|--------------------------------------------------------------------------
| Bahan Baku
|--------------------------------------------------------------------------
*/

Route::resource(
    'raw-materials',
    RawMaterialController::class
);


/*
|--------------------------------------------------------------------------
| Transaksi Stok
|--------------------------------------------------------------------------
*/

Route::resource(
    'stock-transactions',
    StockTransactionController::class
)->only([
    'index',
    'create',
    'store',
    'show',
    'destroy',
]);


/*
|--------------------------------------------------------------------------
| Produk
|--------------------------------------------------------------------------
*/

Route::resource(
    'products',
    ProductController::class
);


/*
|--------------------------------------------------------------------------
| Perencanaan Produksi
|--------------------------------------------------------------------------
*/

Route::resource(
    'production-plans',
    ProductionPlanController::class
);


/*
|--------------------------------------------------------------------------
| Kebutuhan Bahan Baku
|--------------------------------------------------------------------------
*/

Route::get(
    'production-plans/{productionPlan}/material-requirements/create',
    [MaterialRequirementController::class, 'create']
)->name('material-requirements.create');

Route::post(
    'production-plans/{productionPlan}/material-requirements',
    [MaterialRequirementController::class, 'store']
)->name('material-requirements.store');

Route::delete(
    'material-requirements/{materialRequirement}',
    [MaterialRequirementController::class, 'destroy']
)->name('material-requirements.destroy');


/*
|--------------------------------------------------------------------------
| Monitoring Tahapan Produksi
|--------------------------------------------------------------------------
*/

Route::patch(
    'production-stages/{productionStage}',
    [ProductionStageController::class, 'update']
)->name('production-stages.update');