<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SitemapController extends Controller
{


 public function index()
{
    // Domain name specification
    $domain = 'https://getfineme.com/';

    // Initialize XML structure
    $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>');

    // Add static pages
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
        $urlElement = $xml->addChild('url');
        $urlElement->addChild('loc', htmlspecialchars($domain . $page));
    }

    // SEO non-partner pages (only if slug and city are present)
    $seoPartners = DB::table('seo_non_register_partners')
        ->select('slug', 'city')
        ->whereNotNull('slug')
        ->whereNotNull('city')
        ->where('city', '!=', '')
        ->get();

    foreach ($seoPartners as $partner) {
        $fullUrl = $domain . 'salon-non-partners/' . $partner->slug . '/' . $partner->city;
        $urlElement = $xml->addChild('url');
        $urlElement->addChild('loc', htmlspecialchars($fullUrl));
    }

    // Partners
    $nonSeoPartners = DB::table('partners')
        ->select('slug')
        ->whereNotNull('slug')
        ->get();

    foreach ($nonSeoPartners as $partner) {
        $fullUrl = $domain . 'salon/' . ltrim($partner->slug, '/');
        $urlElement = $xml->addChild('url');
        $urlElement->addChild('loc', htmlspecialchars($fullUrl));
    }

    // Return the XML
    return response($xml->asXML(), 200)
        ->header('Content-Type', 'application/xml');
}



}