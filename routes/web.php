<?php

use App\Http\Controllers\MaterialController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:admin')->group(function () {
    Route::resource('materials', MaterialController::class);
});
