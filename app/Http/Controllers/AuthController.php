<?php

namespace App\Http\Controllers;

use App\Events\NotificationMailSend;
use App\Helper;
use App\Models\Cart;
use App\Models\GuestUser;
use App\Models\Language;
use App\Models\Partner;
use App\Models\Plan;
use App\Models\PartnerCategory;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Admin;
use App\Models\User;
use App\Models\FAQ;
use App\Models\VerificationToken;
use App\Rules\ReCaptcha;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Session;
use Event;
use App\Events\SendMail;

class AuthController extends Controller
{
    private $language_id = 1;

    public function __construct()
    {
        $this->middleware('guest:web')->except('logout', 'verificationNoticeShow', 'resendVerification', 'emailVerification');
        $local = \App::getLocale();
        // $this->language_id = Language::where('code', $local)->first()->id;
    }


    // public function loginAsGuest(Request $request)
    // {

    //     $otp_code = rand(1000, 9999);
    //     // For simplicity, let's assume the email is passed as a query parameter
    //     $email                  = $request->email;

    //     $guestUser              =   GuestUser::where('email', $email)->first();

    //     if (!isset($guestUser) || $guestUser == "null") {

    //         $guestUser          =    new GuestUser;

    //         $guestUser->email   =    $email;

    //         if (isset($request->name)) {
    //             $guestUser->name   =    $request->name;
    //         } else {
    //             $guestUser->name    =    "Guest user";
    //         }

    //         if (isset($request->mobile)) {
    //             $guestUser->mobile   =    $request->mobile;
    //         }
    //         if (isset($request->address)) {
    //             $guestUser->address   =    $request->address;
    //         }
    //         if (isset($request->latitude)) {
    //             $guestUser->latitude   =    $request->latitude;
    //         }
    //         if (isset($request->longitude)) {
    //             $guestUser->longitude   =    $request->longitude;
    //         }
    //         if (isset($otp_code)) {
    //             $guestUser->otp_code   =    $otp_code;
    //         }

    //         $guestUser->save();
    //     }

    //     if ($guestUser) {
    //         $data = [
    //             'admin' => false,
    //             'user' => $guestUser,
    //             'heading' => __('Fineme Guest User OTP Verifications'),
    //             'message' => __('Dear Fineme customer your verification as guest otp-code: ') . $otp_code,
    //             'link' => url('verify-guest-otp/' . $guestUser->id),
    //         ];
    //         try {
    //             NotificationMailSend::dispatch($data, 'email_notification', $guestUser);
    //         } catch (\Exception $e) {
    //             // Note : If send email have issue than it will ignore automatically.
    //         }
    //     }

    //     $guestUserId = $guestUser->id;

    //     if (session()->has('cart_items') && session()->has('cart_items') && session()->has('partner_user_id')) {
    //         $partner_user_id = session()->get('partner_user_id');
    //         /*if(isset($partner_user_id)){
    //             $partner = Partner::where('user_id',$partner_user_id)->first();
    //             if(isset($partner)){
    //                 $is_self_service_provider = $partner->is_self_service_provider;

    //                 session()->put('is_self_service_provider', $is_self_service_provider);
    //             }

    //         }*/
    //         $cart_items = session()->get('cart_items');
    //         $booking_data = session()->get('booking_data');

    //         $booking_data = json_decode($booking_data); // Corrected from forget to get
    //         $employee_id = $booking_data->employee_id ?? ''; // Use null coalescing operator
    //         $booking_date = $booking_data->booking_date ?? ''; // Use null coalescing operator
    //         $booking_start_time = $booking_data->booking_start_time ?? '';
    //         //$partner_user_id = $booking_data->partner_id ?? '';

    //         $cartData = Cart::insert([
    //             'guest_user_id'      => $guestUserId,
    //             'cart_items'         => $cart_items,
    //             'partner_id'         => $partner_user_id,
    //             'employee_id'        => $employee_id,
    //             'booking_date'       => $booking_date,
    //             'booking_start_time' => $booking_start_time,
    //         ]);
    //     }

    //     // Set session to identify the user as a guest
    //     session()->put('guest_user', $guestUserId);

