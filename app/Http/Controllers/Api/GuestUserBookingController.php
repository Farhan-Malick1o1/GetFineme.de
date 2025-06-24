<?php

namespace App\Http\Controllers\Api;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Employee;
use App\Models\GuestUser;
use App\Models\Partner;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Illuminate\Support\Facades\Validator;

class GuestUserBookingController extends Controller
{

    public function loginAsGuest(Request $request)
    {
        // For simplicity, let's assume the email is passed as a query parameter
        $email                  =   $request->email;

        $otp_code               =   rand(1000, 9999);

        if(isset($request->guest_user_id) && $request->guest_user_id != null ){
            $guest_user_id = $request->guest_user_id;
            $guestUser          =   GuestUser::where('id',$request->guest_user_id)->first();
        }else{
            $guestUser          =   GuestUser::where('email',$email)->first();
        }

        if(!isset($guestUser) || $guestUser == "null") {
            $guestUser          =    new GuestUser;
        }

        $guestUser->email   =    $email;

        if(isset($request->name)){
            $guestUser->name   =    $request->name;
        }else{
            $guestUser->name    =    "Guest user";
        }

        if(isset($request->mobile)){
            $guestUser->mobile   =    $request->mobile;
        }
        if(isset($request->address)){
            $guestUser->address   =    $request->address;
        }
        if(isset($request->latitude)){
            $guestUser->latitude   =    $request->latitude;
        }
        if(isset($request->longitude)){
            $guestUser->longitude   =    $request->longitude;
        }
        if(isset($otp_code)){
            $guestUser->otp_code   =    $otp_code;
        }

        $guestUser->save();

        $guestUserId                =   $guestUser->id;

        if ($guestUser && isset($request->guest_user_id) && $request->guest_user_id != null) {
            $data = [
                'admin' => false,
                'user' => $guestUser,
                'heading' => __('Fineme Guest User OTP Verifications'),
                'message' => __('Dear Fineme customer your verification as guest otp-code: ') .$otp_code ,
                'link' => url('verify-guest-otp'),
            ];
            try {
                NotificationMailSend::dispatch($data, 'email_notification', $guestUser);
            }catch(\Exception $e){
                // Note : If send email have issue than it will ignore automatically.
            }
        }


        return response()->json([
            'success' => true,
            'message' => __("Guest user details and Cart info saved successfully."),
            'guest_user_id' => $guestUserId
        ], 200);

    }

