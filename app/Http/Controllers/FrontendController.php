<?php

namespace App\Http\Controllers;

use App\Events\NotificationMailSend;
use App\Models\Admin;
use App\Models\Benifit;
use App\Models\Cart;
use App\Models\Category;
use App\Models\NewCategory;
use App\Models\NewSubCategory;
use App\Models\Cities;
use App\Models\Contact;
use App\Models\FAQ;
use App\Models\Language;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PartnerCategory;
use App\Models\Product;
use App\Models\RequestForPartner;
use App\Models\Schedule;
use App\Models\SeoNonRegisterPartners;
use App\Models\ThemeManagement;
use App\Models\Review;
use App\Models\User;
use App\Models\Like;
use App\Models\SeoCategories;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DB, Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Adrianorosa\GeoLocation\GeoLocation;
use Illuminate\Support\Facades\Http;
use App\Rules\ReCaptcha;
use App\Helper;

class FrontendController extends Controller
{

    //index method
    public function index()
    {
        $local = \App::getLocale();
        //dd($local);
        // $language_id = Language::where('code', $local)->first()->id;
        $langu = Language::where('code', $local)->first();
        $language_id = $langu ? $langu->id : 1; // fallback to 1 or default
        
        // dd( $language_id);
        $hero_section = ThemeManagement::where('slug', 'hero-section')->where('language', $language_id)->first();

        $hero_section = json_decode($hero_section->data);
        $app_section = ThemeManagement::where('slug', 'app-section')->where('language', $language_id)->first();
        $app_section = json_decode($app_section->data);

        $partner_section = ThemeManagement::where('slug', 'partner-section')->where('language', $language_id)->first();
        $partner_section = json_decode($partner_section->data);

        $booking_section = ThemeManagement::where('slug', 'booking-section')->where('language', $language_id)->first();
        $booking_section = json_decode($booking_section->data);

        $benifit_section = Benifit::where('language', $language_id)->get();
        $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
        
        /*return view('index_new', compact([
            'hero_section', 'app_section', 'partner_section', 'booking_section', 'benifit_section', 'categories',
        ]));*/
        $language = Language::get();
        $faqs = FAQ::where('type', 'customer')->orderBy('question', 'asc')->get();
       $getSeoData = SeoCategories::select('title_h1', 'introduction', 'title_h2', 'end_long_text', 'keyword', 'meta_description')->first();
        $getSeoCityData = SeoCategories::select('city', 'city_breadcrumb', 'category_id', 'category_name', 'url')->orderBy('city', 'asc')->get();
        // dd($getSeoCityData);
        return view('index', compact([
            'hero_section', 'faqs' , 'language', 'app_section', 'partner_section', 'booking_section', 'benifit_section', 'categories', 'getSeoData', 'getSeoCityData'
        ]));
    }

    function usernameGenerate($shopName) {
        // Generate initial slug
        $slug = Str::slug($shopName, '-');
        $originalSlug = $slug;
        $count = 0;

        // Check if slug exists

        while (Partner::where('slug', $slug)->exists()) {
            // Append a count to the slug
          if($count > 0){
              $slug = $originalSlug."-".$count;
          }else{
              $slug = $originalSlug;
          }
            $count++;
        }

        return $slug;
    }
    // shopView
    public function shop_view( Request $request , $username, $categoryname = null, $cityname = null)
    {
        //dd($username);
        $partnerData = Partner::join('users', 'partners.user_id', '=', 'users.id')
        ->where('partners.slug', $username) // Ensure we're checking the correct partner's slug
        ->where(function ($query) {
            $query->where('users.mobile', 'REGEXP', '^(\\+49)?(15|16|17)[0-9]{7,9}$') // Valid mobile number regex
                  ->orWhere('users.mobile', 'REGEXP', '^0(15|16|17)[0-9]{7,9}$')
                  ->orWhere('users.mobile', 'REGEXP', '^[0-9]{10,12}$'); // Numbers without prefix (10 to 12 digits)
        })
        ->where(function ($query) {
            $query->where('users.mobile', 'NOT REGEXP', '^\+49(2[0-9]{1,4}|3[0-9]{1,4}|4[0-9]{1,4}|5[0-9]{1,4}|6[0-9]{1,4}|7[0-9]{1,4}|8[0-9]{1,4}|9[0-9]{1,4})[0-9]{6,8}$'); // Exclude landline
        })
        ->select('users.mobile', 'partners.user_id') // Select the mobile number and user ID
        ->first();
    

      $partners =  Partner::where('slug', $username);
        //   dd($partners);
      if($partners->count() ==0){
          abort(404);
      }
      if($partners->count() > 1){
          $partner = $partners->first();
       //   Partner::find($partner->id)->update(['slug' => Helper::usernameGenerate($partner->shop_name)]);
      }
      $partner = $partners->first();
       

        if (isset($partner->user_id)) {
            $user = User::with('partner_info', 'address')->where('id', $partner->user_id)->first();
        }

        if (!isset($user)) {
            $user = User::with('partner_info', 'address')->whereHas('partnerInfo', function ($query) use ($username) {
                $query->where('slug', $username);
            })->first();
        }

        //dd($googleRatings,$partner,$user);

        if (empty($user)) {
            abort(404);
        } else {
            //dd($user);
            $lat = $user->partner_info->latitude;

            $lng = $user->partner_info->longitude;

            $nearby_salons = Partner::select(['partners.*', 'users.id', 'users.username'])
                ->join('users', 'users.id', 'partners.user_id')
                ->where('users.id', '!=', $user->id)
                ->where('users.status', 1)
                ->where('partners.isPublished', 1)
                ->where('users.is_verified_partner', 1)
                ->when($lng and $lat, function ($query) use ($lat, $lng) {
                    $query->addSelect(DB::raw("(6371000 * acos(
                        cos(radians($lat)) * cos(radians(latitude)) * cos(radians(longitude) - radians($lng)) +
                        sin(radians($lat)) * sin(radians(latitude))
                    )) AS distance"));

                    $query->orderBy('distance');
                    $query->having('distance', '<=', 50);
                })
                ->limit(10)
            ->get();


            // dd($nearby_salons);
            $parent_categories = Category::where('user_id', $user->id)->where('status', 1)->select('id', 'super_category')->groupBy('super_category')->get();
            $sub_categories = Category::where('user_id',  $user->id)->select('id', 'name', 'super_category')->get();
            $Cat = NewCategory::all();
            $SubCat = NewSubCategory::all()->groupBy('new_category_id');

            $product_categories = Product::where('user_id', $user->id)
        ->where('status', 'active')
        ->select('p_cat', 'sub_cat')
        ->distinct()
        ->get();

            // if (count($parent_categories) > 0) {
            //     $sub_categories = Category::where('user_id', $user->id)->where('status', 1)->where('parent_id', $parent_categories->first()->id)->orderBy('order_sub', 'asc')->get();
            // } else {
            //     $sub_categories = [];
            // }
            $selected_parent_category = $request->input('parent_category'); // Get the selected parent category from the request
            if ($selected_parent_category) {
                $sub_categories = Category::where('user_id', $user->id)
                    ->where('status', 1)
                    ->where('super_category', $selected_parent_category)
                    ->get();
            } else {
                $sub_categories = Category::where('user_id', $user->id)
                    ->where('status', 1)
                    ->get(); // All subcategories if no parent category is selected
            }
            $schedule_data = Schedule::where('user_id', $user->id)->first();

            if (empty($schedule_data)) {
                $schedule_data = $this->createSchedule($user->id);
            } else {
                $schedule_data = json_decode($schedule_data->json_data);
            }

            $today                = date('l', strtotime(Carbon::today()));

            $sch_collection       = collect($schedule_data); //create new collection

            $today_shop_schedule  = $sch_collection->where('day', $today)->first();

            //check if cart exist for another salon
            $required_clear_cart  = false;

            if (session()->has('partner_user_id')) {
                $partner_user_id = session()->get('partner_user_id');
                if ($user->id != $partner_user_id) {
                    $required_clear_cart = true;
                }
            } else if (Auth::check() && Cart::where('user_id', Auth::user()->id)->exists()) {
                $partner_user_id = Cart::where('user_id', Auth::user()->id)->first()->partner_id;
                if ($user->id != $partner_user_id) {
                    $required_clear_cart = true;
                }
            }
            // dd(Auth::user());
            $favourite = Like::where('liker_id', Auth::user()->id ?? null)->where('partner_id', $user->id)->first();
                // dd(session()->all());
                $searchCategory = null;
                $cat_id = null;
                $getSeoData = null;
                $getSeoCityData = null;
        
                // Kategorie- und Stadt-SEO-Daten abrufen
                if ($categoryname !== null && $categoryname !== "all") {
                    $searchCategory = ($categoryname == "mobiler-friseur" || $categoryname == "Mobiler Friseur") ? "Mobiler Friseur" : Str::ucfirst($categoryname);
                    $partner_category = PartnerCategory::where('name', $searchCategory)->first();
        
                    if ($partner_category) {
                        $cat_id = $partner_category->id;
                    }
                }
                $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
                // dd($categories);
                
                return view('shop_view', [
                    'product_categories' => $product_categories,
                    'Cat' => $Cat,
                    'SubCat' => $SubCat,
                    'categories' => $categories,
                    'partner' => $partner,
                    'searchCategory' => $searchCategory ?? null,
                    'categoryname' => $categoryname ?? null,
                    'cityname' => $cityname ?? null,
                    'cat_id' => $cat_id ?? null,
                    'username' => $username,
                    'selected_parent_category' => $selected_parent_category,
                    'partnerData' => $partnerData,
                    'user' => $user,
                    'nearby_salons' => $nearby_salons,
                    'parent_categories' => $parent_categories,
                    'sub_categories' => $sub_categories,
                    'schedule_data' => $schedule_data,
                    'required_clear_cart' => $required_clear_cart,
                    'today_shop_schedule' => $today_shop_schedule,
                    'favourite' => $favourite
                ]);
                
        }
    }
    // public function shop_view( Request $request , $username, $categoryname = null, $cityname = null)
    // {
    //     //dd($username);
    //     $partnerData = Partner::join('users', 'partners.user_id', '=', 'users.id')
    //     ->where('partners.slug', $username) // Ensure we're checking the correct partner's slug
    //     ->where(function ($query) {
    //         $query->where('users.mobile', 'REGEXP', '^(\\+49)?(15|16|17)[0-9]{7,9}$') // Valid mobile number regex
    //               ->orWhere('users.mobile', 'REGEXP', '^0(15|16|17)[0-9]{7,9}$')
    //               ->orWhere('users.mobile', 'REGEXP', '^[0-9]{10,12}$'); // Numbers without prefix (10 to 12 digits)
    //     })
    //     ->where(function ($query) {
    //         $query->where('users.mobile', 'NOT REGEXP', '^\+49(2[0-9]{1,4}|3[0-9]{1,4}|4[0-9]{1,4}|5[0-9]{1,4}|6[0-9]{1,4}|7[0-9]{1,4}|8[0-9]{1,4}|9[0-9]{1,4})[0-9]{6,8}$'); // Exclude landline
    //     })
    //     ->select('users.mobile', 'partners.user_id') // Select the mobile number and user ID
    //     ->first();
    

