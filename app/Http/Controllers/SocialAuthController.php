<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;
use App\Helper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use App\Events\NotificationMailSend;
use App\Models\Cart;
use App\Models\Language;
use App\Models\Partner;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Admin;
use App\Models\VerificationToken;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class SocialAuthController extends Controller
{
    public function redirectTo(Request $request, $service_name)
    {


       if(isset($request->role_name) && $request->role_name == 'partner'){

           Session::put('role_name', $request->role_name);
        }else{
            // Session::put('role_name', 'customer');
            // Due client requirements make sure customer donot register with social login
            Session::put('role_name', 'partner');
        }
        return Socialite::driver($service_name)->redirect();
    }

    public function handleCallback($service_name)
    {


        try {
            $user = Socialite::driver($service_name)->user();
            $finduser=null;
            if($service_name == 'facebook'){
                $finduser = User::where('facebook_id', $user->id)->first();
            }else{
                $finduser = User::where('google_id', $user->id)->first();
            }



            if($finduser){

                Auth::login($finduser);

                if ($finduser->role_name == "partner") {
                    return redirect()->intended('partner/dashboard');
                } else if ($finduser->role_name == "customer") {
                    return redirect()->intended('customer/dashboard');
                } else if ($finduser->role_name == "employee") {
                    return redirect()->intended('employee/dashboard');
                }

            }else{


                if(User::where('email', $user->email)->first()){
                    return redirect()->to('register')->with('error', __('Email already exists'));
                }
                //save data
            $new_user = new User();
            $new_user->username = Helper::usernameGenerate($user->email);

            $new_user->name = $user->name;
            $new_user->email = $user->email;
            $new_user->mobile = null;
            $new_user->password = encrypt('12   3$$$u232  34m $$my');
            $new_user->role_name =  Session::get('role_name');
            $new_user->avatar = $user->avatar;
            $new_user->status = 1;
            $new_user->email_verified_at = Carbon::now();
            $new_user->is_verified_partner = 0;
            $new_user->created_at = Carbon::now();
            if($service_name == 'facebook'){
                $new_user->facebook_id = $user->id;
            }else{
                $new_user->google_id = $user->id;
            }
            $new_user->save();

            if ($new_user->role_name == "partner") {
                $partner = new Partner();
                $partner->user_id = $new_user->id;
                $partner->shop_name = $new_user->name;
                $partner->cover_photo = $new_user->avatar;
                $partner->created_at = Carbon::now();
                $partner->save();

                $schedule_data = '[{"day":"Monday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Tuesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Wednesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Thursday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Friday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Saturday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Sunday","open_time":"8:00","close_time":"22:00","closed":0}]';
                $sch = new Schedule();
                $sch->user_id = $new_user->id;
                $sch->json_data = $schedule_data;
                $sch->created_at = Carbon::now();
                $sch->save();

                //send notificaiton to admin
                $admin = Admin::first();
                $data = [
                    'admin' => true,
                    'heading' => __('New Partner Register.'),
                    'message' => 'New partner registration request from'.' ' . $new_user->name,
                    'user' => $admin,
                    'link' => url('admin/users/partners'),
                ];

                // NotificationMailSend::dispatch($data,'email_notification',$admin);

            }


                Auth::login($new_user);
                if ($new_user->role_name == "partner") {
                    return redirect()->intended('partner/account-verification');
                } else if ($new_user->role_name == "customer") {
                    return redirect()->intended('customer/account-verification');
                } else if ($new_user->role_name == "employee") {
                    return redirect()->intended('employee/dashboard');
                }

            }

        } catch (Exception $e) {
             return redirect()->to('register')->with('error', __('Email or username  already exists'));
        }
    }
}
