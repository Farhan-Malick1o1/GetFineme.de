<?php

namespace App\Http\Middleware;

use geoip;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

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
        
      $locale = Session::get('locale', config('app.locale')); // default: 'de'
        App::setLocale($locale);

        return $next($request);


    }
    private function mapCountryCodeToLocale($countryCode)
{


    switch ($countryCode) {
        case 'de-DE':
            return 'de';
        case 'de-at':
            return 'at';
        case 'de-ch':
            return 'ch';
            case 'de-CH':
            return 'ch';
        case 'nl-NL':
            return 'nl';
        case 'fr-CH':
            return 'fr';
        default:
            return $this->getLanguageFromCountryCode($countryCode)['code'];

    }
}

private function getLanguageFromCountryCode($countryCode)
{
    // Convert to uppercase for case-insensitive match
    $upperCode = strtoupper($countryCode);

    $countryLangMap = [
        'AF' => ['code' => 'ps', 'name' => 'Pashto'],
        'AL' => ['code' => 'sq', 'name' => 'Albanian'],
        'DZ' => ['code' => 'ar', 'name' => 'Arabic'],
        'AD' => ['code' => 'ca', 'name' => 'Catalan'],
        'AO' => ['code' => 'pt', 'name' => 'Portuguese'],
        'AG' => ['code' => 'en', 'name' => 'English'],
        'AR' => ['code' => 'es', 'name' => 'Spanish'],
        'AM' => ['code' => 'hy', 'name' => 'Armenian'],
        'AU' => ['code' => 'en', 'name' => 'English'],
        'AT' => ['code' => 'de', 'name' => 'German'],
        'AZ' => ['code' => 'az', 'name' => 'Azerbaijani'],
        'BD' => ['code' => 'bn', 'name' => 'Bengali'],
        'BE' => ['code' => 'nl', 'name' => 'Dutch'],
        'BR' => ['code' => 'pt', 'name' => 'Portuguese'],
        'CA' => ['code' => 'en', 'name' => 'English'],
        'CH' => ['code' => 'de', 'name' => 'German'],
        'CN' => ['code' => 'zh', 'name' => 'Chinese'],
        'DE' => ['code' => 'de', 'name' => 'German'],
        'EG' => ['code' => 'ar', 'name' => 'Arabic'],
        'ES' => ['code' => 'es', 'name' => 'Spanish'],
        'FR' => ['code' => 'fr', 'name' => 'French'],
        'GB' => ['code' => 'en', 'name' => 'English'],
        'GR' => ['code' => 'el', 'name' => 'Greek'],
        'IN' => ['code' => 'hi', 'name' => 'Hindi'],
        'IR' => ['code' => 'fa', 'name' => 'Persian'],
        'IT' => ['code' => 'it', 'name' => 'Italian'],
        'JP' => ['code' => 'ja', 'name' => 'Japanese'],
        'KR' => ['code' => 'ko', 'name' => 'Korean'],
        'MX' => ['code' => 'es', 'name' => 'Spanish'],
        'NL' => ['code' => 'nl', 'name' => 'Dutch'],
        'PK' => ['code' => 'ur', 'name' => 'Urdu'],
        'PT' => ['code' => 'pt', 'name' => 'Portuguese'],
        'RU' => ['code' => 'ru', 'name' => 'Russian'],
        'SA' => ['code' => 'ar', 'name' => 'Arabic'],
        'SE' => ['code' => 'sv', 'name' => 'Swedish'],
        'TR' => ['code' => 'tr', 'name' => 'Turkish'],
        'UA' => ['code' => 'uk', 'name' => 'Ukrainian'],
        'US' => ['code' => 'en', 'name' => 'English'],
        'VN' => ['code' => 'vi', 'name' => 'Vietnamese'],
        'ZA' => ['code' => 'en', 'name' => 'English'],

    ];


    return $countryLangMap[$upperCode] ?? ['code' => 'de', 'name' => 'German'];
}

}