    //   $partners =  Partner::where('slug', $username);
    //     //   dd($partners);
    //   if($partners->count() ==0){
    //       abort(404);
    //   }
    //   if($partners->count() > 1){
    //       $partner = $partners->first();
    //    //   Partner::find($partner->id)->update(['slug' => Helper::usernameGenerate($partner->shop_name)]);
    //   }
    //   $partner = $partners->first();
       

    //     if (isset($partner->user_id)) {
    //         $user = User::with('partner_info', 'address')->where('id', $partner->user_id)->first();
    //     }

    //     if (!isset($user)) {
    //         $user = User::with('partner_info', 'address')->whereHas('partnerInfo', function ($query) use ($username) {
    //             $query->where('slug', $username);
    //         })->first();
    //     }

    //     //dd($googleRatings,$partner,$user);

    //     if (empty($user)) {
    //         abort(404);
    //     } else {
    //         //dd($user);
    //         $lat = $user->partner_info->latitude;

    //         $lng = $user->partner_info->longitude;

    //         $nearby_salons = Partner::select(['partners.*', 'users.id', 'users.username'])
    //             ->join('users', 'users.id', 'partners.user_id')
    //             ->where('users.id', '!=', $user->id)
    //             ->where('users.status', 1)
    //             ->where('partners.isPublished', 1)
    //             ->where('users.is_verified_partner', 1)
    //             ->when($lng and $lat, function ($query) use ($lat, $lng) {
    //                 $query->addSelect(DB::raw("(6371000 * acos(
    //                     cos(radians($lat)) * cos(radians(latitude)) * cos(radians(longitude) - radians($lng)) +
    //                     sin(radians($lat)) * sin(radians(latitude))
    //                 )) AS distance"));

    //                 $query->orderBy('distance');
    //                 $query->having('distance', '<=', 50);
    //             })
    //             ->limit(4)
    //         ->get();
    //         $parent_categories = Category::where('user_id', $user->id)->where('status', 1)->select('id', 'super_category')->groupBy('super_category')->get();
    //         $sub_categories = Category::where('user_id',  $user->id)->select('id', 'name', 'super_category')->get();
    //         $Cat = NewCategory::all();
    //         $SubCat = NewSubCategory::all()->groupBy('new_category_id');

    //         $parent_cats = Product::where('user_id', $user->id)
    //         ->whereNotNull('p_cat')
    //         ->where('status', 'active')
    //         ->groupBy('p_cat')
    //         ->pluck('p_cat');

    //         $sub_cats = Product::where('user_id', $user->id)
    //         ->whereNotNull('sub_cat')
    //         ->where('status', 'active')
    //         ->select('sub_cat') // Include parent category for grouping
    //         ->distinct() // Ensure distinct subcategories
    //         ->get()
    //         ->groupBy('p_cat');// Group subcategories by parent category
    //             // dd($sub_cats);

    //         // if (count($parent_categories) > 0) {
    //         //     $sub_categories = Category::where('user_id', $user->id)->where('status', 1)->where('parent_id', $parent_categories->first()->id)->orderBy('order_sub', 'asc')->get();
    //         // } else {
    //         //     $sub_categories = [];
    //         // }
    //         $selected_parent_category = $request->input('parent_category'); // Get the selected parent category from the request
    //         if ($selected_parent_category) {
    //             $sub_categories = Category::where('user_id', $user->id)
    //                 ->where('status', 1)
    //                 ->where('super_category', $selected_parent_category)
    //                 ->get();
    //         } else {
    //             $sub_categories = Category::where('user_id', $user->id)
    //                 ->where('status', 1)
    //                 ->get(); // All subcategories if no parent category is selected
    //         }
    //         $schedule_data = Schedule::where('user_id', $user->id)->first();

    //         if (empty($schedule_data)) {
    //             $schedule_data = $this->createSchedule($user->id);
    //         } else {
    //             $schedule_data = json_decode($schedule_data->json_data);
    //         }

    //         $today                = date('l', strtotime(Carbon::today()));

    //         $sch_collection       = collect($schedule_data); //create new collection

    //         $today_shop_schedule  = $sch_collection->where('day', $today)->first();

    //         //check if cart exist for another salon
    //         $required_clear_cart  = false;

    //         if (session()->has('partner_user_id')) {
    //             $partner_user_id = session()->get('partner_user_id');
    //             if ($user->id != $partner_user_id) {
    //                 $required_clear_cart = true;
    //             }
    //         } else if (Auth::check() && Cart::where('user_id', Auth::user()->id)->exists()) {
    //             $partner_user_id = Cart::where('user_id', Auth::user()->id)->first()->partner_id;
    //             if ($user->id != $partner_user_id) {
    //                 $required_clear_cart = true;
    //             }
    //         }
    //         // dd(Auth::user());
    //         $favourite = Like::where('liker_id', Auth::user()->id ?? null)->where('partner_id', $user->id)->first();
    //             // dd(session()->all());
    //             $searchCategory = null;
    //             $cat_id = null;
    //             $getSeoData = null;
    //             $getSeoCityData = null;
        
    //             // Kategorie- und Stadt-SEO-Daten abrufen
    //             if ($categoryname !== null && $categoryname !== "all") {
    //                 $searchCategory = ($categoryname == "mobiler-friseur" || $categoryname == "Mobiler Friseur") ? "Mobiler Friseur" : Str::ucfirst($categoryname);
    //                 $partner_category = PartnerCategory::where('name', $searchCategory)->first();
        
    //                 if ($partner_category) {
    //                     $cat_id = $partner_category->id;
    //                 }
    //             }
    //             $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
    //             // dd($categories);
                
    //             return view('shop_view', [
    //                 'parent_cats' => $parent_cats,
    //                 'sub_cats' => $sub_cats,
    //                 'Cat' => $Cat,
    //                 'SubCat' => $SubCat,
    //                 'categories' => $categories,
    //                 'partner' => $partner,
    //                 'searchCategory' => $searchCategory ?? null,
    //                 'categoryname' => $categoryname ?? null,
    //                 'cityname' => $cityname ?? null,
    //                 'cat_id' => $cat_id ?? null,
    //                 'username' => $username,
    //                 'selected_parent_category' => $selected_parent_category,
    //                 'partnerData' => $partnerData,
    //                 'user' => $user,
    //                 'nearby_salons' => $nearby_salons,
    //                 'parent_categories' => $parent_categories,
    //                 'sub_categories' => $sub_categories,
    //                 'schedule_data' => $schedule_data,
    //                 'required_clear_cart' => $required_clear_cart,
    //                 'today_shop_schedule' => $today_shop_schedule,
    //                 'favourite' => $favourite
    //             ]);
                
