<?php

namespace Modules\PurchaseInvoice\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseInvoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'supplier_name',
        'amount',
        'date',
        'status',
    ];
}
