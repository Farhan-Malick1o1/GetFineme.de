<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            if($request->route()->getPrefix() == "admin"){
                //user was unauthenticated with admin guard.
                return redirect()->route('admin.login');
            } else {
                //default login page.
                return redirect()->route('user.login');
            }
        }
    }
}
