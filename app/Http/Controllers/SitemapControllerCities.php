<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SitemapControllerCities extends Controller
{
    public function index()
    {
        $baseDomain = 'https://getfineme.com/';
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $urlset = $dom->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $dom->appendChild($urlset);

        $allowedLocales = ['de-DE', 'de-CH', 'de-AT', 'nl-NL', 'fr-CH'];
        $localeCounts = array_fill_keys($allowedLocales, 0);
        $totalCount = 0;

        // Fetch entries where URL starts with one of the allowed locales
        $entries = DB::table('seo_cities_categories')
            ->select('url')
            ->whereNotNull('url')
            ->where(function ($query) use ($allowedLocales, $baseDomain) {
                foreach ($allowedLocales as $locale) {
                    $query->orWhere('url', 'like', $baseDomain . $locale . '/%');
                }
            })
            ->orderBy('id', 'desc')
            ->get();

        foreach ($entries as $entry) {
            $url = trim($entry->url);
            $locale = $this->extractLocaleFromUrl($url);

            if (in_array($locale, $allowedLocales)) {
                $urlElement = $dom->createElement('url');
                $locElement = $dom->createElement('loc', htmlspecialchars($url));
                $urlElement->appendChild($locElement);
                $urlset->appendChild($urlElement);

                $localeCounts[$locale]++;
                $totalCount++;
            }
        }

        // XML comment for total and per-locale counts
        $commentText = "Total URLs: $totalCount | " . collect($localeCounts)
            ->map(fn($count, $loc) => "$loc: $count")
            ->implode(' | ');
        $urlset->appendChild($dom->createComment($commentText));

        // Log it too
        Log::info("Sitemap generated — " . $commentText);

        return response($dom->saveXML(), 200)
            ->header('Content-Type', 'application/xml')
            ->header('X-Sitemap-Total', $totalCount)
            ->header('X-Sitemap-Locales', json_encode($localeCounts));
    }

    // Extract locale from full URL
    private function extractLocaleFromUrl($url)
    {
        // Example: https://getfineme.com/de-CH/friseure/zurich
        $parsed = parse_url($url);
        if (!isset($parsed['path'])) return null;

        $segments = explode('/', trim($parsed['path'], '/'));
        return $segments[0] ?? null; // first segment is locale
    }
}
