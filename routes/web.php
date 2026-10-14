<?php

use App\Http\Controllers\MaterialController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesignController;

Route::middleware('auth')->group(function () {

    Route::resource('designs', DesignController::class);

    Route::middleware('role:admin')->group(function () {
        Route::resource('materials', MaterialController::class);
    });

});
