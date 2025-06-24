<?php

namespace App\Http\Controllers\Api\Partner;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Admin;
use App\Models\AdminOwe;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\ChangeEmail;
use App\Models\Employee;
use App\Models\LevelInfo;
use App\Models\Partner;
use App\Models\PaymentMethod;
use App\Models\Plan;
use App\Models\PlanSubscription;
use App\Models\Product;
use App\Models\RescheduleBooking;
use App\Models\Review;
use Illuminate\Support\Facades\Log;
use App\Models\Schedule;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserTransaction;
use App\Models\Withdrawal;
use App\Models\WithdrawalMethod;
use App\Notifications\AdminNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\PortfolioImage;
use App\Models\Level;
use App\Models\Instruction;
use App\Models\UserInstruction;
use Session, Image, File;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Stripe\Charge;
use Stripe\Stripe;
use Stripe\Token;
use Stripe\Exception\CardException;
use Stripe\StripeClient;

class PartnerController extends Controller
{
//    private $stripe;
//    public function __construct()
//    {
//        $this->stripe = new StripeClient(env('STRIPE_SECRET'));
//    }
    //settingsPage
    public function settingsPage()
    {
        $user = User::with(['partner_info', 'address', 'planSubscription'])->where('id', Auth::user()->id)->first();

        $categories = DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();

        return response()->json([
            'success' => true,
            'user' => $user,
            'categories' => $categories,
        ], 200);

    }

    //partnerVerification
    public function partnerVerification(Request $request)
    {

        $user = User::find(Auth::user()->id);

        $partner = Partner::where('user_id', Auth::user()->id)->first();

        if ($request->step == '1') {
            $partner->category_id = isset($request->category_id) ? $request->category_id : 1;
            $user->signup_steps = $request->step;
        }

        if ($request->step == '2') {
            if ($request->account_type == 'mobile') {
                $partner->is_self_service_provider = 1;

            } else if ($request->account_type == 'saloon') {
                $partner->is_self_service_provider = 2;
            } else if ($request->account_type == 'both') {
                $partner->is_self_service_provider = 0;
                $partner->isBothServiceProvider = 1;
            } else {
                $partner->is_self_service_provider = 0;
            }
            $user->signup_steps = $request->step;
        }

        if ($request->step == "3") {
            if (!isset($partner->address_id)) {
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
            } else {
                $address = new Address();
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
            $partner->address = $request->search_address;
            $partner->latitude = $request->latitude;
            $partner->longitude = $request->longitude;
            $user->signup_steps = $request->step;
        }

        if ($request->step == "4") {

            try {

                $plan = Plan::find($request->plan);
                if ($plan->price != 0) {
                    if ($request->payment_channel == "stripe") {
                        DB::beginTransaction();

                        $validator = Validator::make($request->all(), [
                            'plan_duration' => ['required'],
                            'plan' => ['required'],
                            'cardOwnerName' => ['required'],
                            'cardNumber' => ['required'],
                            'expiryMonth' => ['required'],
                            'expiryYear' => ['required'],
                            'cvcNumber' => ['required'],
                        ]);
                        if ($validator->fails()) {
                            return response()->json([
                                'success' => false,
                                'message' => __('Something wrong! Fill up all field.')
                            ], 200);
                        }
                    }

                    $duration = $request->plan_duration;
                    // dd($duration);
                    $expiry_time = null;
                    if ($duration == 'Monthly') {
                        $price = $plan->price;
                        $expiry_time = now()->addMonths(1)->format('Y-m-d H:i:s');
                    } else {
                        $price = $plan->yearly_price;
                        $expiry_time = now()->addYear()->format('Y-m-d H:i:s');
                    }

                    $obj                = new PlanSubscription();
                    $obj->user_id       = auth()->user()->id;
                    $obj->plan_id       = $plan->id;
                    $obj->price         = $price;
                    $obj->duration      = $duration;
                    $obj->expiry_time   = $expiry_time;
                    $obj->save();

                    if ($request->payment_channel == "stripe") {

                        $token  =   $this->createToken($request);
                        Log::info($token);

                        if (!empty($token['error'])) {
                            return response()->json([
                                'success' => false,
                                'message' => __($token['error'])
                            ], 200);
                        }

                        if (empty($token['id'])) {
                            return response()->json([
                                'success' => false,
                                'message' => __('Payment failed.')
                            ], 200);
                        }

                        $charge   =   $this->createCharge($token['id'], $price);

                        Log::info('charge : ' , $charge);
                        if (!empty($charge) && $charge['status'] == 'succeeded') {

                            $obj->pay_with = 'stripe';
                            $obj->status = 'captured';
                            $obj->save();
                            DB::commit();

                        } else {

                            return response()->json([
                                'success' => false,
                                'errors' => __('Payment failed.')
                            ], 200);

                        }

                    } else {

                        return $this->paymentWithPaypal($request, $price, $obj);
                    }

                }

            } catch (\Exception $e) {

                DB::rollBack(); // <= Rollback in case of an exception

                return response()->json([
                    'success' => false,
                    'message' => __($e->getMessage()),
                ], 200);

            }
        }

        if ($request->step == '5') {
            // $user->name = isset($request->name) ? $request->name : '';
            $user->mobile = isset($request->mobile) ? $request->mobile : '';
            $partner->shop_name = $request->shop_name;
            $user->signup_steps = $request->step;
        }
        if ($request->step == '6') {
            $partner->website = isset($request->website) ? $request->website : '';
            $partner->description = isset($request->description) ? $request->description : '';
            $user->signup_steps = $request->step;
        }
        if ($request->step == '7') {
            //cover and profile picture
            if ($request->file('avatar')) {

                if ($user->avatar != '') {
                    $photo_path = base_path() . '/public/' . $user->avatar;
                    //remove domain because of api added domain with path
                    $photo_path = str_replace(url('/'), '', $photo_path);
                    if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                        unlink($photo_path);
                    }
                }

                $file = $request->file('avatar');
                $image_name = time() . '-' . rand(10000, 99999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path("uploads/avatar/"), $image_name);
                $photo_path = public_path('uploads/avatar/') . $image_name;

                $filepath = 'uploads/avatar/' . $image_name;
                $user->avatar = $filepath;

            } //profile avatar upload end
            //profile cover_photo upload start
            if ($request->file('cover_photo')) {

                if ($partner->cover_photo != '') {
                    $photo_path = base_path() . '/public/' . $partner->cover_photo;
                    //remove domain because of api added domain with path
                    $photo_path = str_replace(url('/'), '', $photo_path);
                    if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                        unlink($photo_path);
                    }
                }

                $file = $request->file('cover_photo');
                $image_name = time() . '-' . rand(10000, 99999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path("uploads/cover_photo/"), $image_name);
                $photo_path = public_path('uploads/cover_photo/') . $image_name;

                $filepath = 'uploads/cover_photo/' . $image_name;
                $partner->cover_photo = $filepath;

            } //profile cover_photo upload end

            $user->signup_steps = $request->step;

        }

