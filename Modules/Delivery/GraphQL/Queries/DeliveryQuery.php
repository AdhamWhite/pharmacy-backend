<?php

namespace Modules\Delivery\GraphQL\Queries;

use Modules\Delivery\Models\Delivery;

class DeliveryQuery
{
    public function __invoke($rootValue, array $args)
    {
        return Delivery::all();
    }
}
