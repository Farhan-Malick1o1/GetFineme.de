<?php

namespace App\Http\Controllers\Customer;

use App\Models\ChangeEmail;
use App\Models\User;
use App\Models\Address;
use App\Models\Like;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function profileSetting()
    {
        return view('user.my-profile');
    }

    public function updateProfile(Request $request){

        //dd($request->toArray());

        $credentials = $request->validate([
            'name' => ['required'],
            'username' => ['required'],
            'email' => ['required'],
            'mobile' => ['required'],
            'search_address' => ['required'],
            'avatar' => ['mimes:jpg,bmp,png,jpeg','max:3024']
        ]);

        $user= User::find(Auth::user()->id);
        $checkEmail=user::where('email',$request->email)->first();
        if($checkEmail &&  $user->email!= $checkEmail->email){
             return back()->with(['error'=> __("Email already exist")]);

        }
//        dd($user);
        if(!isset($user->address_id)){
//            dd('address id null');
            $address = new Address();
            $address->name = $request->search_address;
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
//            dd('address id not null');
            $address = Address::where('id', $user->address_id)->first();

            $address->name = $request->search_address;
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
        if($user->email!= $request->email)
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        if(isset($request->descriptions) && $request->descriptions != null){
            $user->descriptions = $request->descriptions;
        }

         //profile avatar upload start
         if($request->file('avatar'))
         {

             if (isset($user->avatar) && $user->avatar != null && $user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
                 $photo_path = base_path().'/public/'.$user->avatar;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);
                 if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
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

        return back()->with(['success'=> __("Profile Updated Successfully!")]);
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
        NotificationMailSend::dispatch($user,'password_changed', $user);
        return back()->with(['success'=> __("Password Changed Successfully!")]);
    }

    public function changeEmailReq(Request $request)
    {
        try {
            DB::beginTransaction(); // <= Starting the transaction

            $credentials = $request->validate([
                'email' => ['required','email'],
            ]);

            $expiry_time = now()->addHours(2)->format('Y-m-d H:i:s');

            $user = User::where('email', $request->email)->first();

            if(User::where('email', $request->email)->first()){
                return back()->with(['error'=> __("Email Already Exist!")]);
            }
            //1=data, 2= mail type based on mail templates table,
            $otp = rand(100000, 999999);
            $user = Auth::user();
            $data = array(
                'user' => $user,
                'email' => $request->email,
                'heading' => 'Code zur Änderung der E-Mail-Adresse',
                'message' => '',
                'otp' => $otp,
            );

            $change_email = ChangeEmail::where('user_id', Auth::user()->id)->first();
            if ($change_email){
                $change_email->new_email = $request->email;
                $change_email->old_email = Auth::user()->email;
                $change_email->otp = $otp;
                $change_email->expiry_time = $expiry_time;
            }else{
                $change_email = new ChangeEmail();
                $change_email->user_id = Auth::user()->id;
                $change_email->new_email = $request->email;
                $change_email->old_email = Auth::user()->email;
                $change_email->otp = $otp;
                $change_email->expiry_time = $expiry_time;
            }

            $change_email->save();

            NotificationMailSend::dispatch($data,'otp_mail');
            DB::commit(); // <= Commit the changes
            return redirect('customer/change-email-view');

        } catch (\Exception $e) {
            DB::rollBack(); // <= Rollback in case of an exception
            return back()->with(['error'=> __($e->getMessage())]);
        }
    }

    public function changeEmailview()
    {
        return view('user.verify_email_otp');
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
            return redirect()->route('customer.account-settings')->with('success', 'Email change successful!');
        }else{
            return back()->with(['error'=> __("Your OTP is expire or not found please try again!")]);
        }
    }

    public function likeList(Request $request)
    {

        $items = Like::where('liker_id', Auth::user()->id)
            ->with('partner:id,username,name,email,mobile,avatar')
            ->paginate($request->per_page ?? 10);
        // dd($items);

        return view('user.favourite.index', compact('items'));
    }

}