    //     }
    // }
    public function filterServices(Request $request, $username)
    {
        $subcategoryName = $request->input('subcategory');

        $user = User::whereHas('partner_info', function ($query) use ($username) {
            $query->where('slug', $username);
        })->firstOrFail();

        $services = Service::where('user_id', $user->id)
            ->where('subcategory', $subcategoryName)
            ->get();

        return response()->json(['services' => $services]);
    }

    public function non_register_shop_view(Request $request, $username, $categoryname = null, $cityname = null)
    {
        // // Partner-Daten abrufen
        // $partner = SeoNonRegisterPartners::where('slug', $username)->first();

        // // Agar latitude & longitude NULL hain, to OpenAPI se fetch karo
        // if ($partner && isset($partner->address) && is_null($partner->latitude) && is_null($partner->longitude)) {
        //     $getRes = $this->getLatLongFromOpenAPiUsingAddress($partner->address);
        //     if ($getRes && isset($getRes['latitude']) && isset($getRes['longitude'])) {
        //         $partner->latitude = $getRes['latitude'];
        //         $partner->longitude = $getRes['longitude'];
        //         $partner->save();
        //     }
        // }

        // // Nearby Partners ko fetch karna
        // $nearbyPartners = collect();
        // if ($partner && $partner->latitude && $partner->longitude) {
        //     $nearbyPartners = DB::table('seo_non_register_partners')
        //         ->select('seo_non_register_partners.*', DB::raw("
        //             (6371 * acos(
        //                 cos(radians(?)) * cos(radians(latitude)) * 
        //                 cos(radians(longitude) - radians(?)) + 
        //                 sin(radians(?)) * sin(radians(latitude))
        //             )) AS distance
        //         "))
        //         ->whereNotNull('latitude')
        //         ->whereNotNull('longitude')
        //         ->where('id', '!=', $partner->id)
        //         ->groupBy('username', 'address', 'latitude', 'longitude')
        //         ->orderBy('distance')
        //         ->limit(6)
        //         ->addBinding([$partner->latitude, $partner->longitude, $partner->latitude], 'select')
        //         ->get()
        //         ->map(function ($nearbyPartner) {
        //             // Random image assign karna
        //             $images = [
        //                 asset('/frontend/PartnersPage/image.png'),
        //                 asset('/frontend/PartnersPage/image2.png'),
        //                 asset('/frontend/PartnersPage/image3.png')
        //             ];
        //             $nearbyPartner->random_image = $images[array_rand($images)];
        //             return $nearbyPartner;
        //         });
        // }
        // 1. Fetch partner
$partner = SeoNonRegisterPartners::where('slug', $username)->first();

// 2. Get category info early
$searchCategory = null;
$cat_id = null;

if ($categoryname !== null && $categoryname !== "all") {
    $searchCategory = ($categoryname == "mobiler-friseur" || $categoryname == "Mobiler Friseur") ? "Mobiler Friseur" : Str::ucfirst($categoryname);
    $partner_category = PartnerCategory::where('name', $searchCategory)->first();
    if ($partner_category) {
        $cat_id = $partner_category->id;
    }
}

// 3. Get lat/long if missing
if ($partner && isset($partner->address) && is_null($partner->latitude) && is_null($partner->longitude)) {
    $getRes = $this->getLatLongFromOpenAPiUsingAddress($partner->address);
    if ($getRes && isset($getRes['latitude']) && isset($getRes['longitude'])) {
        $partner->latitude = $getRes['latitude'];
        $partner->longitude = $getRes['longitude'];
        $partner->save();
    }
}

// 4. Fetch nearby partners with same category
$nearbyPartners = collect();
if ($partner && $partner->latitude && $partner->longitude) {
    $nearbyPartners = DB::table('seo_non_register_partners')
        ->select('seo_non_register_partners.*', DB::raw("
            (6371 * acos(
                cos(radians(?)) * cos(radians(latitude)) * 
                cos(radians(longitude) - radians(?)) + 
                sin(radians(?)) * sin(radians(latitude))
            )) AS distance
        "))
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->where('id', '!=', $partner->id)
        ->when($cat_id, function ($query) use ($cat_id) {
            $query->where('category_id', $cat_id);
        })
        ->groupBy('username', 'address', 'latitude', 'longitude')
        ->orderBy('distance')
        ->limit(6)
        ->addBinding([$partner->latitude, $partner->longitude, $partner->latitude], 'select')
        ->get()
        ->map(function ($nearbyPartner) {
            $images = [
                asset('/frontend/PartnersPage/image.png'),
                asset('/frontend/PartnersPage/image2.png'),
                asset('/frontend/PartnersPage/image3.png')
            ];
            $nearbyPartner->random_image = $images[array_rand($images)];
            return $nearbyPartner;
        });
}


        // City aur Title set karna
        $city = $partner ? $partner->city : 'Default City';
        $title = $partner ? "{$partner->username} in $city - FineMe" : 'Default Title';

        $searchCategory = null;
        $cat_id = null;

        // Category ko handle karna
        if ($categoryname !== null && $categoryname !== "all") {
            $searchCategory = ($categoryname == "mobiler-friseur" || $categoryname == "Mobiler Friseur") ? "Mobiler Friseur" : Str::ucfirst($categoryname);
            $partner_category = PartnerCategory::where('name', $searchCategory)->first();
            if ($partner_category) {
                $cat_id = $partner_category->id;
            }
        }

        // Categories fetch karna
        $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();

        // Meta description set karna
        $meta_description = "Auf der Suche nach einem $title? Hier sind Sie richtig! Flexible Terminbuchung, transparente Preise & Leistungen.";

        return view('non_register_shop_view', [
            'categories' => $categories,
            'partner' => $partner,
            'title' => $title,
            'meta_description' => $meta_description,
            'searchCategory' => $searchCategory ?? null,
            'categoryname' => $categoryname ?? null,
            'cityname' => $cityname ?? null,
            'cat_id' => $cat_id ?? null,
            'nearbyPartners' => $nearbyPartners, // Updated variable
        ]);
    }

    // public function non_register_shop_view($username )
        // {
        //     // dd($username);
        //     $partner = SeoNonRegisterPartners::where('slug', $username)->first();

        //     if ($partner && isset($partner->address) && $partner->address != null && $partner->latitude == null && $partner->longitude == null) {
        //         if ((!isset($partner->latitude) || $partner->latitude == null) || (!isset($partner->longitude) || $partner->latitude == null)) {
        //             $getRes = $this->getLatLongFromOpenAPiUsingAddress($partner->address);
        //             if ($getRes && isset($getRes['latitude']) && isset($getRes['longitude'])) {
        //                 $partner->latitude = $getRes['latitude'];
        //                 $partner->longitude = $getRes['longitude'];
        //                 $partner->save();
        //             }
        //         }
        //     }
        //     // Define the dynamic title
        //     $city = $partner ? "{$partner->city}" : 'Default City';

        //     $title = $partner ? "{$partner->username} in  $city - FineMe" : 'Default Title';
        //     // dd($city);

        //     $meta_description = "Auf der Suche nach einem $title ? Hier sind Sie richtig! Flexible Terminbuchung Transparente Preise & Leistungen";
        //     // $meta_description = " Looking for a mobile hairdresser in Munich? You've come to the right place! ✓ Flexible appointment booking ✓ Transparent prices & services ";
        //     return view('non_register_shop_view', compact('partner', 'title' , 'meta_description'));
    // }

    public function getLatLongFromOpenAPiUsingAddress($address)
    {
        try {
            $apiKey = "666c3cc2d692c030766096soi560495";
            $endpoint = "https://geocode.maps.co/search";
            // Make request to the API
            $response = Http::get($endpoint, [
                'q' => $address,
                'api_key' => $apiKey,
            ]);

            $data = $response->json();

            if (!empty($data)) {
                //dd($data[0]['lat'],$data[0]['lon'],$data[0]['display_name']);
                return [
                    'latitude' => $data[0]['lat'],
                    'longitude' => $data[0]['lon'],
                    //'location' => $data[0]['display_name'],
                ];
            }
        } catch (\Exception $e) {
            // Log the error message for debugging
            \Log::error('Error fetching coordinates: ' . $e->getMessage());
        }

        return null;
    }

    //create schedule if no schedule found
    protected function createSchedule($user_id)
    {
        $schedule_data = '[{"day":"Monday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Tuesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Wednesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Thursday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Friday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Saturday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Sunday","open_time":0,"close_time":"22:00","closed":0}]';
        $sch = new Schedule();
        $sch->user_id = $user_id;
        $sch->json_data = $schedule_data;
        $sch->created_at = Carbon::now();
        $sch->save();

        return json_decode($sch->json_data);
    }

    // public function getPartnerServicesAjax(Request $request)
    // {
    //     $items = Product::where('user_id', $request->user_id)
    //         ->where('status', 'active')
    //         ->when($request->parent_cat_id != 'all', function ($query) use ($request) {
    //             $query->where('p_cat', $request->parent_cat_id);
    //         })
    //         ->when($request->category_id != 'all', function ($query) use ($request) {
    //             $query->where('sub_cat', $request->category_id);
    //         })
    //         ->paginate($request->per_page);

    //     if (Auth::user()) {
    //         if (Cart::where('user_id', Auth::user()->id)->exists()) {
    //             $cart = Cart::where('user_id', Auth::user()->id)->first();
    //             $cart_items = json_decode($cart->cart_items);
    //             $partner_user_id = $cart->partner_id;

    //             $cart_item_ids = [];
    //             if (count($cart_items) > 0) {
    //                 foreach ($cart_items as $cart_item) {
    //                     $cart_item_ids[] = $cart_item->product_id;
    //                 }
    //             }
    //         } else {
    //             $cart_item_ids = [];
    //         }
    //     } else { //if not login
    //         if (session()->has('cart_items')) {
    //             $partner_user_id = session()->get('partner_user_id');
    //             $cart_items = session()->get('cart_items');
    //             $cart_items = json_decode($cart_items);

    //             $cart_item_ids = [];
    //             if (count($cart_items) > 0) {
    //                 foreach ($cart_items as $cart_item) {
    //                     $cart_item_ids[] = $cart_item->product_id;
    //                 }
    //             }
    //         } else {
    //             $cart_item_ids = [];
    //         }
    //     }

    //     $view = view('includes.shop-service-item-single', [
    //         'items' => $items,
    //         'cart_item_ids' => $cart_item_ids,
    //     ])->render();

    //     return response([
    //         'html' => $view,
    //         'total' => $items->total(),
    //         'total_page' => $items->lastPage(),
    //     ]);
    // }

    public function getPartnerServicesAjax(Request $request)
    {
        
        $items = Product::where('user_id', $request->user_id)
        ->where('status', 'active')
        ->when($request->p_cat != 'all', function ($query) use ($request) {
            // For new partners using p_cat (name) with partial matching
            $query->where('p_cat', 'like', '%' . $request->p_cat . '%');
        })
        ->when($request->sub_cat != 'all', function ($query) use ($request) {
            // For new partners using sub_cat (name) with partial matching
            $query->where('sub_cat', 'like', '%' . $request->sub_cat . '%');
        })
        ->when($request->parent_cat_id != null, function ($query) use ($request) {
            // For old partners using parent_cat_id (exact match, since it's an ID)
            $query->where('parent_cat_id', $request->parent_cat_id);
        })
        ->when($request->category_id != null, function ($query) use ($request) {
            // For old partners using category_id (exact match, since it's an ID)
            $query->where('category_id', $request->category_id);
        })
        ->paginate($request->per_page);
    
        // Log fetched items in JSON format
        // Log::info('Fetched Items: ' . json_encode($items->toArray(), JSON_PRETTY_PRINT));

        // Load cart items if the user is logged in or from the session
        $cart_item_ids = [];
        $cart_items = [];

        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
            $cart_items = $cart ? json_decode($cart->cart_items, true) : [];
        } elseif (session()->has('cart_items')) {
            $cart_items = json_decode(session('cart_items'), true);
        }

        // Log cart items in JSON format
        // Log::info('Cart Items Retrieved: ' . json_encode($cart_items, JSON_PRETTY_PRINT));

        foreach ($cart_items as $cart_item) {
            $cart_item_ids[] = $cart_item['product_id'];
        }

        // Render the view for the services
        $view = view('includes.shop-service-item-single', [
            'items' => $items,
            'cart_item_ids' => $cart_item_ids,
        ])->render();

        // Log view rendering details in JSON format
        // Log::info('View Rendered: ', [
        //     'total_items' => $items->total(),
        //     'total_pages' => $items->lastPage(),
        //     'html_length' => strlen($view)
        // ]);

        // Return the response with HTML and pagination details
        return response([
            'html' => $view,
            'total' => $items->total(),
            'total_page' => $items->lastPage(),
        ]);
    }
    public function getPartnerServicesAjaxForProfile(Request $request)
    {
        $items = Product::where('user_id', $request->user_id)
        ->where('status', 'active')
        ->when($request->p_cat != 'all', function ($query) use ($request) {
            // For new partners using p_cat (name) with partial matching
            $query->where('p_cat', 'like', '%' . $request->p_cat . '%');
        })
        ->when($request->sub_cat != 'all', function ($query) use ($request) {
            // For new partners using sub_cat (name) with partial matching
            $query->where('sub_cat', 'like', '%' . $request->sub_cat . '%');
        })
        ->when($request->parent_cat_id != null, function ($query) use ($request) {
            // For old partners using parent_cat_id (exact match, since it's an ID)
            $query->where('parent_cat_id', $request->parent_cat_id);
        })
        ->when($request->category_id != null, function ($query) use ($request) {
            // For old partners using category_id (exact match, since it's an ID)
            $query->where('category_id', $request->category_id);
        })
        ->paginate($request->per_page);
    
        // Log fetched items in JSON format
        // Log::info('Fetched Items: ' . json_encode($items->toArray(), JSON_PRETTY_PRINT));

        // Load cart items if the user is logged in or from the session
        $cart_item_ids = [];
        $cart_items = [];

        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
            $cart_items = $cart ? json_decode($cart->cart_items, true) : [];
        } elseif (session()->has('cart_items')) {
            $cart_items = json_decode(session('cart_items'), true);
        }

        // Log cart items in JSON format
        // Log::info('Cart Items Retrieved: ' . json_encode($cart_items, JSON_PRETTY_PRINT));

        foreach ($cart_items as $cart_item) {
            $cart_item_ids[] = $cart_item['product_id'];
        }

        // Render the view for the services
        $view = view('includes.shop-service-item-single-profile', [
            'items' => $items,
            'cart_item_ids' => $cart_item_ids,
        ])->render();

        // Log view rendering details in JSON format
        // Log::info('View Rendered: ', [
        //     'total_items' => $items->total(),
        //     'total_pages' => $items->lastPage(),
        //     'html_length' => strlen($view)
        // ]);

        // Return the response with HTML and pagination details
        return response([
            'html' => $view,
            'total' => $items->total(),
            'total_page' => $items->lastPage(),
        ]);
    }

