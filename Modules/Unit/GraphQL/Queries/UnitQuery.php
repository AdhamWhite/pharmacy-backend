<?php

namespace Modules\Unit\GraphQL\Queries;

use Modules\Unit\Models\Unit;

class UnitQuery
{
    /**
     * Return all units
     */
    public function __invoke($rootValue, array $args)
    {
        return Unit::all();
    }
}
