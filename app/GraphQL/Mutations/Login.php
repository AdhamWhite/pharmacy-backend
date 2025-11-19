<?php

namespace App\GraphQL\Mutations;

use Illuminate\Support\Facades\Auth;

final class Login
{
    /**
     * @param  null  $_
     * @param  array{}  $args
     */
    public function __invoke($_, array $args)
    {
        // 1. Use the 'api' guard (JWT)
        $guard = Auth::guard('api');

        // 2. Attempt to verify credentials
        if (! $token = $guard->attempt(['email' => $args['email'], 'password' => $args['password']])) {
            throw new \Exception('Invalid credentials');
        }

        // 3. Return the JWT token string
        return $token;
    }
}