    //getSubCategory
    public function getSubCategory($parent_id)
    {
        
        if (isset($parent_id) && $parent_id != 'undefined') {

            $sub_cats = Category::where('name', $parent_id)->where('status', 1)->orderBy('order_sub', 'asc')->get();
        } else {
            $sub_cats = [];
        }
        return response()->json($sub_cats);
    }


   
    // public function getPartnerServicesAjax(Request $request)
    // {
    //     // Log initial request data
    //     Log::info('getPartnerServicesAjax Request', [
    //         'user_id' => $request->user_id,
    //         'parent_cat_id' => $request->parent_cat_id,
    //         'category_id' => $request->category_id,
    //         'per_page' => $request->per_page
    //     ]);
    
    //     // Retrieve products based on user and category filters
    //     $items = Product::where('user_id', $request->user_id)
    //         ->where('status', 'active')
    //         ->when($request->parent_cat_id != 'all', function ($query) use ($request) {
    //             $query->where('p_cat', $request->parent_cat_id);
    //         })
    //         ->when($request->category_id != 'all', function ($query) use ($request) {
    //             $query->where('sub_cat', $request->category_id);
    //         })
    //         ->paginate($request->per_page);
    
    //     Log::info('Fetched Items', ['items' => $items->toArray()]);
    
    //     // Load cart items if the user is logged in or from the session
    //     $cart_item_ids = [];
    //     $cart_items = [];
    
    //     if (Auth::check()) {
    //         $cart = Cart::where('user_id', Auth::id())->first();
    //         $cart_items = $cart ? json_decode($cart->cart_items, true) : [];
    //     } elseif (session()->has('cart_items')) {
    //         $cart_items = json_decode(session('cart_items'), true);
    //     }
    
    //     Log::info('Cart Items Retrieved', ['cart_items' => $cart_items]);
    
    //     foreach ($cart_items as $cart_item) {
    //         $cart_item_ids[] = $cart_item['product_id'];
    //     }
    
    //     // Render the view for the services
    //     $view = view('includes.shop-service-item-single', [
    //         'items' => $items,
    //         'cart_item_ids' => $cart_item_ids,
    //     ])->render();
    
    //     Log::info('View Rendered', [
    //         'total_items' => $items->total(),
    //         'total_pages' => $items->lastPage(),
    //         'html_length' => strlen($view)
    //     ]);
    
