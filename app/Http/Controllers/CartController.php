<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Employee;
use App\Models\OffDay;
use App\Models\Partner;
use App\Models\PlanSubscription;
use App\Models\Product;
use App\Models\Schedule;
use App\Models\PartnerCategory;
use App\Models\Setting;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use Google_Client;
use Google_Service_Calendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    protected $client;

    public function __construct()
    {
        $client = new Google_Client();
        // $client->setAuthConfig('saloon_client_secret.json');
        $client->addScope(Google_Service_Calendar::CALENDAR);

        $guzzleClient = new \GuzzleHttp\Client(array('curl' => array(CURLOPT_SSL_VERIFYPEER => false)));
        $client->setHttpClient($guzzleClient);
        $this->client = $client;
    }

    //save cart item
    public function cartUpdateBooking(Request $request)
    {
        //$cart_id = $request->cart_id;
        $employee_id = $request->employee_id;
        if (!isset($employee_id) && isset($request->partner_id)) {
            $employee_id = $request->partner_id;
        }
        $partner_id = $request->partner_id;
        $booking_date = $request->booking_date;
        $booking_start_time = $request->booking_start_time;

        $is_self_service_provider = 0;
        $partner = Partner::where('user_id', $partner_id)->first();
        if (isset($partner) && $partner->is_self_service_provider == 1) {
            $is_self_service_provider = $partner->is_self_service_provider;
        }

        $bookingData = [
            'partner_id' => $partner_id,
            'is_self_service_provider' => $is_self_service_provider,
            'employee_id' => $employee_id,
            'booking_date' => $booking_date,
            'booking_start_time' => $booking_start_time,
        ];

        if (session()->has('booking_data')) {
            session()->forget('booking_data');
        }

        session()->put('booking_data', json_encode($bookingData));

        return response([
            'success' => true,
            'message' => __("Booking item added successfully."),
        ]);
    }

    public function saveCartItem(Request $request)
    {

        //dd($request->all());
        if ($product = Product::find($request->product_id)) {

            if (Auth::user()) { //save to database

                if (Cart::where('user_id', Auth::user()->id)->exists()) {
                    $partner_user_id = Cart::where('user_id', Auth::user()->id)->first()->partner_id;
                    if ($product->user_id != $partner_user_id) {
                        return response([
                            'success' => false,
                            'message' => __("You can't booking from two different salons in a single appoinment. Do you want to empty cart and add a new booking? or keep your current booking."),
                        ]);
                    }
                } else {
                    $cart = new Cart();
                    $cart->user_id = Auth::user()->id;
                    $cart->partner_id = $product->user_id;
                    $cart->cart_items = '';
                    $cart->created_at = Carbon::now();
                    $cart->save();
                }

                if ($request->remove_cart) {
                    $quantity = (int) $request->quantity ?? null;

                    // Attempt to retrieve the cart for the authenticated user
                    $cart = Cart::where('user_id', Auth::user()->id)->first();

                    // Check if the cart exists
                    if ($cart) {
                        $cart_items = json_decode($cart->cart_items, true); // Decode cart items as associative array
                        $item_index = -1;

                        // Loop through cart items to find the item to delete or update
                        foreach ($cart_items as $key => $cart_item) {
                            if ($cart_item['product_id'] == $request->product_id) {
                                $item_index = $key;

                                break;

                            }
                        }

                        // If the item was found
                        if ($item_index != -1) {
                            if ($request->all_delete) {
                                // Remove the item if all_delete is true
                                // array_splice($cart_items, $item_index, 1);

                                $product_id_to_remove = $request->product_id;

                                $filtered_products = array_filter($cart_items, function ($product) use ($product_id_to_remove) {
                                    return $product['product_id'] != $product_id_to_remove;
                                });

                                $cart_items = array_values($filtered_products); // Re-index array
                            } else {
                                if (is_null($quantity) || $quantity >= $cart_items[$item_index]['quantity']) {
                                    // Remove the item if no quantity is provided or quantity is greater than or equal to the item's quantity
                                    array_splice($cart_items, $item_index, 1);
                                } else {
                                    // Reduce the item's quantity
                                    $cart_items[$item_index]['quantity'] -= $quantity;
                                }
                            }

                            // Check if the cart is now empty
                            if (empty($cart_items)) {
                                $cart->delete(); // Delete the cart record if no items remain
                            } else {
                                // Update the cart with the new items array
                                $cart->cart_items = json_encode($cart_items);
                                $cart->save();
                            }

                            return response([
                                'success' => true,
                                'message' => __("Item updated/removed successfully"),
                            ]);
                        } else {
                            // Log or handle the case where the item was not found in the cart
                            return response([
                                'success' => false,
                                'message' => __("Product ID {$request->product_id} not found in cart for user ID " . Auth::user()->id),
                            ]);
                        }
                    } else {
                        // Log or handle the case where no cart was found for the user
                        return response([
                            'success' => false,
                            'message' => __("No cart found for user ID " . Auth::user()->id),
                        ]);
                    }
                } else {
                    // Attempt to retrieve the cart for the authenticated user
                    $cart = Cart::where('user_id', Auth::user()->id)->first();
                    $cart_items = $cart ? json_decode($cart->cart_items, true) : [];

                    // Add the new item to the cart items array
                    $cart_items[] = [
                        'product_id' => $product->id,
                        'price' => $product->price,
                        'name' => $product->name,
                        'quantity' => 1,
                        'duration_minutes' => $product->duration_minutes,
                        'duration_hours' => $product->duration_hours,
                    ];

                    if ($cart) {
                        if (isset($product->service_type) && $product->service_type == "on-demand") {
                            //Remove cart before add new
                            Cart::where('user_id', Auth::user()->id)->delete();
                            // Add new
                            $cart = new Cart();
                            $cart->user_id = Auth::user()->id;
                            $cart->partner_id = $product->user_id;
                            $cart->cart_items = json_encode($cart_items);
                            $cart->created_at = Carbon::now();
                            $cart->save();
                            //dd("New Zero Request " ,$cart);
                        } else {

                            $priceZeroItemExists = false;
                            foreach ($cart_items as $item) {
                                if ($item['price'] == 0) {
                                    $priceZeroItemExists = true;
                                    break;
                                }
                            }

                            if ($priceZeroItemExists) {
                                Cart::where('user_id', Auth::user()->id)->delete();
                                $cart_items = [
                                    [
                                        'product_id' => $product->id,
                                        'price' => $product->price,
                                        'name' => $product->name,
                                        'quantity' => 1,
                                        'duration_minutes' => $product->duration_minutes,
                                        'duration_hours' => $product->duration_hours,
                                    ],
                                ];

                                $cart = new Cart();
                                $cart->user_id = Auth::user()->id;
                                $cart->partner_id = $product->user_id;
                                $cart->cart_items = json_encode($cart_items);
                                $cart->created_at = Carbon::now();
                                $cart->save();
                                //dd("Already Exist the Zeor " ,$cart);
                            } else {
                                // Update the existing cart
                                $cart->cart_items = json_encode($cart_items);
                                $cart->save();
                                //dd("Not Exist the Zero " ,$cart);
                            }
                        }
                    } else {
                        // Create a new cart
                        $cart = new Cart();
                        $cart->user_id = Auth::user()->id;
                        $cart->partner_id = $product->user_id;
                        $cart->cart_items = json_encode($cart_items);
                        $cart->created_at = Carbon::now();
                        $cart->save();
                    }

                    return response([
                        'success' => true,
                        'message' => __("Item added to cart successfully"),
                    ]);
                }
            } else { //save to session
                if (session()->has('partner_user_id')) {
                    $partner_user_id = session()->get('partner_user_id');
                    if ($product->user_id != $partner_user_id) {
                        return response([
                            'success' => false,
                            'message' => __("You can't booking from two different salons in a single appoinment. Do you want to empty cart and add a new booking? or keep your current booking."),
                        ]);
                    }
                } else {
                    session()->put('partner_user_id', $product->user_id);
                }

                if ($request->remove_cart) { //delete from cart
                    if (session()->has('cart_items')) {
                        $cart_items = session()->get('cart_items');
                        $cart_items = json_decode($cart_items);
                        $delete_key = "";
                        foreach ($cart_items as $key => $cart_item) {
                            if ($cart_item->product_id == $request->product_id) {
                                $delete_key = $key;
                            }
                        }
                        //remove item
                        array_splice($cart_items, $delete_key, 1);
                        if (empty($cart_items)) {
                            session()->forget('cart_items');
                            session()->forget('partner_user_id');
                        } else {
                            session()->put('cart_items', json_encode($cart_items));
                        }
                    }
                } else { //for add
                    if (session()->has('cart_items')) {
                        $cart_items = session()->get('cart_items');
                        $cart_items = json_decode($cart_items);

                        $cart_items[] = [
                            'product_id' => $product->id,
                            'price' => $product->price,
                            'name' => $product->name,
                            'quantity' => 1,
                            'duration_minutes' => $product->duration_minutes,
                            'duration_hours' => $product->duration_hours,
                        ];
                    } else {
                        $cart_items = [];
                        $cart_items[] = [
                            'product_id' => $product->id,
                            'price' => $product->price,
                            'name' => $product->name,
                            'quantity' => 1,
                            'duration_minutes' => $product->duration_minutes,
                            'duration_hours' => $product->duration_hours,
                        ];
                    }

                    session()->put('cart_items', json_encode($cart_items));
                }
            }

            return response([
                'success' => true,
                'message' => __("Cart item added successfull."),
            ]);
        } else {
            return response([
                'success' => false,
                'message' => __("Service not found!"),
            ]);
        }
    } //end method

    /*if ($request->remove_cart) { //delete from cart
    if (Cart::where('user_id', Auth::user()->id)->exists()) { //if exist
    $cart_items = Cart::where('user_id', Auth::user()->id)->first()->cart_items;
    $cart_items = json_decode($cart_items);
    $delete_key = "";
    //dd($cart_items);
    foreach ($cart_items as $key => $cart_item) {
    if ($cart_item->product_id == $request->product_id) {
    $delete_key = $key;
    }
    }

    //dd($cart_items,$delete_key);
    //remove item
    array_splice($cart_items, intval($delete_key), 1);
    //update cart

    if (empty($cart_items)) {
    Cart::where('user_id', Auth::user()->id)->delete();

    } else {
    Cart::where('user_id', Auth::user()->id)->update([
    'cart_items' => json_encode($cart_items),
    ]);

    }
    }
    } else { //for add
    if (Cart::where('user_id', Auth::user()->id)->exists()) { //if exist
    $cart_items = Cart::where('user_id', Auth::user()->id)->first()->cart_items;
    $cart_items = json_decode($cart_items);
    $cart_items[] = [
    'product_id' => $product->id,
    'price' => $product->price,
    'name' => $product->name,
    'quantity' => 1,
    'duration_minutes' => $product->duration_minutes,
    'duration_hours' => $product->duration_hours,
    ];
    //update cart
    Cart::where('user_id', Auth::user()->id)->update([
    'cart_items' => json_encode($cart_items),
    ]);
    } else {
    $cart_items = [];
    $cart_items[] = [
    'product_id' => $product->id,
    'price' => $product->price,
    'name' => $product->name,
    'quantity' => 1,
    'duration_minutes' => $product->duration_minutes,
    'duration_hours' => $product->duration_hours,
    ];

    $cart = new Cart();
    $cart->user_id = Auth::user()->id;
    $cart->partner_id = $product->user_id;
    $cart->cart_items = json_encode($cart_items);
    $cart->created_at = Carbon::now();
    $cart->save();
    }

    }*/

    public function oauth()
    {
        session_start();

        $rurl = route('oauthCallback');
        //        dd($rurl);
        $this->client->setRedirectUri($rurl);
        if (!isset($_GET['code'])) {
            $auth_url = $this->client->createAuthUrl();
            $filtered_url = filter_var($auth_url, FILTER_SANITIZE_URL);
            return redirect($filtered_url);
        } else {
            $this->client->authenticate($_GET['code']);
            $_SESSION['access_token'] = $this->client->getAccessToken();
            $variableName = session('google_calendar_redirect_url');
            return redirect()->away($variableName);
        }
    }

    // cart_view view
    public function cart_view()
    {
        //        dd('adil herr');
        //        session_start();
        //        if (isset($_SESSION['access_token']) && $_SESSION['access_token']) {
        //            dd($_SESSION['access_token']);
        $cart_id = "";
        $guest_user_id = "";
        if (session()->has('guest_user_id')) {
            $guest_user_id = session()->get('guest_user_id');
        }

        if (Auth::check()) {
            if ($cart_items = Cart::where('user_id', Auth::user()->id)->first()) {
                $cart_id = $cart_items->id;
                $partner_user_id = $cart_items->partner_id;
                //$user = User::find($partner_user_id);
                $user = User::with('partner_info')->where('id', $partner_user_id)->first();
            } else {
                return back()->withErrors(__('No Service Provider Found!'));
            }

            if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart = Cart::where('user_id', Auth::user()->id)->first();
                if (isset($cart)) {
                    $cart_items = $cart->cart_items;
                    $cart_id = $cart->id;
                }

                $cart_items = json_decode($cart_items);
            } else {
                $cart_items = [];
            }
        } else {
            if (session()->has('partner_user_id')) {
                $partner_user_id = session()->get('partner_user_id');

                $cart = Cart::where('partner_id', $partner_user_id)->first();
                if (isset($cart)) {
                    $cart_id = $cart->id;
                }
                //dd($partner_user_id,$cart);
                $user = User::with('partner_info')->where('id', $partner_user_id)->first();
            } else {
                return back()->withErrors(__('No Service Provider Found!'));
            }

            //if not login
            if (session()->has('cart_items')) {
                $cart_items = session()->get('cart_items');
                $cart_items = json_decode($cart_items);
            } else {
                $cart_items = [];
            }
        }

        $categories = [];
        $sub_categories = [];
        if (isset($partner_user_id)) {
            $categories = Category::where('user_id', $partner_user_id)->where('status', 1)->where('parent_id', 0)->orderBy('order_main', 'asc')->get();
            $parent_categories = Category::where('user_id', $partner_user_id)->where('status', 1)->where('parent_id', 0)->orderBy('order_main', 'asc')->get();
            if (count($parent_categories) > 0) {
                $sub_categories = Category::where('user_id', $partner_user_id)->where('status', 1)->where('parent_id', $parent_categories->first()->id)->orderBy('order_sub', 'asc')->get();
            }
        }

        $partnerActivePlan = "";
        $employees = "";
        $employee_user = "";
        if (empty($user)) {
            return back()->withErrors('Cart is Empty!');
        } else if (count($cart_items) < 1) {
            return back()->withErrors('Cart is Empty!');
        } else {
            $current_date = Carbon::now();
            if (isset($partner_user_id)) {
                $partnerActivePlan = PlanSubscription::where('user_id', $partner_user_id)->where('status', 'captured')->where('expiry_time', '>=', $current_date)->orderBy('created_at', 'desc')->first();
            }

            if (isset($partnerActivePlan) && $partnerActivePlan != null) {
                $employees = Employee::with('user_info')->where('partner_id', $user->id)
                    ->orderBy('user_id', 'ASC')
                    // ->distinct()
                    ->get();
            } else {
                // $employee = Employee::with('user_info')
                //     ->where('partner_id', $user->id)
                //     ->orderBy('user_id', 'ASC')
                //     ->first();
                // if ($employee->user_id) {
                //     $employee_user = User::find($employee->user_id);
                // }
                //dd($employees);
                $employee_user = User::find($user->id);
                // dd($employee_user);
            }
        }
        //update the cart items for skipping same product show multiple time
        $collection_cart_items = collect($cart_items);
        $grouped_items = $collection_cart_items->groupBy('product_id');

        $cart_items = [];
        $product = [];
        foreach ($grouped_items as $grouped_item) {
            $product = Product::find($grouped_item->first()->product_id);
            //dd($product);
            if ($product && $product->service_type == "on-demand") {
                $cart_items = [];
            }
            $cart_items[] = [
                'product_id' => $grouped_item->first()->product_id,
                'price' => $grouped_item->first()->price,
                'name' => $grouped_item->first()->name,
                'quantity' => $grouped_item->count(),
                'duration_minutes' => $grouped_item->first()->duration_minutes,
                'duration_hours' => $grouped_item->first()->duration_hours,
            ];

            if ($product->service_type == "on-demand") {
                break;
            }
        }

        //dd($cart_items);
        //        } else {
        //            return redirect()->route('oauthCallback');

        //        }

        $currentDate = Carbon::now()->toDateString();
        //            dd($currentDate, $partner_user_id);
        $todayBookings = Booking::where('partner_id', $partner_user_id)->where('booking_date', $currentDate)->get();
        //dd($cart_id,$cart_items);
        $searchCategory = null;
        $cat_id = null;
        $getSeoData = null;
        $getSeoCityData = null;

       
            $partner_category = PartnerCategory::where('name', $searchCategory)->first();

            if ($partner_category) {
                $cat_id = $partner_category->id;
            }
        $categoriesSimple = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
        return view('cart_view', compact('cat_id','categoriesSimple','searchCategory','cart_id', 'cart_items', 'user', 'employees', 'todayBookings', 'categories', 'parent_categories', 'product', 'partnerActivePlan', 'employee_user'));
    } //end method

    // clear cart method
    public function clearCart()
    {
        if (Auth::check() && Cart::where('user_id', Auth::user()->id)->exists()) { //if exist
            Cart::where('user_id', Auth::user()->id)->delete();
        }

        if (session()->has('cart_items')) {
            session()->forget('cart_items');
            session()->forget('partner_user_id');
        }

        return response()->json([
            'success' => true,
            'message' => __('Cart clear successfully'),
        ]);
    } //end method

    //checkAvailability
    public function checkAvailability(Request $request)
    {
        
        try {
            //get selected date
            $search_date_time = $request->search_date;
            $search_day = date('l', strtotime($search_date_time));
            $search_date = date('Y-m-d', strtotime($search_date_time));

            $current_date = Carbon::today();

            $available_dates = [
                'from' => date('Y-m-d', strtotime($current_date)),
                'to' => date('Y-m-d', strtotime($current_date->addDays(30))),
            ];

            $partner_data = User::whereUsername($request->username)->first();

            $totalOccupiedPartnerSlots = 0;
            $partnerSlots = [];

            if (isset($partner_data)) {
                $partnerSlots = OffDay::where('user_id', $partner_data->id)->where('date', $search_date)->first();
            }

            if (isset($partnerSlots) && $partnerSlots->off_time != null) {

                $partner_active_bookings = Booking::where('booking_date', $search_date)
                    ->where('status', '!=', 'cancel')
                    ->where('partner_id', $partner_data->id)
                    ->where('employee_id', $partner_data->id)
                    ->count();

                $partnerOccupiedSlots = count(json_decode($partnerSlots->off_time));

                $totalOccupiedPartnerSlots = $partner_active_bookings + $partnerOccupiedSlots;
            } else if (isset($partnerSlots) && $partnerSlots->off_time == null) {

                return response()->json([
                    'available_dates' => $available_dates,
                    'schedule_not_available' => true,
                    'message' => __('Today is partner Off day'),
                ]);
            }

            if (isset($partner_data) && isset($request->user_id) && $partner_data->id == $request->user_id) {

                $user = $partner_data;
            } else if (isset($request->user_id) && $request->user_id != null) {

                if ($request->user_id > 0) {

                    $user = User::find($request->user_id);
                } else if ($request->user_id == 0 && isset($partner_data)) {

                    $user = $partner_data;
                }               
            }

            if (!$user) {
                return response()->json([
                    'success' => true,
                    'message' => __('Invalid Request, User Not found!'),
                ]);
            }

            if (isset($partner_data->id)) {
                $partner_id = $partner_data->id;
            } else if (isset($user->role_name) && ($user->role_name == "employee" || $user->role_name == "Employee")) {
                $employeeDetails = Employee::where('user_id', $user->id)->first();
                if (isset($employeeDetails) && $employeeDetails != null) {
                    $partner_id = $employeeDetails->partner_id;
                }
            }

            if (isset($partner_id) && $partner_id != null) {
                $schedule_data = Schedule::where('user_id', $partner_id)->first();
            } else if (isset($user) && $user->id != null) {
                $schedule_data = Schedule::where('user_id', $user->id)->first();
            }

            //calender enable dates
            // $advance_booking_available = Setting::getOption('ADVANCE_BOOKING_AVAILABE_MAX');

            $original = new \DateTime("now", new \DateTimeZone('UTC'));
            $timezoneName = timezone_name_from_abbr("", $request->timezone_offset_minutes * 60, false);
            if ($timezoneName) {
                $modified = $original->setTimezone(new \DateTimezone($timezoneName));
            }

            $isBlockedHoliday = "";
            if (isset($schedule_data->isBlockedHoliday) && $schedule_data->isBlockedHoliday != null) {
                $isBlockedHoliday = $schedule_data->isBlockedHoliday;
            }

            //check holiday
            if ($isBlockedHoliday) {
                if (isPublicHoliday(Carbon::parse($search_date))) {
                    return response()->json([
                        'available_dates' => $available_dates,
                        'schedule_not_available' => true,
                        'message' => __('Today is a public holiday! Enjoy your day off!'),
                    ]);
                }
            }

            $selected_date_schedule = "";
            if (isset($schedule_data->json_data) && $schedule_data->json_data != null) {
                $schedule_data = json_decode($schedule_data->json_data);
                $collection = collect($schedule_data); //create new collection
                $selected_date_schedule = $collection->where('day', $search_day)->first();
            }

            // Fetch off times from OffDay model
            $offTimes = OffDay::where('user_id', $user->id)->where('date', $search_date)->first();
            // Check Off Day
            if (isset($offTimes) && $offTimes->off_time == null) {
                return response()->json([
                    'available_dates' => $available_dates,
                    'schedule_not_available' => true,
                    'message' => __('Today is partner Off day'),
                ]);
            }

            $offTimeRanges = [];

            if ($offTimes && $offTimes->off_time != null) {
                // Convert off times to timestamp ranges
                $offTimesArray = json_decode($offTimes->off_time);
                foreach ($offTimesArray as $offTimeArray) {
                    $openDateTime = strtotime($offTimeArray->open_time);
                    $closeDateTime = strtotime($offTimeArray->close_time);
                    $offTimeRanges[] = ['open' => $openDateTime, 'close' => $closeDateTime];
                }
            }

            //  dd($offTimeRanges);

            if (isset($selected_date_schedule->closed) && $selected_date_schedule->closed != null) {

                return response()->json([
                    'available_dates' => $available_dates,
                    'schedule_not_available' => true,
                    'message' => __('No schedule available on this selected date'),
                ]);
            } else {

                $open_date_time = "";
                if (isset($selected_date_schedule->open_time) && $selected_date_schedule->open_time != null) {
                    $open_date_time = date('Y-m-d H:i:s', strtotime($selected_date_schedule->open_time));
                }
                $close_date_time = "";
                if (isset($selected_date_schedule->close_time) && $selected_date_schedule->close_time != null) {
                    $close_date_time = date('Y-m-d H:i:s', strtotime($selected_date_schedule->close_time));
                }

                $t1 = strtotime($open_date_time); //open time
                $t2 = strtotime($close_date_time); //close time

                $interval = 60 * Setting::getOption('BOOKING_TIME_INTERVAL'); //get the minute interval
                $available_time = [];
                if (isset($t1) && $t1 != null && isset($t2) && $t2 != null) {
                    for ($i = $t1; $i < $t2; $i += $interval) {
                        $isOffTime = false;
                        foreach ($offTimeRanges as $offTimeRange) {
                            if ($i >= $offTimeRange['open'] && $i < $offTimeRange['close']) {
                                $isOffTime = true;
                                break;
                            }
                        }

                        if (!$isOffTime) {
                            //check if already have booking in this day
                            $exisitng_booking = Booking::where('booking_date', $search_date)
                                ->where('booking_start_time', '<', date("H:i:s", $i))
                                ->where('booking_end_time', '>', date("H:i:s", $i))
                                ->where('status', '!=', 'cancel')
                                ->where('partner_id', $partner_id)
                                ->where('employee_id', $user->id)
                                ->exists();

                            if (!$exisitng_booking) {
                                if (strtotime($search_date_time) == strtotime(date('m/d/Y'))) {
                                    $current_date_time = date('Y-m-d H:i:s');
                                    if ($i > strtotime($current_date_time)) { // if the schedule is grater than current time
                                        $available_time[] = [
                                            'formated_time' => date('H:i', $i),
                                            'time_value' => date('H:i', $i),
                                        ];
                                    }
                                } else {
                                    $available_time[] = [
                                        'formated_time' => date('H:i', $i),
                                        'time_value' => date('H:i', $i),
                                    ];
                                }
                            }
                        }
                    }
                }

                //merge the available schedule
                $available_schedules = [
                    'available_times' => $available_time,
                ];

                return response()->json([
                    'employee_data' => $user,
                    'available_dates' => $available_dates,
                    'available_schedules' => $available_schedules,
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => true,
                'error' => $e->getMessage() . " Line no " . $e->getLine(),
            ]);
        }
    } //end method


// public function checkAvailability(Request $request)
// {
//     try {
//         // Get selected date
//         $search_date_time = $request->search_date;
//         Log::info('Selected date time: ' . $search_date_time);

//         $search_day = date('l', strtotime($search_date_time));
//         $search_date = date('Y-m-d', strtotime($search_date_time));

//         Log::info('Search day: ' . $search_day);
//         Log::info('Search date: ' . $search_date);

//         $current_date = Carbon::today();

//         $available_dates = [
//             'from' => date('Y-m-d', strtotime($current_date)),
//             'to' => date('Y-m-d', strtotime($current_date->addDays(30))),
//         ];

//         Log::info('Available dates: ', $available_dates);

//         $partner_data = User::whereUsername($request->username)->first();
//         Log::info('Partner data: ', (array)$partner_data);

//         $totalOccupiedPartnerSlots = 0;
//         $partnerSlots = [];

//         if (isset($partner_data)) {
//             $partnerSlots = OffDay::where('user_id', $partner_data->id)->where('date', $search_date)->first();
//             Log::info('Partner slots: ', (array)$partnerSlots);
//         }

//         if (isset($partnerSlots) && $partnerSlots->off_time != null) {
//             $partner_active_bookings = Booking::where('booking_date', $search_date)
//                 ->where('status', '!=', 'cancel')
//                 ->where('partner_id', $partner_data->id)
//                 ->where('employee_id', $partner_data->id)
//                 ->count();
//             Log::info('Partner active bookings: ' . $partner_active_bookings);

//             $partnerOccupiedSlots = count(json_decode($partnerSlots->off_time));
//             Log::info('Partner occupied slots: ' . $partnerOccupiedSlots);

//             $totalOccupiedPartnerSlots = $partner_active_bookings + $partnerOccupiedSlots;
//             Log::info('Total occupied partner slots: ' . $totalOccupiedPartnerSlots);
//         } elseif (isset($partnerSlots) && $partnerSlots->off_time == null) {
//             Log::info('No off time for partner.');

//             return response()->json([
//                 'available_dates' => $available_dates,
//                 'schedule_not_available' => true,
//                 'message' => __('Today is partner Off day'),
//             ]);
//         }

//         // Initialize $user variable
//         $user = null;

//         if (isset($partner_data) && isset($request->user_id) && $partner_data->id == $request->user_id) {
//             $user = $partner_data;
//             Log::info('User is partner: ', (array)$user);
//         } elseif (isset($request->user_id) && $request->user_id != null) {
//             if ($request->user_id > 0) {
//                 $user = User::find($request->user_id);
//                 Log::info('User found by ID: ', (array)$user);
//             } elseif ($request->user_id == 0 && isset($partner_data)) {
//                 $user = $partner_data;
//                 Log::info('User is partner by user ID 0: ', (array)$user);
//             }               
//         }

//         if (!$user) {
//             Log::error('Invalid Request, User Not found!');
//             return response()->json([
//                 'success' => true,
//                 'message' => __('Invalid Request, User Not found!'),
//             ]);
//         }

//         $partner_id = $partner_data->id ?? null;
//         Log::info('Partner ID: ' . $partner_id);

//         if (!isset($partner_id) && isset($user->role_name) && ($user->role_name == "employee" || $user->role_name == "Employee")) {
//             $employeeDetails = Employee::where('user_id', $user->id)->first();
//             if (isset($employeeDetails)) {
//                 $partner_id = $employeeDetails->partner_id;
//                 Log::info('Partner ID from employee details: ' . $partner_id);
//             }
//         }

//         $schedule_data = null;
//         if (isset($partner_id)) {
//             $schedule_data = Schedule::where('user_id', $partner_id)->first();
//             Log::info('Schedule data for partner: ', (array)$schedule_data);
//         } elseif (isset($user->id)) {
//             $schedule_data = Schedule::where('user_id', $user->id)->first();
//             Log::info('Schedule data for user: ', (array)$schedule_data);
//         }

//         // Calendar enable dates
//         $original = new \DateTime("now", new \DateTimeZone('UTC'));
//         $timezoneName = timezone_name_from_abbr("", $request->timezone_offset_minutes * 60, false);
//         if ($timezoneName) {
//             $original->setTimezone(new \DateTimezone($timezoneName));
//         }

//         $isBlockedHoliday = $schedule_data->isBlockedHoliday ?? "";
//         Log::info('Is blocked holiday: ' . $isBlockedHoliday);

//         // Check holiday
//         if ($isBlockedHoliday && isPublicHoliday(Carbon::parse($search_date))) {
//             Log::info('Today is a public holiday.');

//             return response()->json([
//                 'available_dates' => $available_dates,
//                 'schedule_not_available' => true,
//                 'message' => __('Today is a public holiday! Enjoy your day off!'),
//             ]);
//         }

//         $selected_date_schedule = "";
//         if (isset($schedule_data->json_data)) {
//             $schedule_data_json = json_decode($schedule_data->json_data);
//             $collection = collect($schedule_data_json);
//             $selected_date_schedule = $collection->where('day', $search_day)->first();
//             Log::info('Selected date schedule: ', (array)$selected_date_schedule);
//         }

//         $offTimes = OffDay::where('user_id', $user->id)->where('date', $search_date)->first();
//         Log::info('Off times: ', (array)$offTimes);

//         if (isset($offTimes) && $offTimes->off_time == null) {
//             Log::info('Today is partner Off day.');

//             return response()->json([
//                 'available_dates' => $available_dates,
//                 'schedule_not_available' => true,
//                 'message' => __('Today is partner Off day'),
//             ]);
//         }

//         $offTimeRanges = [];
//         if (isset($offTimes->off_time)) {
//             $offTimesArray = json_decode($offTimes->off_time);
//             foreach ($offTimesArray as $offTimeArray) {
//                 $openDateTime = strtotime($offTimeArray->open_time);
//                 $closeDateTime = strtotime($offTimeArray->close_time);
//                 $offTimeRanges[] = ['open' => $openDateTime, 'close' => $closeDateTime];
//             }
//             Log::info('Off time ranges: ', $offTimeRanges);
//         }

//         if (isset($selected_date_schedule->closed)) {
//             Log::info('No schedule available on this selected date.');

//             return response()->json([
//                 'available_dates' => $available_dates,
//                 'schedule_not_available' => true,
//                 'message' => __('No schedule available on this selected date'),
//             ]);
//         }

//         $open_date_time = $selected_date_schedule->open_time ? date('Y-m-d H:i:s', strtotime($selected_date_schedule->open_time)) : "";
//         $close_date_time = $selected_date_schedule->close_time ? date('Y-m-d H:i:s', strtotime($selected_date_schedule->close_time)) : "";

//         $t1 = strtotime($open_date_time);
//         $t2 = strtotime($close_date_time);
//         $interval = 60 * Setting::getOption('BOOKING_TIME_INTERVAL');
//         $available_time = [];

//         Log::info('Open time: ' . $open_date_time);
//         Log::info('Close time: ' . $close_date_time);

//         if ($t1 && $t2) {
//             for ($i = $t1; $i < $t2; $i += $interval) {
//                 $isOffTime = false;
//                 foreach ($offTimeRanges as $offTimeRange) {
//                     if ($i >= $offTimeRange['open'] && $i < $offTimeRange['close']) {
//                         $isOffTime = true;
//                         break;
//                     }
//                 }

//                 if (!$isOffTime) {
//                     $existing_booking = Booking::where('booking_date', $search_date)
//                         ->where('booking_start_time', '<', date("H:i:s", $i))
//                         ->where('booking_end_time', '>', date("H:i:s", $i))
//                         ->where('status', '!=', 'cancel')
//                         ->where('partner_id', $partner_id)
//                         ->where('employee_id', $user->id)
//                         ->exists();

//                     Log::info('Checking existing booking for time: ' . date("H:i:s", $i) . ' - Exists: ' . ($existing_booking ? 'Yes' : 'No'));

//                     if (!$existing_booking) {
//                         $current_date_time = date('Y-m-d H:i:s');
//                         if (strtotime($search_date_time) == strtotime(date('m/d/Y')) && $i > strtotime($current_date_time)) {
//                             $available_time[] = date('H:i:s', $i);
//                             Log::info('Available time added: ' . date('H:i:s', $i));
//                         } elseif (strtotime($search_date_time) > strtotime(date('m/d/Y'))) {
//                             $available_time[] = date('H:i:s', $i);
//                             Log::info('Available time added for future date: ' . date('H:i:s', $i));
//                         }
//                     }
//                 }
//             }
//         }

//         if (empty($available_time)) {
//             Log::info('No available time slots found.');

//             return response()->json([
//                 'available_dates' => $available_dates,
//                 'schedule_not_available' => true,
//                 'message' => __('No available time slots found!'),
//             ]);
//         }

//         Log::info('Available time slots: ', $available_time);
//         return response()->json([
//             'available_dates' => $available_dates,
//             'available_time' => $available_time,
//         ]);

//     } catch (\Exception $e) {
//         Log::error('Error occurred in checkAvailability: ' . $e->getMessage());

//         return response()->json([
//             'success' => false,
//             'message' => __('An error occurred. Please try again later.'),
//         ], 500);
//     }
// }



    public function checkBooking(Request $request)
    {
        $selectedDate = $request->search_date; // Assuming you're receiving the date as input

        // Convert the date to the appropriate format (if needed)
        $date = Carbon::parse($selectedDate)->format('Y-m-d');
        $usersWithBookings = User::with(['bookings' => function ($query) use ($date) {
            $query->whereDate('booking_date', $date);
        }])->whereUsername($request->username)->first();

        return response()->json([
            'usersWithBookings' => $usersWithBookings->bookings,
            'message' => __('No booking availables'),
        ]);
    }

    public function adiltesttingn()
    {
        $current_date = Carbon::today();
        $available_dates = [
            'from' => date('Y-m-d', strtotime($current_date)),
            'to' => date('Y-m-d', strtotime($current_date->addDays(30))),
        ];
        Log::info('Testnignglskdjflsd');
        dd($available_dates);
        dd('adil heree');
    }
}
