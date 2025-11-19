<?php

namespace Modules\SalesInvoice\GraphQL\Queries;

use Modules\SalesInvoice\Models\SalesInvoice;

class SalesInvoiceQuery
{
    public function __invoke($rootValue, array $args)
    {
        return SalesInvoice::all();
    }
}
