<?php

return [

    'log_failures' => true,

    'include_currency' => true,

    // âœ… Set a default service (recommended free: ip-api)
    'service' => 'ip-api',

    'services' => [

        'ip-api' => [
            'class' => \Torann\GeoIP\Services\IpApi::class,
            'secure' => false, // ip-api.com does not support HTTPS on free plan
        ],

        'maxmind_database' => [
            'class' => \Torann\GeoIP\Services\MaxMindDatabase::class,
            'database_path' => storage_path('app/geoip.mmdb'),
            'update_url' => sprintf(
                'https://download.maxmind.com/app/geoip_download?edition_id=GeoLite2-City&license_key=%s&suffix=tar.gz',
                env('MAXMIND_LICENSE_KEY')
            ),
            'locales' => ['en'],
        ],

        'maxmind_api' => [
            'class' => \Torann\GeoIP\Services\MaxMindWebService::class,
            'user_id' => env('MAXMIND_USER_ID'),
            'license_key' => env('MAXMIND_LICENSE_KEY'),
            'locales' => ['en'],
        ],

        'ipgeolocation' => [
            'class' => \Torann\GeoIP\Services\IPGeoLocation::class,
            'secure' => true,
            'key' => env('IPGEOLOCATION_KEY'),
            'continent_path' => storage_path('app/continents.json'),
            'lang' => 'en',
        ],

        'ipdata' => [
            'class' => \Torann\GeoIP\Services\IPData::class,
            'key' => env('IPDATA_API_KEY'),
            'secure' => true,
        ],

        'ipfinder' => [
            'class' => \Torann\GeoIP\Services\IPFinder::class,
            'key' => env('IPFINDER_API_KEY'),
            'secure' => true,
            'locales' => ['en'],
        ],

    ],

    // âœ… Use 'some' to avoid "This cache store does not support tagging"
    // 'cache' => 'some',
    'cache' => 'file',


    // ðŸ§  Note: cache tags only work with Redis and some other drivers
    // 'cache_tags' => ['torann-geoip-location'],
    'cache_tags' => null,

    'cache_expires' => 30, // minutes

   'default_location' => [
    'ip' => '127.0.0.0',
    'iso_code' => 'DE', // Default to Germany
    'country' => 'Germany',
    'city' => 'Berlin',
    'state' => 'BE',
    'state_name' => 'Berlin',
    'postal_code' => '10115',
    'lat' => 52.52,
    'lon' => 13.405,
    'timezone' => 'Europe/Berlin',
    'continent' => 'EU',
    'default' => true,
    'currency' => 'EUR',
],

];