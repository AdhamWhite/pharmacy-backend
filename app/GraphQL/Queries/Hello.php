<?php

namespace App\GraphQL\Queries;

class Hello
{
    public function __invoke($rootValue, array $args)
    {
        return 'Hello from GraphQL!';
    }
}
