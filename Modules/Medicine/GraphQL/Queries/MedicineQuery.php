<?php

namespace Modules\Medicine\GraphQL\Queries;

use Modules\Medicine\Models\Medicine;

class MedicineQuery
{
    public function __invoke($rootValue, array $args)
    {
        return Medicine::all();
    }
}
