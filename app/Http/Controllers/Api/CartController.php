<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cart;
use App\Models\Employee;
use App\Models\OffDay;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // cart_view view
    public function cart_view(Request $request)
    {

        if (Auth::check()) {
//            dd(Auth::user()->id);
            if ($cart_items = Cart::where('user_id', Auth::user()->id)->first()) {
//                dd('adil');
                $partner_user_id = $cart_items->partner_id;
                $user = User::find($partner_user_id);
                $partner = Partner::select('id', 'category_id', 'shop_name')->where('user_id', $partner_user_id)
                    ->when($request->longitude and $request->latitude, function ($query) use ($request) {
                        $query->addSelect(DB::raw("(6371000 * acos(
                            cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                            sin(radians($request->latitude)) * sin(radians(latitude))
                        )) AS distance"));
                    })
                    ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
                    ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
                    ->first();
                if(isset($partner->shop_name) && $partner->shop_name != null)
                $user->shop_name = $partner->shop_name;
                if(isset($partner->distance) && $partner->distance != null)
                $user->distance = $partner->distance;
                if(isset($partner->total_reviews) && $partner->total_reviews != null)
                $user->total_reviews = $partner->total_reviews;
                if(isset($partner->average_ratings) && $partner->average_ratings != null)
                $user->average_ratings = $partner->average_ratings;
                if(isset($partner->category->name) && $partner->category->name != null)
                $user->category_name = $partner->category->name;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => __('No Service Provider Found!'),
                ], 403);

            }

            if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart_items = Cart::where('user_id', Auth::user()->id)->first()->cart_items;
                $cart_items = json_decode($cart_items);

            } else {
                $cart_items = [];

            }

        } else {
            if (session()->has('partner_user_id')) {
                $partner_user_id = session()->get('partner_user_id');
                $user = User::find($partner_user_id);
                $partner = Partner::select('shop_name')->where('user_id', $partner_user_id)
                    ->when($request->longitude and $request->latitude, function ($query) use ($request) {
                        $query->addSelect(DB::raw("(6371000 * acos(
                            cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
                            sin(radians($request->latitude)) * sin(radians(latitude))
                        )) AS distance"));
                    })
                    ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
                    ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
                    ->first();

                if(isset($partner->shop_name) && $partner->shop_name != null)
                    $user->shop_name = $partner->shop_name;
                if(isset($partner->distance) && $partner->distance != null)
                    $user->distance = $partner->distance;
                if(isset($partner->total_reviews) && $partner->total_reviews != null)
                    $user->total_reviews = $partner->total_reviews;
                if(isset($partner->average_ratings) && $partner->average_ratings != null)
                    $user->average_ratings = $partner->average_ratings;
                if(isset($partner->category->name) && $partner->category->name != null)
                    $user->category_name = $partner->category->name;

//                $user->distance = $partner->distance;
//                $user->total_reviews = $partner->total_reviews;
//                $user->shop_name = $partner->shop_name;
//                $user->average_ratings = $partner->average_ratings;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => __('No Service Provider Found!'),
                ], 403);
            }

            //if not login
            if (session()->has('cart_items')) {
                $cart_items = session()->get('cart_items');
                $cart_items = json_decode($cart_items);
            } else {
                $cart_items = [];
            }
        }

        // dd($cart_items);
        if (empty($user)) {
            return response()->json([
                'success' => true,
                'message' => __('Cart is Empty!'),
            ], 200);
        } else if (!isset($cart_items) || count($cart_items) == 0) {
            return response()->json([
                'success' => true,
                'message' => __('Cart is Empty!'),
            ], 200);
        } else {
            //add partner as employee also
            // $employees = [];

            // $employees[] = [
            //     'id' => 0,
            //     'user_id' => $user->id,
            //     'partner_id' => $user->id,
            //     'deleted_at' => null,
            //     'created_at' => Carbon::now(),
            //     'updated_at' => Carbon::now(),
            //     'user_info' => [
            //         'id' => $user->id,
            //         'name' => 'Any',
            //         'username' => $user->username,
            //         'email' => $user->email,
            //         'avatar' => $user->avatar,
            //     ],
            // ];
            // $employeesa = Employee::with('user_info')->where('partner_id', $user->id)
            //     ->orderBy('user_id', 'ASC')
            //     ->get();
            // $employees[] = $employeesa->toArray()[0];

            $employees = Employee::with('user_info')->where('partner_id', $user->id)
                ->orderBy('user_id', 'ASC')
                ->get();
        }
        //update the cart items for skipping same product show multiple time
        $collection_cart_items  = collect($cart_items);
        $grouped_items          = $collection_cart_items->groupBy('product_id');

        $cart_items             = [];
        $product_ids            = [];
        foreach ($grouped_items as $grouped_item) {
            $product_ids[]      = $grouped_item->first()->product_id;

            $price              = $grouped_item->first()->price;
            if($grouped_item->count() > 1){
                $price          = $price * $grouped_item->count();
            }
            $cart_items[] = [
                'product_id' => $grouped_item->first()->product_id,
                'price' => $price,
                'name' => $grouped_item->first()->name,
                'quantity' => $grouped_item->count(),
                'duration_minutes' => $grouped_item->first()->duration_minutes,
                'duration_hours' => $grouped_item->first()->duration_hours,
            ];
        }
        //find same services
        $same_services  =   [];
        $same_services  =   Product::select('id', 'name', 'price','old_price','details','service_type')->where('user_id', $user->id)
            ->whereNotIn('id', $product_ids)
            ->where('status', 'active')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'cart_items' => $cart_items,
            'user' => $user,
            'employees' => $employees,
            'same_services' => $same_services,
        ], 200);

    } //end method

    //save cart item
    public function saveCartItem(Request $request)
    {
        $quantity = 1;
        /*if(isset($request->quantity) && $request->quantity != null){
            $quantity = intval($request->quantity);
        }
        */
        if ($product = Product::find($request->product_id)) {
            //$product_price    = $quantity * $product->price;

            $product_price      = $product->price;
            if (Auth::user()) {


                //save to database
                if (Cart::where('user_id', Auth::user()->id)->exists()) {
                    $partner_user_id = Cart::where('user_id', Auth::user()->id)->first()->partner_id;
                    if ($product->user_id != $partner_user_id) {
                        return response()->json([
                            'success' => false,
                            'message' => __("You can't booking from two different salons in a single appointment. Do you want to empty cart and add a new booking? or keep your current booking."),
                        ], 304);
                    }
                } else {
                    $cart = new Cart();
                    $cart->user_id      = Auth::user()->id;
                    $cart->partner_id   = $product->user_id;
                    $cart->cart_items   = '';
                    $cart->created_at   = Carbon::now();
                    $cart->save();
                }

                if ($request->remove_cart) { //delete from cart
                    if (Cart::where('user_id', Auth::user()->id)->exists()) { //if exist
                        $cart_items = Cart::where('user_id', Auth::user()->id)->first()->cart_items;
                        $cart_items = json_decode($cart_items);
                        $delete_key = "";
                        foreach ($cart_items as $key => $cart_item) {
                            if ($cart_item->product_id == $request->product_id) {
                                $delete_key = $key;
                            }
                        }
                        //remove item
                        array_splice($cart_items, $delete_key, 1);
                        //update cart
                        if (empty($cart_items)) {
                            Cart::where('user_id', Auth::user()->id)->delete();

                        } else {
                            Cart::where('user_id', Auth::user()->id)->update([
                                'cart_items' => json_encode($cart_items),
                            ]);

                        }
                    }
                    return response()->json([
                        'success' => true,
                        'message' => __("Cart item deleted successfull."),
                    ]);
                } else { //for add
                    if (Cart::where('user_id', Auth::user()->id)->exists()) {
                        //if exist
                        if($product->service_type == "on-demand")
                        {
                            Cart::where('user_id', Auth::user()->id)->delete();
                            $cart_items     = [];

                            $cart_items[]   = [
                                'product_id' => $product->id,
                                'price' => $product_price,
                                'name' => $product->name,
                                'quantity' => $quantity,
                                'duration_minutes' => $product->duration_minutes,
                                'duration_hours' => $product->duration_hours,
                            ];

                            $cart               = new Cart();
                            $cart->user_id      = Auth::user()->id;
                            $cart->partner_id   = $product->user_id;
                            $cart->cart_items   = json_encode($cart_items);
                            $cart->created_at   = Carbon::now();
                            $cart->save();

                        } else {

                            $cart_items     =   Cart::where('user_id', Auth::user()->id)->first()->cart_items;
                            //$cart_items = json_decode($cart_items);
                            $cart_items     =   json_decode($cart_items, true);
                            // Check if any existing On-Request cart item has a price of 0
                            $priceZeroItemExists = false;
                            foreach ($cart_items as $item) {
                                if ($item['price'] == 0) {
                                    $priceZeroItemExists = true;
                                    break;
                                }
                            }

                            if ($priceZeroItemExists) {
                                // Delete the existing On-Request Item before add new item
                                //$cart->delete();
                                Cart::where('user_id', Auth::user()->id)->delete();

                                $cart_items = [
                                    [
                                        'product_id' => $product->id,
                                        'price' => $product_price,
                                        'name' => $product->name,
                                        'quantity' => $quantity,
                                        'duration_minutes' => $product->duration_minutes,
                                        'duration_hours' => $product->duration_hours,
                                    ]
                                ];

                                $cart               = new Cart();
                                $cart->user_id      = Auth::user()->id;
                                $cart->partner_id   = $product->user_id;
                                $cart->cart_items   = json_encode($cart_items);
                                $cart->created_at   = Carbon::now();
                                $cart->save();

                            } else {

                                // update Cart items
                                $cart_items[] = [
                                    'product_id' => $product->id,
                                    'price' => $product_price,
                                    'name' => $product->name,
                                    'quantity' => $quantity,
                                    'duration_minutes' => $product->duration_minutes,
                                    'duration_hours' => $product->duration_hours,
                                ];
                                //update cart
                                Cart::where('user_id', Auth::user()->id)->update([
                                    'cart_items' => json_encode($cart_items),
                                ]);

                            }
                        }

                    } else {

                        $cart_items = [];
                        $cart_items[] = [
                            'product_id' => $product->id,
                            'price' => $product_price,
                            'name' => $product->name,
                            'quantity' => $quantity,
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
                    return response()->json([
                        'success' => true,
                        'message' => __("Cart item added successfull."),
                    ]);

                }
            } else { //save to session
                if (session()->has('partner_user_id')) {
                    $partner_user_id = session()->get('partner_user_id');
                    if ($product->user_id != $partner_user_id) {
                        return response()->json([
                            'success' => false,
                            'message' => __("You can't booking from two different salons in a single appointment. Do you want to empty cart and add a new booking? or keep your current booking."),
                        ], 403);
                    }
                } else {
                    session()->put('partner_user_id', $product->user_id);
                }

                if ($request->remove_cart) { //remove from cart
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
                            'price' => $product_price,
                            'name' => $product->name,
                            'quantity' => $quantity,
                            'duration_minutes' => $product->duration_minutes,
                            'duration_hours' => $product->duration_hours,
                        ];
                    } else {
                        $cart_items = [];
                        $cart_items[] = [
                            'product_id' => $product->id,
                            'price' => $product_price,
                            'name' => $product->name,
                            'quantity' => $quantity,
                            'duration_minutes' => $product->duration_minutes,
                            'duration_hours' => $product->duration_hours,
                        ];
                    }

                    session()->put('cart_items', json_encode($cart_items));
                }
            }

            return response()->json([
                'success' => true,
                'message' => __("Cart item added successfull."),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __("Service not found!"),
            ]);
        }
    } //end method


    // update cart quantity
    public function updateCartQuantity(Request $request)
    {
        if(isset($request->quantity) && $request->quantity != null){
            $quantity = intval($request->quantity);
        }else{
            return response()->json([
                'success' => false,
                'message' => __('Cart Quantity not found'),
            ]);
        }

        if ($product = Product::find($request->product_id)) {

            $product_price      =       $quantity * $product->price;

            if (session()->has('cart_items')) {
                $cart_items = session()->get('cart_items');
                //$cart_items = json_decode($cart_items);
                $cart_items[] = [
                    'product_id' => $product->id,
                    'price' => $product_price,
                    'name' => $product->name,
                    'quantity' => $quantity,
                    'duration_minutes' => $product->duration_minutes,
                    'duration_hours' => $product->duration_hours,
                ];

                session()->put('cart_items', json_encode($cart_items));

            } else if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart_items     = Cart::where('user_id', Auth::user()->id)->first();
                if(isset($cart_items)){
                    //$cart_items = json_decode($cart_items->cart_items);
                    $cartId                 = $cart_items->id;

                    $cart_items[]           = [
                        'product_id'        => $product->id,
                        'price'             => $product_price,
                        'name'              => $product->name,
                        'quantity'          => $quantity,
                        'duration_minutes'  => $product->duration_minutes,
                        'duration_hours'    => $product->duration_hours,
                    ];

                    $cart_items->cart_items = json_encode($cart_items);
                    $cart_items->save();
                }
            }

            return response()->json([
                'success' => true,
                'message' => __('Cart quantity updated successfully'),
            ]);
        }else{
            return response()->json([
                'success' => false,
                'message' => __('Cart Product not found'),
            ]);
        }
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
            $search_date_time       =   $request->search_date;
            $search_day             =   date('l', strtotime($search_date_time));
            $search_date            =   date('Y-m-d', strtotime($search_date_time));

            $current_date           =   Carbon::today();
            $available_dates        =   [
                'from' => date('Y-m-d', strtotime($current_date)),
                'to' => date('Y-m-d', strtotime($current_date->addDays(30))),
            ];

            $partner_data           =   User::whereUsername($request->username)->first();

            $totalOccupiedPartnerSlots  =   0;
            $partnerSlots    =   [];

            if(isset($partner_data)){
                $partnerSlots    =   OffDay::where('user_id', $partner_data->id)->where('date', $search_date)->first();
            }
            //&&  $partnerSlots->off_time == null
             if (isset($partnerSlots)  && isset($partnerSlots['off_time']) && $partnerSlots['off_time'] === null) {

                return response()->json([
                    'available_dates' => $available_dates,
                    'schedule_not_available' => true,
                    'message' => __('Today is partner Off day'),
                ]);
            }

            if(isset($partner_data) && isset($request->user_id) && $partner_data->id  ==  $request->user_id){

                $user = $partner_data;

            } else if (isset($request->user_id) && $request->user_id != null) {

                if($request->user_id > 0) {

                    $user   =   User::find($request->user_id);

                } else if ($request->user_id == 0 && isset($partner_data)) {

                    $user   =   $partner_data;

                }
                /*
                else if ($request->user_id == 0 && isset($partner_data)) {

                    if (isset($partnerSlots) && $partnerSlots->off_time != null) {

                        $partner_active_bookings   =   Booking::where('booking_date', $search_date)
                            ->where('status', '!=', 'cancel')
                            ->where('partner_id', $partner_data->id)
                            ->where('employee_id',$partner_data->id)
                            ->count();

                        $partnerOccupiedSlots        =  count(json_decode($partnerSlots->off_time));

                        $totalOccupiedPartnerSlots   =  $partner_active_bookings + $partnerOccupiedSlots;

                    }

                    $allEmployees            =   Employee::where('partner_id', $partner_data->id)->get();
                    $employeeData            = [];
                    $employeeWithLowestSlots = [];
                    if (isset($allEmployees) && !$allEmployees->isEmpty()) {
                        foreach ($allEmployees as $employee) {
                            // Fetch off times from OffDay model
                            $offTimes = OffDay::where('user_id', $employee->user_id)->where('date', $search_date)->first();
                            // Check Off Day
                            if (isset($offTimes) && $offTimes->off_time != null) {

                                $total_active_booking   =   Booking::where('booking_date', $search_date)
                                    ->where('status', '!=', 'cancel')
                                    ->where('partner_id', $employee->partner_id)
                                    ->where('employee_id',$employee->user_id)
                                    ->count();

                                $occupiedSlots      =   count(json_decode($offTimes->off_time));

                                $employeeData[] = [
                                    'employee_id' => $employee->id,
                                    'occoupied_slots' => $occupiedSlots,
                                    'total_bookings' => $total_active_booking,
                                ];

                                // Find the employee with the lowest occupied slots
                                if (!empty($employeeData)) {
                                    usort($employeeData, function ($a, $b) {
                                        return ($a['occoupied_slots'] + $a['total_bookings']) <=> ($b['occoupied_slots'] + $b['total_bookings']);
                                    });
                                    if(isset($employeeData[0])) {
                                        $employeeWithLowestSlots = $employeeData[0];

                                    } // The first element after sorting has the lowest slots
                                }
                            }
                        }
                    }

                    if(isset($employeeWithLowestSlots)) {

                        if(isset($employeeWithLowestSlots['occoupied_slots']) && isset($employeeWithLowestSlots['occoupied_slots'])){
                            $employeeWithLowestOccupiedSlots =  $employeeWithLowestSlots['occoupied_slots'] + $employeeWithLowestSlots['occoupied_slots'];
                        }

                        if(isset($employeeWithLowestOccupiedSlots) && isset($employeeWithLowestSlots['employee_id']) && ($employeeWithLowestOccupiedSlots < $totalOccupiedPartnerSlots))
                        {

                            $user     =  User::find($employeeWithLowestSlots['employee_id']);
                            if( $user->status != 1 ) {
                                $user   =   $partner_data;
                            }
                        }
                    }

                }
                */
            }

            if (!$user) {
                return response()->json(['success' => true,
                    'message' => __('Invalid Request, User Not found!'),
                ]);
            }

            // $advance_booking_available = Setting::getOption('ADVANCE_BOOKING_AVAILABE_MAX');
            $original = new \DateTime("now", new \DateTimeZone('UTC'));
            $timezoneName = timezone_name_from_abbr("", $request->timezone_offset_minutes * 60, false);
            if ($timezoneName) {
                $modified = $original->setTimezone(new \DateTimezone($timezoneName));
            }

            if(isset($partner_data->id)) {
                $partner_id = $partner_data->id;
            } else if(isset($user->role_name) && ($user->role_name == "employee" || $user->role_name == "Employee"))
            {
                $employeeDetails = Employee::where('user_id',$user->id)->first();
                if(isset($employeeDetails) && $employeeDetails != null){
                    $partner_id = $employeeDetails->partner_id;
                }
            }


            if(isset($partner_id) && $partner_id != null) {
                $schedule_data      =   Schedule::where('user_id', $partner_id)->first();
            } else if(isset($user) && $user->id != null) {
                $schedule_data      =   Schedule::where('user_id', $user->id)->first();
            }

            //get the shop schedule
            $partner_id = $user->id;
            if(isset($user->role_name) && ($user->role_name == "employee" || $user->role_name == "Employee")) {
                $employeeDetails = Employee::where('user_id',$user->id)->first();
                if(isset($employeeDetails) && $employeeDetails != null){
                    $partner_id = $employeeDetails->partner_id;
                }
            }

