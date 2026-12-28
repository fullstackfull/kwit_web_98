<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StripInvalidBearerToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if ($token !== null) {
            $t = trim($token);

            if ($t === '' || in_array(strtolower($t), ['null', 'undefined', 'false'], true)
                || substr_count($t, '.') !== 2) {
                $request->headers->remove('Authorization');
                $request->server->remove('HTTP_AUTHORIZATION');
            }
        }

        return $next($request);
    }
}