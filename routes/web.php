<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DataController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== AUTHENTICATED =====
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Out Stock
    Route::get('/out-stock', [LedgerController::class, 'index'])->name('out-stock.index');
    Route::post('/out-stock', [LedgerController::class, 'store'])->name('out-stock.store');
    Route::get('/out-stock/today', [LedgerController::class, 'today'])->name('out-stock.today');
    Route::get('/out-stock/ledger', [LedgerController::class, 'byDate'])->name('out-stock.ledger');

    // General Stock
    Route::get('/general-stock', [InventoryController::class, 'general'])->name('general-stock.index');
    Route::get('/general-stock/data', [InventoryController::class, 'generalData'])->name('general-stock.data');

    // Data import/export — semua user bisa (data mereka sendiri)
    Route::get('/data/import', [DataController::class, 'importForm'])->name('data.import');
    Route::post('/data/import', [DataController::class, 'import'])->name('data.import.process');
    Route::get('/data/export', [DataController::class, 'export'])->name('data.export');
    Route::get('/data/template', [DataController::class, 'template'])->name('data.template');
    Route::delete('/data/clear', [DataController::class, 'destroyAll'])->name('data.clear');

    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/summary', [AnalyticsController::class, 'summary'])->name('analytics.summary');
    Route::get('/analytics/trend', [AnalyticsController::class, 'trend'])->name('analytics.trend');
    Route::get('/analytics/top-items', [AnalyticsController::class, 'topItems'])->name('analytics.top-items');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== ADMIN (super admin only) =====
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Inventory CRUD
    Route::resource('inventory', AdminInventoryController::class)->except(['show']);

    // User management
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