//            if(isset($partner_id) && $partner_id != null){
//                $schedule_data = Schedule::where('user_id', $partner_id)->first();
//            }

            //dd($schedule_data);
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
            if(isset($schedule_data->json_data) && $schedule_data->json_data != null){
                $schedule_data  = json_decode($schedule_data->json_data);
                $collection     = collect($schedule_data); //create new collection
                $selected_date_schedule = $collection->where('day', $search_day)->first();
            }

            //$selected_date_schedule = $collection->where('day', $search_day)->first();

            // Fetch off times from OffDay model
            $offTimes = OffDay::where('user_id', $user->id)->where('date', $search_date)->first();
            // Check Off Day
            if(isset($offTimes) && $offTimes->off_time == null){
                return response()->json([
                    'success' => true,
                    'available_dates' => $available_dates,
                    'schedule_not_available' => true,
                    'message' => __('Today is partner Off day'),
                ]);
            }

            $offTimeRanges = [];
            if ($offTimes && $offTimes->off_time != null) {
                // Convert off times to timestamp ranges
                $offTimesArray = json_decode($offTimes->off_time);
                foreach ($offTimesArray as $offTimeArray){
                    $openDateTime = strtotime($offTimeArray->open_time);
                    $closeDateTime = strtotime($offTimeArray->close_time);
                    $offTimeRanges[] = ['open' => $openDateTime, 'close' => $closeDateTime];
                }
            }

            if (isset($selected_date_schedule->closed) && $selected_date_schedule->closed != null) {

                return response()->json([
                    'success' => true,
                    'available_dates' => $available_dates,
                    'schedule_not_available' => true,
                    'message' => __('No schedule available on this selected date'),
                ]);

            } else {

                $open_date_time = "";
                if(isset($selected_date_schedule->open_time) && $selected_date_schedule->open_time != null) {
                    $open_date_time = date('Y-m-d H:i:s', strtotime($selected_date_schedule->open_time));
                }
                $close_date_time = "";
                if(isset($selected_date_schedule->close_time) && $selected_date_schedule->close_time != null) {
                    $close_date_time = date('Y-m-d H:i:s', strtotime($selected_date_schedule->close_time));
                }
                $t1 = strtotime($open_date_time); //open time
                $t2 = strtotime($close_date_time); //close time

                $interval = 60 * Setting::getOption('BOOKING_TIME_INTERVAL'); //get the minute interval

                $available_time = [];

                if (isset($t1) && $t1 != null && isset($t2) && $t2 != null) {

                    for ($i = $t1; $i < $t2; $i += $interval) {
                        //check if partner set off time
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
                                ->where('employee_id',$user->id)
                                ->exists();

                            if (!$exisitng_booking) {
                                if (strtotime($search_date_time) == strtotime(date('m/d/Y'))) {
                                    $current_date_time = date('Y-m-d H:i:s');
                                    if ($i > strtotime($current_date_time)) { // if the schedule is grater than current time
                                        $available_time[] = date('H:i', $i);
                                        // $available_time[] = [
                                        //     'formated_time' => date('H:i', $i),
                                        //     'time_value' => date('H:i', $i),
                                        // ];
                                    }
                                } else {
                                    $available_time[] = date('H:i', $i);
                                    // $available_time[] = [
                                    //     'formated_time' => date('H:i', $i),
                                    //     'time_value' => date('H:i', $i),
                                    // ];
                                }
                            }
                        }
                    }
                }
                //merge the available schedule
                $available_schedules = [
                    'available_times' => $available_time,
                ];

                //dd($available_dates,$available_schedules);

                return response()->json([
                    'success' => true,
                    'employee_data' => $user,
                    'available_dates' => $available_dates,
                    'available_schedules' => $available_schedules,
                ]);
            }

        } catch(\Exception $e) {

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(). " Line no " . $e->getLine()
            ]);

        }
    } //end method

}