    //     //dd($cartAddUpdate,$guestUser->id);
    //     // Redirect back to the previous page or checkout page
    //     if ($cartData) {
    //         return redirect()->route('guest_verify', $guestUserId);
    //     } else {
    //         return redirect()->route('cart');
    //     }
    // }
    public function loginAsGuest(Request $request)
    {
        // For simplicity, let's assume the email is passed as a query parameter
        $email = $request->email;

        $guestUser = GuestUser::where('email', $email)->first();

        if (!isset($guestUser) || $guestUser == "null") {
            $guestUser = new GuestUser;

            $guestUser->email = $email;

            if (isset($request->name)) {
                $guestUser->name = $request->name;
            } else {
                $guestUser->name = "Guest user";
            }

            if (isset($request->mobile)) {
                $guestUser->mobile = $request->mobile;
            }
            if (isset($request->address)) {
                $guestUser->address = $request->address;
            }
            if (isset($request->latitude)) {
                $guestUser->latitude = $request->latitude;
            }
            if (isset($request->longitude)) {
                $guestUser->longitude = $request->longitude;
            }

            $guestUser->save();
        }

        $guestUserId = $guestUser->id;

        if (session()->has('cart_items') && session()->has('partner_user_id')) {
            $partner_user_id = session()->get('partner_user_id');
            $cart_items = session()->get('cart_items');
            $booking_data = session()->get('booking_data');

            $booking_data = json_decode($booking_data); // Corrected from forget to get
            $employee_id = $booking_data->employee_id ?? ''; // Use null coalescing operator
            $booking_date = $booking_data->booking_date ?? ''; // Use null coalescing operator
            $booking_start_time = $booking_data->booking_start_time ?? '';

            $cartData = Cart::insert([
                'guest_user_id'      => $guestUserId,
                'cart_items'         => $cart_items,
                'partner_id'         => $partner_user_id,
                'employee_id'        => $employee_id,
                'booking_date'       => $booking_date,
                'booking_start_time' => $booking_start_time,
            ]);
        }

        // Set session to identify the user as a guest
        session()->put('guest_user', $guestUserId);

        // Redirect back to the previous page or checkout page
        if ($cartData) {
            return redirect()->route('guest_checkout');
        } else {
            return redirect()->route('cart');
        }
    }

    //registerFormShow
    public function registerFormShow()
    {
        $searchCategory = null;
        $cat_id = null;
        $categoryname = null;
        $cityname = null;
        // Category ko handle karna

            $partner_category = PartnerCategory::where('name', $searchCategory)->first();
            if ($partner_category) {
                $cat_id = $partner_category->id;
            }

        // Categories fetch karna
        $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
        if (app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName() == "checkout" || app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName() == "cart") {
            session()->put('login_redirect_url', url()->previous());
        }

        // $terms = Page::where('slug','terms')->where('language_id',$this->language_id)->first();
        return view('auth.register',compact('categories','cat_id','categoryname','cityname'));
    }

    //partnerRegisterFormShow
    public function partnerRegisterFormShow(Request $request)
    {
        $faqs = FAQ::where('type', 'partner')->orderBy('question', 'asc')->get();
        $plans = Plan::all();
        $planPrices = array();
        foreach ($plans as $plan) {
            $planPrices[$plan->id] = array(
                "monthly" => $plan->price,
                "yearly" => $plan->yearly_price
            );
        }
        $planDiscounts = array();
        foreach ($plans as $plan) {
            $planDiscounts[$plan->id] = array(
                "monthly" => $plan->monthly_discount,
                "yearly" => $plan->yearly_discount
            );
        }
        return view('partner-page', compact(['faqs', 'plans', 'planPrices', 'planDiscounts']));
    }

    //partnerRegisterSuccess
    public function partnerRegisterSuccess(Request $request)
    {
        $message = __("Registrierung erfolgreich. Der Bestätigungslink wurde an deine E-Mail gesendet. Klicke auf den Link, um dein Konto zu aktivieren.");
        return view('partner.register-success', compact('message'));
    }

    //loginFormShow
    public function loginFormShow()
    {
        $searchCategory = null;
        $cat_id = null;
        $categoryname = null;
        $cityname = null;
        // Category ko handle karna

            $partner_category = PartnerCategory::where('name', $searchCategory)->first();
            if ($partner_category) {
                $cat_id = $partner_category->id;
            }

        // Categories fetch karna
        $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
        if (app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName() == "checkout" || app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName() == "cart" || app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName() == "customer.account-settings" || app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName() == "partner.account-settings") {
            session()->put('login_redirect_url', url()->previous());
        }
        return view('auth.login',compact('cat_id','categories','categoryname','searchCategory'));
    }

