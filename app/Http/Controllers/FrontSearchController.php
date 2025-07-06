<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\PartnerCategory;
use App\Models\Schedule;
use App\Models\SeoCategories;
use App\Models\SeoNonRegisterPartners;
use App\Models\User;
use App\Rules\ReCaptcha;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
//use GuzzleHttp\Client;
use DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;


class FrontSearchController extends Controller
{

    public function partner_search_new(Request $request, $locale, $cat_slug, $city, PartnerCategory $partner_categories, $categoryname = null, $cityname = null)
    {
        // \Log::info("FrontSearchController@partner_search_new called with locale: $locale, cat_slug: $cat_slug, city: $city");
        set_time_limit(3600);
          $locale = $this->mapCountryCodeToLocale2($locale);
             if (in_array($locale, ['en', 'de','nl','ch','at'])) {
             session(['locale' => $locale]);
             }
            // Keep original cat_slug for display
            $original_cat_slug = $cat_slug;
             $city = str_replace('-', ' ', strtolower($city));

            // Find the canonical cat_slug for internal use

            $normalized_cat_slug = \DB::table('partner_categories')
                ->where('status', 1)
                ->get()
            ->first(function ($category) use ($cat_slug) {
                $translations = json_decode($category->translations, true);
                if (!$translations || !is_array($translations)) return false;

                foreach ($translations as $locale => $data) {
                    if (
                        isset($data['slug']) &&
                        strtolower($data['slug']) === strtolower($cat_slug)
                    ) {
                        return true;
                    }
                }
                return false;
            });



            if ($normalized_cat_slug) {
                $normalized_cat_slug = $normalized_cat_slug->cat_slug;
            } else {
                $normalized_cat_slug = $cat_slug; // fallback to original
            }

        // Rename to make it clearer
        $http = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
        $domain = $_SERVER['SERVER_NAME'];
        $url = "$http" . "$domain";

        // Initialize variables
        $lat = "";
        if (isset($request->latitude) && $request->latitude != null) {
            $lat = $request->latitude;
        }

        $long = "";
        if (isset($request->longitude) && $request->longitude != null) {
            $long = $request->longitude;
        }

        $loc = "";
        if (isset($request->location) && $request->location != null) {
            $loc = $request->location;
        }

        // Check for category
        // if ($categoryname != 'all') {
        //     $partner_main_category = PartnerCategory::where('cat_slug', $categoryname)->first();
        //     if (!$partner_main_category) {
        //         $categoryname = 'all';
        //     }
        // }

        // Category check
        if ($normalized_cat_slug !== 'all') {
            // dd($normalized_cat_slug);
            // dd($slug);
            // \Log::debug('Checking category for normalized_cat_slug: ' . $normalized_cat_slug);

            $partner_main_category = PartnerCategory::whereRaw(
                "JSON_UNQUOTE(JSON_EXTRACT(translations, '$.\"$normalized_cat_slug\".slug')) = ?", [$normalized_cat_slug]
            )->orWhere('cat_slug', $normalized_cat_slug)->first();

            // \Log::info("Partner Main Category: ", [$partner_main_category]);

            if (!$partner_main_category) {
                \Log::debug('Falling back to normalized_cat_slug from categoryname: ' . $normalized_cat_slug);
                $partner_main_category = PartnerCategory::where('normalized_cat_slug', $normalized_cat_slug)->first();
                // \Log::info("Fallback to Partner Category: ", [$partner_main_category]);
            }

            if ($partner_main_category) {
                $partner_categories = $partner_main_category;
                // \Log::info("Partner Categories: ", [$partner_categories]);
            }
        }

        // If no coordinates, try to use city and get coordinates
        if ((!isset($lat) || $lat == null) && (!isset($long) || $long == null)) {
            if (!isset($cityname) && $cityname == null) {
                $cityname = last($request->segments());
            }

            if (isset($cityname) && $cityname != null && $cityname != "all") {
                $getLatLong = $this->getCoordinatesByGoogleUsingCity($cityname);
                if (isset($getLatLong) && isset($getLatLong['latitude']) && isset($getLatLong['longitude'])) {
                    $lat = $getLatLong['latitude'];
                    $long = $getLatLong['longitude'];
                }
                // dd($getLatLong);

                if ((!isset($lat) || $lat == null) && (!isset($long) || $long == null)) {
                    $getLatLong = $this->getLatLongFromOpenAPiUsingCity($cityname);
                    if (isset($getLatLong) && isset($getLatLong['latitude']) && isset($getLatLong['longitude'])) {
                        $lat = $getLatLong['latitude'];
                        $long = $getLatLong['longitude'];
                    }
                }

                $loc = $cityname;
            }
        }

        // Fallback to geolocation based on IP
        if ((!isset($lat) || $lat == null) && (!isset($long) || $long == null)) {
            $ip = $request->ip();
            $host = request()->getHost();
            if ($host != "127.0.0.1" || $host != "localhost") {
                $lat = 31.5084879;
                $long = 74.3225939;
                $loc = "Lahore";
            } else if (!isset($ip) || $ip == null) {
                $ip = isset($_SERVER['HTTP_CLIENT_IP'])
                    ? $_SERVER['HTTP_CLIENT_IP']
                    : (isset($_SERVER['HTTP_X_FORWARDED_FOR'])
                        ? $_SERVER['HTTP_X_FORWARDED_FOR']
                        : $_SERVER['REMOTE_ADDR']);
            }

            $res = $this->get_client_ip($ip);

            if (isset($res) && isset($res['lat']) && isset($res['long']) && isset($res['loc'])) {
                $lat = $res['lat'];
                $long = $res['long'];
                $loc = $res['loc'];
            }
        }

        // Get SEO data
        $getSeoData = null;
        $cat_id = null;
        $getSeoCityData = null;

        // SEO and category data fetching
        if ($normalized_cat_slug !== null && $normalized_cat_slug !== "all") {
            if ($normalized_cat_slug == "mobiler-friseur" || $normalized_cat_slug == "mobiler friseur" || $normalized_cat_slug == "Mobiler Friseur") {
                $searchCategory = "Mobiler Friseur";
            } else {
                $searchCategory = Str::ucfirst($normalized_cat_slug);
            }

            $partner_category = PartnerCategory::where('name', $searchCategory)->first();
            if (isset($partner_category) && $city !== null) {
                $cat_id = $partner_category->id;
                $getSeoData = SeoCategories::where('category_id', $partner_category->id)->where('city', $city)->first();
                $getSeoCityData = SeoCategories::select('city', 'city_breadcrumb', 'category_id', 'category_name', 'url')->where('category_id', $partner_category->id)->orderBy('city', 'asc')->get();
            } else {
                $searchval = isset($partner_category) ? $partner_category->name : $searchCategory;
                $getSeoData = SeoCategories::where('category_name', 'LIKE', $searchval)->first();
                $getSeoCityData = SeoCategories::select('city', 'city_breadcrumb', 'category_id', 'category_name', 'url')->where('category_name', 'LIKE', $searchval)->orderBy('city', 'asc')->get();
            }
        } elseif ($normalized_cat_slug == "all" && $city != null) {
            // No action required here if it's just a city filter
        } elseif ($city != null) {
            $getSeoData = SeoCategories::where('city', 'LIKE', $city)->orWhere('city_breadcrumb', 'LIKE', $city)->first();
        }

        // Get categories for the view
        // $categories = PartnerCategory::orderBy('id', 'asc')->get();
        $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();

        // Fetch partners based on category and city
        $partners = Partner::query()
            ->when($normalized_cat_slug, function ($query, $normalized_cat_slug) {
                return $query->whereHas('category', function ($q) use ($normalized_cat_slug) {
                    $q->where('cat_slug', $normalized_cat_slug);
                });
            })
            ->when($city, function ($query, $city) {
                return $query->whereHas('user.address', function ($q) use ($city) {
                    $q->where('city', 'LIKE', "%$city%");
                });
            })
            ->get();
        // dd($normalized_cat_slug);

        // Fetch non-partners based on category and city
        $nonPartners = SeoNonRegisterPartners::query()
            ->when($normalized_cat_slug, function ($query, $normalized_cat_slug) {
                return $query->where('main_category_name', 'LIKE', "%$normalized_cat_slug%");
            })
            ->when($city, function ($query, $city) {
                return $query->where('city', 'LIKE', "%$city%");
            })
            ->get();
            // dd($nonPartners);

        // Combine partners and non-partners
        $combinedPartners = $partners->merge($nonPartners);

        // Paginate combined partners
        $perPage = 9;
        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $combinedPartners->slice(($currentPage - 1) * $perPage, $perPage)->all();

        $paginatedCombinedPartners = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $combinedPartners->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath()]
        );

        $totalCount = $paginatedCombinedPartners->total();
        $partnersCount = $partners->count();
        $nonPartnersCount = $nonPartners->count();

        // Largest and nearby Cities FIXED By Farhan
            // $largestCities = SeoCategories::where('category_name', $normalized_cat_slug)
            // ->orderBy('search_vol', 'asc')
            // ->limit(24)
            // ->get();



            // $nearbyCities = SeoCategories::where('category_name', $normalized_cat_slug)
            // ->where('city', '!=', $city) // Exclude the current city
            // ->orderBy('created_at', 'desc') // Assuming proximity can be determined by recent entries
            // ->limit(24)
            // ->get();


          $searchTerm = str_replace('-', ' ', $cat_slug . ' ' . $city);

    //       $current = SeoCategories::where('city', $city)

    // ->where('keyword', 'LIKE', '%' . $searchTerm . '%')
    // ->first();

    // dd($city,$cat_slug );
    $current = SeoCategories::where('city', 'LIKE', '%' . $city . '%')
    ->where(function ($query) use ($searchTerm, $cat_slug, $city) {
        $query->where('keyword', 'LIKE', '%' . str_replace('-', ' ', $cat_slug) . '%')
             ->where('city', 'LIKE', '%' . $city . '%');
    })
    ->first();

    // dd($current);
    // dd($searchTerm );
    // dd($current);

