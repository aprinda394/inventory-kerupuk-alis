<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\OwnerHistoryController;
use App\Http\Controllers\OwnerProductionController;
use App\Http\Controllers\OwnerProductController;
use App\Http\Controllers\OwnerPurchaseRequestController;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\RawMaterialBatchDamageController;
use App\Http\Controllers\ProductBatchController;
use App\Http\Controllers\ProductBatchDamageController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionPlanController;
use App\Http\Controllers\MaterialRequirementController;
use App\Http\Controllers\ProductStockTransactionController;
use App\Http\Controllers\MaterialPurchaseRequestController;
use App\Http\Controllers\MaterialPurchaseContactController;
use App\Http\Controllers\QualityControlController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| LOGIN DAN LUPA PASSWORD
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:5,1')
        ->name('password.update');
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
| NOTIFIKASI PENGGUNA
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::get('/notifications/summary', [NotificationController::class, 'summary'])
        ->name('notifications.summary');

    Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])
        ->name('notifications.open');

    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Laporan bulanan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('/reports/excel', [ReportController::class, 'excel'])->name('reports.excel');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Bahan Baku
    Route::resource('raw-materials', RawMaterialController::class)
        ->only(['index', 'show']);

    // Kerusakan Bahan Baku
    Route::get('/raw-material-damages', [RawMaterialBatchDamageController::class, 'index'])
        ->name('raw-material-batch-damages.index');

    Route::get('/raw-material-damages/create', [RawMaterialBatchDamageController::class, 'create'])
        ->name('raw-material-batch-damages.create');

    Route::post('/raw-material-damages', [RawMaterialBatchDamageController::class, 'store'])
        ->name('raw-material-batch-damages.store');

    Route::get('/raw-material-damages/{rawMaterialBatchDamage}', [RawMaterialBatchDamageController::class, 'show'])
        ->name('raw-material-batch-damages.show');

    // Riwayat Transaksi Stok Bahan Baku
    Route::resource('stock-transactions', StockTransactionController::class)
        ->only(['index', 'show']);

    // Kontak Petugas Pembelian
    Route::resource('material-purchase-contacts', MaterialPurchaseContactController::class)
        ->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ]);

    // Pengajuan Pembelian Bahan Baku Admin
    Route::resource('purchase-requests', MaterialPurchaseRequestController::class)
        ->only([
            'index',
            'create',
            'store',
            'show',
            'edit',
            'update',
            'destroy'
        ]);

    Route::patch(
        '/purchase-requests/{purchaseRequest}/assign-contact',
        [MaterialPurchaseRequestController::class, 'assignContact']
    )->name('purchase-requests.assign-contact');

    Route::get(
        '/purchase-requests/{purchaseRequest}/whatsapp',
        [MaterialPurchaseRequestController::class, 'openWhatsapp']
    )->name('purchase-requests.whatsapp-open');

    Route::patch(
        '/purchase-requests/{purchaseRequest}/whatsapp-sent',
        [MaterialPurchaseRequestController::class, 'markWhatsappSent']
    )->name('purchase-requests.whatsapp-sent');

    Route::post(
        '/purchase-requests/{purchaseRequest}/receive',
        [MaterialPurchaseRequestController::class, 'receive']
    )->name('purchase-requests.receive');

    // Produk Jadi Admin - Hanya Melihat
    Route::resource('products', ProductController::class)
        ->only(['index', 'show']);

    Route::get('/product-batches', [ProductBatchController::class, 'index'])
        ->name('product-batches.index');

    Route::get('/product-batches/{productBatch}', [ProductBatchController::class, 'show'])
        ->name('product-batches.show');

    // Kerusakan Produk Jadi
    Route::get('/product-damages/create', [ProductBatchDamageController::class, 'create'])
        ->name('product-batch-damages.create');

    Route::post('/product-damages', [ProductBatchDamageController::class, 'store'])
        ->name('product-batch-damages.store');

    // Riwayat Distribusi Produk Jadi
    Route::resource('product-stock-transactions', ProductStockTransactionController::class)
        ->only([
            'index',
            'create',
            'store',
            'show'
        ]);

    Route::patch(
        '/product-stock-transactions/{productStockTransaction}/cancel',
        [ProductStockTransactionController::class, 'cancel']
    )->name('product-stock-transactions.cancel');

    // Pengembalian produk rusak dari transaksi distribusi
    Route::patch(
        '/product-stock-transactions/{productStockTransaction}/return',
        [ProductStockTransactionController::class, 'returnProduct']
    )->name('product-stock-transactions.return');

    /*
    |--------------------------------------------------------------------------
    | INSTRUKSI DAN PROSES PRODUKSI ADMIN
    |--------------------------------------------------------------------------
    |
    | Admin hanya dapat melihat instruksi produksi.
    | Tidak ada akses edit, update, cancel, atau delete instruksi.
    |
    */

    Route::resource('production-plans', ProductionPlanController::class)
        ->only(['index', 'show']);

    // Konfirmasi WhatsApp oleh Admin
    Route::patch(
        '/production-plans/{productionPlan}/whatsapp-sent',
        [ProductionPlanController::class, 'markWhatsappSent']
    )->name('production-plans.whatsapp-sent');

    // Menyelesaikan pencatatan produksi
    Route::patch(
        '/production-plans/{productionPlan}/complete',
        [ProductionPlanController::class, 'complete']
    )->name('production-plans.complete');

    // Kebutuhan Bahan Baku Produksi
    Route::get(
        '/production-plans/{productionPlan}/material-requirements/create',
        [MaterialRequirementController::class, 'create']
    )->name('material-requirements.create');

    Route::post(
        '/production-plans/{productionPlan}/material-requirements',
        [MaterialRequirementController::class, 'store']
    )->name('material-requirements.store');

    Route::get(
        '/material-requirements/{materialRequirement}/edit',
        [MaterialRequirementController::class, 'edit']
    )->name('material-requirements.edit');

    Route::put(
        '/material-requirements/{materialRequirement}',
        [MaterialRequirementController::class, 'update']
    )->name('material-requirements.update');

    Route::delete(
        '/material-requirements/{materialRequirement}',
        [MaterialRequirementController::class, 'destroy']
    )->name('material-requirements.destroy');

    // Riwayat Quality Control Admin
    Route::get('/quality-controls', [QualityControlController::class, 'index'])
        ->name('quality-controls.index');

    Route::get('/quality-controls/{qualityControl}', [QualityControlController::class, 'show'])
        ->name('quality-controls.show');

    // Quality Control
    Route::post(
        '/production-plans/{productionPlan}/quality-control',
        [QualityControlController::class, 'store']
    )->name('quality-controls.store');
});