        if ($request->step == '8') {
            $partner->experience = isset($request->experience) ? $request->experience : 0;
            $partner->minimum_booking_price = isset($request->minimum_booking_price) ? $request->minimum_booking_price : 0;
            $partner->legal_representative = isset($request->legal_representative) ? $request->legal_representative : '';
            $partner->company_register = isset($request->company_register) ? $request->company_register : '';
            $partner->company_register_no = isset($request->company_register_no) ? $request->company_register_no : '';

            $user->signup_steps = $request->step;
        }

        if ($request->step == '9') { //gallery
           
            $user->is_verified_partner = 1; //auto accept when complete all step
            //create partner instructions
            foreach (Instruction::whereIn('type', ['support', 'general'])->get() as $instruction) {
                $partnerInstruction = new UserInstruction();
                $partnerInstruction->user_id = Auth::user()->id;
                $partnerInstruction->instruction_id = $instruction->id;
                $partnerInstruction->show_at = Carbon::now();
                $partnerInstruction->save();
            }
            $user->signup_steps = $request->step;
        }

        if ($request->step == '10' || $request->step == '12') {
            if ($request->file('price_list')) {
                $file = $request->file('price_list');
                $image_name = time() . '-' . rand(10000, 99999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path("uploads/price_list/"), $image_name);
                $photo_path = public_path('uploads/price_list/') . $image_name;

                $filepath = 'uploads/price_list/' . $image_name;
                $partner->price_list = $filepath;

                //send email to admin with price list file
                $notify_admin = Admin::where('isSuperAdmin', 1)->first();
                $notification_title = $partner->shop_name . ' ' . __(' upload price list.');
                $details_link = asset($filepath);
                $notify_admin->notify(new AdminNotification(1, $partner, $notification_title, $details_link));
                //############ End >> send notificaiton to customer  by pusher

                //1=data, 2= mail type, 3 = data based on mail templates table,
                $data = [
                    'admin' => true,
                    'user' => $notify_admin
                ];
                //  COMMENT by waseem 10/16/2023 drop to send email to admin ,16/10/2023
                // NotificationMailSend::dispatch($data,'admin_price_list_notify',$partner);


            } //upload price list end
            $user->signup_steps = $request->step;
        }

