<?php

namespace Modules\Stock\GraphQL\Queries;

use Modules\Stock\Models\Stock;

class StockQuery
{
    public function __invoke($rootValue, array $args)
    {
        return Stock::all();
    }
}
