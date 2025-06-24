<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Locale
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
        // Supported locales with corresponding system locales
        $supportedLocales = [
            'de'     => 'de_DE.UTF-8',
            'de-DE'  => 'de_DE.UTF-8',
            'de-AT'  => 'de_AT.UTF-8',
            'de-CH'  => 'de_CH.UTF-8',
            'nl-NL'  => 'nl_NL.UTF-8',
            'fr-CH'  => 'fr_CH.UTF-8',
        ];
    
        // Determine the locale
        if (isset($request->locale) && isset($supportedLocales[$request->locale])) {
            $locale = $request->locale;
        } elseif (session()->has('locale') && isset($supportedLocales[session('locale')])) {
            $locale = session('locale');
        } else {
            $locale = 'de';
        }
    
        // Set application locale
        app()->setLocale($locale);
    
        // Set system locale for time functions
        setlocale(LC_TIME, $supportedLocales[$locale] ?? 'de_DE.UTF-8');
    
        return $next($request);
    }
    
}
