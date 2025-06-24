<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
//use Illuminate\Support\Facades\View;
class CheckCaptcha
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */

    public function handle(Request $request, Closure $next)
    {
        if ($request->is('verify-captcha') || $request->is('verify-captcha/*')) {
            return $next($request);
        }

        if ($request->cookie('captcha_verified')) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['error' => 'captcha_not_verified'], 403);
        }

        return redirect('/');
        //return redirect('verify-captcha');
    }



    /*

    public function handle(Request $request, Closure $next)
    {
        if ($request->is('verify-captcha') || $request->is('verify-captcha/*')) {
            return $next($request);
        }

        if ($request->cookie('captcha_verified')) {
            return $next($request);
        }

        return redirect('verify-captcha');
    }
    */


    /*public function handle($request, Closure $next)
    {
        View::share('user', auth()->user());

        return $next($request);
    }*/
}
