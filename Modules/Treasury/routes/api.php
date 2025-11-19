<?php

use Illuminate\Support\Facades\Route;
use Modules\Treasury\App\Http\Controllers\TreasuryController;

Route::prefix('treasury')->group(function () {
    Route::get('/', [TreasuryController::class, 'index']);
    Route::post('/', [TreasuryController::class, 'store']);
    Route::get('/{id}', [TreasuryController::class, 'show']);
    Route::put('/{id}', [TreasuryController::class, 'update']);
    Route::delete('/{id}', [TreasuryController::class, 'destroy']);
});