$localeSlug = null;

if ($current && $current->url) {
    // Extract locale from URL: https://getfineme.com/fr-CH/coiffeur
    $parts = explode('/', $current->url);

    if (isset($parts[3])) {
        $localeSlug = $parts[3]; // e.g. fr-CH
    }
}
// dd($localeSlug);

        if ($current && (!$current->latitude || !$current->longitude)) {
    $current->latitude = $lat;
    $current->longitude = $long;
    $current->save(); // Save changes to the database
}
$searchTerm_loc = str_replace('-', ' ', $cat_slug);

$nearbyCities = collect();
 $largestCities=collect();

    if ($current) {

        // dd($normalized_cat_slug , "=>" , $current->city, $localeSlug);
 if ($normalized_cat_slug == 'barbier') {
        // Barbier ke liye search_vol nahi hai, toh city ke hisaab se top 24
        $largestCities = SeoCategories::where('category_name', $normalized_cat_slug)
            ->where(DB::raw("SUBSTRING_INDEX(SUBSTRING_INDEX(url, '/', 4), '/', -1)"), '=', $localeSlug)
            // ->where('city', '!=', $current->city)
            ->where('city', 'NOT LIKE', '%' . $current->city . '%')
            ->orderBy('city', 'asc') // ya 'id', 'desc' for recent
            ->limit(24)
            ->get();
    }
    elseif($normalized_cat_slug == 'mobiler-friseur') {
        $largestCities = SeoCategories::where('category_name', 'Mobiler Friseur')
            ->limit(24)
            ->get();
    }else {
        // Friseure ya dusri categories ke liye search_vol ke hisaab se
        $largestCities = SeoCategories::where('category_name', $normalized_cat_slug)
            ->where(DB::raw("SUBSTRING_INDEX(SUBSTRING_INDEX(url, '/', 4), '/', -1)"), '=', $localeSlug)
            // ->where('city', '!=', $current->city)
            ->where('city', 'NOT LIKE', '%' . $current->city . '%')
            ->orderBy('search_vol', 'desc')
            ->limit(24)
            ->get();
    }


if($normalized_cat_slug == 'mobiler-friseur') {
        $nearbyCities = SeoCategories::where('category_name', 'Mobiler Friseur')
            ->limit(24)
            ->orderBy('id', 'desc')
            ->get();
    }
    else{
$nearbyCities = SeoCategories::select('*', DB::raw("
    (6371 * acos(
        cos(radians($current->latitude)) *
        cos(radians(latitude)) *
        cos(radians(longitude) - radians($current->longitude)) +
        sin(radians($current->latitude)) *
        sin(radians(latitude))
    )) AS distance
"))
->where('id', '!=', $current->id)
->where('city', '!=', $current->city) // 👈 exclude already searched city
->where(DB::raw("SUBSTRING_INDEX(keyword, ' ', 1)"), $searchTerm_loc)
->where(DB::raw("SUBSTRING_INDEX(SUBSTRING_INDEX(url, '/', 4), '/', -1)"), '=', $localeSlug)
->orderBy('distance')
->limit(24)
->get();

    }




}


        $city = $cityname;
        return view('search', compact(
            'normalized_cat_slug',
            'totalCount',
            'partnersCount',
            'nonPartnersCount',
            'largestCities',
            'nearbyCities',
            'loc',
            'lat',
            'long',
            'categories',
            'getSeoData',
            'cityname',
            'categoryname',
            'cat_id',
            'getSeoCityData',
            'partners',
            'city'
        ));

        // return view('search', compact('totalCount','partnersCount', 'nonPartnersCount', 'largestCities', 'nearbyCities', 'loc', 'lat', 'long', 'categories', 'getSeoData', 'cityname', 'categoryname', 'cat_id', 'getSeoCityData', 'partners'));
    }
    public function fromHomeBookNow(Request $request, $locale, $cat_slug, $city, PartnerCategory $partner_categories, $categoryname = null, $cityname = null, $latitude = null, $longitude = null)
    {
        echo "This is fromHomeBookNow function";
    }
    function get_client_ip($ip = null)
    {

        if ($ip == "" || $ip == null) {

            $client     = @$_SERVER['HTTP_CLIENT_IP'];
            $forward    = @$_SERVER['HTTP_X_FORWARDED_FOR'];
            $remote_ip  = $_SERVER['REMOTE_ADDR'];

            if (filter_var($client, FILTER_VALIDATE_IP)) {
                $ip = $client;
            } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
                $ip = $forward;
            } else {
                $ip = $remote_ip;
            }
        }

        $data   =   [];
        if ($ip) {
            $ch         =   curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://ipinfo.io/$ip/geo");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification
            $response = curl_exec($ch);
            if ($response === false) {
                $responseArray = "";
            } else {
                $responseArray = json_decode($response, true);
            }
            curl_close($ch);

            $data['lat'] = "";
            $data['long'] = "";
            if (isset($responseArray['loc'])) {
                $latlong    =   explode(',', $responseArray['loc']);
                if (isset($latlong) && isset($latlong[0]))
                    $data['lat']    =   $latlong[0];
                if (isset($latlong) && isset($latlong[1]))
                    $data['long']   =   $latlong[1];
            }
            $country = "";
            if (isset($responseArray['country'])) {
                $country    =   ", " . $responseArray['country'];
            }
            $data['loc'] = "";
            $data['city'] = "";
            if (isset($responseArray['city'])) {
                $city = $responseArray['city'];
                $data['city'] = $city;
                $data['loc'] = $city . $country;
            }
        }

        return $data;
    }

    public function getCoordinatesByGoogleUsingCity($cityName)
    {
        // Google Maps Geocoding API endpoint
        $apiKey = getOption('GOOGLE_MAP_API_KEY');
        $endpoint = "https://maps.googleapis.com/maps/api/geocode/json";

        // Make request to the API
        $response = Http::get($endpoint, [
            'address' => $cityName,
            'key' => $apiKey,
        ]);

        // Check if request was successful
        if ($response->successful()) {
            // Extract latitude and longitude from the first result
            $data = $response->json();
            //dd($data);
            if ($data['status'] == "OK") {
                $latitude = $data["results"][0]["geometry"]["location"]["lat"];
                $longitude = $data["results"][0]["geometry"]["location"]["lng"];

                $lat_long = [
                    'latitude' => $latitude,
                    'longitude' => $longitude
                ];
                return $lat_long;
            }
        }
        return false;
    }
    // // =====================================================================
    // Data Ajax k through load ho raha hai
    public function filterSearchData(Request $request)
    {
        ini_set('max_execution_time', 3600);
        set_time_limit(3600);
        // Check if user_id is provided and exists in the users table
        if (isset($request->user_id) && User::where('id', $request->user_id)->exists()) {

            // Start building the base query for partners
            $partnersQuery = Partner::select([
                'users.username', 'users.is_verified_partner', 'partners.user_id', 'partners.cover_photo', 'partners.shop_name',
                'partners.slug', 'partners.address', 'partners.latitude', 'partners.longitude', 'partners.google_ratings',
                'partners.google_total_user_rate', 'partners.category_id as main_category_id', 'partner_categories.name as main_category_name',
                'partners.minimum_booking_price', 'partners.service_types as service_for', 'partners.impression_count', 'partners.is_premium',
                'partners.profile_quality_score', 'partners.whatsapp_count', 'partners.call_count',
                DB::raw("(CASE WHEN partners.is_self_service_provider='1' THEN 'true' ELSE 'false' END) as is_self_service_provider"),
                DB::raw("COALESCE(whatsapp_count, 0) + COALESCE(call_count, 0) as total_inquiries"),
                DB::raw("(6371000 * acos(
                    cos(radians($request->latitude)) * cos(radians(latitude)) *
                    cos(radians(longitude) - radians($request->longitude)) +
                    sin(radians($request->latitude)) * sin(radians(latitude))
                )) AS distance")
            ])
            ->join('users', 'users.id', 'partners.user_id')
            ->join('partner_categories', 'partner_categories.id', 'partners.category_id')
            ->join('schedules', 'schedules.user_id', 'partners.user_id')
            ->join('categories', 'categories.user_id', 'partners.user_id')
            ->where('users.status', 1)
            ->where('users.id', $request->user_id);


            // Gender filter (if specified)
            if (isset($request->gender_id)) {
                if ($request->gender_id == 4) {
                    $activeGenderIds = Gender::where('status', 1)->pluck('id');
                    $partnersQuery = $partnersQuery->whereIn('products.gender_id', $activeGenderIds);
                } else {
                    $partnersQuery = $partnersQuery->where('products.gender_id', $request->gender_id);
                }
            }

            // Location filter (latitude and longitude)
            if ($request->longitude && $request->latitude) {
                $partnersQuery = $partnersQuery->having('distance', '<=', 50000); // Limit to 50 km
            } else {
                $partnersQuery = $partnersQuery->addSelect(DB::raw("0 as distance"));
            }

            // Ratings (total reviews and average rating)
            $partnersQuery = $partnersQuery
                ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
                ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"));

            // Fetch partners based on the query
            $partnersCollection = $partnersQuery->get();

            // Log data before ranking
            // \Log::info("Raw Query Results:");
            // foreach ($partnersCollection as $partner) {
            //     \Log::info("Partner ID: {$partner->user_id}, Whatsapp Count: {$partner->whatsapp_count}, Call Count: {$partner->call_count}");
            // }

            $partnersCollection = $partnersCollection->map(function ($partner) use ($request) {
                // \Log::info('Partner Data Before Ranking:', (array) $partner);

                // Fetch the partner as an Eloquent model if needed
                $partnerModel = \App\Models\Partner::find($partner['id']);
                if ($partnerModel) {
                    $partner['profile_quality_score'] = $partnerModel->profile_quality_score ?? 0;
                    $partner['distance'] = $partner['distance'] ?? 0;

                    // Calculate ranking score using RankingHelper
                    $partner['ranking_score'] = \App\Helpers\RankingHelper::calculateRankingScore($partnerModel, 'initial_phase', [
                        'latitude' => $request->latitude,
                        'longitude' => $request->longitude,
                    ]);
                } else {
                    // \Log::warning("Partner not found in database for ID: {$partner['id']}");
                    $partner['ranking_score'] = 0; // Default score if partner is not found
                }

                return $partner;
            })->sortByDesc('ranking_score')->values();

            // Log data after ranking
            // \Log::info("Partners After Ranking:");
            // foreach ($partnersCollection as $partner) {
            //     \Log::info("Partner ID: {$partner->user_id}, Ranking Score: {$partner->ranking_score}, Whatsapp Count: {$partner->whatsapp_count}, Call Count: {$partner->call_count}, Total Inquiries: {$partner->total_inquiries}");
            // }

            // \Log::info("Total Partners After Ranking: " . $partnersCollection->count());

            // Paginate the results
            $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
            $perPage = 9;
            $currentItems = $partnersCollection->slice(($currentPage - 1) * $perPage, $perPage)->all();
            // \Log::info("Current Page: {$currentPage}, Items Per Page: {$perPage}, Total Items: " . $partnersCollection->count());

            // Create the paginated result
            $paginatedPartners = new \Illuminate\Pagination\LengthAwarePaginator(
                $currentItems,
                $partnersCollection->count(),
                $perPage,
                $currentPage,
                ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath()]
            );

            // Log impressions for each partner
            $paginatedPartners->each(function ($partner) {
                $totalInquiries = ($partner->whatsapp_count ?? 0) + ($partner->call_count ?? 0);
                // \Log::info("Partner ID: {$partner->user_id}, Whatsapp Count: {$partner->whatsapp_count}, Call Count: {$partner->call_count}, Total Inquiries: {$totalInquiries}");
                \DB::table('partners')->where('user_id', $partner->user_id)->increment('impression_count');
            });

            // Render the view with the paginated partners
            $view = view('includes.search-partners-list', [
                'partners' => $paginatedPartners
            ])->render();

            // Get total and last page values for pagination
            $total = $paginatedPartners->total();
            $lastpage = $paginatedPartners->lastPage();

            // Prepare the map details
            $partnersGoogleMap = $partnersCollection;

        }
        else {
            // Handle case for registered & non-registered partners
            $partners = $this->registeredPartners($request);
            $partnersGoogleMap = $partners->get();  // Ensure this variable is properly assigned
            $nonRegisterPartners = $this->nonRegisterPartners($request);

            if ($partners && !$nonRegisterPartners) {
                // Sorting registered partners based on inquiry counts
                $partners = $partners->sortByDesc(function ($partner) {
                    return ($partner->whatsapp_count ?? 0) + ($partner->call_count ?? 0);
                })->paginate(9);

                // Log and increment impressions for each registered partner
                $partners->each(function ($partner) {
                    $totalInquiries = ($partner->whatsapp_count ?? 0) + ($partner->call_count ?? 0);
                    // \Log::info("Partner ID: {$partner->user_id}, Total Inquiries (Whatsapp + Call): {$totalInquiries}");
                    \DB::table('partners')->where('user_id', $partner->user_id)->increment('impression_count');
                });

                // Render view for registered partners
                $view = view('includes.search-partners-list', [
                    'partners' => $partners
                ])->render();

                // Set pagination data
                $total = $partners->total();
                $lastpage = $partners->lastPage();

            } elseif (!$partners && $nonRegisterPartners) {
                // Handle case for non-registered partners only
                $nonRegisterPartners = $nonRegisterPartners->paginate(9);

                // Increment impression count for non-registered partners based on slug
                $nonRegisterPartners->each(function ($nonPartner) {
                    // Increment impression count using slug for non-registered partners
                    \DB::table('seo_non_register_partners')->where('slug', $nonPartner->slug)->increment('impression_count');
                });

                // Render view for non-registered partners
                $view = view('includes.search-nonpartners-list', [
                    'partners' => $nonRegisterPartners
                ])->render();

                // Set pagination data
                $total = $nonRegisterPartners->total();
                $lastpage = $nonRegisterPartners->lastPage();

            }
            else {
                // When both registered and non-registered partners exist

                // Re-fetch data for registered and non-registered partners
                $partners = $this->registeredPartners($request)->get();
                $nonRegisterPartners = $this->nonRegisterPartners($request);

                // return $nonRegisterPartners;

                // Combine both partners and non-registered partners
                $combined = collect(array_merge(
                    $partners->toArray(),
                    $nonRegisterPartners->toArray()
                ));

                // Add a flag to prioritize partners
                $combined = $combined->map(function ($partner) {
                                $partner['is_partner'] = isset($partner['seo_partner']) && $partner['seo_partner'] == 1 ? 0 : 1; // 1 for partners, 0 for non-partners
                                return $partner;
                            });

                // Implement ranking logic based on inquiries and distance
                $combined = $combined->map(function ($partner) use ($request) {
                    $partner['id'] = $partner['id'] ?? null;
                    $partner['profile_quality_score'] = $partner['profile_quality_score'] ?? 0;
                    $partner['distance'] = $partner['distance'] ?? 0;

                    // Calculate ranking score using RankingHelper
                    $partner['ranking_score'] = \App\Helpers\RankingHelper::calculateRankingScore((object) $partner, 'initial_phase', [
                        'latitude' => $request->latitude,
                        'longitude' => $request->longitude,
                    ]);

                    return $partner;
                });

                // Sort combined partners based on ranking score
                $combined = $combined->sortByDesc('ranking_score')->values();

                // Limit non-registered partners to 5
                $partnersOnly = $combined->where('is_partner', 1);
                $nonPartnersOnly = $combined->where('is_partner', 0);  // Limit non-registered partners to 5

                // Merge partners and limited non-registered partners
                $finalCombined = $partnersOnly->merge($nonPartnersOnly);

                // Log combined partners after ranking and increment impression counts for both
                // foreach ($finalCombined as $partner) {
                //     if ($partner['is_partner']) {
                //         \DB::table('partners')->where('user_id', $partner['user_id'])->increment('impression_count');
                //         // \Log::info("Impression incremented: Registered Partner => {$partner['user_id']}");
                //     } else {
                //         \DB::table('seo_non_register_partners')->where('latitude', $partner['latitude'])->increment('impression_count');
                //         // \Log::info("Impression incremented: Non-Partner => {$partner['slug']}");
                //     }
                // }

                $perPage = 9;
                $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
                $currentItems = $finalCombined->slice(($currentPage - 1) * $perPage, $perPage)->all();

                $paginatedCombinedPartners = new \Illuminate\Pagination\LengthAwarePaginator($currentItems, $finalCombined->count(), $perPage, $currentPage, [
                    'path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => 'page',
                ]);

                // Prepare the map details using only paginated data
                $partnersGoogleMap = $currentItems; // Use only the paginated items for the map
                $totalCount = $paginatedCombinedPartners->total();
                $total = $paginatedCombinedPartners->total();
                // Log the total number of combined partners
                // \Log::info("Total Combined Partners After Ranking: " . $totalCount);
                // Render the view with the paginated combined partners
                $view = view('includes.search-combine-partners-list', [
                    'partners' => $paginatedCombinedPartners,
                    'totalCount' => $totalCount,
                    'total' => $total,
                ])->render();

                // Set pagination data
                $lastpage = $paginatedCombinedPartners->lastPage();
                return response([
                    'html' => $view,
                    // 'partnersdata' => $this->getPartnersMapDetailsFromArray($partnersGoogleMap), // Pass paginated data to the map
                    // 'partnersdata' => $this->getPartnersMapDetailsFromArray($finalCombined),
                    'partnersdata' => $this->getPartnersMapDetailsFromArray($currentItems),


                    'total' => $total,
                    'total_page' => $lastpage,
                ]);
            }
        }

        if (isset($finalCombined)) {
            // For combined collection
            $data_array = $this->getPartnersMapDetailsFromArray($finalCombined);
        }
        else {
            $data_array = ['type' => 'FeatureCollection', 'features' => []];
        }



        return response([
            'html' => $view,
            'partnersdata' => $data_array,
            'total' => $total,
            'total_page' => $lastpage,
        ]);
    }

    public function registeredPartners($request)
    {
        Log::info('registeredPartners method called');


        $partners = Partner::select([
            'users.username', 'users.is_verified_partner', 'partners.user_id', 'partners.cover_photo', 'partners.shop_name', 'partners.slug', 'partners.address', 'partners.latitude', 'partners.longitude', 'partners.google_ratings', 'partners.google_total_user_rate',
            'partners.category_id as main_category_id', 'partner_categories.name as main_category_name', 'partners.minimum_booking_price', 'partners.service_types as service_for',
            'partners.whatsapp_count',
            'partners.call_count',
            'partners.profile_quality_score',
            'partners.impression_count',
            DB::raw("(CASE WHEN partners.is_self_service_provider='1' THEN 'true' ELSE 'false' END) as is_self_service_provider", 'products.name as service_name'),
            DB::raw('0 as seo_partner')
        ])
            ->join('users', 'users.id', 'partners.user_id')
            ->join('partner_categories', 'partner_categories.id', 'partners.category_id')
            ->join('schedules', 'schedules.user_id', 'partners.user_id')
            ->join('products', 'products.user_id', 'partners.user_id')
            ->join('categories', 'categories.user_id', 'partners.user_id')
            ->where('partners.isPublished', 1)
            ->where('users.status', 1)
            ->where('users.is_verified_partner', 1)
            // Distance Filter
            ->when($request->longitude && $request->latitude, function ($query) use ($request) {
                // Log::info('Distance filter applied', ['latitude' => $request->latitude, 'longitude' => $request->longitude]);

                $query->addSelect(DB::raw("(6371000 * acos(
                    cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                    sin(radians($request->latitude)) * sin(radians(latitude))
                )) AS distance"));
                $query->orderBy('distance');

                if (isset($request->min_distance) && isset($request->max_distance)) {
                    // Log::info('Min/Max distance applied', ['min' => $request->min_distance, 'max' => $request->max_distance]);
                    $query->having('distance', '>=', ((int)$request->min_distance * 1000));
                    $query->having('distance', '<=', ((int)$request->max_distance * 1000));
                } else {
                    // Log::info('Default max distance applied: 50km');
                    $query->having('distance', '<=', 50000);
                }
            }, function () {
                // Log::info('Distance filter NOT applied');
            })

            // Category Filter
            ->when($request->category_id, function ($query, $category_id) {
                // Log::info("Category filter applied", ['category_id' => $category_id]);
                if ($category_id != "all") {
                    $query->where('categories.super_category', $category_id);
                }
            }, function () {
                // Log::info("Category filter NOT applied");
            })

            // Service Name Filter
            ->when($request->service_name, function ($query, $service_name) {
                // Log::info("Service name filter applied", ['service_name' => $service_name]);
                $query->where('products.name', 'like', "%{$service_name}%");
            }, function () {
                // Log::info("Service name filter NOT applied");
            })

            // Self Service Provider Filter
            ->when($request->is_self_service_provider, function ($query, $is_self_service_provider) {
                // Log::info("Self-service provider filter applied", ['is_self_service_provider' => $is_self_service_provider]);
                $query->where('partners.is_self_service_provider', $is_self_service_provider);
            }, function () {
                // Log::info("Self-service provider filter NOT applied");
            })

            // Gender Filter
            ->when($request->gender_id, function ($query, $gender_id) {
                // Log::info("Gender filter applied", ['gender_id' => $gender_id]);

                if ($gender_id == 4) {
                    $activeGenderIds = Gender::where('status', 1)->pluck('id');
                    // Log::info("All active genders selected", ['activeGenderIds' => $activeGenderIds->toArray()]);
                    $query->whereIn('products.gender_id', $activeGenderIds);
                } else {
                    $query->where('products.gender_id', $gender_id);
                }
            }, function () {
                // Log::info("Gender filter NOT applied");
            })

            ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
            ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
            ->orderBy('total_reviews', 'desc');

        $partners = $partners->distinct();
        return $partners;
    }

    // public function nonRegisterPartners($request)
    // {
    //     $city = $request->city ?? '';
    //     $cityWithSpace = str_replace('-', ' ', $city);

    //     $nonRegisterPartners = SeoNonRegisterPartners::select([
    //         'username',
    //         'whatsapp_count',
    //         'call_count',
    //         'image_url',
    //         'phone_number',
    //         'impression_count',
    //         'is_verified_partner',
    //         'id as user_id',
    //         'cover_photo',
    //         'shop_name',
    //         'slug',
    //         'address',
    //         'latitude',
    //         'longitude',
    //         'google_ratings',
    //         'google_total_user_rate',
    //         'main_category_id',
    //         'main_category_name',
    //         'minimum_booking_price',
    //         'service_for',
    //        DB::raw("(CASE WHEN is_self_service_provider = '1' THEN 'true' ELSE 'false' END) as is_self_service_provider"),
    //         DB::raw('1 as seo_partner'),
    //         DB::raw("(6371000 * acos(
    //         cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
    //         sin(radians($request->latitude)) * sin(radians(latitude))
    //     )) AS distance"),
    //         'total_reviews',
    //         'average_ratings'
    //     ])

    //     ->when($request->longitude && $request->latitude, function ($query) use ($request) {
    //     if (isset($request->min_distance) && isset($request->max_distance)) {
    //         $query->having('distance', '>=', ((int)$request->min_distance * 1000));
    //         $query->having('distance', '<=', ((int)$request->max_distance * 1000));
    //     } else {
    //         $query->having('distance', '<=', 50000);
    //     }
    //                 })
    //                 ->when($request->category_id, function ($query, $category_id) {
    //                     if ($category_id != "all") {
    //                         $query->where('main_category_id', $category_id);
    //                     }
    //                 })
    //                 ->when($request->is_self_service_provider, function ($query, $is_self_service_provider) {
    //                     $query->where('is_self_service_provider', $is_self_service_provider);
    //                 })
    //                 ->when($request->city, function ($query, $city) {
    //                     $cityWithSpace = str_replace('-', ' ', $city);
    //                     // log::info("City filter applied", ['city' => $city, 'cityWithSpace' => $cityWithSpace]);
    //                     $query->where(function ($q) use ($cityWithSpace) {
    //                             // $q->where('city', 'LIKE', "%$city%")
    //                             $q->Where('city', 'LIKE', "%$cityWithSpace%")
    //                             //   ->orWhere('address', 'LIKE', "%$city%")
    //                             ->orWhere('address', 'LIKE', "%$cityWithSpace%");
    //                     });
    //                 })
    //                 ->groupBy('phone_number')
    //                 ->orderBy('distance');

    //             $nonRegisterPartners = $nonRegisterPartners->distinct()->get();

    //             // City match first, then others
    //             $city = $request->city ?? '';
    //             $cityWithSpace = str_replace('-', ' ', $city);

    //             $cityMatched = $nonRegisterPartners->filter(function ($item) use ($city, $cityWithSpace) {
    //                 return (stripos($item->city, $city) !== false) || (stripos($item->city, $cityWithSpace) !== false)
    //                     || (stripos($item->address, $city) !== false) || (stripos($item->address, $cityWithSpace) !== false);
    //             });
    //             $cityNotMatched = $nonRegisterPartners->reject(function ($item) use ($city, $cityWithSpace) {
    //                 return (stripos($item->city, $city) !== false) || (stripos($item->city, $cityWithSpace) !== false)
    //                     || (stripos($item->address, $city) !== false) || (stripos($item->address, $cityWithSpace) !== false);
    //             });

    //             $final = $cityMatched->concat($cityNotMatched)->values();

    //             // Duplicate slug: prefer address match
    //             $filtered = $final->groupBy('slug')->map(function ($items) use ($city, $cityWithSpace) {
    //                 $match = $items->first(function ($item) use ($city, $cityWithSpace) {
    //                     return (stripos($item->address, $city) !== false) || (stripos($item->address, $cityWithSpace) !== false);
    //                 });
    //                 return $match ?: $items->first();
    //             })->values();

    //             return $filtered;
    //         // ->when($request->longitude && $request->latitude, function ($query) use ($request) {
    //         //     if (isset($request->min_distance) && isset($request->max_distance)) {
    //         //         $query->having('distance', '>=', ((int)$request->min_distance * 1000));
    //         //         $query->having('distance', '<=', ((int)$request->max_distance * 1000));
    //         //     } else {
    //         //         $query->having('distance', '<=', 50000);
    //         //     }
    //         // })
    //         // ->when($request->category_id, function ($query, $category_id) {
    //         //     if ($category_id != "all") {
    //         //         $query->where('main_category_id', $category_id);
    //         //     }
    //         // })
    //         // ->when($request->is_self_service_provider, function ($query, $is_self_service_provider) {
    //         //     $query->where('is_self_service_provider', $is_self_service_provider);
    //         // })
    //         //     ->when($request->city, function ($query, $city) {
    //         //         $cityWithSpace = str_replace('-', ' ', $city);
    //         //         $query->where(function ($q) use ($city, $cityWithSpace) {
    //         //             $q->where('city', 'LIKE', "%$cityWithSpace%")
    //         //             ->orWhere('city', 'LIKE', "%$city%");
    //         //         });
    //         //     })
    //         // ->groupBy('phone_number')
    //         // ->orderBy('distance');
    //         // $nonRegisterPartners = $nonRegisterPartners->distinct();
    //         // return $nonRegisterPartners;
       
    // }

    public function nonRegisterPartners($request)
{
    $city = $request->city ?? '';
    $cityWithSpace = str_replace('-', ' ', $city);

    // Step 1: Get all partners (no distance filter yet)
    $allPartners = SeoNonRegisterPartners::select([
        'username',
        'whatsapp_count',
        'call_count',
        'image_url',
        'phone_number',
        'impression_count',
        'is_verified_partner',
        'id as user_id',
        'cover_photo',
        'shop_name',
        'slug',
        'city',
        'address',
        'latitude',
        'longitude',
        'google_ratings',
        'google_total_user_rate',
        'main_category_id',
        'main_category_name',
        'minimum_booking_price',
        'service_for',
        DB::raw("(CASE WHEN is_self_service_provider = '1' THEN 'true' ELSE 'false' END) as is_self_service_provider"),
        DB::raw('1 as seo_partner'),
        DB::raw("(6371000 * acos(
            cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
            sin(radians($request->latitude)) * sin(radians(latitude))
        )) AS distance"),
        'total_reviews',
        'average_ratings'
    ])
    ->when($request->category_id, function ($query, $category_id) {
        if ($category_id !== "all") {
            $query->where('main_category_id', $category_id);
        }
    })
    ->when($request->is_self_service_provider, function ($query, $is_self_service_provider) {
        $query->where('is_self_service_provider', $is_self_service_provider);
    })
    ->groupBy('phone_number')
    ->orderBy('distance')
    ->get();

    // Step 2: Filter city-matched results
   $cityMatched = $allPartners->filter(function ($item) use ($cityWithSpace) {
    if (empty($cityWithSpace)) return false;

    return (
        (!empty($item->city) && stripos($item->city, $cityWithSpace) !== false) ||
        (!empty($item->address) && stripos($item->address, $cityWithSpace) !== false)
    );
});


    // Step 3: Filter distance-based results (max 50km)
    $distanceMatched = $allPartners->filter(function ($item) {
        return is_numeric($item->distance) && $item->distance <= 50000;
    });

    // Step 4: Add a flag and merge — city matches first
