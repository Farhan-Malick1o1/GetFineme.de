<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $supportedLocales = [
            'de'     => 'de_DE.UTF-8',
            'de-DE'  => 'de_DE.UTF-8',
            'de-AT'  => 'de_AT.UTF-8',
            'de-CH'  => 'de_CH.UTF-8',
            'nl-NL'  => 'nl_NL.UTF-8',
            'fr-CH'  => 'fr_CH.UTF-8',
        ];
    
        $locale = $request->get('locale', session('locale', 'de'));
    
        app()->setLocale($locale);
    
        // ✅ CORRECT usage
        setlocale(LC_TIME, $supportedLocales[$locale] ?? 'de_DE.UTF-8');
    
        return $next($request);
    }
    
}
