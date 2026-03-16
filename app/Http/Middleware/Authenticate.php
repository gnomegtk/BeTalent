<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request): ?string
    {
        /**
         * For Level 3 API requirements:
         * If the request expects JSON or is an API route, 
         * we return null. The Exception Handler will then 
         * automatically return a 401 Unauthenticated JSON response.
         */
        if (! $request->expectsJson()) {
            return route('login');
        }

        return null;
    }
}