/*
|--------------------------------------------------------------------------
| OWNER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // Dashboard Owner
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])
            ->name('dashboard');

        // Laporan bulanan Owner
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/reports/excel', [ReportController::class, 'excel'])->name('reports.excel');

        // Profil Owner
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        // Persediaan Bahan Baku
        Route::get('/raw-materials', [RawMaterialController::class, 'ownerIndex'])
            ->name('raw-materials.index');

        Route::get('/raw-materials/create', [RawMaterialController::class, 'create'])
            ->name('raw-materials.create');

        Route::post('/raw-materials', [RawMaterialController::class, 'store'])
            ->name('raw-materials.store');

        Route::get('/raw-materials/{rawMaterial}/edit', [RawMaterialController::class, 'edit'])
            ->name('raw-materials.edit');

        Route::put('/raw-materials/{rawMaterial}', [RawMaterialController::class, 'update'])
            ->name('raw-materials.update');

        Route::delete('/raw-materials/{rawMaterial}', [RawMaterialController::class, 'destroy'])
            ->name('raw-materials.destroy');

        Route::get('/raw-materials/{rawMaterial}', [RawMaterialController::class, 'ownerShow'])
            ->name('raw-materials.show');

        // Produk Jadi Owner
        Route::resource('products', OwnerProductController::class);

        Route::get('/product-batches', [ProductBatchController::class, 'ownerIndex'])
            ->name('product-batches.index');

        Route::get('/product-batches/{productBatch}', [ProductBatchController::class, 'ownerShow'])
            ->name('product-batches.show');

        // Pengajuan Pembelian Bahan Baku Owner
        Route::resource('purchase-requests', OwnerPurchaseRequestController::class)
            ->only([
                'index',
                'create',
                'store',
                'show',
                'edit',
                'update'
            ]);

        Route::patch(
            '/purchase-requests/{purchaseRequest}/review',
            [MaterialPurchaseRequestController::class, 'review']
        )->name('purchase-requests.review');

        /*
        |--------------------------------------------------------------------------
        | PEMANTAUAN DAN INSTRUKSI PRODUKSI OWNER
        |--------------------------------------------------------------------------
        */

        // Daftar instruksi produksi
        Route::get('/production', [OwnerProductionController::class, 'index'])
            ->name('production.index');

        // Form tambah instruksi produksi
        Route::get('/production/create', [OwnerProductionController::class, 'create'])
            ->name('production.create');

        // Simpan instruksi produksi baru
        Route::post('/production', [OwnerProductionController::class, 'store'])
            ->name('production.store');

        // Edit instruksi produksi oleh Owner
        Route::put(
            '/production/{productionPlan}',
            [OwnerProductionController::class, 'update']
        )->name('production.update');

        // Batalkan instruksi produksi oleh Owner
        Route::patch(
            '/production/{productionPlan}/cancel',
            [OwnerProductionController::class, 'cancel']
        )->name('production.cancel');

        // Detail instruksi produksi
        Route::get(
            '/production/{productionPlan}',
            [OwnerProductionController::class, 'show']
        )->name('production.show');

        // Riwayat Quality Control Owner
        Route::get('/quality-controls', [QualityControlController::class, 'index'])
            ->name('quality-controls.index');

        Route::get('/quality-controls/{qualityControl}', [QualityControlController::class, 'show'])
            ->name('quality-controls.show');

        // Riwayat Aktivitas
        Route::get('/history', [OwnerHistoryController::class, 'index'])
            ->name('history.index');
    });

/*
|--------------------------------------------------------------------------
| RIWAYAT KERUSAKAN PRODUK JADI - ADMIN DAN OWNER
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->get(
    '/product-damages',
    [ProductBatchDamageController::class, 'index']
)->name('product-batch-damages.index');

Route::middleware('auth')->get(
    '/product-damages/{productBatchDamage}',
    [ProductBatchDamageController::class, 'show']
)->name('product-batch-damages.show');