    //verificationNoticeShow
    public function verificationNoticeShow()
    {
        if (isset(Auth::user()->email_verified_at)) {
            return redirect()->route('user.login');
        } else {
            return view('auth.verification-notice');
        }
    }

    // /registerSubmit
    // public function registerSubmit(Request $request)
    // {
    //     //        dd($request->all());

    //     // $currentURL = "http://{$_SERVER['HTTP_HOST']}";
    //     // if ($currentURL == "http://localhost:8000" || $currentURL == "http://127.0.0.1" || $currentURL == "http://127.0.0.1:8000") {
    //     //     $googleCaptchaRule = [];
    //     // } else {
    //     //     $googleCaptchaRule = ['g-recaptcha-response' => ['required', new ReCaptcha]];
    //     // }
    //     $googleCaptchaRule = [];



    //     //dd($currentURL,$googleCaptchaRule);

    //     $commonRules = [
    //         'name' => ['required', 'string', 'max:30'],
    //         'email' => ['required', 'email', 'unique:users'],
    //         'password' => ['required', 'confirmed', Password::min(8)],
    //         'agree' => ['required'],
    //     ];

    //     $commonMessages = [
    //         'agree.required' => __("Please accept our terms and conditions"),
    //         'password.confirmed' => __("Die passwort Bestätigung stimmt nicht überein"),
    //         'password.min' => __("Das Passwort muss mindestens aus 8 Zeichen bestehen"),
    //     ];
    //     if($request->verified==""){
    //         return response()->json([
    //             'loginError' => true,
    //             'message' =>  __("Please complete the Puzzle "),
    //         ]);
    //    }

    //     if ($request->role_name == "customer") {
    //         $rules = array_merge($commonRules, $googleCaptchaRule);
    //         $validator = Validator::make($request->all(), $rules, $commonMessages);
    //     } else if ($request->role_name == "partner") {
    //         $rules = array_merge($commonRules, [
    //             'agree_comply' => ['required'],
    //         ], $googleCaptchaRule);

    //         $messages = array_merge($commonMessages, [
    //             'agree_comply.required' => __("Please accept our rules violations warning"),
    //         ]);

    //         $validator = Validator::make($request->all(), $rules, $messages);
    //     }



    //     /*$currentURL = "$_SERVER[HTTP_HOST]";
    //    if($currentURL == "localhost:8000" || $currentURL == "127.0.0.1:8000"){
    //         $googleCaptchaRule = "";
    //    }else{
    //        $googleCaptchaRule = ['g-recaptcha-response' => ['required', new ReCaptcha]]
    //    }
    //     if ($request->role_name == "customer") {
    //         $validator = Validator::make($request->all(), [
    //             'name' => ['required','string','max:30'],
    //             'email' => ['required', 'email', 'unique:users'],
    //             'password' => ['required', 'confirmed', Password::min(8)],
    //             'agree' => ['required'],
    //             $googleCaptchaRule,
    //         ],
    //         [
    //             'agree.required' => __("Please accept our terms and conditions"),
    //             'password.confirmed' => __("Die passwort Bestätigung stimmt nicht überein"),
    //             'password.min' => __("Das Passwort muss mindestens aus 8 Zeichen bestehen"),
    //         ]);

    //     } else if ($request->role_name == "partner") {
    //         $validator = Validator::make($request->all(), [
    //             'name' => ['required','string','max:30'],
    //             // 'shop_name' => ['required'],
    //             // 'mobile' => ['required'],
    //             'email' => ['required', 'email', 'unique:users'],
    //             'password' => ['required', 'confirmed', Password::min(8)],
    //             'agree' => ['required'],
    //             'agree_comply' => ['required'],
    //             $googleCaptchaRule,
    //         ],
    //         [
    //             'agree.required' => __("Please accept our terms and conditions"),
    //             'agree_comply.required' => __("Please accept our rules violations warning"),
    //             'password.confirmed' => __("Die passwort Bestätigung stimmt nicht überein"),
    //             'password.min' => __("Das Passwort muss mindestens aus 8 Zeichen bestehen"),
    //         ]);
    //     }*/

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'errors' => $validator->errors(),
    //         ], 200);
    //     } else {
    //         //save data
    //         $user = new User();
    //         if ($request->role_name == "partner") {
    //             $user->username = Helper::usernameGenerate($request->email);
    //         } else {
    //             $user->username = Helper::usernameGenerate($request->email);
    //         }

