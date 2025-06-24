<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
//use App\Models\GuestUser;
class GuestUserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    /*public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }*/

    public function handle($request, Closure $next)
    {
        if (session()->has('guest_user')) {
            $guestUserId = session()->get('guest_user');

            logger("Guest User Id : " . $guestUserId);
            // Assign guest role
            auth()->loginUsingId($guestUserId); // Assuming 0 is the guest user's ID
        }

        return $next($request);
    }
}
