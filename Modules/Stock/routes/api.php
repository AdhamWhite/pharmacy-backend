<?php

use Illuminate\Support\Facades\Route;
use Modules\Stock\Http\Controllers\StockController;

Route::get('stock', [StockController::class, 'index']);
Route::post('stock', [StockController::class, 'store']);
Route::get('stock/{id}', [StockController::class, 'show']);
Route::put('stock/{id}', [StockController::class, 'update']);
Route::delete('stock/{id}', [StockController::class, 'destroy']);