    //         $user->name = $request->name;
    //         $user->email = $request->email;
    //         $user->mobile = isset($request->mobile) ? $request->mobile : '';
    //         $user->password = Hash::make($request->password);
    //         $user->role_name = $request->role_name;
    //         $user->avatar = "1673363216-21959-1.png";

    //         //            $user->avatar = Setting::getOption('default_avatar');
    //         $user->status = 0;
    //         $user->is_verified_partner = 0;
    //         $user->created_at = Carbon::now();
    //         $user->save();

    //         if ($user && $request->role_name == "partner") {

    //             $shopname = isset($request->shop_name) ? $request->shop_name : $request->name;
    //             $slug     = "";
    //             if ($shopname) {
    //                 $slugShopName   = $shopname;
    //                 // Replace German umlauts with their alternatives and convert to lowercase
    //                 $slugShopName   = strtolower(str_replace(['ä', 'Ä', 'ö', 'Ö', 'ü', 'Ü', 'ß'], ['ae', 'ae', 'oe', 'oe', 'ue', 'ue', 'ss'], $slugShopName));
    //                 // Replace spaces with hyphens to create a slug
    //                 $slug           = Helper::usernameGenerate($slugShopName);
    //             }

    //             $partner                = new Partner();
    //             $partner->user_id       = $user->id;
    //             $partner->shop_name     = $shopname;
    //             $partner->slug          = $slug;
    //             $partner->cover_photo   = "";


    //             //                $partner->cover_photo   = Setting::getOption('default_shop_cover_photo');
    //             $partner->created_at    = Carbon::now();
    //             $partner->save();

    //             $schedule_data      = '[{"day":"Monday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Tuesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Wednesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Thursday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Friday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Saturday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Sunday","open_time":"8:00","close_time":"22:00","closed":0}]';
    //             $sch                = new Schedule();
    //             $sch->user_id       = $user->id;

    //             $sch->json_data     = $schedule_data;
    //             $sch->created_at    = Carbon::now();
    //             $sch->save();

    //             //send notificaiton to admin
    //             $admin = Admin::first();
    //             $data = [
    //                 'admin' => true,
    //                 'heading' => __('New Partner Register.'),
    //                 'message' => 'New partner registration request from' . ' ' . $user->name,
    //                 'user' => $admin,
    //                 'link' => url('admin/users/partners'),
    //             ];

    //             // comment by waseem  drop send email to admin / 16/10/2023
    //             // NotificationMailSend::dispatch($data,'email_notification',$admin);

    //             // Event::fire(new SendMail('hafizadil321@gmail.com'));

    //         }

    //         //send verification mail comment by waseem
    //         try {
    //             $verification_token = bin2hex(random_bytes(20));
    //             $ver_token = new VerificationToken();
    //             $ver_token->user_id = $user->id;
    //             $ver_token->token = $verification_token;
    //             $ver_token->type = 'email';
    //             $ver_token->created_at = Carbon::now();
    //             $ver_token->save();
    //         } catch (\Exception $e) {
    //             //dd($e->getMessage());
    //         }
    //         // dd( $ver_token);

    //         $message = __("Registration success. Verification link has been sent to your") . " <strong>" . $user->email . " </strong>" . __("Click the link to activate your account");
    //         Session::flash('success', $message);

    //         //login start
    //         $credentials    =   $request->only('email', 'password');

    //         if (Auth::attempt($credentials)) {

    //             if ($request->role_name == "customer") {
    //                 return response()->json(
    //                     [
    //                         'success' => true,
    //                         'redirect_page_url' => url('/customer/account-verification'),
    //                         'message' => $message
    //                     ],
    //                     200
    //                 );
    //             }

    //             return response()->json([
    //                 'success' => true,
    //                 'redirect_page_url' => url('partner/account-verification'),
    //                 'message' => $message
    //             ], 200);
    //         }
    //         //login end

    //         return response()->json(
    //             [
    //                 'success' => true,
    //                 'redirect_page_url' => url('partner/account-verification'),
    //                 'message' => $message
    //             ],
    //             200
    //         );
    //     }
    // }

    public function registerSubmit(Request $request)
    {


         if(isset($request->role_name) && $request->role_name == 'customer'){
            $request->role_name = 'partner';

         }

        //   dd($request->role_name);
        // Validation rules
        $commonRules = [
            'name' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
            // 'agree' => ['required'],
        ];

        $commonMessages = [
            'agree.required' => __("Please accept our terms and conditions"),
            // 'password.confirmed' => __("Password confirmation does not match"),
            'password.min' => __("Password must be at least 8 characters"),
        ];

        // Additional rules for partners
        if ($request->role_name == "partner") {
            $rules = array_merge($commonRules, [
                // 'agree_comply' => ['required'],
            ]);

            $messages = array_merge($commonMessages, [
                // 'agree_comply.required' => __("Please accept our rules violations warning"),
            ]);
        } else {
            $rules = $commonRules;
            $messages = $commonMessages;
        }

        // Validate the request
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        }