        if ($request->step == '13') {
            if($request->online_payment == 'yes') {
                $stripe_controller = new StripeController();
                $url = $stripe_controller->stripeConnect($request);
                return response()->json([
                    'success' => true,
                    'message' => __('Redirecting to stripe'),
                    'redircet_url' => $url
                ], 200);
            }
            $user->signup_steps = $request->step;
        }
        

        $user->update();
        $partner->completed_step = $partner->completed_step + 1;
        $partner->update();

        if ($user->is_verified_partner) {
            //############ Start >> send notificaiton to admin  by pusher
            $notify_admin = Admin::where('isSuperAdmin', 1)->first();
            $notification_title = $partner->shop_name . ' ' . __(' created a new partner account.');
            $details_link = url('admin/users/partner/details/' . $user->id);
            if ($request->step == '10') {
                $notify_admin->notify(new AdminNotification($notify_admin, $partner, $notification_title, $details_link));
            }
            //############ End >> send notificaiton to customer  by pusher

            $data = [
                'admin' => true,
                'user' => $notify_admin
            ];
            //1=data, 2= mail type, 3 = data based on mail templates table,
            // NotificationMailSend::dispatch($data,'admin_verification_request',$partner);
            //###send notificaiton to partner
            //1=data, 2= mail type, 3 = data based on mail templates table,
            $data = [
                'admin' => false,
                'heading' => __('Welcome to FineMe!'),
                'message' => __("Hello partner, it's time for you to relax! We'll take care of the rest. If we have any questions, we'll contact you by email or phone. Due to high demand, it may take up to 24 hours. Please give us this time."),
                'user' => $user
            ];

            if ($request->step == '10') {
                try {
                    NotificationMailSend::dispatch($data, 'email_notification', $partner);
                }catch(\Exception $e){

                }
            }

        }

        //status meaning
        if (Auth::user()->is_verified_partner == 0) {
            $mean = "Pending";
        } else if (Auth::user()->is_verified_partner == 1) {
            $mean = "Verified";
        } else if (Auth::user()->is_verified_partner == 2) {
            $mean = "Rejected";
        } else {
            $mean = "Processing";
        }

        return response()->json([
            'success' => true,
            'message' => __('Verification Request Submitted Successfully!'),
            'status' => Auth::user()->status, // 0,1
            'is_verified_partner' => Auth::user()->is_verified_partner,
            'is_verified_partner_status_mean' => $mean,
            'role_name' => Auth::user()->role_name,
            'name' => Auth::user()->name,
            'username' => Auth::user()->username,
            'id' => Auth::user()->id,
            'signup_steps' => $user->signup_steps, // Hier wird signup_steps hinzugefügt
        ], 200);

    }

    //settingsUpdate

    private function createToken($cardData)
    {
        // Set your Stripe secret key
        $secret = PaymentMethod::where('name', 'Stripe')->first();
        Stripe::setApiKey($secret->key_secret);
        $token = null;
        try {
            $token = Token::create([
                'card' => [
                    'number' => $cardData->cardNumber,
                    'exp_month' => $cardData->expiryMonth,
                    'exp_year' => $cardData->expiryYear,
                    'cvc' => $cardData->cvcNumber
                ]
            ]);
        } catch (CardException $e) {
            $token['error'] = $e->getError()->message;
        } catch (Exception $e) {
            $token['error'] = $e->getMessage();
        }
        return $token;
    }

    private function createCharge($tokenId, $amount)
    {
        // Set your Stripe secret key
        $secret = PaymentMethod::where('name', 'Stripe')->first();
        Stripe::setApiKey($secret->key_secret);
        $charge = null;
        try {
            $charge = Charge::create([
                'amount' => 100 * $amount,
                'currency' => 'EUR',
                'source' => $tokenId,
                'description' => 'Subscription payment'
            ]);
        } catch (Exception $e) {
            $charge['error'] = $e->getMessage();
        }
        return $charge;
    }

    //publishShop

    private function paymentWithPaypal($cardData, $price, $obj)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
