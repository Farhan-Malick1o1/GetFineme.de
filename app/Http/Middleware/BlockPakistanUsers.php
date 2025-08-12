<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use GeoIP;

class BlockPakistanUsers
{
    public function handle(Request $request, Closure $next)
    {
        $location = geoip()->getLocation($request->ip());
        // dd($location);

        if (strtolower($location->country) === 'pakistan') {
            abort(403, 'Access Denied for pakistan region');
        }

        return $next($request);
    }
}