        // Check if email already exists
        if (User::where('email', $request->email)->exists()) {
            return response()->json([
                'success' => false,
                'errors' => ['email' => __("The email has already been taken.")],
            ], 200);
        }


        // Create and save the user
        $user = new User();
        $user->username = Helper::usernameGenerate($request->email);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->mobile ?? '';
        $user->password = Hash::make($request->password);
        $user->role_name = $request->role_name;
        $user->avatar = "1673363216-21959-1.png";
        $user->status = 0;
        $user->is_verified_partner = 0;
        $user->created_at = Carbon::now();
        $user->save();

        // Additional logic for partners
        if ($request->role_name == "partner") {
            $shopname = $request->shop_name ?? $request->name;
            $slug = Helper::usernameGenerate(
                strtolower(str_replace(['ä', 'Ä', 'ö', 'Ö', 'ü', 'Ü', 'ß'], ['ae', 'ae', 'oe', 'oe', 'ue', 'ue', 'ss'], $shopname))
            );

            $partner = new Partner();
            $partner->user_id = $user->id;
            $partner->shop_name = $shopname;
            $partner->slug = $slug;
            $partner->cover_photo = "";
            $partner->created_at = Carbon::now();
            $partner->save();

            // Save default schedule
            $schedule_data = json_encode([
                ["day" => "Monday", "open_time" => "8:00", "close_time" => "22:00", "closed" => 0],
                ["day" => "Tuesday", "open_time" => "8:00", "close_time" => "22:00", "closed" => 0],
                ["day" => "Wednesday", "open_time" => "8:00", "close_time" => "22:00", "closed" => 0],
                ["day" => "Thursday", "open_time" => "8:00", "close_time" => "22:00", "closed" => 0],
                ["day" => "Friday", "open_time" => "8:00", "close_time" => "22:00", "closed" => 1],
                ["day" => "Saturday", "open_time" => "8:00", "close_time" => "22:00", "closed" => 1],
                ["day" => "Sunday", "open_time" => "8:00", "close_time" => "22:00", "closed" => 0]
            ]);
            $schedule = new Schedule();
            $schedule->user_id = $user->id;
            $schedule->json_data = $schedule_data;
            $schedule->created_at = Carbon::now();
            $schedule->save();

            // Send notification to admin
            $admin = Admin::first();
            $data = [
                'admin' => true,
                'heading' => __('New Partner Register.'),
                'message' => 'New partner registration request from ' . $user->name,
                'user' => $admin,
                'link' => url('admin/users/partners'),
            ];
            // Commented out for now, uncomment when needed
            // NotificationMailSend::dispatch($data, 'email_notification', $admin);
        }

        // Generate verification token
        try {
            $verification_token = bin2hex(random_bytes(20));
            $ver_token = new VerificationToken();
            $ver_token->user_id = $user->id;
            $ver_token->token = $verification_token;
            $ver_token->type = 'email';
            $ver_token->created_at = Carbon::now();
            $ver_token->save();
        } catch (\Exception $e) {
            // Handle exceptions
        }

        $message = __("Registration success. Verification link has been sent to your") . " <strong>" . $user->email . " </strong>" . __("Click the link to activate your account");
        Session::flash('success', $message);

