<?php

use Illuminate\Support\Facades\Route;
use Modules\SalesInvoice\app\Http\Controllers\SalesInvoiceController;

Route::apiResource('sales-invoices', SalesInvoiceController::class);
