<?php

use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AutomationRuleController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\DesignVariantController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductionBatchController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShipmentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('designs', DesignController::class);
    Route::post('/designs/{design}/variants', [DesignVariantController::class, 'store'])->name('designs.variants.store');
    Route::put('/variants/{variant}', [DesignVariantController::class, 'update'])->name('variants.update');
    Route::delete('/variants/{variant}', [DesignVariantController::class, 'destroy'])->name('variants.destroy');

    Route::resource('production-batches', ProductionBatchController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/production-batches/{productionBatch}/items', [ProductionBatchController::class, 'addItem'])->name('production-batches.items.store');
    Route::delete('/production-batches/{productionBatch}/items/{item}', [ProductionBatchController::class, 'removeItem'])->name('production-batches.items.destroy');
    Route::post('/production-batches/{productionBatch}/complete', [ProductionBatchController::class, 'complete'])->name('production-batches.complete');

    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);
    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/ship', [ShipmentController::class, 'send'])->name('orders.ship');
    Route::post('/orders/{order}/shipment/advance', [ShipmentController::class, 'advance'])->name('orders.shipment.advance');
    Route::get('/orders/{order}/invoice', [InvoiceController::class, 'show'])->name('orders.invoice');

    Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
    Route::get('/orders/{order}/return', [ReturnController::class, 'create'])->name('returns.create');
    Route::post('/orders/{order}/return', [ReturnController::class, 'store'])->name('returns.store');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/summary', [ReportController::class, 'summary'])->name('reports.summary');
    Route::get('/reports/summary/export', [ReportController::class, 'summaryExport'])->name('reports.summary.export');
    Route::get('/reports/{design}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{design}/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::middleware('role:admin')->group(function () {
        Route::resource('materials', MaterialController::class);
        Route::resource('couriers', CourierController::class)->except(['show']);
        Route::patch('/couriers/{courier}/toggle-sync', [CourierController::class, 'toggleSync'])->name('couriers.toggle-sync');
        Route::resource('automation-rules', AutomationRuleController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::patch('/automation-rules/{automationRule}/toggle', [AutomationRuleController::class, 'toggle'])->name('automation-rules.toggle');

        Route::get('/api-tokens', [ApiTokenController::class, 'index'])->name('api-tokens.index');
        Route::post('/api-tokens', [ApiTokenController::class, 'store'])->name('api-tokens.store');
        Route::delete('/api-tokens/{tokenId}', [ApiTokenController::class, 'destroy'])->name('api-tokens.destroy');

        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});