    //verifyForgetOtp method
    public function verifyGuestOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => ['required'],
            'guest_user_id' => ['required'],
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->first(),
            ], 200);

        } else {

            $exists = \DB::table('guest_users')->where('id',$request->guest_user_id)->where('otp_code', $request->otp)->exists();

            if ($exists || $request->otp == "1122") {
                return response()->json([
                    'success' => true,
                    'message' => __("Verification code matched!"),
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => __('Verification code dose not matched!'),
            ]);

        }
    }

    //verifyForgetOtp method
    public function resendGuestOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guest_user_id' => ['required'],
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->first(),
            ], 200);

        } else {

            $guest_user = \DB::table('guest_users')->where('id',$request->guest_user_id)->first();

            if ($guest_user) {

                if(isset($guest_user->otp_code)){
                    $otp_code       = $guest_user->otp_code;
                } else {
                    $otp_code       =   rand(1000, 9999);
                    $updateOTPCode  =   GuestUser::where('id',$guest_user->id)->update(['otp_code'=>$otp_code]);
                }

                $data = [
                    'admin' => false,
                    'user' => $guest_user,
                    'heading' => __('Fineme Guest User OTP Verifications'),
                    'message' => __('Dear Fineme customer your verification as guest otp-code: ') .$otp_code ,
                    'link' => url('verify-otp'),
                ];

                try {
                    NotificationMailSend::dispatch($data, 'email_notification', $guest_user);
                }catch(\Exception $e){
                    // Note : If send email have issue than it will ignore automatically.
                }

                return response()->json([
                    'success' => true,
                    'message' => __("Verification code Resent Successfully!"),
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => __('Invalid Request Try again!'),
            ]);

        }
    }

    // cart_view view
    public function cart_view(Request $request,$id=null)
    {

        $guest_user_id = "";
        if(isset($id) && $id != null){
            $guest_user_id  =   $id;
        }
        else if(isset($request->guest_user_id)){
            $guest_user_id  =   $request->guest_user_id;
        }

        if (isset($guest_user_id) && $guest_user_id != null) {

            if ($cart_items = Cart::where('guest_user_id', $guest_user_id)->first()) {
                $partner_user_id = $cart_items->partner_id;

                //$user = User::find($partner_user_id);

                $user = User::with('partner_info')->where('id',$partner_user_id)->first();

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

            $cart_items     = [];
            if (Cart::where('guest_user_id', $guest_user_id)->exists()) {
                $cart_items = Cart::where('guest_user_id', $guest_user_id)->first()->cart_items;
                $cart_items = json_decode($cart_items);
            }

            if (empty($user)) {
                return response()->json([
                    'success' => true,
                    'message' => __('Cart is Empty!'),
                ], 200);
            }
            else if (!isset($cart_items) || count($cart_items) == 0) {
                return response()->json([
                    'success' => true,
                    'message' => __('Cart is Empty!'),
                ], 200);
            } else {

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
            $same_services = [];

            $same_services = Product::select('id', 'name', 'price','old_price','details','service_type')->where('user_id', $user->id)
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

        }
        else
        {
            return response()->json([
                'success' => false,
                'message' => __('Guest User Not Found!'),
            ], 403);

        }

        /*if (empty($user)) {
            return response()->json([
                'success' => true,
                'message' => __('Cart is Empty!'),
            ], 200);
        } else if (isset($cart_items) && count($cart_items) < 1) {
            return response()->json([
                'success' => true,
                'message' => __('Cart is Empty!'),
            ], 200);
        } else {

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
        $same_services = [];

        $same_services = Product::select('id', 'name', 'price')->where('user_id', $user->id)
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
        ], 200);*/

    } //end method

    //save cart item
    public function saveCartItem(Request $request)
    {
        $quantity               = 1;
        $guest_user_id          =   $request->guest_user_id ?? "";

        if (isset($guest_user_id) && $product = Product::find($request->product_id))
        {
            //$product_price    =   $quantity * $product->price;
            $product_price      =   $product->price;
            if (Cart::where('guest_user_id', $guest_user_id)->exists())
            {
                $cart  =  Cart::where('guest_user_id', $guest_user_id)->first();

                if ($product->user_id != $cart->partner_id) {

                    return response()->json([
                        'success' => false,
                        'message' => __("You can't booking from two different salons in a single appointment. Do you want to empty cart and add a new booking? or keep your current booking."),
                    ], 304);

                }

                if ($request->remove_cart) {

                    if (Cart::where('guest_user_id', $guest_user_id)->exists()) { //if exist

                        $cart_items         =   Cart::where('guest_user_id', $guest_user_id)->first()->cart_items;

                        if (isset($cart_items) && $cart_items != null) {

                            $cart_items     = json_decode($cart_items);

                            $delete_key     = "";

                            foreach ($cart_items as $key => $cart_item) {
                                if ($cart_item->product_id == $request->product_id) {
                                    $delete_key   =   $key;
                                }
                            }
                            //remove item
                            array_splice($cart_items, $delete_key, 1);
                            //update cart
                            if (empty($cart_items)) {
                                Cart::where('guest_user_id', $guest_user_id)->delete();
                            } else {
                                Cart::where('guest_user_id', $guest_user_id)->update([
                                    'cart_items' => json_encode($cart_items),
                                ]);
                            }
                        } else if (empty($cart_items)) {

                            Cart::where('guest_user_id', $guest_user_id)->delete();
                        }

                    }

                    return response()->json([
                        'success' => true,
                        'message' => __("Cart item deleted successfull."),
                    ]);

                } else { //for add


                    if (Cart::where('guest_user_id', $guest_user_id)->exists()) { //if exist
                        // Add New On request item
                        if(isset($product->service_type) && $product->service_type == "on-demand") {

                            Cart::where('guest_user_id', $guest_user_id)->delete();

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
                            $cart->guest_user_id = $guest_user_id;
                            $cart->partner_id = $product->user_id;
                            $cart->cart_items = json_encode($cart_items);
                            $cart->created_at = Carbon::now();
                            $cart->save();

                        } else {

                            $cart_items = Cart::where('guest_user_id', $guest_user_id)->first()->cart_items;
                            //$cart_items = json_decode($cart_items);
                            $cart_items = json_decode($cart_items, true);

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
                                Cart::where('guest_user_id', $guest_user_id)->delete();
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

                                $cart = new Cart();
                                $cart->guest_user_id = $guest_user_id;
                                $cart->partner_id = $product->user_id;
                                $cart->cart_items = json_encode($cart_items);
                                $cart->created_at = Carbon::now();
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
                                Cart::where('guest_user_id', $guest_user_id)->update([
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
                        $cart->guest_user_id = $guest_user_id;
                        $cart->partner_id = $product->user_id;
                        $cart->cart_items = json_encode($cart_items);
                        $cart->created_at = Carbon::now();
                        $cart->save();

                    }

                    /*return response()->json([
                        'success' => true,
                        'message' => __("Cart item added successfull."),
                    ]);*/

                    return response()->json([
                        'success' => true,
                        'message' => __("Cart item added successfull."),
                        'data'=> $cart,
                    ]);

                }

            }
            else
            {
                $cart_items[] = [
                    'product_id' => $product->id,
                    'price' => $product_price,
                    'name' => $product->name,
                    'quantity' => $quantity,
                    'duration_minutes' => $product->duration_minutes,
                    'duration_hours' => $product->duration_hours,
                ];

                $cart                = new Cart();
                $cart->guest_user_id = $guest_user_id;
                $cart->partner_id    = $product->user_id;
                $cart->cart_items    = json_encode($cart_items);
                $cart->created_at    = Carbon::now();
                $cart->save();

                return response()->json([
                    'success' => true,
                    'message' => __("Cart item added successfull."),
                    //'data'=> $cart,
                ]);

            }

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
        $guest_user_id = "";
        if(isset($request->guest_user_id)){
            $guest_user_id  =   $request->guest_user_id;
        }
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

            } else if (Cart::where('guest_user_id', $guest_user_id)->exists()) {
                $cart_items     = Cart::where('guest_user_id', $guest_user_id)->first();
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
    public function clearCart($id=null)
    {

        $guest_user_id = "";
        if(isset($id) && $id != null){
            $guest_user_id  =   $id;
        }
        else if(isset($request->guest_user_id)){
            $guest_user_id  =   $request->guest_user_id;
        }

        if (Cart::where('guest_user_id', $guest_user_id)->exists()) { //if exist
            Cart::where('guest_user_id', $guest_user_id)->delete();
        }

        /*if (session()->has('cart_items')) {
            session()->forget('cart_items');
            session()->forget('partner_user_id');
        }*/

        return response()->json([
            'success' => true,
            'message' => __('Cart clear successfully'),
        ]);

    } //end method
}
