<?php

use Illuminate\Support\Facades\Route;
use Modules\SalesInvoice\Http\Controllers\SalesInvoiceController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('salesinvoices', SalesInvoiceController::class)->names('salesinvoice');
});
