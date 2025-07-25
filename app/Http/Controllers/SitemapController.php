<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SitemapController extends Controller
{
    public function index()
    {
        $baseDomain = 'https://getfineme.com/';

        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>');

        // Static pages (assumed for Germany)
        $staticPages = [
            'partner/register',
            'faq-contact',
            'login',
            'imprint',
            'about-us',
            'agb',
            'register',
            'privacy-policy',
            'terms',
        ];

        foreach ($staticPages as $page) {
            $url = $baseDomain . 'de-DE/' . ltrim($page, '/');
            $urlElement = $xml->addChild('url');
            $urlElement->addChild('loc', htmlspecialchars($url));
        }

        // === Non-Partner SEO Pages (dynamic locale based on city) ===
        $seoPartners = DB::table('seo_non_register_partners')
            ->select('slug', 'city')
            ->whereNotNull('slug')
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->get();

        foreach ($seoPartners as $partner) {
            $locale = $this->getLocaleFromCity($partner->city);
            $fullUrl = $baseDomain . $locale . '/salon-non-partners/' . $partner->slug;
            $urlElement = $xml->addChild('url');
            $urlElement->addChild('loc', htmlspecialchars($fullUrl));
        }

        // === Registered Partners (always de-DE) ===
        $partners = DB::table('partners')
            ->select('slug')
            ->whereNotNull('slug')
            ->get();

        foreach ($partners as $partner) {
            $fullUrl = $baseDomain . 'de-DE/salon/' . ltrim($partner->slug, '/');
            $urlElement = $xml->addChild('url');
            $urlElement->addChild('loc', htmlspecialchars($fullUrl));
        }

        return response($xml->asXML(), 200)
            ->header('Content-Type', 'application/xml');
    }

    // Determine locale based on city name
    private function getLocaleFromCity($city)
    {
        $city = strtolower(trim($city));
        $city = str_replace(['ß', 'ä', 'ö', 'ü'], ['ss', 'ae', 'oe', 'ue'], $city);
        $city = preg_replace('/[^a-z]/', '', $city); // remove non-letters

        $germanyCities = ['berlin', 'hamburg', 'munich', 'frankfurt', 'cologne', 'stuttgart', 'dresden', 'leipzig', 'nuremberg', 'duesseldorf', 'bochum', 'essen', 'bremen', 'hannover'];
        $netherlandsCities = ['amsterdam', 'rotterdam', 'utrecht', 'thehague', 'eindhoven', 'groningen', 'tilburg'];
        $austriaCities = ['vienna', 'wien', 'salzburg', 'graz', 'innsbruck', 'linz'];
        $swissFrenchCities = ['lausanne', 'geneva', 'neuchatel', 'fribourg', 'montreux', 'sion', 'yverdon'];

        if (in_array($city, $this->normalizeArray($germanyCities))) {
            return 'de-DE';
        } elseif (in_array($city, $this->normalizeArray($netherlandsCities))) {
            return 'nl-NL';
        } elseif (in_array($city, $this->normalizeArray($austriaCities))) {
            return 'de-AT';
        } elseif (in_array($city, $this->normalizeArray($swissFrenchCities))) {
            return 'fr-CH';
        } else {
            return 'de-DE'; // fallback default
        }
    }

    // Normalize all cities in array
    private function normalizeArray(array $cities)
    {
        return array_map(function ($c) {
            $c = strtolower(trim($c));
            $c = str_replace(['ß', 'ä', 'ö', 'ü'], ['ss', 'ae', 'oe', 'ue'], $c);
            return preg_replace('/[^a-z]/', '', $c);
        }, $cities);
    }
}
