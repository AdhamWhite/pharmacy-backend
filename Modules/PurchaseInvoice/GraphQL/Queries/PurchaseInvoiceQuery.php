<?php

namespace Modules\PurchaseInvoice\GraphQL\Queries;

use Modules\PurchaseInvoice\Models\PurchaseInvoice;

class PurchaseInvoiceQuery
{
    public function __invoke($rootValue, array $args)
    {
        return PurchaseInvoice::all();
    }
}
