<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ... $roles)
    {
  
    $user = \Auth::user();


    foreach($roles as $role) {
    
        if($user->role_name == $role){
            return $next($request);
        }else{
            return redirect()->back()->with('error', 'Unauthorized action. Partner can not avail another partner services.');
            // abort(403, 'Unauthorized action.');
        }
    }
        return $next($request);
    }
}
