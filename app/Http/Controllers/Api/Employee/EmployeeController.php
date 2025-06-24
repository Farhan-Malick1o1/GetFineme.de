<?php

namespace App\Http\Controllers\Api\Employee;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Employee;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Address;
use App\Notifications\UserNotification;
use Illuminate\Http\Request;
use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;


class EmployeeController extends Controller
{

    public function updateProfile(Request $request){

        //validate
        $validate = Validator::make($request->all(), [
                'name' => ['required'],
                'username' => ['required'],
                'email' => ['required','email'],
                'mobile' => ['required'],
                'address' => ['required'],
                'avatar' => ['mimes:jpg,bmp,png,jpeg','max:3024']
            ]
           ,[
                'name.required' => 'Das Name-Feld ist erforderlich.',
                'email.required' => 'Das E-Mail-Feld ist erforderlich.',
                'email.email' => 'Die E-Mail-Adresse muss eine gültige E-Mail-Adresse sein.',
                'mobile.required' => 'Ihre Handynummer ist erforderlich.',
                'username.required' => 'Das User Name-Feld ist erforderlich.',
                'address' => 'Das Address-Feld ist erforderlich.',
                'avatar.mimes' => 'Das Bild muss im JPG, BMP, PNG oder JPEG Format sein.',
                'avatar.max' => 'Dasollte das Bild nicht größer als 3024 MB sein.',
            ]

        );

        if($validate->fails()){
            return response()->json([
                'success' => false,
                'message' => $validate->errors()->first()
            ], 200);
        }


        $user= User::find(Auth::user()->id);

        //check if username is not exists
        if(User::where('username', $request->username)->where('id', '!=', $user->id)->exists()){
            return response()->json([
                'success' => false,
                'message' => __('Benutzername existiert bereits')
            ], 200);
        }
        //check if email is not exists
        if(User::where('email', $request->email)->where('id', '!=', $user->id)->exists()){
            return response()->json([
                'success' => false,
                'message' => __('E-Mail existiert bereits')
            ], 200);
        }

        if(!isset($user->address_id)){
            $address = new Address();
                $address->name = $request->address;
                $address->country = isset($request->country) ? $request->country : '';
                $address->latitude = $request->latitude;
                $address->longitude = $request->longitude;
                $address->city = isset($request->city) ? $request->city : '';
                $address->zip = isset($request->zip) ? $request->zip : '';
                $address->street = isset($request->street) ? $request->street : '';
                $address->housenumber = isset($request->housenumber) ? $request->housenumber : '';
                $address->created_at = Carbon::now();
                $address->save();
        }else{
            $address = Address::find($user->address_id);
            $address->name = $request->address;
            $address->country = isset($request->country) ? $request->country : '';
            $address->latitude = $request->latitude;
            $address->longitude = $request->longitude;
            $address->city = isset($request->city) ? $request->city : '';
            $address->zip = isset($request->zip) ? $request->zip : '';
            $address->street = isset($request->street) ? $request->street : '';
            $address->housenumber = isset($request->housenumber) ? $request->housenumber : '';
            $address->updated_at = Carbon::now();
            $address->update();
        }

        $user->address_id = $address->id;

        $user->name = $request->name;

        $user->username = $request->username;

        $user->email = $request->email;

        $user->mobile = $request->mobile;

        if(isset($request->descriptions) && $request->descriptions != null){
            $user->descriptions = $request->descriptions;
        }

         //profile avatar upload start
         if($request->file('avatar'))
         {
             if($user->avatar != '')
             {
                 $photo_path = base_path().'/public/'.$user->avatar;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);
                 if (file_exists($photo_path)){
                     unlink($photo_path);
                 }
             }

             $file = $request->file('avatar');
             $image_name = time().'-'.rand(10000,99999).'.'.$file->getClientOriginalExtension();
             $file->move(public_path("uploads/avatar/"), $image_name);
             $photo_path = public_path('uploads/avatar/') . $image_name;

             $filepath = 'uploads/avatar/'.$image_name;
             $user->avatar = $filepath;
         }//profile avatar upload end

        $user->update();

