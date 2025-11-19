<?php

use Illuminate\Support\Facades\Route;
use Modules\PurchaseInvoice\app\Http\Controllers\PurchaseInvoiceController;

Route::apiResource('purchase-invoices', PurchaseInvoiceController::class);
