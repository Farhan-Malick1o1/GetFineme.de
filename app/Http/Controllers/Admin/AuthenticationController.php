<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\AuthenticatesUsers;



class AuthenticationController extends Controller
{
      /*
    |--------------------------------------------------------------------------
    | Authntication Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;



    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/admin/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:admin')->except('logout');
    }

    //login page showing
    public function login(Request $request){
        // session()->put('admin_login_redirect_url',url()->previous());
        return view('admin.auth.login');
    }


    //login form Submit
    public function loginSubmit(Request $request){

        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->remember ? $request->remember : 0))
        {
            $request->session()->regenerate();

            if( session()->has('admin_login_redirect_url')){
                $redirect_url = session()->get('admin_login_redirect_url');
                return redirect()->to($redirect_url)->with(['success'=> __("Login Success!")]);
            }else{
                return back()->with(['success'=>__("Login Success!")]);
            }


        }

        return back()->withErrors([
            'username' => __("The provided credentials do not match our records."),
        ]);
    }

    //forget password
    public function forgetPassword(){
        return view('admin.auth.forget_password');
    }

    //Forget Password
    public function forgetPasswordPage(){
        return view('auth.forget_password');
    }

    //Forget Password Submit
    public function forgetSubmit(Request $request){

       $request->validate([
        'email' => ['required','email'],
       ]);

        $exists = Admin::where('email',$request->email)->exists();

        if($exists){

            $token = \Str::random(64);

            \DB::table('admin_password_resets')->insert([
                'email' => $request->email,
                'token' => $token,
                'created_at' => Carbon::now()
                ]);
            $admin = Admin::where('email',$request->email)->first();
            $data = [
                'token' =>$token,
                'user' => $admin,
                'admin' => true
            ];
            //1=data, 2= mail type based on mail templates table,
            NotificationMailSend::dispatch($data,'reset_password');

            return back()->with('success', __("Reset password link sent to your email successfully!"));


        }

            return back()->with('error', __("This email dose not exist"));

    }

    public function resetPasswordPageShow($token)
    {
        return view('admin.auth.reset', compact('token'));
    }

    public function resetPasswordSubmit(Request $request)
    {
       $request->validate([
        'password' => ['required', 'confirmed', Password::min(6)],
        'token' => ['required'],
       ]);
            //save data
            if(\DB::table('admin_password_resets')->where('token', $request->token)->exists()){
                $token = \DB::table('admin_password_resets')->where('token', $request->token)->first();

                Admin::where('email', $token->email)->update([
                    'password' => Hash::make($request->password)
                ]);

                $admin = Admin::where('email',$token->email)->first();

                //1=data, 2= mail type based on mail templates table,
                NotificationMailSend::dispatch($admin,'password_changed');

                \DB::table('admin_password_resets')->where('token', $request->token)->delete();


                return redirect()->to('/admin/login')->with('success' , __("Your password has been changed"));
            }
            else{
                return back()->with('error', __("Token dose not match") );
            }

    }


    public function logout(Request $request)
    {
        $this->guard()->logout();

        $request->session()->invalidate();

        return redirect()->route('admin.login');
    }

     /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard('admin');
    }

}