        return response()->json([
            'success' => true,
            'message' => __("Profile Updated Successfully!")
        ], 200);

    }

    public function changePassword(Request $request)
    {
        $credentials = $request->validate([
            'old' => ['required'],
            'new' => ['required', 'confirmed'],

        ]);

        $user = User::where('id', Auth::user()->id)->first();

        if(Hash::check($request->old, $user->password)){
            $user->password = Hash::make($request->new);
            $user->update();
        }
        //1=data, 2= mail type based on mail templates table,
        NotificationMailSend::dispatch($user,'password_changed');

        return response()->json([
            'success' => true,
            'message' =>  __("Passwort erfolgreich geändert!")
        ], 200);

    }

    //accountDeactive
    public function accountDeactive(Request $request)
    {

        $user = Auth::user();
        $user->status = 2;
        $user->update();

        return response()->json([
            'success' => true,
            'message' => __("Dein Konto wurde erfolgreich deaktiviert!")
        ], 200);

    }


    //CreatePosBooking
    public function CreateCustomBooking(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'employee_id' => 'required',
            'booking_date' => 'required',
            'booking_start_time' => 'required',
            'customer_name' => 'required',
            'customer_email' => 'required',
            'mobile' => 'required',
            'payment_method' => 'required',
        ], [
            'mobile.required' => 'Die Telefonnummer ist erforderlich',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 303);
        }

        if (Auth::check()) {

            $customer = "";
            if(isset($request->customer_email)){
                $customer = User::where('email', $request->customer_email)->first();
                if($customer){
                    if ($customer->mobile == "" || $customer->mobile == null) {
                        $customer->mobile = $request->mobile;
                        $customer->save();
                    }
                }
            }

            /*if (Auth::user()->mobile == "" || Auth::user()->mobile == null) {
                $user = Auth::user();
                $user->mobile = $request->mobile;
                $user->update();
            }*/

            /*if (isset($request->address)) {
                $address = new Address();
                $address->name = $request->address;
                $address->country = 'German';
                $address->latitude = $request->latitude;
                $address->longitude = $request->longitude;
                $address->created_at = Carbon::now();

                if (!isset(Auth::user()->address_id)) {
                    $address->save();
                    //update customer address id
                    $empoloyee = Auth::user();
                    $empoloyee->address_id = $address->id;
                    $empoloyee->update();
                } else {
                    $address->update();
                }
            }*/

            //create booking

            if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart = Cart::where('user_id', Auth::user()->id)->first();
                $cart_items = json_decode($cart->cart_items);
            } else if ($request->cart_items) {
                $cart_items = $request->cart_items;
                if (empty($cart_items)) {
                    return response()->json([
                        'success' => false,
                        'message' => __("Cart is empty!"),
                    ], 400);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => __("Cart is empty!"),
                ], 200);
            }

            $employeePartnerDetails = Employee::where('user_id',Auth::user()->id)->first();

            $partner_id = "";
            if(isset($employeePartnerDetails)){
                $partner_id     =   $employeePartnerDetails->partner_id;

                $partner_user = User::find($partner_id);
            }


            $collection_cart_items      = collect($cart_items);
            //total price
            $total_original_price       = $total_amount = $collection_cart_items->sum('price');
            $duration_hours             = $collection_cart_items->sum('duration_hours');
            $duration_minutes           = $collection_cart_items->sum('duration_minutes');
            // hours to minute convert
            $booking_duration           = ($duration_hours * 60) + $duration_minutes; //minutes

            $minutes_to_add             = $booking_duration;

            $booking_end_time           = new \DateTime($request->booking_start_time);
            $booking_end_time->add(new \DateInterval('PT' . $minutes_to_add . 'M'));

            $booking                        = new Booking();
            if(isset($customer))
            {
                $booking->customer_id           = $customer->id; // partner is now booking customer
            }else{
                $booking->customer_id           = Auth::user()->id; // partner is now booking customer
            }

            $booking->partner_id            = $partner_id;
            $booking->employee_id           = $request->employee_id;
            $booking->booking_date          = date('Y-m-d', strtotime($request->booking_date));
            $booking->booking_start_time    = $request->booking_start_time;
            $booking->booking_end_time      = $booking_end_time->format('H:i:s');
            $booking->booking_duration      = $booking_duration;
            $booking->payment_method        = 'cash';
            $booking->insurance             = isset($request->insurance) ? $request->insurance : '';
            $booking->reason_for_visit      = isset($request->reason_for_visit) ? $request->reason_for_visit : '';
            $booking->customer_name         = isset($request->customer_name) ? $request->customer_name : '';
            $booking->customer_email        = isset($request->customer_email) ? $request->customer_email : '';
            $booking->original_amount       = $total_original_price;

            $discount_amount                = 0; //set default 0

            //check coupon
            if (isset($request->coupon) && Coupon::where('code', $request->coupon)->where('status', 1)->exists()) {

                $coupon     =   Coupon::where('code', $request->coupon)->where('status', 1)->first();

                if ($coupon->expire_date >= Carbon::now()) {
                    $coupon_discount_amount = (($total_amount * $coupon->percentage) / 100);
                    if ($coupon_discount_amount > $coupon->max_discount_amount) {
                        $coupon_discount_amount = $coupon->max_discount_amount;
                    }

                    $total_amount           = $total_amount - $coupon_discount_amount;
                    $booking->discount      = $coupon_discount_amount + $discount_amount;
                    $booking->coupon_id     = $coupon->id;
                }
            }

            //check vat
            if (getOption('BOOKING_VAT_PERCENTAGE') > 0) {
                $total_amount = $total_amount + ($total_amount * getOption('BOOKING_VAT_PERCENTAGE') / 100);
                $booking->vat = $total_amount * getOption('BOOKING_VAT_PERCENTAGE') / 100;
            }

            $booking->total_amount = $total_amount;
            $booking->note = isset($request->note) ? $request->note : '';
            $booking->type = 'Offline'; // offline mean pos order
            $booking->status = 'accepted';
            $booking->created_at = Carbon::now();
            $booking->save();

            //create booking item
            foreach ($collection_cart_items as $cart_item) {
                $cart_item = $cart_item;
                $cart_item = (object) $cart_item;

                $booking_item = new BookingItem();
                $booking_item->booking_id = $booking->id;
                $booking_item->product_id = $cart_item->product_id;
                $booking_item->quantity = $cart_item->quantity;
                $booking_item->unit_price = $cart_item->price;
                $booking_item->amount = $cart_item->price;
                $booking_item->created_at = Carbon::now();
                $booking_item->save();
            }

            //create transaction
            $transaction = new Transaction();
            $transaction->transaction_id = transactionIdGenerate();
            $transaction->booking_id = $booking->id;
            $transaction->customer_id = Auth::user()->id;
            $transaction->payment_method = $request->payment_method;
            $transaction->amount = $booking->total_amount;
            $transaction->status = 'pending';
            $transaction->created_at = Carbon::now();
            $transaction->save();

            //############ Start >> send notificaiton to partner  by firebase
            $notify_user = User::find($booking->partner_id);
            $notification_title = __('New Booking Appoinmented by') . " " . $booking->customer->name;
            $details_link = url($notify_user->role_name .'/booking/' . $booking->id);
            $partner_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
            //############ End >> send notificaiton to partner  by firebase

            if($request->customer_email) {
                $customer = User::where('email', $request->customer_email)->first();
                if($customer){
//                    NotificationMailSend::dispatch($customer, 'partner_new_booking_request');
                    try{
                        NotificationMailSend::dispatch($customer, 'partner_creates_booking_behalf_of_customer');
                    }catch(\Exception $e){

                    }
                }else{
                    $customerName = "";
                    if($request->customer_name)
                        $customerName = $request->customer_name;

                    $customer = [
                        'email' => $request->customer_email,
                        'name' => $customerName
                    ];
//                    NotificationMailSend::dispatch((object)$customer, 'partner_new_booking_request');
                    try{
                        NotificationMailSend::dispatch((object)$customer, 'partner_creates_booking_behalf_of_customer');
                    }catch(\Exception $e){

                    }
                }
            }


            if ($notify_user = User::find($booking->employee_id)) {
                //############ Start >> send notificaiton to employee  by firebase
                $notification_title = __('New Booking Appoinmented by') . " " . $booking->customer->name ;
                $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                //############ End >> send notificaiton to employee  by firebase
            }

            //send to cash payment
            //remove session and cart
            Cart::where('user_id', Auth::user()->id)->delete();

            if (session()->has('cart_items')) {
                session()->forget('cart_items');
            }
            if (session()->has('coupon')) {
                session()->forget('coupon');
            }

            return response()->json([
                "success" => true,
                'message' => __('Buchung erfolgreich erstellt!'),
                'booking_id' => $booking->id,
            ]);

        } else {
            return response()->json([
                "success" => false,
                'message' => '__("Bitte logge dich vor dem Checkout ein!")',
            ]);
        }

    }

}
