<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionPlanController;
use App\Http\Controllers\MaterialRequirementController;
use App\Http\Controllers\ProductionStageController;

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
|
| Semua halaman aplikasi membutuhkan:
| 1. User sudah login
| 2. User merupakan administrator
|
*/

Route::middleware(['auth', 'admin'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | BAHAN BAKU
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'raw-materials',
        RawMaterialController::class
    );

    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI STOK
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
    | PRODUK
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'products',
        ProductController::class
    );

    /*
    |--------------------------------------------------------------------------
    | RENCANA PRODUKSI
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'production-plans',
        ProductionPlanController::class
    );

    /*
    |--------------------------------------------------------------------------
    | PENYELESAIAN PRODUKSI
    |--------------------------------------------------------------------------
    */

    Route::patch(
        '/production-plans/{productionPlan}/complete',
        [ProductionPlanController::class, 'complete']
    )->name('production-plans.complete');

    /*
    |--------------------------------------------------------------------------
    | KEBUTUHAN BAHAN BAKU
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/production-plans/{productionPlan}/material-requirements/create',
        [MaterialRequirementController::class, 'create']
    )->name('material-requirements.create');

    Route::post(
        '/production-plans/{productionPlan}/material-requirements',
        [MaterialRequirementController::class, 'store']
    )->name('material-requirements.store');

    Route::delete(
        '/material-requirements/{materialRequirement}',
        [MaterialRequirementController::class, 'destroy']
    )->name('material-requirements.destroy');

    /*
    |--------------------------------------------------------------------------
    | TAHAPAN PRODUKSI
    |--------------------------------------------------------------------------
    */

    Route::patch(
        '/production-stages/{productionStage}',
        [ProductionStageController::class, 'update']
    )->name('production-stages.update');

});