    //     // Return the response with HTML and pagination details
    //     return response([
    //         'html' => $view,
    //         'total' => $items->total(),
    //         'total_page' => $items->lastPage(),
    //     ]);
    // }
    



    public function getPartnerServicesCartAjax(Request $request)
    {

        $items = Product::where('user_id', $request->user_id)
            ->where('status', 'active')
            ->when($request->parent_cat_id != 'all', function ($query) use ($request) {
                $query->where('parent_cat_id', $request->parent_cat_id);
            })
            ->when($request->category_id != 'all', function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->name != '', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->paginate($request->per_page);

        if (Auth::user()) {
            if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart = Cart::where('user_id', Auth::user()->id)->first();
                $cart_items = json_decode($cart->cart_items);
                $partner_user_id = $cart->partner_id;

                $cart_item_ids = [];
                if (count($cart_items) > 0) {
                    foreach ($cart_items as $cart_item) {
                        $cart_item_ids[] = $cart_item->product_id;
                    }
                }
            } else {
                $cart_item_ids = [];
            }
        } else { //if not login
            if (session()->has('cart_items')) {
                $partner_user_id = session()->get('partner_user_id');
                $cart_items = session()->get('cart_items');
                $cart_items = json_decode($cart_items);

                $cart_item_ids = [];
                if (count($cart_items) > 0) {
                    foreach ($cart_items as $cart_item) {
                        $cart_item_ids[] = $cart_item->product_id;
                    }
                }
            } else {
                $cart_item_ids = [];
            }
        }

        $view = view('partner.manual-booking.items', [
            'items' => $items,
            'cart_item_ids' => $cart_item_ids,
        ])->render();

        return response([
            'html' => $view,
            'total' => $items->total(),
            'total_page' => $items->lastPage(),
        ]);
    }


    //getReviewByAjax
    // public function getReviewByAjax(Request $request)
    // {

    //     $reviews = Review::where('partner_id', $request->user_id)->where('type', 'customer')->orderBy('star', 'desc')->paginate(4);

    //     $view = view('includes.review-item-single', [
    //         'reviews' => $reviews
    //     ])->render();

    //     return response([
    //         'html' => $view,
    //         'total' => $reviews->total(),
    //         'total_page' => $reviews->lastPage(),
    //     ]);
    // }

    public function getReviewByAjax(Request $request)
{
    // Fetch reviews for the partner
    $reviews = Review::where('partner_id', $request->user_id)
        ->where('type', 'customer')
        ->orderBy('star', 'desc')
        ->paginate(4);

    // Fetch partner data
    $partner = Partner::select('google_ratings', 'google_total_user_rate', 'google_company_name', 'google_company_address')
        ->where('user_id', $request->user_id)
        ->first();

    // Fetch user data
    $user = User::with('partner_info', 'address')->where('id', $request->user_id)->first();

    // Render the view with reviews and partner data
    $view = view('includes.review-item-single', [
        'reviews' => $reviews,
        'user' => $user,
        'partner' => $partner
    ])->render();

    return response([
        'html' => $view,
        'total' => $reviews->total(),
        'total_page' => $reviews->lastPage(),
    ]);
}


