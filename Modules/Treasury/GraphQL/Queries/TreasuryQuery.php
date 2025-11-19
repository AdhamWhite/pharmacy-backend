<?php

namespace Modules\Treasury\GraphQL\Queries;

use Modules\Treasury\Models\Treasury;

class TreasuryQuery
{
    public function __invoke($rootValue, array $args)
    {
        return Treasury::all();
    }
}