$merged = collect();

// Tag and collect city-matched partners first
foreach ($cityMatched as $partner) {
    $partner->city_matched = true;
    $merged->put($partner->slug, $partner);
}

// Then tag and add distance-matched partners if not already in
foreach ($distanceMatched as $partner) {
    if (!$merged->has($partner->slug)) {
        $partner->city_matched = false;
        $merged->put($partner->slug, $partner);
    }
}

// Reindex and sort so city-matched always on top
$merged = $merged->values()->sortByDesc('city_matched')->values();

    return $merged;
}


    // public function getPartnersMapDetails($partnersGoogleMap)
        // {
        //     $data_array = [
        //         "type" => "FeatureCollection",
        //         "features" => [],
        //     ];

        //     foreach ($partnersGoogleMap as $partner) {
        //         // Check if a schedule exists for the partner
        //         $schedule_data = Schedule::where('user_id', $partner->user_id)->first();

        //         if ($schedule_data) {
        //             $schedule_data = json_decode($schedule_data->json_data);

        //             if ($schedule_data) {
        //                 // Determine the day (today or tomorrow)
        //                 $day = date('l', strtotime(Carbon::today()));
        //                 if (isset(request()->desired_date) && request()->desired_date == 'tomorrow') {
        //                     $day = date('l', strtotime(Carbon::now()->addDays(1)));
        //                 }

        //                 $sch_collection = collect($schedule_data); // Create a collection
        //                 $today_shop_schedule = $sch_collection->where('day', $day)->first();

        //                 // Add partner details to the map data
        //                 $data_array['features'][] = [
        //                     "type" => "Feature",
        //                     "geometry" => [
        //                         "type" => "Point",
        //                         "coordinates" => [(float)$partner->longitude, (float)$partner->latitude],
        //                     ],
        //                     "properties" => [
        //                         "category" => $partner->main_category_name,
        //                         "shop_name" => $partner->shop_name,
        //                         "description" => $partner->description,
        //                         "address" => $partner->address,
        //                         "cover_photo" => $partner->cover_photo,
        //                         "id" => $partner->id,
        //                         "google_ratings" => isset($partner->google_ratings) ? $partner->google_ratings : 0,
        //                         "google_total_user_rate" => isset($partner->google_total_user_rate) ? $partner->google_total_user_rate : 0,
        //                         "total_reviews" => isset($partner->total_reviews) ? $partner->total_reviews : 0,
        //                         "average_ratings" => isset($partner->average_ratings) ? $partner->average_ratings : 0,
        //                         "distance" => isset($partner->distance) ? round(($partner->distance / 1000), 2) : 0,
        //                         'profile_link' => url('salon/' . $partner->slug),
        //                         'open_time' => $today_shop_schedule->open_time ?? null,
        //                         'close_time' => $today_shop_schedule->close_time ?? null,
        //                     ],
        //                 ];
        //             }
        //         } else {
        //             // Handle case where no schedule exists
        //             $data_array['features'][] = [
        //                 "type" => "Feature",
        //                 "geometry" => [
        //                     "type" => "Point",
        //                     "coordinates" => [(float)$partner->longitude, (float)$partner->latitude],
        //                 ],
        //                 "properties" => [
        //                     "category" => $partner->main_category_name,
        //                     "shop_name" => $partner->shop_name,
        //                     "description" => $partner->description,
        //                     "address" => $partner->address,
        //                     "cover_photo" => $partner->cover_photo,
        //                     "id" => $partner->id,
        //                     "google_ratings" => isset($partner->google_ratings) ? $partner->google_ratings : 0,
        //                     "google_total_user_rate" => isset($partner->google_total_user_rate) ? $partner->google_total_user_rate : 0,
        //                     "total_reviews" => isset($partner->total_reviews) ? $partner->total_reviews : 0,
        //                     "average_ratings" => isset($partner->average_ratings) ? $partner->average_ratings : 0,
        //                     "distance" => isset($partner->distance) ? round(($partner->distance / 1000), 2) : 0,
        //                     'profile_link' => url('salon/' . $partner->slug),
        //                     'open_time' => null,
        //                     'close_time' => null,
        //                 ],
        //             ];
        //         }
        //     }

        //     return $data_array;
    // }
    public function getPartnersMapDetailsFromArray($finalCombined)
    {
        $data_array = [
            "type" => "FeatureCollection",
            "features" => [],
        ];

        foreach ($finalCombined as $partner) {
            // Ensure consistent access by casting to array
            $partner = (array) $partner;

            $latitude = $partner['latitude'] ?? null;
            $longitude = $partner['longitude'] ?? null;

            if (!$latitude || !$longitude) {
                continue; // Skip if no coordinates
            }

            // Initialize schedule data
            $schedule_data = null;
            if (isset($partner['user_id'])) {
                $schedule = \App\Models\Schedule::where('user_id', $partner['user_id'])->first();
                if ($schedule) {
                    $schedule_data = json_decode($schedule->json_data);
                }
            }

            // Determine current or next day
            $day = date('l');
            if (request()->desired_date == 'tomorrow') {
                $day = date('l', strtotime('+1 day'));
            }

            $today_shop_schedule = null;
            if ($schedule_data) {
                $sch_collection = collect($schedule_data);
                $today_shop_schedule = $sch_collection->where('day', $day)->first();
            }

            // Handle optional keys
            $slug = $partner['slug'] ?? null;
            $isPublished = $partner['is_published'] ?? 0;

            $profileLink = $slug
                ? ($isPublished == 1
                    ? url('salon/' . $slug)
                    : url('salon-non-partners/' . $slug))
                : '#';

            $properties = [
                "category" => $partner['main_category_name'] ?? ($partner['category_name'] ?? null),
                "shop_name" => $partner['shop_name'] ?? $partner['name'] ?? $partner['username'] ?? null,
                "description" => $partner['description'] ?? null,
                "address" => $partner['address'] ?? null,
                "cover_photo" => $partner['cover_photo'] ?? null,
                "id" => $partner['id'] ?? null,
                "google_ratings" => $partner['google_ratings'] ?? 0,
                "google_total_user_rate" => $partner['google_total_user_rate'] ?? 0,
                "total_reviews" => $partner['total_reviews'] ?? 0,
                "average_ratings" => $partner['average_ratings'] ?? 0,
                "distance" => isset($partner['distance']) ? round(($partner['distance'] / 1000), 2) : 0,
                "profile_link" => $profileLink,
                "open_time" => $today_shop_schedule->open_time ?? null,
                "close_time" => $today_shop_schedule->close_time ?? null,
            ];

            $data_array['features'][] = [
                "type" => "Feature",
                "geometry" => [
                    "type" => "Point",
                    "coordinates" => [(float) $longitude, (float) $latitude],
                ],
                "properties" => $properties,
            ];
        }

        return $data_array;
    }

    // =====================================================================
    public function trackVisit(Request $request)
    {
        $userId = $request->user_id;

        if ($userId && Partner::where('user_id', $userId)->exists()) {
            DB::table('partners')
                ->where('user_id', $userId)
                ->increment('visit_count');
        }

        return response()->json(['status' => 'success']);
    }
    public function trackWhatsAppCount(Request $request)
    {
        $partnerId = $request->input('partner_id');

        DB::table('partners')
            ->where('user_id', $partnerId)
            ->increment('whatsapp_count');

        return response()->json(['success' => true]);
    }
    public function trackCallCount(Request $request)
    {
        $partnerId = $request->input('partner_id');

        DB::table('partners')
            ->where('user_id', $partnerId)
            ->increment('call_count');

        return response()->json(['success' => true]);
    }
    // For NON PARTNER
    public function trackWhatsAppCountNonPartner(Request $request)
    {
        $partnerId = $request->input('partner_id');

        DB::table('seo_non_register_partners')
            ->where('id', $partnerId)
            ->increment('whatsapp_count');

        return response()->json(['success' => true]);
    }
    public function trackCallCountNonPartner(Request $request)
    {
        $partnerId = $request->input('partner_id');

        DB::table('seo_non_register_partners')
            ->where('id', $partnerId)
            ->increment('call_count');

        return response()->json(['success' => true]);
    }

    /*
        public function nonRegisterPartners($request)
        {

            $partners = SeoNonRegisterPartners::select([
                'username',
                'is_verified_partner',
                'id as user_id',
                //DB::raw('NULL as user_id'),
                'cover_photo',
                'shop_name',
                'slug',
                'address',
                'latitude',
                'longitude',
                'google_ratings',
                'google_total_user_rate',
                'main_category_id',
                'main_category_name',
                'minimum_booking_price',
                'service_for',
                DB::raw("(CASE WHEN is_self_service_provider = '1' THEN 'true' ELSE 'false' END) as is_self_service_provider"),
                'total_reviews',
                'average_ratings',
                //DB::raw('1 as seo_partner'),
            ])

            ->when($request->longitude and $request->latitude, function ($query) use ($request) {
                $query->addSelect(DB::raw("(6371000 * acos(
                    cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                    sin(radians($request->latitude)) * sin(radians(latitude))
                )) AS distance"));
                $query->orderBy('distance');

                if(isset($request->min_distance) && isset($request->max_distance)) {
                    $query->having('distance', '>=', ((int)$request->min_distance * 1000));
                    $query->having('distance', '<=', ((int)$request->max_distance * 1000));
                } else {
                    $query->having('distance', '<=', 50000);
                }

            })

                ->when($request->category_id, function ($query, $category_id) {
                    if ($category_id != "all") {
                        $query->where('main_category_id', $category_id);
                    }
                })

                ->when($request->is_self_service_provider, function ($query, $is_self_service_provider) {
                    $query->where('is_self_service_provider', $is_self_service_provider);
                });

            //return $partners->paginate(9); // Paginate the results

            return $partners->limit(1)->get(); // Paginate the results
                //        return $partners->get()->toArray(); // Paginate the results

        }

    */

    public function getLatLongFromOpenAPiUsingCity($cityName)
    {
        try {
            $apiKey = "666c3cc2d692c030766096soi560495";
            $endpoint = "https://geocode.maps.co/search";
            // Make request to the API
            $response = Http::get($endpoint, [
                'q' => $cityName,
                'api_key' => $apiKey,
            ]);

            $data = $response->json();

            if (!empty($data)) {
                //dd($data[0]['lat'],$data[0]['lon'],$data[0]['display_name']);
                return [
                    'latitude' => $data[0]['lat'],
                    'longitude' => $data[0]['lon'],
                    'location' => $data[0]['display_name'],
                ];
            }
        } catch (\Exception $e) {
            // Log the error message for debugging
            // \Log::error('Error fetching coordinates: ' . $e->getMessage());
        }

        return null;
    }

  private function mapCountryCodeToLocale2($countryCode)
{


    switch ($countryCode) {
        case 'de-DE':
            return 'de';
        case 'de-at':
            return 'at';
        case 'de-ch':
            return 'ch';
        case 'nl-NL':
            return 'nl';
        case 'fr-CH':
            return 'fr';
        default:
            return $this->getLanguageFromCountryCode2($countryCode)['code'];

    }
}

private function getLanguageFromCountryCode2($countryCode)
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