<?php

use Illuminate\Support\Facades\Route;
use Modules\PurchaseInvoice\Http\Controllers\PurchaseInvoiceController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('purchaseinvoices', PurchaseInvoiceController::class)->names('purchaseinvoice');
});
