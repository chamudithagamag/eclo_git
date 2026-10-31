<?php

use App\Http\Controllers\MaterialController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\DesignVariantController;
use App\Http\Controllers\ProductionBatchController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\AutomationRuleController;


Route::middleware('auth')->group(function () {

    Route::resource('designs', DesignController::class);

    Route::post('/designs/{design}/variants', [DesignVariantController::class, 'store'])->name('designs.variants.store');
    Route::put('/variants/{variant}', [DesignVariantController::class, 'update'])->name('variants.update');
    Route::delete('/variants/{variant}', [DesignVariantController::class, 'destroy'])->name('variants.destroy');

    Route::resource('production-batches', ProductionBatchController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/production-batches/{productionBatch}/items', [ProductionBatchController::class, 'addItem'])->name('production-batches.items.store');
    Route::delete('/production-batches/{productionBatch}/items/{item}', [ProductionBatchController::class, 'removeItem'])->name('production-batches.items.destroy');
    Route::post('/production-batches/{productionBatch}/complete', [ProductionBatchController::class, 'complete'])->name('production-batches.complete');

    Route::middleware('role:admin')->group(function () {
        Route::resource('materials', MaterialController::class);
        Route::resource('couriers', CourierController::class)->except(['show']);
        Route::patch('/couriers/{courier}/toggle-sync', [CourierController::class, 'toggleSync'])->name('couriers.toggle-sync');
        Route::resource('automation-rules', AutomationRuleController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::patch('/automation-rules/{automationRule}/toggle', [AutomationRuleController::class, 'toggle'])->name('automation-rules.toggle');
    });

});
