<?php

namespace Modules\SalesInvoice\Models;

use Illuminate\Database\Eloquent\Model;

class SalesInvoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_name',
        'amount',
        'date',
        'status',
    ];
}