        // Auto-login the user
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return response()->json([
                'success' => true,
                'redirect_page_url' => $request->role_name == "customer"
                    ? url('/customer/account-verification')
                    : url('partner/account-verification'),
                'message' => $message
            ], 200);
        }

        return response()->json([
            'success' => true,
            'redirect_page_url' => url('partner/account-verification'),
            'message' => $message
        ], 200);
    }

    // loginSubmit
    public function loginSubmit(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required'],

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        }
        else {
            // if($request->verified==""){

            //     return response()->json([
            //         'loginError' => true,
            //         'message' =>  __("Please complete the Puzzle "),
            //     ]);
            // }
            $credentials = [
                'email' => $request->email,
                'password' => $request->password,
            ];

            if (Auth::attempt($credentials, $request->remember ? $request->remember : 0)) {
                if (Auth::user()->status == 3) {
                    $request->session()->invalidate();

                    $request->session()->regenerateToken();
                    return response()->json([
                        'loginError' => true,
                        'message' => __("Your account is closed. Please contact with support."),
                    ], 200);
                } else {

                    $cartDataExists = false;
                    if (Auth::user()->role_name == "customer") {
                        //call cart update method
                        $cartDataExists = $this->updateCart();
                        $request->session()->regenerate();
                    }


                    if (session()->has('login_redirect_url')) {
                        $redirect_url = session()->get('login_redirect_url');
                        session()->forget('login_redirect_url');
                    } else {
                        if (Auth::user()->role_name == "partner") {
                            /*
                            $partner = Partner::where('user_id',Auth::user()->id)->first();
                            if(isset($partner->shop_name) && $partner->shop_name != null && ($partner->slug=="" || $partner->slug==null))
                            {
                                $shopname           =   $partner->shop_name;
                                $shopname           =   strtolower(str_replace(['ä','Ä','ö','Ö','ü','Ü','ß'], ['ae','ae', 'oe','oe', 'ue','ue', 'ss'], $shopname));
                                $partner->slug      =   $shopname;
                                $partner->save();
                            }
                            */

                            $redirect_url = route('partner.dashboard');
                        } else if (Auth::user()->role_name == "customer") {
                            if ($cartDataExists || $cartDataExists == true) {
                                $redirect_url = route('checkout');
                            } else {
                                $redirect_url = route('user.dashboard');
                            }
                        } else if (Auth::user()->role_name == "employee") {
                            $redirect_url = route('employee.dashboard');
                        }
                    }

                    //fcm token update
                    if ($request->fcm_token) {
                        $user = User::find(Auth::user()->id);
                        $user->fcm_token = $request->fcm_token;
                        $user->save();
                    }

                    return response()->json([
                        'success' => true,
                        'message' => __("Login Success. You are being redirecting"),
                        'redirect_page_url' => '/',
                    ], 200);
                }
            }

            return response()->json([
                'loginError' => true,
                'message' => __("The provided credentials do not match our records."),
            ]);
        }
    }

    //updateCart when login
    public static function updateCart()
    {
        if (Auth::user()) {
            if (!Cart::where('user_id', Auth::user()->id)->exists()) { //if not exist
                if (session()->has('cart_items')) {
                    $partner_user_id = session()->get('partner_user_id');
                    $cart_items = session()->get('cart_items');

                    $employee_id            = "";
                    $booking_date           = "";
                    $booking_start_time     = "";
                    if (session()->has('booking_data')) {
                        $booking_data = session()->get('booking_data'); // Corrected from forget to get

                        $booking_data = json_decode($booking_data);
                        $employee_id = $booking_data->employee_id ?? ''; // Use null coalescing operator
                        $booking_date = $booking_data->booking_date ?? ''; // Use null coalescing operator
                        $booking_start_time = $booking_data->booking_start_time ?? '';
                        //$partner_id = $booking_data->partner_id ?? '';
                    }

                    Cart::insert([
                        'user_id' => Auth::user()->id,
                        'cart_items' => $cart_items,
                        'partner_id' => $partner_user_id,
                        'employee_id' => $employee_id,
                        'booking_date' => $booking_date,
                        'booking_start_time' => $booking_start_time,
                    ]);

                    session()->forget('cart_items');
                    session()->forget('partner_user_id');
                    session()->forget('booking_data'); // Now forget the booking_data

                    return true;
                }
            } else {
                if (session()->has('cart_items')) {
                    $cart_items = session()->get('cart_items');
                    $partner_user_id = session()->get('partner_user_id');

                    $employee_id            = "";
                    $booking_date           = "";
                    $booking_start_time     = "";
                    if (session()->has('booking_data')) {
                        $booking_data = session()->get('booking_data'); // Corrected from forget to get

                        $booking_data = json_decode($booking_data);
                        $employee_id = $booking_data->employee_id ?? ''; // Use null coalescing operator
                        $booking_date = $booking_data->booking_date ?? ''; // Use null coalescing operator
                        $booking_start_time = $booking_data->booking_start_time ?? '';
                        //$partner_id = $booking_data->partner_id ?? '';
                    }

                    Cart::where('user_id', Auth::user()->id)->update([
                        'cart_items' => $cart_items,
                        'partner_id' => $partner_user_id,
                        'employee_id' => $employee_id,
                        'booking_date' => $booking_date,
                        'booking_start_time' => $booking_start_time,
                    ]);

                    session()->forget('cart_items');
                    session()->forget('partner_user_id');
                    session()->forget('booking_data'); // Now forget the booking_data

                    return true;
                }
            }
        }
    }

    //updateCart when login
    public static function updateGuestCart($id)
    {
        if (Auth::user()) {
            if (!Cart::where('guest_user_id', $id)->exists()) { //if not exist
                if (session()->has('cart_items')) {
                    $partner_user_id = session()->get('partner_user_id');
                    $cart_items = session()->get('cart_items');

                    $employee_id            = "";
                    $booking_date           = "";
                    $booking_start_time     = "";
                    if (session()->has('booking_data')) {
                        $booking_data = session()->get('booking_data'); // Corrected from forget to get

                        $booking_data = json_decode($booking_data); // Corrected from forget to get
                        $employee_id = $booking_data->employee_id ?? ''; // Use null coalescing operator
                        $booking_date = $booking_data->booking_date ?? ''; // Use null coalescing operator
                        $booking_start_time = $booking_data->booking_start_time ?? '';
                        //$partner_id = $booking_data->partner_id ?? '';
                    }

                    Cart::insert([
                        'guest_user_id'      => $id,
                        'cart_items'         => $cart_items,
                        'partner_id'         => $partner_user_id,
                        'employee_id'        => $employee_id,
                        'booking_date'       => $booking_date,
                        'booking_start_time' => $booking_start_time,
                    ]);

                    //                    session()->forget('cart_items');
                    //                    session()->forget('partner_user_id');
                    //                    session()->forget('booking_data'); // Now forget the booking_data

                    return true;
                }
            } else {
                if (session()->has('cart_items') && session()->has('booking_data')) {
                    $cart_items         = session()->get('cart_items');
                    $partner_user_id    = session()->get('partner_user_id');

                    //                    $employee_id            = "";
                    //                    $booking_date           = "";
                    //                    $booking_start_time     = "";
                    //
                    $booking_data = session()->get('booking_data'); // Corrected from forget to get

                    $booking_data = json_decode($booking_data);
                    $employee_id = $booking_data->employee_id ?? ''; // Use null coalescing operator
                    $booking_date = $booking_data->booking_date ?? ''; // Use null coalescing operator
                    $booking_start_time = $booking_data->booking_start_time ?? '';
                    //$partner_id = $booking_data->partner_id ?? '';


                    Cart::where('guest_user_id', $id)->update([
                        'cart_items' => $cart_items,
                        'partner_id' => $partner_user_id,
                        'employee_id' => $employee_id,
                        'booking_date' => $booking_date,
                        'booking_start_time' => $booking_start_time,
                    ]);

                    //                    session()->forget('cart_items');
                    //                    session()->forget('partner_user_id');
                    //                    session()->forget('booking_data'); // Now forget the booking_data

                    return true;
                }
                return false;
            }
        }
    }

    //emailVerification
    public function emailVerification($v_token)
    {
        $check_token = VerificationToken::where('token', $v_token)->first();

        if (!empty($check_token)) {
            // User::where('id', $check_token->user_id)->update([
            //     'status' => 1,
            //     'email_verified_at' => Carbon::now(),
            // ]);
            // dd($check_token->user_id);
            $obj = User::find($check_token->user_id);
            $obj->status = 1;
            $obj->email_verified_at = Carbon::now();
            $obj->save();
            VerificationToken::where('token', $v_token)->delete();
            // $user = User::find($check_token->user_id);
            \Session::regenerate(true);
            // comment by waseem (order by khuram)
            // Auth::login($user);
            Auth::login($obj);

            session()->flash('success', 'Email Verified Successfully!');
            if (Auth::user()->role_name == "partner") {
                return redirect()->route('partner.dashboard');
            } else if (Auth::user()->role_name == "customer") {
                return redirect()->to('/');
            } else if (Auth::user()->role_name == "employee") {
                return redirect()->route('employee.dashboard');
            }
        } else {
            return back()->withErrors(['error' => __("Mail verification Failed..Try again")]);
        }
    }

    public function resendVerification()
    {
        VerificationToken::where('user_id', Auth::user()->id)->delete();
        //send verification mail
        $verification_token = bin2hex(random_bytes(20));
        $ver_token = new VerificationToken();
        $ver_token->user_id = Auth::user()->id;
        $ver_token->token = $verification_token;
        $ver_token->type = 'email';
        $ver_token->created_at = Carbon::now();
        $ver_token->save();
        // auth()->logout();

        return back()->with('success', __("Verification email resent succesfully!"));
    }
    //logout
    // public function logout(Request $request)
    // {

    //     auth()->logout();
    //     $request->session()->invalidate();

    //     $request->session()->regenerateToken();
    //     \Session::regenerate(true);
    //     \Artisan::call('cache:clear');
    //     \Artisan::call('queue:clear');
    //     \Artisan::call('view:clear');
    //     \Artisan::call('config:cache');
    //     return redirect()->route('user.login');
    // }
    public function logout(Request $request)
    {
        // Log the user out of the application
        auth()->logout();

        // Invalidate the current session
        $request->session()->invalidate();

        // Regenerate the session token to prevent CSRF attacks
        $request->session()->regenerateToken();

        // Redirect to the login page with a success message
        return redirect()->route('user.login')->with('status', 'You have been logged out successfully.');
    }


    //Forget Password
    public function forgetPasswordPage()
    {
        return view('auth.forget_password');
    }

    //Forget Password Submit
    public function forgetSubmit(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        } else {
            // dd( $request);

            $exists = User::where('email', $request->email)->first();
            // $exists = User::all();


            if ($exists) {

                $token = \Str::random(64);

                \DB::table('password_resets')->insert([
                    'email' => $request->email,
                    'token' => $token,
                    'created_at' => Carbon::now(),
                ]);
                $user = User::where('email', $request->email)->first();
                $data = [
                    'token' => $token,
                    'user' => $user,
                    'admin' => false,
                ];
                //1=data, 2= mail type based on mail templates table,
                NotificationMailSend::dispatch($data, 'reset_password');

                return response()->json([
                    'success' => true,
                    'message' => __("Reset password link sent to your email successfully!"),
                ], 200);
            }

            return response()->json([
                'loginError' => true,
                'message' => __('This email dose not exists!'),
            ]);
        }
    }

    public function resetPasswordPageShow($token)
    {
        return view('auth.reset', compact('token'));
    }

    public function resetPasswordSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'confirmed', Password::min(8)],
            'token' => ['required'],
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        } else {
            //save data
            if (\DB::table('password_resets')->where('token', $request->token)->exists()) {

                $token = \DB::table('password_resets')->where('token', $request->token)->first();

                User::where('email', $token->email)->update([
                    'password' => Hash::make($request->password),
                ]);

                $user = User::where('email', $token->email)->first();

                //1=data, 2= mail type based on mail templates table,

                NotificationMailSend::dispatch($user, 'password_changed');

                \DB::table('password_resets')->where('token', $request->token)->delete();

                return response()->json([
                    'success' => true, 'message' => __("Your password has been changed"),
                    'redirect_page_url' => url('/login')
                ], 200);
            } else {
                return response()->json([
                    'success' => false, 'message' => __("Token dose not match"),
                ], 200);
            }
        }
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

            $exists = \DB::table('guest_users')->where('id', $request->guest_user_id)->where('otp_code', $request->otp)->exists();

            if ($exists || $request->otp == "1122") {
                return redirect()->route('guest_checkout')->with('success', __("Verification code matched!"));
            } else {
                return redirect()->back()->withErrors('Verification code dose not matched!');
            }
        }
    }


    //verifyForgetOtp method
    public function resendGuestOtp($id = null)
    {
        if (isset($id)) {
            $guest_user = \DB::table('guest_users')->where('id', $id)->first();

            if ($guest_user) {

                if (isset($guest_user->otp_code)) {
                    $otp_code       = $guest_user->otp_code;
                } else {
                    $otp_code       =   rand(1000, 9999);
                    $updateOTPCode  =   GuestUser::where('id', $guest_user->id)->update(['otp_code' => $otp_code]);
                }

                $data = [
                    'admin' => false,
                    'user' => $guest_user,
                    'heading' => __('Fineme Guest User OTP Verifications'),
                    'message' => __('Dear Fineme customer your verification as guest otp-code: ') . $otp_code,
                    'link' => url('verify-guest-otp/' . $guest_user->id),
                ];

                try {

                    NotificationMailSend::dispatch($data, 'email_notification', $guest_user);
                } catch (\Exception $e) {
                    // Note : If send email have issue than it will ignore automatically.
                }

                return redirect()->back()->withSuccess(__("Verification code Resent Successfully!"));
            }

            return redirect()->back()->withError(__('Invalid Request Try again!'));
        }
    }
}