//        dd($paypalToken);
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('partner.paypalSuccess'),
                "cancel_url" => route('partner.paypalCancel'),
                "payment_method" => [
                    "payee_preferred" => "IMMEDIATE_PAYMENT_REQUIRED"
                ],
                "user_action" => "PAY_NOW"
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => "EUR",
                        "value" => $price
                    ]
                ]
            ]
        ]);
        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    $obj->pay_with = 'paypal';
                    $obj->payer_id = $response['id'];
                    $obj->status = 'pending';
                    $obj->save();
                    return response()->json([
                        'success' => true,
                        'redirect_url' => $links['href'],
                        'message' => __("Email change Successfully!")
                    ], 200);
//                    return $data = array(
//                        'status' => true,
//                        'data' => $links['href'],
//                        'payer_id' => $response['id'],
//                    );
//                    dd($links['href']);
//                    return redirect()->away($links['href']);
                }
            }
            return $data = array(
                'status' => false,
                'data' => 'Something went wrong.'
            );
        } else {
            return $data = array(
                'status' => false,
                'data' => 'Something went wrong.'
            );
        }
    }

    //accountDeactive

    public function settingsUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" => "required",
            "mobile" => "required",
            "shop_name" => "required",
            "address" => "required",
            "latitude" => "required",
            "longitude" => "required",
            "legal_representative" => "required",
            // "company_register_no" => "required",
            // "vat_no" => "required",
            "category_id" => "required",
            "avatar" => ['mimes:jpeg,jpg,png'],
            "cover_photo" => ['mimes:jpeg,jpg,png'],
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->first()
            ], 200);
        }
        // if($validator->fails())
        // {
        //     return response()->json(['result' => 'error', 'message' => 'Record does not found ']);
        //     return response()->json('error',$validator->errors()->first(),422);
        // }


        $user = User::find(Auth::user()->id);
        $user->name = $request->name;
        $user->mobile = $request->mobile;

        if(isset($request->allow_google_ratings) && ($request->allow_google_ratings == "on" || $request->allow_google_ratings == 1 || $request->allow_google_ratings == "1")){
            $user->allow_google_ratings = 1;
        }else{
            $user->allow_google_ratings = 0;
        }

        $partner = Partner::where('user_id', Auth::user()->id)->first();
        if (!isset($partner->address_id)) {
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
        } else {
            $address = new Address();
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

        //profile avatar upload start
        if ($request->file('avatar')) {
            if ($user->avatar != '') {
                $photo_path = base_path() . '/public/' . $user->avatar;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);
                if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                    unlink($photo_path);
                }
            }

            $file = $request->file('avatar');
            $image_name = time() . '-' . rand(10000, 99999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path("uploads/avatar/"), $image_name);
            $photo_path = public_path('uploads/avatar/') . $image_name;

            $filepath = 'uploads/avatar/' . $image_name;
            $user->avatar = $filepath;
        } //profile avatar upload end
        //profile cover_photo upload start
        if ($request->file('cover_photo')) {
            if ($partner->cover_photo != '') {
                $photo_path = base_path() . '/public/' . $partner->cover_photo;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);
                if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                    unlink($photo_path);
                }
            }

            $file = $request->file('cover_photo');
            $image_name = time() . '-' . rand(10000, 99999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path("uploads/cover_photo/"), $image_name);
            $photo_path = public_path('uploads/cover_photo/') . $image_name;

            $filepath = 'uploads/cover_photo/' . $image_name;
            $partner->cover_photo = $filepath;
        } //profile cover_photo upload end

        $partner->experience = isset($request->experience) ? $request->experience : $partner->experience;
        $partner->minimum_booking_price = isset($request->minimum_booking_price) ? $request->minimum_booking_price : $partner->minimum_booking_price;
        $partner->legal_representative = isset($request->legal_representative) ? $request->legal_representative : $partner->legal_representative;
        $partner->company_register = isset($request->company_register) ? $request->company_register : $partner->company_register;
        $partner->company_register_no = isset($request->company_register_no) ? $request->company_register_no : $partner->company_register_no;
        $partner->address = $request->address;
        $partner->latitude = $request->latitude;
        $partner->longitude = $request->longitude;
        $partner->shop_name = $request->shop_name;
        $partner->description = isset($request->description) ? $request->description : '';
        $partner->category_id = $request->category_id;
        $partner->website = isset($request->website) ? $request->website : '';
        $partner->tiktok = isset($request->tiktok) ? $request->tiktok : '';
        $partner->facebook = isset($request->facebook) ? $request->facebook : '';
        $partner->instagram = isset($request->instagram) ? $request->instagram : '';
        $partner->enable_auto_accept = $request->enable_auto_accept ? $request->enable_auto_accept : 0;
        $partner->handicraft_roll_entry = isset($request->handicraft_roll_entry) ? $request->handicraft_roll_entry : $partner->handicraft_roll_entry;
        $partner->is_self_service_provider = isset($request->is_self_service_provider) ? $request->is_self_service_provider : $partner->is_self_service_provider;

        if (isset($request->extra_km_charge_type))
            $partner->extra_km_charge_type = $request->extra_km_charge_type;

        if (isset($request->extra_amount_per_km))
            $partner->extra_amount_per_km = $request->extra_amount_per_km;

        if (isset($request->no_extra_charge_km))
            $partner->no_extra_charge_km = $request->no_extra_charge_km;
        $user->update();
        $partner->update();

        return response()->json([
            'success' => true,
            'message' => __("Updated Successfully!"),
        ], 200);

    }

    public function changePassword(Request $request)
    {
        $credentials = $request->validate([
            'old' => ['required'],
            'new' => ['required', 'confirmed'],

        ]);

        $user = User::where('id', Auth::user()->id)->first();

        if (Hash::check($request->old, $user->password)) {
            $user->password = Hash::make($request->new);

            $user->update();
        } else {
            return response()->json([
                'success' => false,
                'message' => __("Old Password doesn't match!"),
            ], 402);
            // return back()->with(['error'=> __("Old Password doesn't match!")]);
        }
        //1=data, 2= mail type based on mail templates table,
        NotificationMailSend::dispatch($user, 'password_changed');

        return response()->json([
            'success' => true,
            'message' => __("Password Changed Successfully!"),
        ], 200);
        // return back()->with(['success'=> __("Password Changed Successfully!")]);
    }


    /*//accountDelete
    public function deleteAccount(Request $request){
        try {
            $user = Auth::user();
            $user->status = 0;
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => __("You Account Deleted Successfully!")
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __($e->getMessage())
            ], 303);
        }
    }*/


    //getLevel

    public function publishShop()
    {
        $partner = Partner::where('user_id', Auth::user()->id)->first();
        $partner->isPublished = $partner->isPublished ? 0 : 1;
        $partner->update();
        //show alert message
        if ($partner->isPublished) {
            session()->flash('success', __("Your salon is published now!"));
            $heading = __("Your salon is published now!");
            $message = __("Congratulations! Your salon is published now. Now you can receive booking requests from customers.");
        } else {
            session()->flash('success', __("Your salon is unpublished now!"));
            $heading = __("Your salon is unpublished now!");
            $message = __("Your salon is unpublished now. Now you can't receive booking requests from customers.");
        }

        $data = [
            'admin' => false,
            'heading' => $heading,
            'message' => $message,
            'user' => User::where('id', Auth::user()->id)->first(),
        ];
        NotificationMailSend::dispatch($data, 'email_notification', $partner);

        return response()->json([
            'success' => true,
            'message' => $heading,
        ], 200);
    }

    public function accountDeactive(Request $request)
    {
        $user = Auth::user();
        if (Booking::where('partner_id', $user->id)->whereIn('status', ['pending', 'accepted', 'processing'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => __("You can't deactivate your account because you have pending booking!"),
            ], 402);

        } else {
            $user->status = 2;
            $user->update();

            if ($request->session()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            return response()->json([
                'success' => true,
                'message' => __("You Account Deactivate Successfully!"),
            ], 200);

        }
    }

    public function deleteAccount(Request $request)
    {

        try {
            $user = Auth::user();

            if (Booking::where('partner_id', $user->id)->whereIn('status', ['pending', 'accepted', 'processing'])->exists()) {

                return response()->json([
                    'success' => false,
                    'message' => __("You cannot delete your account because you have active bookings. Please try again later.")
                ], 303);

            } else {

                if ($user->address_id) {
                    Address::where('id', $user->address_id)->delete();
                }

                $bookings = Booking::where('partner_id', $user->id)->get();
                if (isset($bookings) && $bookings != null) {
                    foreach ($bookings as $booking) {
                        BookingItem::where('booking_id', $booking->id)->delete();
                        Transaction::where('booking_id', $booking->id)->delete();
                        AdminOwe::where('booking_id', $booking->id)->delete();
                        $booking->delete();

                    }
                }
                //delete transactions
                PortfolioImage::where('user_id', $user->id)->delete();
                UserTransaction::where('user_id', $user->id)->delete();
                Withdrawal::where('user_id', $user->id)->delete();
                WithdrawalMethod::where('user_id', $user->id)->delete();
                Employee::where('partner_id', $user->id)->delete();
                LevelInfo::where('user_id', $user->id)->delete();
                Cart::where('partner_id', $user->id)->delete();
                RescheduleBooking::where('user_id', $user->id)->delete();
                Review::where('partner_id', $user->id)->delete();
                Product::where('user_id', $user->id)->delete();
                Schedule::where('user_id', $user->id)->delete();

                $user->delete();

                //            $data = [
                //                'admin' => false,
                //                'heading' => __('YDeine Anfrage zum Löschen deines Kontos ist eingegangen.'),
                //                'message' => __('Wir haben deinen Antrag auf dauerhafte Löschung deines Kontos erhalten. Dieses Konto wird nach 3 Tagen automatisch gelöscht. Innerhalb dieser Zeit kannst du dein Konto entweder kündigen oder löschen, dann werden alle deine Daten dauerhaft aus unserem System gelöscht.'),
                //                'link' => url('/privacy-policy'),
                //                'user' => $user,
                //            ];
                //            NotificationMailSend::dispatch($data, 'email_notification');
                //
                //            $request->session()->invalidate();
                //            $request->session()->regenerateToken();

                return response()->json([
                    'success' => true,
                    'message' => __("You Account Deleted Successfully!")
                ], 200);

            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __($e->getMessage())
            ], 303);
        }
    }

    public function getLevel(Request $request)
    {
        if (Auth::user()->role_name == "partner") {
            return response()->json([
                'success' => true,
                'data' => [
                    'level' => [
                        "id" => Auth::user()->level,
                        "name" => Level::find(Auth::user()->level)->name,
                    ],
                    'completed_booking' => Auth::user()->partner_info->total_orders,
                ],
            ], 200);
        }

    }

    public function changeEmailReq(Request $request)
    {

        try {
            DB::beginTransaction(); // <= Starting the transaction

            $credentials = $request->validate([
                'email' => ['required', 'email'],
            ]);

            $expiry_time = now()->addHours(2)->format('Y-m-d H:i:s');

            $user = User::where('email', $request->email)->first();

            if (User::where('email', $request->email)->first()) {
                return response()->json([
                    'success' => false,
                    'message' => __("Email Already Exist!")
                ], 303);
            }
            //1=data, 2= mail type based on mail templates table,
            $otp = rand(100000, 999999);
            $user = Auth::user();
            $data = array(
                'user' => $user,
                'email' => $request->email,
                'heading' => 'Change Email OTP',
                'message' => 'OTP For Changing the email',
                'otp' => $otp,
            );

            $change_email = ChangeEmail::where('user_id', Auth::user()->id)->first();
            if ($change_email) {
                $change_email->new_email = $request->email;
                $change_email->old_email = Auth::user()->email;
                $change_email->otp = $otp;
                $change_email->expiry_time = $expiry_time;
            } else {
                $change_email = new ChangeEmail();
                $change_email->user_id = Auth::user()->id;
                $change_email->new_email = $request->email;
                $change_email->old_email = Auth::user()->email;
                $change_email->otp = $otp;
                $change_email->expiry_time = $expiry_time;
            }

            $change_email->save();

            NotificationMailSend::dispatch($data, 'otp_mail');
            DB::commit(); // <= Commit the changes
            return response()->json([
                'success' => true,
                'message' => __("Change Email Request Send Successfully!")
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack(); // <= Rollback in case of an exception
            return response()->json([
                'success' => false,
                'message' => __($e->getMessage())
            ], 303);
        }
    }

    public function verifyEmailOtp(Request $request)
    {
        $credentials = $request->validate([
            'otp' => ['required', 'numeric', 'digits:6'],
        ]);

        $change_email = ChangeEmail::where('user_id', Auth::user()->id)->where('otp', $request->otp)->first();

        if ($change_email && now()->lt($change_email->expiry_time)) {
            $user = Auth::user();
            $user->email = $change_email->new_email;
            $user->save();
            $change_email->delete();
            return response()->json([
                'success' => true,
                'message' => __("Email change Successfully!")
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => __("Your OTP is expire or not found please try again!")
            ], 303);
        }
    }

    public function getPlans()
    {
        $plans = Plan::with('user_subscription')->get();
        return response()->json([
            'success' => true,
            'data' => $plans,
            'message' => __("Plans !")
        ], 200);
    }

    public function planPayment(Request $request)
    {
        try {

            $plan = Plan::find($request->plan);
            if ($plan->price != 0) {
                if ($request->payment_channel == "stripe") {
                    DB::beginTransaction();
                    $validator = Validator::make($request->all(), [
                        'plan_duration' => ['required'],
                        'plan' => ['required'],
                        'cardOwnerName' => ['required'],
                        'cardNumber' => ['required'],
                        'expiryMonth' => ['required'],
                        'expiryYear' => ['required'],
                        'cvcNumber' => ['required'],
                    ]);
                    if ($validator->fails()) {
                        return response()->json([
                            'success' => false,
                            'message' => __('Something wrong! Fill up all field.')
                        ], 200);
                    }
                }

                $duration = $request->plan_duration;
//                        dd($duration);
                $expiry_time = null;
                if ($duration == 'Monthly') {
                    $price = $plan->price;
                    $expiry_time = now()->addMonths(1)->format('Y-m-d H:i:s');
                } else {
                    $price = $plan->yearly_price;
                    $expiry_time = now()->addYear()->format('Y-m-d H:i:s');
                }

                $obj = new PlanSubscription();
                $obj->user_id = auth()->user()->id;
                $obj->plan_id = $plan->id;
                $obj->price = $price;
                $obj->duration = $duration;
                $obj->expiry_time = $expiry_time;
                $obj->save();

                if ($request->payment_channel == "stripe") {
                    $token = $this->createToken($request);
                    if (!empty($token['error'])) {
                        return response()->json([
                            'success' => false,
                            'message' => __($token['error'])
                        ], 200);
                    }

                    if (empty($token['id'])) {
                        return response()->json([
                            'success' => false,
                            'message' => __('Payment failed.')
                        ], 200);
                    }

                    $charge = $this->createCharge($token['id'], $price);

                    if (!empty($charge) && $charge['status'] == 'succeeded') {
                        $obj->pay_with = 'stripe';
                        $obj->status = 'captured';
                        $obj->save();
                        DB::commit();
                    } else {
                        return response()->json([
                            'success' => false,
                            'errors' => __('Payment failed.')
                        ], 200);
                    }
                } else {
                    return $this->paymentWithPaypal($request, $price, $obj);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => __('You select free booking'),
                ], 200);
            }
            return response()->json([
                'success' => true,
                'message' => __('You have subscribe successfully'),
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // <= Rollback in case of an exception
            return response()->json([
                'success' => false,
                'message' => __($e->getMessage()),
            ], 200);
        }
    }

    public function successPaypalPlan(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request['token']);
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            $plan_subscription = PlanSubscription::where('payer_id', $request['token'])
                ->where('status', 'pending')
                ->first();
            if ($plan_subscription) {
                $plan_subscription->status = 'captured';
                $plan_subscription->save();
            }
            return response()->json([
                'success' => true,
                'message' => __("Your subscription purcashe successfully!"),
            ], 200);

        } else {

            return response()->json([
                'success' => false,
                'message' => __('Paypal payment failed!'),
            ], 200);

        }
    }

    public function cencelPaypalPlan()
    {
        return response()->json([
            'success' => false,
            'message' => __('You have cancel the transaction!'),
        ], 304);
    }

    public function partner_manual_plan_cancellation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => ['required']
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => __('Something wrong! Fill up all field.')
            ], 300);
        }
        $plan = PlanSubscription::where('user_id', Auth::user()->id)->where('plan_id', $request->plan_id)->first();
        if (!$plan) {
            return response()->json([
                'success' => false,
                'message' => __('Invalid plan id.')
            ], 300);
        }
        $plan->cancel_plan = 1;
        $plan->cancel_at = Carbon::now();
        $plan->save();

        return response()->json([
            'success' => true,
            'message' => __('Plan Cancellation Successful'),
        ], 200);
        //return redirect()->to(URL::current());
    }
}