    public function request_for_partner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required'],
            //            'description' => ['required'],
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        } else {

            $data = RequestForPartner::create($request->all());

            if ($data) {

                return response()->json([
                    'success' => true,
                    'message' => __('Data save successfully'),
                ], 200);
            } else {

                return response()->json([
                    'success' => false,
                    'message' => __('Something is wrong'),
                ], 200);
            }
        }
    }

    public function request_for_seo_data(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => ['required'],
            'cityname' => ['required'],
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        } else {

            $getSeoData = [];

            if (isset($request->cityname) && $request->cityname != null && isset($request->category_id) && $request->category_id != null) {

                $cat_id         = $request->category_id;
                $cityname       = strtolower($request->cityname);
                $citydata       = Cities::where('name', $cityname)->orWhere('city_breadcrumb', $request->cityname)->first();
                if (isset($cat_id) && isset($citydata) && isset($citydata->id)) {
                    $getSeoData = SeoCategories::select('title_h1', 'introduction', 'title_h2', 'end_long_text', 'keyword', 'meta_description')->where('category_id', $cat_id)->where('city_id', $citydata->id)->first();
                }
            }

            if ($getSeoData && $getSeoData != null) {

                return response(['success' => true, 'seodata' => json_encode($getSeoData)]);
            } else {

                return response([
                    'success' => false,
                    'seodata' => null,
                    'message' => __('Something is wrong'),
                ]);
            }
        }
    }

    // /getPartnerServicesDetailsAjax
    public function getPartnerServicesDetailsAjax($item_id)
    {

        $item = Product::find($item_id);

        $view = view('includes.service-details-modal', [
            'item' => $item,
        ])->render();

        return response([
            'html' => $view,
        ]);
    }
    public function getPartnerServicesDetailsAjaxProfile($item_id)
    {

        $item = Product::find($item_id);

        $view = view('includes.service-details-modal-profile', [
            'item' => $item,
        ])->render();

        return response([
            'html' => $view,
        ]);
    }
    //profile
    public function profile($username)
    {

        $customer = User::where('username', $username)->with('address')->first();

        if (empty($customer)) {
            abort(404);
        }

        return view('profile', compact('customer'));
    }


    /* //search
    public function search_old(Request $request,$categoryname=null,$cityname=null)
    {
        $getSeoData = null;
        $cat_id     = null;
        if ($categoryname !== null && $categoryname !== "all") {

            if($categoryname == "friseure" || $categoryname == "mobiler-friseur" || $categoryname == "mobiler friseur"){
                $searchCategory     =   "Friseure";
            } else {
                $searchCategory     =   Str::ucfirst($categoryname);
            }

            $partner_category   =   PartnerCategory::where('name', $searchCategory)->first();
           // dd($searchCategory, $partner_category);
            if (isset($partner_category) && $cityname !== null) {
                $cat_id     = $partner_category->id;
                $getSeoData = SeoCategories::where('category_id', $partner_category->id)->where('city', $cityname)->first();
                //dd($getSeoData);
            } else {

                $column     = 'category_name';
                $getSeoData = SeoCategories::where($column,'LIKE', $searchCategory)->first();
            }

        } elseif ($cityname !== null) {
            $getSeoData = SeoCategories::where('city', 'LIKE', $cityname)->first();
        }

        $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();

        //return view('search', compact('request','categories','getSeoData','cityname','categoryname','cat_id'));
        return view('search-new', compact('request','categories','getSeoData','cityname','categoryname','cat_id'));

    }

   */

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

    public function getCoordinatesByCity($cityName)
    {
        // Google Maps Geocoding API endpoint
        $apiKey     =   getOption('GOOGLE_MAP_API_KEY');

        $endpoint   =   "https://maps.googleapis.com/maps/api/geocode/json";

        // Make request to the API
        $response = Http::get($endpoint, [
            'address' => $cityName,
            'key' => $apiKey,
        ]);

        // Check if request was successful
        if ($response->successful()) {
            // Extract latitude and longitude from the first result
            $data = $response->json();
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



    public function partner_search_new(Request $request, $categoryname = null, $cityname = null)
    {

        $http   = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
        $domain = $_SERVER['SERVER_NAME'];
        $url    =  "$http" . "$domain";
        //dd($request->ip());
        if ($url == "http://localhost:8000" || $url == "http://127.0.0.1" || $url == "http://127.0.0.1:8000") {
            //            $request->validate([
            //                'g-recaptcha-response' => ['required', new ReCaptcha],
            //            ]);
            //Do notting
            $ip = "45.249.9.124";
            $lat = 31.5084879;
            $long = 74.3225939;
            $loc = "Lahore, Pakistan";
        } else {
            $request->validate([
                'g-recaptcha-response' => ['required', new ReCaptcha],
            ]);
        }

        $lat = "";
        if (isset($request->latitude) && $request->latitude != null) {
            $lat = $request->latitude;
        }

        $long       =   "";
        if (isset($request->longitude) && $request->longitude != null) {
            $long   =   $request->longitude;
        }

        $loc        =   "";
        if (isset($request->location) && $request->location != null) {
            $loc    =   $request->location;
        }

        if ($categoryname != 'all') {
            $partner_main_category       =   PartnerCategory::where('cat_slug', $categoryname)->first();
            if (!$partner_main_category) {
                return abort(404);
            }
        }

        if ((!isset($lat) || $lat == null) && (!isset($long) || $long == null)) {
            if (isset($cityname) && $cityname != null) {
                $getLatLong = $this->getCoordinatesByCity($cityname);

                if (isset($getLatLong) && isset($getLatLong['latitude']) && isset($getLatLong['longitude'])) {
                    $lat = $getLatLong['latitude'];
                    $long = $getLatLong['longitude'];
                }
            }

            if ((!isset($lat) || $lat == null) && (!isset($long) || $long == null)) {
                if ($request->ip() && $request->ip() != null && $request->ip() != "127.0.0.1") {
                    $res = $this->get_client_ip($request->ip());
                } else {
                    $res = $this->get_client_ip($request->ip());
                }

                $host = request()->getHost();

                if ($res && ($host != "127.0.0.1" || $host != "localhost")) {
                    if (isset($res) && isset($res['lat']) && isset($res['long']) && isset($res['loc'])) {
                        $lat = $res['lat'];
                        $long = $res['long'];
                        $loc = $res['loc'];
                    }
                }
            }
        }

        $getSeoData     =   null;
        $cat_id         =   null;
        $getSeoCityData =   null;

        if ($categoryname !== null && $categoryname !== "all") {
            if ($categoryname == "mobiler-friseur" || $categoryname == "mobiler friseur" || $categoryname == "Mobiler Friseur") {
                $searchCategory     =   "Mobiler Friseur";
            } else {
                $searchCategory     =   Str::ucfirst($categoryname);
            }

            $partner_category       =   PartnerCategory::where('name', $searchCategory)->first();
            if (isset($partner_category) && $cityname !== null) {
                $cat_id = $partner_category->id;
                $getSeoData = SeoCategories::where('category_id', $partner_category->id)->where('city', $cityname)->first();

                $getSeoCityData = SeoCategories::select('city', 'city_breadcrumb', 'category_id', 'category_name', 'url')->where('category_id', $partner_category->id)->orderBy('city', 'asc')->get();
            } else {
                if (isset($partner_category)) {
                    $searchval = $partner_category->name;
                } else {
                    $searchval = $searchCategory;
                }
                $getSeoData = SeoCategories::where('category_name', 'LIKE', $searchval)->first();
                $getSeoCityData = SeoCategories::select('city', 'city_breadcrumb', 'category_id', 'category_name', 'url')->where('category_name', 'LIKE', $searchval)->orderBy('city', 'asc')->get();
            }
        } elseif ($categoryname == "all" && $cityname != null) {
            $getSeoData = "";
        } elseif ($cityname != null) {
            $getSeoData = SeoCategories::where('city', 'LIKE', $cityname)->orWhere('city_breadcrumb', 'LIKE', $cityname)->first();
        }

        //dd($searchCategory,$getSeoCityData);
        $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
        //return view('search', compact('request','categories','getSeoData','cityname','categoryname','cat_id'));
        return view('search', compact('loc', 'lat', 'long', 'categories', 'getSeoData', 'cityname', 'categoryname', 'cat_id', 'getSeoCityData'));
    }


    //filterSearchData
    public function filterSearchData(Request $request)
    {

        if (isset($request->user_id) && User::where('id', $request->user_id)->exists()) {

            $partners = Partner::select([
                'users.username', 'users.is_verified_partner', 'partners.user_id', 'partners.cover_photo', 'partners.shop_name', 'partners.slug', 'partners.address', 'partners.latitude', 'partners.longitude', 'partners.google_ratings', 'partners.google_total_user_rate',
                'partners.category_id as main_category_id', 'partner_categories.name as main_category_name', 'partners.minimum_booking_price', 'partners.service_types as service_for', DB::raw("(CASE WHEN partners.is_self_service_provider='1' THEN 'true' ELSE 'false' END) as is_self_service_provider")
            ])
                ->join('users', 'users.id', 'partners.user_id')
                ->join('partner_categories', 'partner_categories.id', 'partners.category_id')
                ->join('schedules', 'schedules.user_id', 'partners.user_id')
                ->join('categories', 'categories.user_id', 'partners.user_id')
                ->where('users.status', 1);
            // add gender by waseem
            if (isset($request->gender_id)) {

                if ($request->gender_id == 4) {
                    $activeGenderIds = Gender::where('status', 1)->pluck('id');
                    $partners = $partners->whereIn('products.gender_id', $activeGenderIds);
                    // Filter partners based on active gender IDs
                    //                    $partners->whereHas('products', function ($query) use ($activeGenderIds) {
                    //                        $query->whereIn('gender_id', $activeGenderIds);
                    //                    });
                    //$partners = $partners->whereIn('products.gender_id', [1,2,4]);
                } else {
                    $partners = $partners->where('products.gender_id', $request->gender_id);
                }
            }
            // end here

            $partners   =  $partners->when($request->longitude and $request->latitude, function ($query) use ($request) {
                $query->addSelect(DB::raw("(6371000 * acos(
                            cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                            sin(radians($request->latitude)) * sin(radians(latitude))
                            )) AS distance"));
                $query->orderBy('distance');
                $query->having('distance', '<=', 50000);
            })
                ->where('users.id', $request->user_id)
                ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
                ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
                ->orderBy('total_reviews', 'desc');

            $partners           =   $partners->distinct();

            $partnersGoogleMap  =   $partners;

            $partnersGoogleMap  =   $partnersGoogleMap->get();

            $partners           =   $partners->paginate(10);
            //$partners   =   $partners->paginate($request->per_page);

        } else {

            $partners   =   Partner::select([
                'users.username', 'users.is_verified_partner', 'partners.user_id', 'partners.cover_photo', 'partners.shop_name', 'partners.slug', 'partners.address', 'partners.latitude', 'partners.longitude', 'partners.google_ratings', 'partners.google_total_user_rate',
                'partners.category_id as main_category_id', 'partner_categories.name as main_category_name', 'partners.minimum_booking_price', 'partners.service_types as service_for',
                DB::raw("(CASE WHEN partners.is_self_service_provider='1' THEN 'true' ELSE 'false' END) as is_self_service_provider", 'products.name as service_name')
            ])
                ->join('users', 'users.id', 'partners.user_id')
                ->join('partner_categories', 'partner_categories.id', 'partners.category_id')
                ->join('schedules', 'schedules.user_id', 'partners.user_id')
                ->join('products', 'products.user_id', 'partners.user_id')
                ->join('categories', 'categories.user_id', 'partners.user_id')
                ->where('partners.isPublished', 1)
                ->where('users.status', 1)
                ->where('users.is_verified_partner', 1)
                ->when($request->longitude and $request->latitude, function ($query) use ($request) {
                    $query->addSelect(DB::raw("(6371000 * acos(
                                        cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                                        sin(radians($request->latitude)) * sin(radians(latitude))
                                    )) AS distance"));
                    $query->orderBy('distance');

                    if (isset($request->min_distance) && isset($request->max_distance)) {
                        $query->having('distance', '>=', ((int)$request->min_distance * 1000));
                        $query->having('distance', '<=', ((int)$request->max_distance * 1000));
                    } else {
                        $query->having('distance', '<=', 50000);
                    }
                })
                ->when($request->category_id, function ($query, $category_id) {
                    if ($category_id != "all") {
                        $query->where('categories.super_category', $category_id);
                    }
                })
                ->when($request->service_name, function ($query, $service_name) {
                    $query->where('products.name', 'like', "%{$service_name}%");
                })
                ->when($request->is_self_service_provider, function ($query, $is_self_service_provider) {
                    $query->where('partners.is_self_service_provider', $is_self_service_provider);
                })
                //    add by waseeem
                ->when($request->gender_id, function ($query, $gender_id) {
                    if ($gender_id == 4) {
                        $activeGenderIds = Gender::where('status', 1)->pluck('id');
                        // Filter partners based on active gender IDs
                        $query->whereIn('products.gender_id', $activeGenderIds);
                        //$query->whereIn('products.gender_id', [1,2,4]);
                    } else {
                        $query->where('products.gender_id', $gender_id);
                    }
                })

                ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
                ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
                ->orderBy('total_reviews', 'desc');

            $partners           =   $partners->distinct();

            $partnersGoogleMap  =   $partners;

            $partnersGoogleMap  =   $partnersGoogleMap->get();

            $partners           =   $partners->paginate(10);

            //  $partners = $partners->get();
            //  $partners = $partners->paginate($request->per_page);

        }

        $data_array = [
            "type" => "FeatureCollection",
            "features" => [],
        ];

        foreach ($partnersGoogleMap as $partner) {
            //check if open today
            $schedule_data  =   Schedule::where('user_id', $partner->user_id)->first();

            $schedule_data  =   json_decode($schedule_data->json_data);

            if (isset($request->desired_date) && $request->desired_date != "") {
                if ($request->desired_date == 'today') {
                    $day = date('l', strtotime(Carbon::today()));
                } else {
                    $day = date('l', strtotime(Carbon::now()->addDays(1)));
                }
            } else {
                $day = date('l', strtotime(Carbon::today()));
            }

            $sch_collection         =   collect($schedule_data); //create new collection

            $today_shop_schedule    =   $sch_collection->where('day', $day)->first();

            //if(!$today_shop_schedule->closed) {

            $data_array['features'][] = [
                "type" => "Feature",
                "geometry" => [
                    "type" => "Point",
                    "coordinates" => [(float)$partner->longitude, (float)$partner->latitude],
                ],
                "properties" => [
                    "category" => $partner->main_category_name,
                    "shop_name" => $partner->shop_name,
                    "description" => $partner->description,
                    "address" => $partner->address,
                    "cover_photo" => $partner->cover_photo,
                    "id" => $partner->id,
                    "google_ratings" => isset($partner->google_ratings) ? $partner->google_ratings : 0,
                    "google_total_user_rate" => isset($partner->google_total_user_rate) ? $partner->google_total_user_rate : 0,
                    "total_reviews" => isset($partner->total_reviews) ? $partner->total_reviews : 0,
                    "average_ratings" => isset($partner->average_ratings) ? $partner->average_ratings : 0,
                    "distance" => isset($partner->distance) ? round(($partner->distance / 1000), 2) : 0,
                    'profile_link' => url('salon/' . $partner->slug),
                    'open_time' => $today_shop_schedule->open_time,
                    'close_time' => $today_shop_schedule->close_time,
                ],
            ];
            //}
        }

        $view = view('includes.search-partners-list', [
            'partners' => $partners,
        ])->render();

        return response([
            'html' => $view,
            'partnersdata' => $data_array,
            //'seodata' => json_encode($getSeoData),
            'total' => $partners->total(),
            'total_page' => $partners->lastPage(),
        ]);
    }


    /*//filterSearchDataOld
    public function filterSearchDataOld(Request $request)
    {
        $partnersUpdate = Partner::where('slug',null)->orwhere('slug','')->get();

        foreach($partnersUpdate as $upartner){
            if($upartner->shop_name){
                $shopname   =   strtolower(trim($upartner->shop_name));
                $slug = str_replace(" ", "-", $shopname);
                Partner::where('id',$upartner->id)->update(['slug'=>$slug]);
            }
        }

        if(isset($request->user_id) && User::where('id', $request->user_id)->exists()) {
            $partners = Partner::select(['users.username', 'partners.user_id', 'partners.cover_photo', 'partners.shop_name','partners.slug', 'partners.address', 'partners.category_id as main_category_id', 'partner_categories.name as main_category_name', 'partners.minimum_booking_price', 'partners.service_types as service_for', DB::raw("(CASE WHEN partners.is_self_service_provider='1' THEN 'true' ELSE 'false' END) as is_self_service_provider")])
            ->join('users', 'users.id', 'partners.user_id')
            ->join('partner_categories', 'partner_categories.id', 'partners.category_id')
            ->join('schedules', 'schedules.user_id', 'partners.user_id')
            ->join('categories', 'categories.user_id', 'partners.user_id')
            ->where('users.status', 1);
            // add gender by waseem
            if(isset($request->gender_id)) {
                if($request->gender_id==4)
                {
                    $partners= $partners->whereIn('products.gender_id', [1,2,3,4]);
                } else {
                    $partners= $partners->where('products.gender_id',$request->gender_id);
                }
            }
            // end here

            $partners   =  $partners->when($request->longitude and $request->latitude, function ($query) use ($request) {
                $query->addSelect(DB::raw("(6371000 * acos(
                cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                sin(radians($request->latitude)) * sin(radians(latitude))
                )) AS distance"));
                    $query->orderBy('distance');
                    $query->having('distance', '<=', 500);
                })
            ->where('users.id', $request->user_id)
            ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
            ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
            ->orderBy('total_reviews', 'desc');
            $partners   =   $partners->distinct();
            $partners   =   $partners->paginate($request->per_page);

        } else {

            $partners   =   Partner::select(['users.username', 'partners.user_id', 'partners.cover_photo', 'partners.shop_name','partners.slug', 'partners.address', 'partners.category_id as main_category_id', 'partner_categories.name as main_category_name', 'partners.minimum_booking_price', 'partners.service_types as service_for',
            DB::raw("(CASE WHEN partners.is_self_service_provider='1' THEN 'true' ELSE 'false' END) as is_self_service_provider", 'products.name as service_name')])
            ->join('users', 'users.id', 'partners.user_id')
            ->join('partner_categories', 'partner_categories.id', 'partners.category_id')
            ->join('schedules', 'schedules.user_id', 'partners.user_id')
            ->join('products', 'products.user_id', 'partners.user_id')
            ->join('categories', 'categories.user_id', 'partners.user_id')
            ->where('partners.isPublished',1)
            ->where('users.status', 1)
            ->where('users.is_verified_partner', 1)
            ->when($request->longitude and $request->latitude, function ($query) use ($request) {
                                    $query->addSelect(DB::raw("(6371000 * acos(
                                        cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                                        sin(radians($request->latitude)) * sin(radians(latitude))
                                    )) AS distance"));
                        $query->orderBy('distance');
                        $query->having('distance', '>=', ((int) $request->min_distance * 1000));
                        $query->having('distance', '<=', ((int) $request->max_distance * 1000));
                    })
            ->when($request->category_id, function ($query, $category_id) {
                if ($category_id != "all") {
                    $query->where('categories.super_category', $category_id);
                }
            })
            ->when($request->service_name, function ($query, $service_name) {
                $query->where('products.name', 'like', "%{$service_name}%");
            })
            ->when($request->is_self_service_provider, function ($query, $is_self_service_provider) {
                $query->where('partners.is_self_service_provider', $is_self_service_provider);
            })
            //    add by waseeem
            ->when($request->gender_id, function ($query, $gender_id) {
                if($gender_id==4) {
                    $query->whereIn('products.gender_id', [1,2,3,4]);
                } else {
                    $query->where('products.gender_id',$gender_id);
                }
            })

            ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
            ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
            ->orderBy('total_reviews', 'desc');

            $partners   =   $partners->distinct();
            //  dd(   $partners->get());
            // $partners    =   $partners->get();
            $partners   =   $partners->paginate($request->per_page);

        }

        $view = view('includes.search-item-single', [
            'partners' => $partners,
        ])->render();

        return response([
            'html' => $view,
            'total' => $partners->total(),
            'total_page' => $partners->lastPage(),
        ]);
    }

    */

    //partnerPage view
    public function partnerPage()
    {
        $faqs = FAQ::all();
        return view('partner-page', compact(['faqs']));
    }
    // / faq_contact view
    public function faq_contact()
    {
        $searchCategory = null;
        $cat_id = null;
        $categoryname = null;
        $cityname = null;
        // Category ko handle karna
        if ($categoryname !== null && $categoryname !== "all") {
            $searchCategory = ($categoryname == "mobiler-friseur" || $categoryname == "Mobiler Friseur") ? "Mobiler Friseur" : Str::ucfirst($categoryname);
            $partner_category = PartnerCategory::where('name', $searchCategory)->first();
            if ($partner_category) {
                $cat_id = $partner_category->id;
            }
        }

        // Categories fetch karna
        $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
        $faqs = FAQ::where('type', 'customer')->orderBy('question', 'asc')->get();
        $services = PartnerCategory::Where('status', 1)->get('name');

        return view('faq-contact', compact(['faqs', 'services','cat_id','categories','categoryname','searchCategory']));
    }

    //save contact form
    public function faq_contact_save(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required|regex:/^[a-zA-Z\s]+$/',
        'email' => 'required|email',
        'phone' => 'required|regex:/^[0-9\s\-\+\(\)]+$/',
        'service' => 'required',
        'subject' => 'required|string|min:3|max:255',
        'message' => 'required|string|min:10',
        'slider_captcha_verified' => 'required|in:1',
    ], [
        'name.required' => 'Bitte geben Sie Ihren Namen ein.',
        'name.regex' => 'Der Name darf nur Buchstaben und Leerzeichen enthalten.',
        'email.required' => 'Bitte geben Sie eine gültige E-Mail-Adresse ein.',
        'email.email' => 'Die E-Mail-Adresse ist ungültig.',
        'phone.required' => 'Bitte geben Sie eine Telefonnummer ein.',
        'phone.regex' => 'Die Telefonnummer darf nur Ziffern, Leerzeichen, Bindestriche, Pluszeichen und Klammern enthalten.',
        'service.required' => 'Bitte wählen Sie einen Service aus.',
        'subject.required' => 'Bitte geben Sie einen Betreff ein, der zwischen 3 und 255 Zeichen lang ist.',
        'subject.min' => 'Der Betreff muss mindestens 3 Zeichen lang sein.',
        'subject.max' => 'Der Betreff darf maximal 255 Zeichen lang sein.',
        'message.required' => 'Bitte geben Sie Ihre Nachricht ein.',
        'message.min' => 'Die Nachricht muss mindestens 10 Zeichen lang sein.',
        'slider_captcha_verified.required' => 'Bitte verifizieren Sie das CAPTCHA.',
        'slider_captcha_verified.in' => 'Die CAPTCHA-Verifizierung ist fehlgeschlagen. Bitte versuchen Sie es erneut.',
    ]);

    $data = $request->except(['_token']);
    
    Contact::create($data);

    try {
        // NotificationMailSend::dispatch((object) $data, 'contact_form_mail');
    } catch (\Exception $e) {
        // Hinweis: Wenn beim Senden der E-Mail ein Problem auftritt, wird es automatisch ignoriert.
    }

    return redirect()->back()->with('success', __("Vielen Dank für Ihre Nachricht. Wir werden Sie bald kontaktieren."));
}

    

    //get dynamic page
    public function getPage($slug)
    {
        $local = \App::getLocale();
        $language_id = Language::where('code', $local)->first()->id;
        $page = Page::where('slug', $slug)->where('language_id', $language_id)->first();

        if (empty($page)) {
            return abort(404);
        }

        return view('page', compact('page'));
    }

   

    public function is_favourite(Request $request)
    {
        if (Auth::check()) {
            $data = $request->except(['_token']);
            // $is_favourite = Like::where('liker_id',$data['liker_id'])->where('partner_id', $data['partner_id'])->first();
            $is_favourite = Like::where('liker_id', auth()->user()->id)->where('partner_id', $data['partner_id'])->first();
            if ($is_favourite) {
                $is_favourite->delete();
                return response()->json(['success' => 'You Un Favourite successfully']);
            } else {
                // like::create($data);
                $like = new like();
                $like->liker_id = auth()->user()->id;
                $like->partner_id = $data['partner_id'];
                $like->save();
                return response()->json(['success' => 'You Favourite successfully']);
            }
        } else {
            return response()->json(['error' => 'first Login']);
            // return redirect()->route('user.login');
        }
    }
    public function partner_faq_contact()
    {
        $faqs = FAQ::where('type', 'partner')->orderBy('question', 'asc')->get();
        //        dd( $faqs);
        return view('partner-faq-contact', compact(['faqs']));
    }
    public function customer_faq_contact()
    {
        $faqs = FAQ::where('type', 'customer')->orderBy('question', 'asc')->get();
        return view('customer-faq-contact', compact(['faqs']));
    }

    // public function send_booking_email_nonpartner(Request $request)
    // {   
           
    //     // dd($request->all());

    //     $bookingDate        = Carbon::parse($request->date)->format('Y-m-d');
    //     $bookingTime        = Carbon::parse($request->time)->format('H:i');
    //     //$availability       = $request->contactno;
    //     $fromEmail          = $request->email;
    //     $fromName           = $request->name;
    //     $contactNo          = $request->contact_no;
    //     $details            = $request->details;
    //     $partner_username   = $request->partner_username;
    //     $email_type         = $request->email_type;
    //     $partner = SeoNonRegisterPartners::where('username',  $partner_username)->first();

    //     $admin  = Admin::orderBy('id', 'asc')->first();
    //     $msgCombine = "Der Kunde möchte mit einem nicht registrierten Partner buchen. Kundenname : " . $fromName . ", Email : " . $fromEmail . "und Kontaktnummer : " . $contactNo . "\nl" . "Nachrichtendetails: " . $details . "\nl" . "Datum und Uhrzeit des Termins : " . $bookingDate . $bookingTime;
    //     // dd( $msgCombine , $bookingDate,$bookingTime,$fromEmail,$fromName,$contactNo,$partner_username,   $partner ,    $admin  );
    //     $heading = "Fineme Non Partner Create Booking "  . $bookingDate . $bookingTime;

    //     if (isset($email_type)) {
    //         if ($email_type == "update_partner") {
    //             $msgCombine = " Der nicht registrierte Partner möchte seine Informationen aktualisieren. Partner name : " . $fromName . ", e-mail : " . $fromEmail . "und Kontakt-Nr: " . $contactNo;
    //             $heading = "Der nicht registrierte Partner möchte seine Informationen aktualisieren";
    //         } else if ($email_type == "delete_partner") {
    //             $msgCombine = "Der nicht registrierte Partner möchte sein Konto entfernen. Partnername: " . $fromName . ", e-mail : " . $fromEmail . "und Kontakt-Nr: " . $contactNo;
    //             $heading = "Der nicht registrierte Partner möchte seine Daten löschen";
    //         }
    //     }

    //     if ($admin) {
    //         $data = [
    //             'admin' => false,
    //             'user' => $admin,
    //             'heading' => $heading,
    //             'message' => __('Dear Fineme Team,') . $msgCombine,
    //             'link' => url('salon-non-partners/' . $partner->slug),
    //         ];

    //         try {
    //             NotificationMailSend::dispatch($data, 'email_notification', $admin);
    //         }  catch (\Exception $e) {
    //             \Log::error('Error sending email: ' . $e->getMessage());
    //             return redirect()->back()->with('error', __("There was an issue sending your booking request. Please try again later."));
    //         }
            
    //     }

    //     return redirect()->back()->with('success', __("Vielen Dank für Ihre Nachricht. Wir werden uns bald bei Ihnen melden"));
    // }

    public function send_booking_email_nonpartner(Request $request)
    {
        // Log the entire incoming request for debugging purposes
        Log::info('Incoming request data:', $request->all());
    
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'contact_no' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|string',
            'partner_username' => 'required|string',
            'address' => 'nullable|string', // Make the address optional
            'email_type' => 'nullable|string',
        ]);
    
        // Parse date and time
        $bookingDate = Carbon::parse($request->date)->format('Y-m-d');
        $bookingTime = Carbon::parse($request->time)->format('H:i');
    
        // Additional data
        $fromEmail = $request->email;
        $fromName = $request->name;
        $contactNo = $request->contact_no;
        $details = $request->details;
        $address = $request->address ?? 'N/A'; // Default to 'N/A' if address is not provided
        $partner_username = $request->partner_username;
        $email_type = $request->email_type;
    
        // Find the partner
        $partner = SeoNonRegisterPartners::where('username', $partner_username)->first();
        if (!$partner) {
            return redirect()->back()->with('error', 'Partner not found. Please check the username.');
        }
    
        // Get admin info
        $admin = Admin::orderBy('id', 'asc')->first();
        if (!$admin) {
            return redirect()->back()->with('error', 'Admin not found.');
        }
    
        // Combine message
        $msgCombine = "
            <p>Der Kunde möchte mit einem nicht registrierten Partner buchen. Hier sind die Details:</p>
            <ul style='list-style-type: none; padding-left: 0;'>
                <li><strong>Kundenname:</strong> " . $fromName . "</li>
                <li><strong>Email:</strong> " . $fromEmail . "</li>
                <li><strong>Kontaktnummer:</strong> " . $contactNo . "</li>
                <li><strong>Nachrichtendetails:</strong> " . $details . "</li>
                <li><strong>Address:</strong> " . $address . "</li>
                <li><strong>Datum und Uhrzeit des Termins:</strong> " . $bookingDate . " um " . $bookingTime . "</li>
            </ul>
            <p>Mit freundlichen Grüßen,<br>Fineme-Team</p>
        ";
    

    
        $heading = "Fineme Non Partner Create Booking " . $bookingDate . " " . $bookingTime;
    
        // Modify message for email type
        if ($email_type) {
            if ($email_type == "update_partner") {
                $msgCombine = "Der nicht registrierte Partner möchte seine Informationen aktualisieren. Partnername: " . $fromName .
                    ", e-mail: " . $fromEmail . " und Kontakt-Nr: " . $contactNo;
                $heading = "Der nicht registrierte Partner möchte seine Informationen aktualisieren";
            } elseif ($email_type == "delete_partner") {
                $msgCombine = "Der nicht registrierte Partner möchte sein Konto entfernen. Partnername: " . $fromName .
                    ", e-mail: " . $fromEmail . " und Kontakt-Nr: " . $contactNo;
                $heading = "Der nicht registrierte Partner möchte seine Daten löschen";
            }
        }
    
        // Prepare email data
        $data = [
            'admin' => false,
            'user' => $admin,
            'heading' => $heading,
            'message' => __('Dear Fineme Team,') . $msgCombine,
            'address' => $address, // Add address here
            'link' => url('salon-non-partners/' . $partner->slug),
        ];
    
        // Attempt to send email
        try {
            NotificationMailSend::dispatch($data, 'email_notification', $admin);
            Log::info('Email dispatch successful.');
    
            // Set success message in the session
            session()->flash('success', 'Ihre Buchung war erfolgreich. Sie werden von uns benachrichtigt, sobald der Dienstleister die Buchung bestätigt hat.');
            return redirect()->back();
        } catch (\Exception $e) {
            Log::error('Error sending email: ' . $e->getMessage());
    
            // Set error message in the session
            session()->flash('error', 'Es gab ein Problem beim Senden Ihrer Buchungsanfrage. Bitte versuchen Sie es später erneut.');
            return redirect()->back();
        }
    }
    
}