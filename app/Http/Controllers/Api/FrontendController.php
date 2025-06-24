<?php

namespace App\Http\Controllers\Api;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\FAQ;
use App\Models\Language;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Product;
use App\Models\RequestForPartner;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\Like;
use App\Models\Setting;
use App\Models\User;
use App\Models\PartnerCategory;
use App\Models\Report;
use App\Models\Gender;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

class FrontendController extends Controller
{
    //partnerCategory

    public function partnerCategory()
    {
        $categories = PartnerCategory::select('id', 'name')->orderBy('name', 'asc')->where('status', 1)->get();


        $categories = $categories->map(function ($category) {
            $category->name = __($category->name);
            return $category;
        });

        return response()->json([
            'success' => true,
            'data' => $categories,
        ], 200);
    } //end partnerCategory

    //getServiceFor
    public function getServiceFor()
    {
        return response()->json([
            'success' => true,
            'data' => ['men', 'women', 'toddlers'],
        ], 200);
    }

    //searchPartners
    public function searchPartners(Request $request)
    {
        DB::enableQueryLog();
        $partners = Partner::select(['users.name','users.username','users.avatar','users.is_verified_partner', 'users.allow_google_ratings', 'partners.user_id', 'partners.extra_amount_per_km', 'partners.cover_photo',
            'partners.shop_name','partners.slug', 'partners.address', 'partners.category_id as main_category_id', 'partners.google_ratings', 'partners.google_total_user_rate',
            'partner_categories.name as main_category_name', 'partners.minimum_booking_price','partners.experience', 'partners.service_types as service_for',
            'plans.name as plan_name', DB::raw("(CASE WHEN partners.is_self_service_provider='1' THEN 'true' ELSE 'false' END) as is_self_service_provider","products.name as service_name")])
            ->join('users', 'users.id', 'partners.user_id')
            ->join('partner_categories', 'partner_categories.id', 'partners.category_id')
            ->join('schedules', 'schedules.user_id', 'partners.user_id')
            ->join('products', 'products.user_id', 'partners.user_id')
            ->join('categories', 'categories.user_id', 'partners.user_id')
            ->leftJoin('plan_subscriptions', 'plan_subscriptions.user_id', '=', 'partners.user_id') // Left join with plan_subscriptions
            ->leftJoin('plans', 'plans.id', '=', 'plan_subscriptions.plan_id')
            ->where('partners.isPublished', 1)
            ->where('users.status', 1)
            ->where('users.is_verified_partner', 1);
            if(isset($request->gender_id)) {
                if($request->gender_id==4) {
                    $activeGenderIds = Gender::where('status', 1)->pluck('id');
                    $partners = $partners->whereIn('products.gender_id', $activeGenderIds);
                    // Filter partners based on active gender IDs
//                    $partners = $partners->whereHas('products', function ($query) use ($activeGenderIds) {
//                        $query->whereIn('gender_id', $activeGenderIds);
//                    });

                } else {
                    $partners= $partners->where('products.gender_id',$request->gender_id);

                }
            }



            // ->when($request->longitude and $request->latitude, function ($query) use ($request) {
            //     $query->addSelect(DB::raw("ST_Distance_Sphere(
            //     POINT('$request->longitude', '$request->latitude'), POINT(longitude, latitude)
            // ) as distance"));



            // $partners =  $partners->when($request->longitude and $request->latitude, function ($query) use ($request) {
            //     $query->addSelect(DB::raw("(6371000 * acos(
            //          cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
            //         sin(radians($request->latitude)) * sin(radians(latitude))
            //         )) AS distance"));

            //     $query->orderBy('distance');
            //     // $query->having('distance', '>=', ((int) $request->min_distance * 1000));
            //     // $query->having('distance', '<=', ((int) $request->max_distance * 1000));
            //      $query->having('distance', '>=', ((int) $request->min_distance ));
            //     $query->having('distance', '<=', ((int) $request->max_distance));
            // })

            // add by waseeem
              $partners= $partners ->when($request->longitude and $request->latitude, function ($query) use ($request) {
                                    $query->addSelect(DB::raw("(6371000 * acos(
                                        cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                                        sin(radians($request->latitude)) * sin(radians(latitude))
                                    )) AS distance"));
                                        $query->orderBy('distance');
                                        $query->having('distance', '>=', ((int) $request->min_distance * 1000));
                                        $query->having('distance', '<=', ((int) $request->max_distance * 1000));
                                 })

            ->when($request->super_category, function ($query, $super_category) {
                $query->where('categories.super_category', $super_category);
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
            // comment by waseem
            // ->when($request->service_types, function ($query, $service_types) {
            //     $service_types = json_decode($service_types);

                // $query->whereIn('partners.service_types', $service_types);
                // $new_service_types = [];
                // foreach ($service_types as $service_type) {
                //     if ($service_type == 'men') {
                //         array_push($new_service_types, 'Herren', 'herren', 'men');
                //     }
                //     if ($service_type == 'women') {
                //         array_push($new_service_types, 'Damen', 'damen', 'women');
                //     }
                //     if ($service_type == 'toddlers') {
                //         array_push($new_service_types, 'Kinder', 'kinder', 'toddlers');
                //     }
                // }

                // $query->whereHas('categories', function ($query) use ($new_service_types) {
                //     $query->whereIn('name', $new_service_types);
                // });
            // })
            ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
            ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
            ->orderBy('total_reviews', 'desc');

        if (isset($request->desired_date) && $request->desired_date != 'all') {
            $partners = $partners->whereNotExists(function ($query) use ($request) {
                //get current date
                $search_date = date('Y-m-d', strtotime($request->desired_date));
                $search_time = date('H:i:s', strtotime($request->desired_date));
                $query->select(DB::raw(1))
                    ->from('bookings')
                    ->whereColumn('bookings.partner_id', 'users.id')
                    ->where('bookings.booking_date', $search_date)
                    ->where('bookings.booking_start_time', '<', $search_time)
                    ->where('bookings.booking_end_time', '>', $search_time);

            });
        }
        $partners = $partners->distinct();
        //  dd(   $partners->get());
        $partners = $partners->paginate($request->per_page);
        $query = DB::getQueryLog();
        // dd($query);
        $partners->map(function ($partner) {
            $partner->main_category_name = __($partner->main_category_name);
            return $partner;
        });

        return response()->json([
            'success' => true,
            'data' => $partners,
        ], 200);

    } //end searchPartners

    // partnerDetails
    public function partnerDetails(Request $request, $username)
    {
        $user = User::with('planSubscription')->where('username', $username)->first();
        if (empty($user)) {

            return response()->json([
                'success' => false,
                'data' => 'No partner found',
            ], 404);


        } else {

            $partner = Partner::select(['users.name','users.avatar','users.username', 'users.is_verified_partner','users.allow_google_ratings',
                'users.stripe_connect_id','partners.user_id', 'partners.extra_km_charge_type','partners.google_ratings', 'partners.google_total_user_rate',
                'partners.extra_amount_per_km', 'partners.cover_photo', 'partners.shop_name',
                'partners.slug', 'partners.legal_representative','partners.company_register_no',
                'partners.company_register_no','partners.description', 'partners.latitude', 'partners.longitude',
                'partners.address', 'partners.category_id as main_category_id', 'partner_categories.name as main_category_name',
                'partners.minimum_booking_price', 'partners.no_extra_charge_km','partners.experience',
                'partners.website', 'partners.facebook','partners.instagram','partners.tiktok',
                'partners.service_types as service_for',
                DB::raw("(CASE WHEN partners.is_self_service_provider='1'
                THEN 'true' ELSE 'false' END) as is_self_service_provider")])
                ->join('partner_categories', 'partner_categories.id', 'partners.category_id')
                ->join('users', 'users.id', 'partners.user_id')
                ->where('partners.isPublished', 1)
                ->where('user_id', $user->id)
                ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
                ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
                ->when($request->longitude and $request->latitude, function ($query) use ($request) {
                    $query->addSelect(DB::raw("(6371000 * acos(
                        cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                        sin(radians($request->latitude)) * sin(radians(latitude))
                    )) AS distance"));
                                })
                ->first();

            if(isset($partner) && $partner != null && isset($partner->main_category_name) && $partner->main_category_name != null) {

                $partner->main_category_name = __($partner->main_category_name);

                //$categoryname =  isset($partner->main_category_name) ? $partner->main_category_name : '';
                //$partner->main_category_name = __($categoryname);
            }

            $parent_categories = Category::where('user_id', $user->id)->where('status', 1)->where('parent_id', 0)->orderBy('order_main', 'asc')->get();

            $schedule_data = Schedule::where('user_id', $user->id)->first();

            if (empty($schedule_data)) {
                $schedule_data = $this->createSchedule($user->id);
            } else {
                $schedule_data = json_decode($schedule_data->json_data);
            }

            $today = date('l', strtotime(Carbon::today()));
            $sch_collection = collect($schedule_data); //create new collection
            $today_shop_schedule = $sch_collection->where('day', $today)->first();

            $images = $user->portfolio()->select('id','image','description','image_order')->get();
            if(!isset($images)){
                $images['image'] = null;
            }

            return response()->json([
                'success' => true,
                'portfolio_images' => $images,
                'partner_active_package' => $user->planSubscription,
                'partner_info' => $partner,
                'today_shop_schedule' => $today_shop_schedule,
                'parent_categories' => $parent_categories,
                'sub_categories' => !empty($parent_categories->first()) ? Category::where('user_id', $user->id)->where('status', 1)->where('parent_id', $parent_categories->first()->id)->orderBy('order_sub', 'asc')->get() : [],
            ], 200);

        }

    } //end partnerDetails

    //partnerDetailsExtra
    public function partnerDetailsExtra($username)
    {
        $user = User::where('username', $username)->first();

        $lat = $user->partner_info->latitude;
        $lng = $user->partner_info->longitude;
        // $nearby_salons = Partner::select(['partners.*', 'users.id', 'users.username'])
        //     ->join('users', 'users.id', 'partners.user_id')
        //     ->where('users.id', '!=', $user->id)
        //     ->where('users.status', 1)
        //     ->where('partners.isPublished', 1)
        //     ->where('users.is_verified_partner', 1)
        //     ->when($lng and $lat, function ($query) use ($lat, $lng) {
        //         $query->addSelect(DB::raw("ST_Distance_Sphere(
        //             POINT('$lng', '$lat'), POINT(longitude, latitude)
        //         ) as distance"))
        //             ->orderBy('distance');
        //     })
        //     ->limit(4)
        //     ->get();

        $reviews = Review::with(['user' => function ($query) {
            $query->select('id', 'name', 'avatar');
        }])
            ->where('partner_id', $user->id)
            ->where('type', 'customer')
            ->orderBy('star', 'desc')
            ->paginate(10);

        // $reviews = $reviews->map(function ($query) {
        //     return [
        //         'name' => $query->name,
        //         'avatar' => asset($query->avatar),
        //         'star' => $query->star,
        //         'feedback' => $query->feedback,
        //     ];
        // });

        $schedule_data = Schedule::where('user_id', $user->id)->first();

        if (empty($schedule_data)) {
            $schedule_data = $this->createSchedule($user->id);
        } else {
            $schedule_data = json_decode($schedule_data->json_data);
        }

        $today = date('l', strtotime(Carbon::today()));
        $sch_collection = collect($schedule_data); //create new collection
        $today_shop_schedule = $sch_collection->where('day', $today)->first();

        return response()->json([
            'success' => true,
            'schedule_data' => $schedule_data,
            // 'partner_info' => $user->partner_info,
            'reviews' => $reviews,
            // 'nearby_salons' => $nearby_salons,
        ], 200);
    }

    // get faq
    // public function faqs($user_type)
    // {
    //     $local = \App::getLocale();

    //     $faqs = FAQ::where('type',$user_type)->where('language',$local)->get();
    //     return response()->json([
    //         'success' => true,
    //         'faqs' => $faqs,
    //     ], 200);
    // }
    public function faqs($user_type)
    {
        $local = \App::getLocale();
    
        // Fetch FAQs where the type matches and language is either the local language or 'de' (default).
        $faqs = FAQ::where('type', $user_type)
                   ->where(function ($query) use ($local) {
                       $query->where('language', $local)
                             ->orWhere('language', 'de');
                   })
                   ->get();
    
        return response()->json([
            'success' => true,
            'faqs' => $faqs,
        ], 200);
    }
    
    //getGenders
    public function gendersList()
    {
        $genders = Gender::select('eng','dut')->where('status', 1)->orderBy('id', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $genders,
        ], 200);

    }

    //getCategory
    public function getCategory($user_id)
    {
        $cats = Category::where('user_id', $user_id)->where('parent_id', 0)->where('status', 1)->orderBy('order_main', 'asc')->get();
        return response()->json([
            'success' => true,
            'data' => $cats,
        ], 200);
    }

    //getSubCategory
    public function getSubCategory($parent_id)
    {
        if (isset($parent_id) && $parent_id != 'undefined') {

            $sub_cats = Category::where('parent_id', $parent_id)->where('status', 1)->orderBy('order_sub', 'asc')->get();
        } else {
            $sub_cats = [];
        }
        return response()->json([
            'success' => true,
            'data' => $sub_cats,
        ], 200);
    }

    //get partner service
    public function getPartnerServicesAjax(Request $request)
    {
        $items = Product::where('user_id', $request->user_id)
            ->where('status', 'active')
            ->when($request->parent_cat_id != 'all', function ($query) use ($request) {
                $query->where('parent_cat_id', $request->parent_cat_id);
            })
            ->when($request->category_id != 'all', function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->with(['category' => function ($query1) {
                $query1->select('id', 'name');},
            ])
            ->paginate($request->per_page ?? 10);

        // if (Auth::user()) {
        //     if (Cart::where('user_id', Auth::user()->id)->exists()) {
        //         $cart = Cart::where('user_id', Auth::user()->id)->first();
        //         $cart_items = json_decode($cart->cart_items);
        //         $partner_user_id = $cart->partner_id;

        //         $cart_item_ids = [];
        //         if (count($cart_items) > 0) {
        //             foreach ($cart_items as $cart_item) {
        //                 $cart_item_ids[] = $cart_item->product_id;
        //             }
        //         }
        //     } else {
        //         $cart_item_ids = [];
        //     }
        // } else { //if not login
        //     if (session()->has('cart_items')) {
        //         $partner_user_id = session()->get('partner_user_id');
        //         $cart_items = session()->get('cart_items');
        //         $cart_items = json_decode($cart_items);

        //         $cart_item_ids = [];
        //         if (count($cart_items) > 0) {
        //             foreach ($cart_items as $cart_item) {
        //                 $cart_item_ids[] = $cart_item->product_id;
        //             }
        //         }
        //     } else {
        //         $cart_item_ids = [];
        //     }
        // }

        return response()->json([
            'success' => true,
            'data' => $items,
            // 'cart_item_ids' => $cart_item_ids,
        ]);
    }

    // /getPartnerServicesDetailsAjax
    public function getPartnerServicesDetailsAjax($item_id)
    {
        $item = Product::find($item_id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    //save contact form
    public function faq_contact_save(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        $data = $request->except(['_token']);
        //dd($data);

        $a=Contact::create($data);

        try{
            //1=dataa must be object, 2= mail type based on mail templates table,
            NotificationMailSend::dispatch((object) $data, 'contact_form_mail');
        }catch(\Exception $e){
            // Note : If send email have issue than it will ignore automatically.
        }
        return response()->json([
            'success' => true,
            'message' => __("Thanks for your message, We will contact you soon"),
        ], 200);

    }

    public function getSettings(Request $request, $name)
    {
        if ($name = 'all') {
            if (isset($request->type)) {
                $type = $request->type;
                $settings = Setting::select('name', 'value', 'type')->where('type', $type)->pluck('value', 'name');
            } else {
                $settings = Setting::select('name', 'value', 'type')->where('type', '!=', 0)->pluck('value', 'name');
            }
            return response()->json([
                'success' => true,
                'data' => $settings,
            ], 200);
        } else {
            $setting = Setting::select('name', 'value', 'type')->where('name', $name)->first()->value;
            return response()->json([
                'success' => true,
                'data' => $setting,
            ], 200);

        }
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

        return response()->json([
            'success' => true,
            'data' => $page,
        ], 200);

    }

    public function saveLike(Request $request){
        if($request->type == 1){
            if(Like::where('liker_id', Auth::user()->id)->where('partner_id', $request->user_id)->exists()){
                return response()->json([
                    'success' => false,
                    'message' => __('You already liked this user'),
                ], 200);
            }
            $like = new Like();
            $like->liker_id = Auth::user()->id;
            $like->partner_id = $request->user_id;
            $like->save();
            return response()->json([
                'success' => true,
                'message' => __('You liked this user'),
            ], 200);

        }else if($request->type == 0){
            if(Like::where('liker_id', Auth::user()->id)->where('partner_id', $request->user_id)->exists()){

                $like = Like::where('liker_id', Auth::user()->id)->where('partner_id', $request->user_id)->first();
                $like->delete();

                return response()->json([
                    'success' => true,
                    'message' => __('You unliked this user'),
                ], 200);

            }else{
                return response()->json([
                    'success' => false,
                    'message' => __('You already unliked this user'),
                ], 200);
            }
        }
    }

    //likeList
    public function likeList(Request $request)
    {
        /*
        $user = User::where('id', Auth::user()->id)->first();
        $images = $user->portfolio()->select('image')->get();
            if(!isset($images)){
                $images['image'] = null;
            }

        */

       /* $items = Like::where('liker_id', Auth::user()->id)
            ->with(['partner_info'=> function ($query1) {
                $query1->select('shop_name', 'cover_photo');
            },
            'partner' => function ($query) {
                $query->select('id', 'name','username', 'email', 'mobile', 'avatar');
            }])
            ->paginate($request->per_page ?? 10);
        */

        $items = Like::where('liker_id', Auth::user()->id)
            ->with('partner:id,username,name,email,mobile,avatar',
            'partner_details:shop_name,cover_photo')
            ->paginate($request->per_page ?? 10);


       // dd($items);
        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    //reportSubmit
    public function reportSubmit(Request $request)
    {
        $request->validate([
            //'user_id' => 'required',
            'reason' => 'required'
        ]);
        if(Report::where('reason', $request->reason)->where('reporter_id', Auth::user()->id)->exists()){
            return response()->json([
                'success' => false,
                'message' => __('You have already reported. Please wait our team will contact you soon'),
            ], 200);
        }

        $report = new Report();

        $report->reporter_id    = Auth::user()->id;
        $report->reason         = $request->reason;
        $report->user_id        = isset($request->user_id) ? $request->user_id: null;
        $report->booking_id     = isset($request->booking_id) ? $request->booking_id: null;
        $report->save();

        return response()->json([
            'success' => true,
            'message' => __('Report submitted successfully'),
        ], 200);

    }

    // /allReports
    public function allReports(Request $request)
    {
        $items = Report::with(['user' => function ($query) {
            $query->select('id', 'name', 'username', 'email', 'mobile',  'avatar');
        }])->paginate($request->per_page ?? 10);

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    public function isFavouritePartner(Request $request){

        $request->validate([
            'username' => 'required'
        ]);

        $partner = User::where('username', $request->username)->first();

        if(Like::where('liker_id', Auth::user()->id)->where('partner_id', $partner->id)->exists()){
            return response()->json([
                'success' => true,
                'data' =>1,
                'message' => __('Partner exists in your favourites list'),
            ], 200);
        }else{
            return response()->json([
                'success' => false,
                'data' =>0,
                'message' => __('Partner not exists in your favourites list'),
            ], 200);
        }
    }

    public function requestPartner(Request $request)
    {
        $data = RequestForPartner::create($request->all());
        if ($data){
            return response()->json([
                'success' => true,
                'data' =>$data,
                'message' => __('Data save successfully'),
            ], 200);
        }else{
            return response()->json([
                'success' => false,
                'data' =>0,
                'message' => __('Something is wrong'),
            ], 200);
        }
    }

}
