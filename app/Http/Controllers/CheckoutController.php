<?php

namespace App\Http\Controllers;

use App\Events\NotificationMailSend;
use App\Models\Address;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\PartnerCategory;
use App\Models\GuestUser;
use App\Models\Partner;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Models\PartnerDiscount;
use App\Models\User;
use App\Notifications\UserNotification;
use Auth;
use Carbon\Carbon;
use Google\Model;
use Illuminate\Http\Request;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class CheckoutController extends Controller
{
    protected $request;
    protected $client;

    public function __construct(Request $request)
    {
        $client = new Google_Client();
        // $client->setAuthConfig('client_secret.json');
        $client->addScope(Google_Service_Calendar::CALENDAR);

        $guzzleClient = new \GuzzleHttp\Client(array('curl' => array(CURLOPT_SSL_VERIFYPEER => false)));
        $client->setHttpClient($guzzleClient);
        $this->client = $client;

        $this->request = $request;
    }

    //checkout
    public function checkout()
    {
        //dd($this->request);
        if (session()->has('partner_user_id')) {
            $partner_user_id = session()->get('partner_user_id');
            $partner = User::find($partner_user_id);
        } else if (Auth::check() && Cart::where('user_id', Auth::user()->id)->exists()) {
            $partner_user_id = Cart::where('user_id', Auth::user()->id)->first()->partner_id;
            $partner = User::find($partner_user_id);
        } else {
            return redirect('/')->withErrors(__('No Service Provider Found!'));
        }

        if (isset($this->request->booking_date)) {
            $booking_date = $this->request->booking_date;
        } else {
            return back()->withErrors(__('Select a booking date!'));
        }

        if (isset($this->request->booking_start_time)) {
            $booking_start_time = $this->request->booking_start_time;
        } else {
            return back()->withErrors(__('Select a booking time!'));
        }

        if (Auth::check()) {
            if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart_items = Cart::where('user_id', Auth::user()->id)->first()->cart_items;
                $cart_items = json_decode($cart_items);
            } else {
                $cart_items = [];
            }
        } else {
            //if not login
            if (session()->has('cart_items')) {
                $cart_items = session()->get('cart_items');
                $cart_items = json_decode($cart_items);
            } else {
                $cart_items = [];
            }
        }

        if (empty($partner)) {
            return back()->withErrors(__('Cart is Empty!'));
        } else if (count($cart_items) < 1) {
            return back()->withErrors(__('Cart is Empty!'));
        }

        if (isset($this->request->employee_id) && $this->request->employee_id == 0 && isset($this->request->zero_employee_id) && $this->request->zero_employee_id > 0) {
            $employee = User::find($this->request->zero_employee_id);
        } else if (isset($this->request->employee_id)) {
            $employee = User::find($this->request->employee_id);
        } else {
            $employee = $partner;
        }

        //total calculation
        $collection_cart_items = collect($cart_items);
        $total_price = $collection_cart_items->sum('price');
        $duration_hours = $collection_cart_items->sum('duration_hours');
        $duration_minutes = $collection_cart_items->sum('duration_minutes');
        // hours to minute convert
        $total_minutes = ($duration_hours * 60) + $duration_minutes;

        if ($partner->partner_info->is_self_service_provider) {
            if ($total_price < $partner->partner_info->minimum_booking_price) {
                return back()->withErrors("Minimum " . currencyFormat($partner->partner_info->minimum_booking_price) . __(" required for booking this partner."));
            }
        }

        //credit calculation
        $credit_discount_percentage = 0;
        // $credit_balance = \Auth::user()->credit; //customer credit balance
        // if ($credit_balance >= 10) {
        //     $kk_credit_discount_percentage = $credit_balance; //discount percentage
        //     if ($kk_credit_discount_percentage >= 10) {
        //         $credit_discount_percentage = 10;
        //     }
        // }

        //update the cart items for skipping same product show multiple time
        $collection_cart_items = collect($cart_items);
        $grouped_items = $collection_cart_items->groupBy('product_id');

        $cart_items = [];

        foreach ($grouped_items as $grouped_item) {

            $cart_items[] = [
                'product_id' => $grouped_item->first()->product_id,
                'price' => $grouped_item->first()->price,
                'name' => $grouped_item->first()->name,
                'quantity' => $grouped_item->count(),
                'duration_minutes' => $grouped_item->first()->duration_minutes,
                'duration_hours' => $grouped_item->first()->duration_hours,
            ];
        }

        $payments   =   PaymentMethod::where('enabled', 1)->orderBy('id', 'asc')->get();

        $payment_methods    =   [];
        foreach ($payments as $payment) {
            if ($payment->slug == "klarna") {
                if ($partner->stripe_connect_status) {
                    $payment_methods[] = $payment;
                }
            } else {
                $payment_methods[] = $payment;
            }
        }

        $cart_request   =   $this->request;
        $searchCategory = null;
        $cat_id = null;
        $getSeoData = null;
        $getSeoCityData = null;

      $partner_category = PartnerCategory::where('name', $searchCategory)->first();

            if ($partner_category) {
                $cat_id = $partner_category->id;
            }
        $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();

        return view('checkout', compact('cat_id','categories','searchCategory','cart_items', 'partner', 'employee', 'total_price', 'duration_hours', 'duration_minutes', 'booking_date', 'booking_start_time', 'payment_methods', 'credit_discount_percentage', 'cart_request'));
    } 

       //checkout
    public function guest_checkout()
    {

        $guest_user_id = "";
        if (session()->has('guest_user')) {
            $guest_user_id = session()->get('guest_user');
        }

        if ($guest_user_id && Cart::where('guest_user_id', $guest_user_id)->exists()) {

            $cartData  =  Cart::where('guest_user_id', $guest_user_id)->first();

            if ($cartData) {

                $partnerId          = $cartData->partner_id;
                $employeeId         = $cartData->employee_id;
                $booking_date       = $cartData->booking_date;
                $booking_start_time = $cartData->booking_start_time;

                if (!isset($booking_date)) {
                    return back()->withErrors(__('Select a booking date!'));
                }

                if (!isset($booking_start_time)) {
                    return back()->withErrors(__('Select a booking time!'));
                }

                if (!isset($partnerId) && session()->has('partner_user_id')) {
                    $partnerId = session()->get('partner_user_id');
                }

                $partner = User::find($partnerId);

                if (empty($partner)) {
                    return back()->withErrors(__('Cart is Empty!'));
                }

                if (isset($employeeId)) {
                    $employee = User::find($employeeId);
                } else {
                    $employee = $partner;
                }


                $cart_items = [];

                if ($cartData->cart_items) {
                    $cart_items = json_decode($cartData->cart_items);
                    if (count($cart_items) < 1) {
                        return back()->withErrors(__('Cart is Empty!'));
                    }
                }
                //total calculation
                $collection_cart_items = collect($cart_items);
                $total_price = $collection_cart_items->sum('price');
                $duration_hours = $collection_cart_items->sum('duration_hours');
                $duration_minutes = $collection_cart_items->sum('duration_minutes');
                // hours to minute convert
                $total_minutes = ($duration_hours * 60) + $duration_minutes;


                if ($partner->partner_info->is_self_service_provider) {
                    if ($total_price < $partner->partner_info->minimum_booking_price) {
                        return back()->withErrors("Minimum " . currencyFormat($partner->partner_info->minimum_booking_price) . __(" required for booking this partner."));
                    }
                }
                //credit calculation
                $credit_discount_percentage = 0;
                //update the cart items for skipping same product show multiple time
                $collection_cart_items = collect($cart_items);
                $grouped_items = $collection_cart_items->groupBy('product_id');

                $cart_items = [];
                foreach ($grouped_items as $grouped_item) {
                    $cart_items[] = [
                        'product_id' => $grouped_item->first()->product_id,
                        'price' => $grouped_item->first()->price,
                        'name' => $grouped_item->first()->name,
                        'quantity' => $grouped_item->count(),
                        'duration_minutes' => $grouped_item->first()->duration_minutes,
                        'duration_hours' => $grouped_item->first()->duration_hours,
                    ];
                }

                $payments = PaymentMethod::where('enabled', 1)->orderBy('id', 'asc')->get();

                $payment_methods    =   [];
                foreach ($payments as $payment) {
                    if ($payment->slug == "klarna") {
                        if ($partner->stripe_connect_status) {
                            $payment_methods[] = $payment;
                        }
                    } else {
                        $payment_methods[] = $payment;
                    }
                }

                $cart_request   =   $cartData;

                $guest = GuestUser::find($guest_user_id);

                return view('checkout_as_guest', compact('cart_items', 'partner', 'employee', 'total_price', 'duration_hours', 'duration_minutes', 'booking_date', 'booking_start_time', 'payment_methods', 'credit_discount_percentage', 'cart_request', 'guest'));
            }
        } else {
            return redirect('/')->withErrors(__('No Service Provider Found!'));
        }
    } //end

    //coupon check
    public function checkCoupon()
    {
        if (isset($this->request->coupon) && Coupon::where('code', $this->request->coupon)->where('status', 1)->exists()) {
            $coupon = Coupon::where('code', $this->request->coupon)->where('status', 1)->first();
            if ($coupon->expire_date >= Carbon::now()) {
                $discount_amount = (($this->request->total_price * $coupon->percentage) / 100);

                if ($discount_amount > $coupon->max_discount_amount) {
                    $discount_amount = $coupon->max_discount_amount;
                }

                return response()->json([
                    'success' => true,
                    'discount_amount' => $discount_amount,
                    'message' => __("Coupon Applied Successfully."),
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => __("Invalid Coupon"),
        ]);
    }

    //checkout post
    public function send()
    {
        //       dd($this->request->all());
        if (Auth::user()->address) {
            if (Auth::user()->address->latitude == null  || Auth::user()->address->longitude == null) {
                return redirect('customer/account-settings')->with('error', __("complete your profile address!"));
            }
        } else {
            return redirect('customer/account-settings')->with('error', __("complete your profile address!"));
        }
        $this->request->validate([
            'employee_id' => 'required',
            'booking_date' => 'required',
            'booking_start_time' => 'required',
            'name' => 'required',
            'email' => 'required',
            'mobile' => 'required',
            'payment_method' => 'required',
        ], [
            'mobile.required' => 'Die Telefonnummer ist erforderlich',
        ]);

        if (Auth::check()) {
            if (Auth::user()->role_name == "partner") {
                return back()->withErrors(__("Partner can't book appointment!"));
            }

            if (Auth::user()->role_name == "customer" && (Auth::user()->mobile == "" || Auth::user()->mobile == null)) {
                $user = Auth::user();
                $user->mobile = $this->request->mobile;
                $user->update();
            }

            if (isset($this->request->address)) {
                $address = new Address();
                $address->name = $this->request->address;
                $address->country = 'German';
                $address->latitude = $this->request->latitude;
                $address->longitude = $this->request->longitude;
                $address->created_at = Carbon::now();

                if (!isset(Auth::user()->address_id)) {
                    $address->save();
                    //update customer address id
                    $customer = Auth::user();
                    $customer->address_id = $address->id;
                    $customer->update();
                } else {
                    $address->update();
                }
            }

            //create booking
            $cart = Cart::where('user_id', Auth::user()->id)->first();
            $cart_items = json_decode($cart->cart_items);

            $partner_user = User::find($cart->partner_id);

            $collection_cart_items = collect($cart_items);
            //total price
            $total_original_price = $total_amount = $collection_cart_items->sum('price');
            $duration_hours = $collection_cart_items->sum('duration_hours');
            $duration_minutes = $collection_cart_items->sum('duration_minutes');
            // hours to minute convert
            $booking_duration = ($duration_hours * 60) + $duration_minutes; //minutes

            $minutes_to_add = $booking_duration;
            $booking_end_time = new \DateTime($this->request->booking_start_time);
            $booking_end_time->add(new \DateInterval('PT' . $minutes_to_add . 'M'));

            $booking = new Booking();
            $booking->customer_id = Auth::user()->id;
            $booking->partner_id = $cart->partner_id;
            $booking->employee_id = $this->request->employee_id;
            $booking->booking_date = date('Y-m-d', strtotime($this->request->booking_date));
            $booking->booking_start_time = $this->request->booking_start_time;
            $booking->booking_end_time = $booking_end_time->format('H:i:s');
            $booking->booking_duration = $booking_duration;
            $booking->payment_method = $this->request->payment_method;
            $booking->insurance = isset($this->request->insurance) ? $this->request->insurance : '';
            $booking->reason_for_visit = isset($this->request->reason_for_visit) ? $this->request->reason_for_visit : '';
            $booking->original_amount = $total_original_price;

            $discount_amount = 0; //set default 0
            //credit calculation

            // $credit_balance = \Auth::user()->credit; //customer credit balance
            // if ($credit_balance >= 10) {
            //     $credit_discount_percentage = 10; //discount percentage
            //     if ($credit_discount_percentage >= 10) { //if more than 10% discount
            //         $credit_discount_amount = (($total_original_price * $credit_discount_percentage) / 100);
            //         $total_amount = $total_amount - $credit_discount_amount;
            //         $booking->discount = $discount_amount + $credit_discount_amount;

            //         $customer = \Auth::user();
            //         $customer->credit = $customer->credit - $credit_balance;
            //         $customer->update();
            //     }
            // }

            //check coupon
            if (isset($this->request->coupon) && Coupon::where('code', $this->request->coupon)->where('status', 1)->exists()) {
                $coupon = Coupon::where('code', $this->request->coupon)->where('status', 1)->first();
                if ($coupon->expire_date >= Carbon::now()) {
                    $coupon_discount_amount = (($total_original_price * $coupon->percentage) / 100);
                    if ($coupon_discount_amount > $coupon->max_discount_amount) {
                        $coupon_discount_amount = $coupon->max_discount_amount;
                    }

                    $total_amount = $total_amount - $coupon_discount_amount;
                    $booking->discount = $coupon_discount_amount + $discount_amount;
                    $booking->coupon_id = $coupon->id;
                }
            }

            //check vat
            if (getOption('BOOKING_VAT_PERCENTAGE') > 0) {
                $vat = $total_amount * getOption('BOOKING_VAT_PERCENTAGE') / 100;
                $booking->vat = $vat;
                $total_amount = $total_amount + $vat;
            }

            $booking->total_amount = $total_amount;
            $booking->note = isset($this->request->note) ? $this->request->note : '';

            if ($partner_user->partner_info->enable_auto_accept) {
                $booking->status = 'accepted';
            } else {
                $booking->status = 'pending';
            }

            $booking->created_at = Carbon::now();
            $booking->save();

            session()->put('booking_id', $booking->id);

            //create booking item
            foreach ($collection_cart_items as $cart_item) {
                $booking_item = new BookingItem();
                $booking_item->booking_id = $booking->id;
                $booking_item->product_id = $cart_item->product_id;
                $booking_item->quantity = 1;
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
            $transaction->payment_method = $this->request->payment_method;
            $transaction->amount = $booking->total_amount;
            $transaction->status = 'pending';
            $transaction->created_at = Carbon::now();
            $transaction->save();

            //############ Start >> send notificaiton to partner  by pusher
            $notify_user = User::find($booking->partner_id);
            $notification_title = __('New Booking Appoinmented by') . " " . $booking->customer->name;
            $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
            $partner_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
            //############ End >> send notificaiton to partner  by pusher

            //Comment By Hafiz adil
            //if ($notify_user = User::find($booking->employee_id)) {
            if ($notify_user = User::find($booking->customer_id)) {
                //############ Start >> send notificaiton to employee  by pusher
                $notification_title = __('New Booking Appoinmented by') . " " . $booking->customer->name;
                $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                //############ End >> send notificaiton to employee  by pusher

            }

            //send to cash payment
            if ($this->request->payment_method == "cash") {
                return $this->cashPayment($booking);
            }

            //send to paypal payment
            if ($this->request->payment_method == "paypal") {
                dd($this->request->payment_method, $booking);
                return $this->paypalPayment($booking);
            }

            //send to klarna payment
            if ($this->request->payment_method == "klarna") {
                dd($this->request->payment_method, $booking);
                return $this->klarnaPayment($booking);
            }
        } else {
            return back()->withErrors(__("Please login before checkout!"));
        }
    }


    //checkout post
    public function guest_send(Request $request)
    {

        $this->request->validate([
            'employee_id' => 'required',
            'booking_date' => 'required',
            'booking_start_time' => 'required',
            'name' => 'required',
            'email' => 'required',
            'mobile' => 'required',
            'payment_method' => 'required',
        ], [
            'mobile.required' => 'Die Telefonnummer ist erforderlich',
        ]);

        $guest_user_id = $request->guest_user_id;

        if ($guest_user_id) {

            $guest_user = GuestUser::find($guest_user_id);

            if (isset($this->request->address)) {
                $guest_user->address = $this->request->address;
                $guest_user->save();
                //                $address->country = 'German';
                //                $address->latitude = $this->request->latitude;
                //                $address->longitude = $this->request->longitude;
                //                $address->created_at = Carbon::now();
            }
            if (isset($this->request->mobile)) {
                $guest_user->mobile = $this->request->mobile;
                $guest_user->save();
            }
            if (isset($this->request->name)) {
                $guest_user->name = $this->request->name;
                $guest_user->save();
            }

            //create booking
            $cart = Cart::where('guest_user_id', $request->guest_user_id)->first();
            $cart_items = json_decode($cart->cart_items);

            $partner_user = User::find($cart->partner_id);

            $collection_cart_items = collect($cart_items);
            //total price
            $total_original_price = $total_amount = $collection_cart_items->sum('price');
            $duration_hours = $collection_cart_items->sum('duration_hours');
            $duration_minutes = $collection_cart_items->sum('duration_minutes');
            // hours to minute convert
            $booking_duration = ($duration_hours * 60) + $duration_minutes; //minutes

            $minutes_to_add = $booking_duration;
            $booking_end_time = new \DateTime($this->request->booking_start_time);
            $booking_end_time->add(new \DateInterval('PT' . $minutes_to_add . 'M'));

            $booking = new Booking();
            $booking->guest_user_id = $guest_user_id;
            $booking->partner_id = $cart->partner_id;
            $booking->employee_id = $this->request->employee_id;
            $booking->booking_date = date('Y-m-d', strtotime($this->request->booking_date));
            $booking->booking_start_time = $this->request->booking_start_time;
            $booking->booking_end_time = $booking_end_time->format('H:i:s');
            $booking->booking_duration = $booking_duration;
            $booking->payment_method = $this->request->payment_method;
            //$booking->insurance = isset($this->request->insurance) ? $this->request->insurance : '';
            //$booking->reason_for_visit = isset($this->request->reason_for_visit) ? $this->request->reason_for_visit : '';
            $booking->original_amount = $total_original_price;

            $discount_amount = 0; //set default 0

            //check coupon
            if (isset($this->request->coupon) && Coupon::where('code', $this->request->coupon)->where('status', 1)->exists()) {
                $coupon = Coupon::where('code', $this->request->coupon)->where('status', 1)->first();
                if ($coupon->expire_date >= Carbon::now()) {
                    $coupon_discount_amount     = (($total_original_price * $coupon->percentage) / 100);
                    if ($coupon_discount_amount > $coupon->max_discount_amount) {
                        $coupon_discount_amount = $coupon->max_discount_amount;
                    }
                    $total_amount               = $total_amount - $coupon_discount_amount;
                    $booking->discount          = $coupon_discount_amount + $discount_amount;
                    $booking->coupon_id         = $coupon->id;
                }
            }
            //check vat
            if (getOption('BOOKING_VAT_PERCENTAGE') > 0) {
                $vat = $total_amount * getOption('BOOKING_VAT_PERCENTAGE') / 100;
                $booking->vat = $vat;
                $total_amount = $total_amount + $vat;
            }

            $booking->total_amount = $total_amount;
            $booking->note = isset($this->request->note) ? $this->request->note : '';

            if ($partner_user->partner_info->enable_auto_accept) {
                $booking->status = 'accepted';
            } else {
                $booking->status = 'pending';
            }
            $booking->created_at = Carbon::now();
            $booking->save();

            session()->put('booking_id', $booking->id);

            //create booking item
            foreach ($collection_cart_items as $cart_item) {
                $booking_item = new BookingItem();
                $booking_item->booking_id = $booking->id;
                $booking_item->product_id = $cart_item->product_id;
                $booking_item->quantity = 1;
                $booking_item->unit_price = $cart_item->price;
                $booking_item->amount = $cart_item->price;
                $booking_item->created_at = Carbon::now();
                $booking_item->save();
            }

            //create transaction
            $transaction = new Transaction();
            $transaction->transaction_id = transactionIdGenerate();
            $transaction->booking_id = $booking->id;
            $transaction->guest_user_id = $guest_user_id;
            $transaction->payment_method = $this->request->payment_method;
            $transaction->amount = $booking->total_amount;
            $transaction->status = 'pending';
            $transaction->created_at = Carbon::now();
            $transaction->save();

            if (isset($booking) && isset($guest_user_id)) {
                $partnerSendMail = $this->sendBookingEmailToGuestCustomer($guest_user_id, $booking);
            }
            //############ Start >> send notificaiton to partner  by pusher
            $notify_user = User::find($booking->partner_id);
            $notification_title = __('New Booking Appoinmented by') . " " . $guest_user->name;
            $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
            $partner_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
            //############ End >> send notificaiton to partner  by pusher

            //            if ($guest_user_data    =   GuestUser::find($guest_user_id)) {
            //
            ////                $guest_user_data->booking_date = $booking->booking_date;
            ////                $guest_user_data->booking_start_time = $booking->booking_start_time;
            ////                $guest_user_data->booking_end_time = $booking->booking_end_time;
            ////                $data = $guest_user_data->toArray();
            ////                try{
            //////                    NotificationMailSend::dispatch($data, 'partner_new_booking_request',$guest_user_data);
            ////                    NotificationMailSend::dispatch($data, 'partner_date_time_booking_request',$guest_user);
            ////                }catch(\Exception $e){
            ////                    \Log::error("Error in Send  Guest email: ".$e->getMessage());
            ////                    // Note : If send email have issue than it will ignore automatically.
            ////                }
            //
            //                //############ Start >> send notificaiton to employee  by pusher
            ////                $notification_title = __('New Booking Appoinmented by') . " " . $guest_user->name;
            ////                $details_link = url('customer/booking/' . $booking->id);
            ////                $notify_user->notify(new UserNotification($guest_user_data, $booking, $notification_title, $details_link));
            //                //############ End >> send notificaiton to employee  by pusher
            //            }

            //send to cash payment
            if ($this->request->payment_method == "cash") {
                return $this->cashPayment($booking);
            }

            //send to paypal payment
            if ($this->request->payment_method == "paypal") {
                dd($this->request->payment_method, $booking);
                return $this->paypalPayment($booking);
            }

            //send to klarna payment
            if ($this->request->payment_method == "klarna") {
                dd($this->request->payment_method, $booking);
                return $this->klarnaPayment($booking);
            }
        } else {
            return back()->withErrors(__("Please login before checkout!"));
        }
    }


    //cashPayment
    private function cashPayment($booking, $guest_user_id = null)
    {
        if (isset($booking) && isset($booking->partner_id)) {
            $partnerSendMail = $this->getSendBookingEmail($booking->partner_id, $booking);
        }
        if (isset($booking) && $booking->employee_id != $booking->partner_id) {
            $employeeSendMail = $this->getSendBookingEmail($booking->employee_id, $booking, "employee");
        }

        //exit("In Cash Payment.");

        //remove session and cart
        if (isset(Auth::user()->id) && Auth::user()->id != null) {
            Cart::where('user_id', Auth::user()->id)->delete();
        } else if (isset($guest_user_id) && $guest_user_id != null) {
            Cart::where('guest_user_id', $guest_user_id)->delete();
        }

        if (session()->has('cart_items')) {
            session()->forget('cart_items');
        }
        if (session()->has('partner_user_id')) {
            session()->forget('partner_user_id');
        }
        if (session()->has('booking_data')) {
            session()->forget('booking_data');
        }
        if (session()->has('coupon')) {
            session()->forget('coupon');
        }


        // success return
                return redirect('/')->with('message', __("Ihre Buchung war erfolgreich. Sie werden von uns benachrichtigt, sobald der Dienstleister die Buchung bestätigt hat."));

    }

    private function klarnaPayment($booking)
    {
        //##########check partner have any discount or not
        $total_amount = $booking->total_amount;
        if (PartnerDiscount::where('user_id', $booking->partner->id)->where('expired_at', '>=', Carbon::now()->toDateTimeString())->exists()) {
            $partner_discount = PartnerDiscount::where('user_id', $booking->partner->id)->where('expired_at', '>=', Carbon::now()->toDateTimeString())->first();

            $partner_receveid_percentage = 100 - $partner_discount->comission;
            $partner_received_amount = ($total_amount * $partner_receveid_percentage) / 100;
            $admin_received_amount = $total_amount - $partner_received_amount;
        } else {
            $partner_receveid_percentage = $booking->partner->PARTNER_RECEIVED_PARCENTAGE > 0 ? $booking->partner->PARTNER_RECEIVED_PARCENTAGE : getOption('PARTNER_RECEIVED_PARCENTAGE');
            $partner_received_amount = ($total_amount * $partner_receveid_percentage) / 100;
            $admin_received_amount = $total_amount - $partner_received_amount;
        }
        //update booking commission

        //payment part start

        $payment = PaymentMethod::where('slug', 'klarna')->firstOrFail();
        \Stripe\Stripe::setApiKey($payment->key_secret);

        $session = \Stripe\Checkout\Session::create([
            'line_items' => [[
                'price_data' => [
                    'currency' => getOption('currency_code'),
                    'product_data' => [
                        'name' => __('Booking with ') . $booking->partner->partner_info->shop_name,
                    ],
                    'unit_amount' => $booking->total_amount * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'payment_intent_data' => [
                'application_fee_amount' => $admin_received_amount * 100,
                'transfer_data' => [
                    'destination' => $booking->partner->stripe_connect_id,
                ],
            ],
            'success_url' => url('booking/payment/success?session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => url('booking/payment/cancel'),
        ]);

        return redirect($session->url)->withStatus(303);

        // $payment_intent = \Stripe\PaymentIntent::create([
        //     'payment_method_types' => ['klarna','card'],
        //     'payment_method_options' => ['pay_now'],
        //     'amount' => $booking->total_amount * 100,
        //     'currency' => getOption('currency_code'),
        //     'confirm' => true,
        //     "capture_method"=> "manual",
        //     'return_url' => url('booking/payment/success'),
        //     'payment_method_data' => [
        //       'type' => 'klarna',
        //       'billing_details' => [
        //         'email' => Auth::user()->email,
        //         'name' => Auth::user()->name,
        //         'address' => [
        //             'country' => 'DE',
        //         ]
        //       ],
        //     ],
        //     'metadata' => $this->request->except(['_token', 'note'])
        //   ]);
        //   echo $url = $payment_intent->next_action->redirect_to_url->url;
        //   dd($payment_intent);
        // if ($payment_intent->status == 'requires_action' && $payment_intent->next_action->type == 'redirect_to_url') {
        //     $url = $payment_intent->next_action->redirect_to_url->url;
        //     return \Redirect::to($url);
        // }
    }

    //klarna payment success
    public function paymentSuccess()
    {

        $payment = PaymentMethod::where('slug', 'klarna')->firstOrFail();

        $stripe = \Stripe\Stripe::setApiKey($payment->key_secret);
        $intent = \Stripe\Checkout\Session::retrieve($this->request->get('session_id'));

        if ($intent->status == "complete") {
            //confirm the payment
            // $stripe = new \Stripe\StripeClient($payment->key_secret);
            // $stripe->paymentIntents->capture($this->request->payment_intent);

            $booking_id = session()->get('booking_id');

            $booking = Booking::find($booking_id);
            //create transaction
            Transaction::where('booking_id', $booking->id)->update([
                'transaction_id' => $intent->payment_intent,
                'status' => 'succeeded',
            ]);

            if (isset($booking) && isset($booking->partner_id)) {
                $partnerSendMail = $this->getSendBookingEmail($booking->partner_id, $booking);
            }
            if (isset($booking) && $booking->employee_id != $booking->partner_id) {
                $employeeSendMail = $this->getSendBookingEmail($booking->employee_id, $booking, "employee");
            }

            //remove session and cart
            Cart::where('user_id', Auth::user()->id)->delete();

            if (session()->has('cart_items')) {
                session()->forget('cart_items');
            }
            if (session()->has('partner_user_id')) {
                session()->forget('partner_user_id');
            }
            if (session()->has('coupon')) {
                session()->forget('coupon');
            }
            if (session()->has('note')) {
                $note = session()->forget('note');
            }
            // success return
            return redirect('customer/booking/' . $booking->id)->with('success', __("Your appoinment booked successfully!"));
        } else {
            return redirect('/cart')->with('error', __('Payment Failed'));
        }
    }

    //paypal
    private function paypalPayment($booking)
    {

        //paypal part start
        $provider       =   new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken    =   $provider->getAccessToken();

        $response       = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('paypalSuccess'),
                "cancel_url" => route('paypalCancel'),
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => getOption('currency_code'),
                        "value" => $booking->total_amount,
                    ],
                    "custom_id" => $booking->id,
                ],
            ],
        ]);

        if (isset($response['id']) && $response['id'] != null) {

            // redirect to approve href
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }

            return redirect('/cart')->withErrors(__('Something went wrong'));
        } else {
            return redirect('/cart')->withErrors(__("Paypal payment failed!"));
        }
    }

    public function successPaypal()
    {

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($this->request['token']);
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            if (session()->has('booking_id')) {
                $booking_id = session()->get('booking_id');
            } else {
                $booking_id = $response['purchase_units'][0]['payments']['captures'][0]['custom_id'];
            }

            $booking = Booking::find($booking_id);
            //create transaction
            Transaction::where('booking_id', $booking->id)->update([
                'transaction_id' => $response['purchase_units'][0]['payments']['captures'][0]['id'],
                'status' => 'succeeded',
            ]);

            if (isset($booking) && isset($booking->partner_id)) {
                $partnerSendMail = $this->getSendBookingEmail($booking->partner_id, $booking);
            }

            if (isset($booking) && $booking->employee_id != $booking->partner_id) {
                $employeeSendMail = $this->getSendBookingEmail($booking->employee_id, $booking, "employee");
            }

            //remove session and cart
            Cart::where('user_id', Auth::user()->id)->delete();

            if (session()->has('cart_items')) {
                session()->forget('cart_items');
            }
            if (session()->has('partner_user_id')) {
                session()->forget('partner_user_id');
            }
            if (session()->has('coupon')) {
                session()->forget('coupon');
            }
            if (session()->has('booking_id')) {
                $note = session()->forget('booking_id');
            }

            // success return
            return redirect('customer/booking/' . $booking->id)->with('success', __("Your appoinment booked successfully!"));
        } else {
            if (session()->has('booking_id')) {
                $note = session()->forget('booking_id');
            }
            return redirect('/cart')->withErrors(__('Paypal payment failed!'));
        }
    }

    public function cancelPaypal()
    {
        if (session()->has('booking_id')) {
            $booking_id = session()->get('booking_id');
            Transaction::where('booking_id', $booking_id)->delete();
            BookingItem::where('booking_id', $booking_id)->delete();
            Booking::where('id', $booking_id)->delete();
            if (session()->has('booking_id')) {
                $note = session()->forget('booking_id');
            }
        }

        return redirect('/cart')->withErrors(__('You have cancel the transaction!'));
    }

    public function getSendBookingEmail($user_id, $booking, $user_type = "partner")
    {
        //dd($booking,$booking->booking_date,$booking->booking_start_time,$booking->booking_end_time);
        if ($user_id) {
            //$edata = $this->getBookingUserData($booking->employee_id, $booking);
            $user = User::find($user_id);
            if (isset($booking)) {
                if (isset($booking->booking_date))
                    $user->booking_date = $booking->booking_date;
                if (isset($booking->booking_start_time))
                    $user->booking_start_time = $booking->booking_start_time;
                if (isset($booking->booking_end_time))
                    $user->booking_end_time = $booking->booking_end_time;
                //                $mail_data = $user->toArray();
                $mail_data = $user;
            } else {
                $mail_data = $user;
            }

            try {
                NotificationMailSend::dispatch($mail_data, 'partner_new_booking_request', $user);
                //                NotificationMailSend::dispatch($mail_data, 'partner_date_time_booking_request',$user);
            } catch (\Exception $e) {
                // Note : If send email have issue than it will ignore automatically.
                \Log::error("Send Mail Error for" . $user_type . " " . $e->getMessage() . " Line No: " . $e->getLine());
            }
            return true;
        }
        return false;
    }

    public function sendBookingEmailToGuestCustomer($user_id, $booking, $user_type = "customer")
    {

        if ($user_id) {
            //$user = User::find($user_id);
            $user = GuestUser::find($user_id);
            if (isset($booking)) {
                if (isset($booking->booking_date))
                    $user->booking_date = $booking->booking_date;
                if (isset($booking->booking_start_time))
                    $user->booking_start_time = $booking->booking_start_time;
                if (isset($booking->booking_end_time))
                    $user->booking_end_time = $booking->booking_end_time;
                //                $mail_data = $user->toArray();
                $mail_data = $user;
            } else {
                $mail_data = $user;
            }

            try {
                NotificationMailSend::dispatch($mail_data, 'partner_new_booking_request', $user);
                //                NotificationMailSend::dispatch($mail_data, 'partner_date_time_booking_request',$user);
            } catch (\Exception $e) {
                // Note : If send email have issue than it will ignore automatically.
                \Log::error("Send Mail Error for" . $user_type . " " . $e->getMessage() . " Line No: " . $e->getLine());
            }
            return true;
        }
        return false;
    }

    /*public function getBookingUserData($user_id, $booking)
    {
        // Check if user_id is valid and not empty
        if (isset($user_id) && !empty($user_id)) {
            // Retrieve the user based on the user_id
            $user = User::find($user_id);

            // Check if the user exists
            if ($user) {
                // Add booking details to the user object if they are provided
                if (isset($booking->booking_date) && $booking->booking_date != null) {
                    $user->booking_date = $booking->booking_date;
                }

                if (isset($booking->booking_start_time) && $booking->booking_start_time != null) {
                    $user->booking_start_time = $booking->booking_start_time;
                }

                if (isset($booking->booking_end_time) && $booking->booking_end_time != null) {
                    $user->booking_end_time = $booking->booking_end_time;
                }

                // Return the user object as an array
                return $user->toArray();

            } else {
                // Return an error message if the user is not found
                return false;
            }
        } else {
            // Return an error message if the user_id is not valid
            return false;
        }
    }*/
}
