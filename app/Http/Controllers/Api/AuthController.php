<?php

namespace App\Http\Controllers\Api;

use App\Events\NotificationMailSend;
use App\Helper;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Employee;
use App\Models\GuestUser;
use App\Models\Partner;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\User;
use App\Models\Admin;
use App\Models\VerificationToken;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //login
    public function login(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required'],
            // 'device_name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 403);
        } else {

            $credentials = [
                'email' => $request->email,
                'password' => $request->password,
            ];

            if (Auth::attempt($credentials, $request->remember ? $request->remember : 0)) {
                if (Auth::user()->status == 3) {
                    $request->session()->invalidate();

                    $request->session()->regenerateToken();
                    return response()->json([
                        'success' => false,
                        'message' => __("Your account is closed. Please contact with support."),
                    ], 401);
                } else {

                    //call cart update method
                    $this->updateCart();

                    $token = Auth::user()->createToken('ApiToken')->plainTextToken;

                    if (session()->has('login_redirect_url')) {
                        $redirect_url = session()->get('login_redirect_url');
                    } else {
                        if (Auth::user()->role_name == "partner") {
                            $redirect_url = route('partner.dashboard');
                        } else if (Auth::user()->role_name == "customer") {
                            $redirect_url = route('user.dashboard');
                        } else if (Auth::user()->role_name == "employee") {
                            $redirect_url = route('employee.dashboard');
                        }
                    }

                    //status meaning
                    if (Auth::user()->is_verified_partner == 0) {
                        $mean = "Pending";
                    } else if (Auth::user()->is_verified_partner == 1) {
                        $mean = "Verified";
                    } else if (Auth::user()->is_verified_partner == 2) {
                        $mean = "Rejected";
                    } else if (Auth::user()->is_verified_partner == 3) {
                        $mean = "Processing";
                    }

                    //update fcm token
                    if ($request->fcm_token_mobile) {
                        User::where('id', Auth::user()->id)->update([
                            'fcm_token_mobile' => $request->fcm_token_mobile,
                        ]);

                        // $notify_user = User::where('id', Auth::user()->id)->first();
                        // $notify_user->notify(new UserNotification($notify_user, '', "Test notiifcaiton", 'testing done'));
                    }

                    return response()->json([
                        'success' => true,
                        'message' => __("Login Success. You are being redirecting"),
                        'token' => $token,
                        'status' => Auth::user()->status, //0,1
                        'signup_steps' => Auth::user()->signup_steps,
                        'is_verified_partner' => Auth::user()->is_verified_partner,
                        'is_verified_partner_status_mean' => $mean,
                        'role_name' => Auth::user()->role_name,
                        'name' => Auth::user()->name,
                        'username' => Auth::user()->username,
                        'id' => Auth::user()->id,
                    ], 200);
                }

            } else {

                return response()->json([
                    'success' => false,
                    'message' => __("The provided credentials do not match our records."),
                ], 401);
            }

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

                    Cart::insert([
                        'user_id' => Auth::user()->id,
                        'partner_id' => $partner_user_id,
                        'cart_items' => $cart_items,
                    ]);

                    session()->forget('cart_items');
                    session()->forget('partner_user_id');

                }
            } else {
                if (session()->has('cart_items')) {
                    $cart_items = session()->get('cart_items');
                    $partner_user_id = session()->get('partner_user_id');

                    Cart::where('user_id', Auth::user()->id)->update([
                        'cart_items' => $cart_items,
                        'partner_id' => $partner_user_id,
                    ]);

                    session()->forget('cart_items');
                    session()->forget('partner_user_id');

                }
            }
        }
    }

    //get login user
    public function loginUser()
    {
        $partnerInfo= "";
        if (Auth::user()->role_name == "partner") {
            $data = User::with(['address', 'partner_info'])->where('id', Auth::user()->id)->first();
            //$partnerInfo = $data->partner_info;
        }else if (Auth::user()->role_name == "employee") {
            $getPartnerInfo = Employee::where('user_id',Auth::user()->id)->first();
            if(isset($getPartnerInfo)){
                $partner_id = $getPartnerInfo->partner_id;
                $partnerInfo = User::with(['address', 'partner_info'])->where('id', $partner_id)->first();
            }
            $data = User::with(['address'])->where('id', Auth::user()->id)->first();
        } else {
            $data = User::with(['address'])->where('id', Auth::user()->id)->first();
        }

        $data['avatar'] = asset($data['avatar']);
        $data['partnerInfo'] = $partnerInfo;
        $data['is_verified_partner'] = $data->is_verified_partner == 1 ? true : false;
        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    //register
    public function register(Request $request)
    {

        if ($request->role_name == "customer") {

            $validator = Validator::make($request->all(), [
                'name' => ['required','string','max:30'],
                'email' => ['required', 'email', 'unique:users'],
                'password' => ['required', 'confirmed', 'min:8'],
                'agree' => ['required'],
            ],
                ['email.unique' => __('This email is already exists'),
                    'agree.required' => __("Please accept our terms and conditions"),
                    'password.confirmed' => __("Die passwort Bestätigung stimmt nicht überein"),
                    'password.min' => __("Das Passwort muss mindestens aus 8 Zeichen bestehen"),
                ]);

        } else if ($request->role_name == "partner") {

            $validator = Validator::make($request->all(), [
                'name' => ['required','string','max:30'],
                // 'shop_name' => ['required'],
                // 'mobile' => ['required'],
                'email' => ['required', 'email', 'unique:users'],
                'password' => ['required', 'confirmed', 'min:8'],
                'agree' => ['required'],
            ],
                [
                    'agree.required' => __("Please accept our terms and conditions"),
                    'password.confirmed' => __("Die passwort Bestätigung stimmt nicht überein"),
                    'password.min' => __("Das Passwort muss mindestens aus 8 Zeichen bestehen"),
                ]);
        }

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        } else {
            //save data
            $user = new User();
            if ($request->role_name == "partner") {
                $user->username = Helper::usernameGenerate($request->email);
            } else {
                $user->username = Helper::usernameGenerate($request->email);
            }

            $user->name = $request->name;
            $user->email = $request->email;
            $user->mobile = isset($request->mobile) ? $request->mobile : '';
            $user->password = Hash::make($request->password);
            $user->role_name = $request->role_name;
            //$user->avatar = "";
            $user->status = 0;
            $user->is_verified_partner = 1;
            $user->created_at = Carbon::now();
            $user->save();

            if ($request->role_name == "partner") {
                $partner = new Partner();
                $partner->user_id = $user->id;
                $partner->shop_name = isset($request->shop_name) ? $request->shop_name : $request->name;
                //$partner->cover_photo = "";
                $partner->created_at = Carbon::now();
                $partner->save();

                $schedule_data = '[{"day":"Monday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Tuesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Wednesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Thursday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Friday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Saturday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Sunday","open_time":"8:00","close_time":"22:00","closed":0}]';
                $sch = new Schedule();
                $sch->user_id = $user->id;
                $sch->json_data = $schedule_data;
                $sch->created_at = Carbon::now();
                $sch->save();

                //send notificaiton to admin
                $admin = Admin::first();
                $data = [
                    'admin' => true,
                    'heading' => __('New Partner Register.'),
                    'message' => 'New partner registration request from'.' ' . $user->name,
                    'user' => $admin,
                    'link' => url('admin/users/partners'),
                ];
                 // comment by waseem  drop send email to admin / 16/10/2023
                // NotificationMailSend::dispatch($data,'email_notification',$admin);
            }
            if ($request->role_name == "customer") {
                //send notificaiton to admin
                $admin = Admin::first();
                $data = [
                    'admin' => true,
                    'heading' => __('New Customer Register.'),
                    'message' => 'New customer registration request from'.' ' . $user->name,
                    'user' => $admin,
                    'link' => url('admin/users/customers'),
                ];
                // dd($user);
                   // comment by waseem  drop send email to admin / 16/10/2023
                // NotificationMailSend::dispatch($data,'email_notification',$admin);
            }

            try{
                //send verification mail
                $verification_token = bin2hex(random_bytes(20));
                $ver_token = new VerificationToken();
                $ver_token->user_id = $user->id;
                $ver_token->token = $verification_token;
                $ver_token->type = 'email';
                $ver_token->created_at = Carbon::now();
                $ver_token->save();
            }catch(\Exception $e){
                // Note : If send email have issue than it will ignore automatically.
            }
            $message = __("Registration success. Verification link has been sent to your") . " " . $user->email .  __("Click the link to activate your account");
            //login start
            $credentials = $request->only('email', 'password');
            if (Auth::attempt($credentials)){
                $token = Auth::user()->createToken('ApiToken')->plainTextToken;

                //status meaning
                if (Auth::user()->is_verified_partner == 0) {
                    $mean = "Pending";
                } else if (Auth::user()->is_verified_partner == 1) {
                    $mean = "Verified";
                } else if (Auth::user()->is_verified_partner == 2) {
                    $mean = "Rejected";
                } else if (Auth::user()->is_verified_partner == 3) {
                    $mean = "Processing";
                }

                //update fcm token
                if ($request->fcm_token_mobile) {
                    User::where('id', Auth::user()->id)->update([
                        'fcm_token_mobile' => $request->fcm_token_mobile,
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'token' => $token,
                    'status' => Auth::user()->status, //0,1
                    'signup_steps' => Auth::user()->signup_steps,
                    'is_verified_partner' => Auth::user()->is_verified_partner,
                    'is_verified_partner_status_mean' => $mean,
                    'role_name' => Auth::user()->role_name,
                    'name' => Auth::user()->name,
                    'username' => Auth::user()->username,
                    'id' => Auth::user()->id,
                ], 200);
            }
            //login end


            return response()->json([
                'success' => true,
                'message' => $message,
            ], 200);
        }
    }

    //logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => __('Logout successfully'),
        ], 200);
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

            $exists = User::where('email', $request->email)->exists();

            if ($exists) {

                // $token = \Str::random(64);
                $token = random_int(100000, 999999);

                \DB::table('password_resets')->where('email', $request->email)->delete(); //delete old token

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

                try{
                    //1=data, 2= mail type based on mail templates table,
                    NotificationMailSend::dispatch($data, 'reset_password_verification_code');
                }catch(\Exception $e){
                    // Note : If send email have issue than it will ignore automatically.
                }
                return response()->json([
                    'success' => true,
                    'message' => __("Please check your email, 6 digits verification code send to your email address."),
                ], 200);

            }

            return response()->json([
                'success' => false,
                'message' => __('This email dose not exists!'),
            ]);

        }

    }

    //verifyForgetOtp method
    public function verifyForgetOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => ['required'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        } else {

            $exists = \DB::table('password_resets')->where('token', $request->otp)->exists();

            if ($exists) {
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

    public function resetPasswordSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'confirmed', 'min:6'],
            'otp' => ['required'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        } else {
            //save data
            $otp = $request->otp;
            if (\DB::table('password_resets')->where('token', $otp)->exists()) {
                $token = \DB::table('password_resets')->where('token', $otp)->first();

                User::where('email', $token->email)->update([
                    'password' => Hash::make($request->password),
                ]);

                $user = User::where('email', $token->email)->first();

                try{
                    //1=data, 2= mail type based on mail templates table,
                    NotificationMailSend::dispatch($user, 'password_changed');
                }catch(\Exception $e){
                    // Note : If send email have issue than it will ignore automatically.
                }

                \DB::table('password_resets')->where('token', $otp)->delete();

                return response()->json(['success' => true, 'message' => __("Your password has been changed Successfully!"),
                    'redirect_page_url' => url('/login')], 200);
            } else {
                return response()->json(['success' => false, 'message' => __("OTP dose not match"),
                ], 200);
            }

        }

    }


   //get if user online payment active
    public function isOnlinePaymentActive(Request $request)
    {
        if (Auth::user()->role_name == "partner") {

            $data = User::with(['address', 'partner_info'])->where('id', Auth::user()->id)->first();

            if($data->stripe_connect_id && $data->stripe_connect_id != null){
                return response()->json([
                    'success' => true,
                    'data' => $data,
                ], 200);
            }
        }

        return response()->json([
            'success' => false,
            'message' => __('Failed!.'),
        ], 303);

    }




}
