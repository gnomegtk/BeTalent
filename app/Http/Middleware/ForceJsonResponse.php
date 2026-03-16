<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForceJsonResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        /**
         * Force the 'Accept' header to 'application/json' 
         * to ensure Laravel returns JSON even if the client 
         * forgets to send the header.
         */
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}