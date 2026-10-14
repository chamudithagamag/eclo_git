<?php

use App\Http\Controllers\MaterialController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\DesignVariantController;


Route::middleware('auth')->group(function () {

    Route::resource('designs', DesignController::class);

    Route::post('/designs/{design}/variants', [DesignVariantController::class, 'store'])->name('designs.variants.store');
    Route::put('/variants/{variant}', [DesignVariantController::class, 'update'])->name('variants.update');
    Route::delete('/variants/{variant}', [DesignVariantController::class, 'destroy'])->name('variants.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::resource('materials', MaterialController::class);
    });

});
