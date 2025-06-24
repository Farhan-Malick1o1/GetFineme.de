<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                if (Auth::guard($guard)->check()) {
        
                    if($guard == "admin"){
                        //user was authenticated with admin guard.
                        return redirect()->route('admin.dashboard');
                    } else {
                        //default guard.
                        if(Auth::user()->role_name == "partner"){
                            return redirect()->route('partner.dashboard');
                        }else if(Auth::user()->role_name == "customer"){
                            return redirect()->route('user.dashboard');
                        }else if(Auth::user()->role_name == "employee"){
                            return redirect()->route('employee.dashboard');
                        }
                    }
             
                }
            }
        }

        return $next($request);
    }
}
