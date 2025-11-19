<?php

namespace Modules\Employee\GraphQL\Queries;

use Modules\Employee\Models\Medicine;

class EmployeeQuery
{
    public function __invoke($rootValue, array $args)
    {
        return Employee::all();
    }
}
