<?php

namespace Modules\Inventory\GraphQL\Queries;

use Modules\Inventory\Models\Inventory;

class InventoryQuery
{
    public function __invoke($rootValue, array $args)
    {
        return Inventory::all();
    }
}
