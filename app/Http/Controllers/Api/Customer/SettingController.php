<?php

namespace App\Http\Controllers\Api\Customer;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\ChangeEmail;
use App\Models\LevelInfo;
use App\Models\RescheduleBooking;
use App\Models\Review;
use App\Models\User;
use App\Models\Address;
use App\Models\UserTransaction;
use App\Models\Withdrawal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{

    public function updateProfile(Request $request){
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'mobile'    => 'required',
            'name'      => 'required',
            'username'  => 'required',
           'email'     => 'required',
            'country'     => 'required',
            'city'     => 'required',
            'zip'     => 'required',
            'street'     => 'required',
            'housenumber'     => 'required',
            'latitude'     => 'required',
            'longitude'     => 'required',
            'address'   => 'required',
            'avatar'    => 'mimes:jpg,bmp,png,jpeg|max:3024',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 303);
        }
       /*
       $credentials = $request->validate([
            'name' => ['required'],
            'username' => ['required'],
            'email' => ['required'],
            'mobile' => ['required'],
            'address' => ['required'],
            'avatar' => ['mimes:jpg,bmp,png,jpeg','max:3024']
        ]);
        */

        $user= User::find(Auth::user()->id);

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
       // $user->email = $request->email;
        $user->mobile = $request->mobile;

        //profile avatar upload start
        if($request->file('avatar'))
        {
            if($user->avatar != '' && $user->avatar != "assets/logo/1673363216-21959.png")
            {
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
            'message' => __("Password Changed Successfully!")
        ], 200);
        // return back()->with(['success'=> __("Password Changed Successfully!")]);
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
                return response()->json([
                    'success' => false,
                    'message' => __("Diese E-Mail existiert bereits!")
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
            return response()->json([
                'success' => true,
                'message' => __("Die Anfrage zum Ändern der E-Mail wurde erfolgreich gesendet!")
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
        }else{
            return response()->json([
                'success' => false,
                'message' => __("ein OTP ist abgelaufen oder wurde nicht gefunden, bitte versuche es erneut!")
            ], 303);
        }
    }

    // /delete account parmanently
    public function deleteAccount(Request $request){
        try {
            $user = Auth::user();
            if (Booking::where('customer_id', $user->id)->whereIn('status', ['pending', 'accepted', 'processing'])->exists()) {

                return response()->json([
                    'success' => false,
                    'message' => __("Du kannst dein Konto nicht löschen, weil du aktive Buchungen hast. Bitte versuche es später erneut.")
                ], 303);

            } else {
                if ($user->address_id) {
                    Address::where('id', $user->address_id)->delete();
                }

                $bookings = Booking::where('customer_id', $user->id)->get();
                if(isset($bookings) && $bookings !=  null) {
                    foreach ($bookings as $booking) {
                        BookingItem::where('booking_id', $booking->id)->delete();
                        $booking->delete();
                    }
                }

                Cart::where('user_id', $user->id)->delete();
                RescheduleBooking::where('user_id', $user->id)->delete();
                LevelInfo::where('user_id', $user->id)->delete();
                Review::where('user_id', $user->id)->delete();
                UserTransaction::where('user_id', $user->id)->delete();
                Withdrawal::where('user_id', $user->id)->delete();

                $data = [
                    'admin' => false,
                    'heading' => __('Deine Anfrage zum Löschen deines Kontos ist eingegangen.'),
                    'message' => __('Wir haben deinen Antrag auf dauerhafte Löschung deines Kontos erhalten. Dieses Konto wird nach 3 Tagen automatisch gelöscht. Innerhalb dieser Zeit kannst du dein Konto entweder kündigen oder löschen, dann werden alle deine Daten dauerhaft aus unserem System gelöscht.'),
                    'link' => url('/privacy-policy'),
                    'user' => $user,
                ];

                try {
                    NotificationMailSend::dispatch($data, 'email_notification');
                }catch(\Exception $e) {

                    /*
                    return response()->json([
                            'success' => false,
                            'message' => $e->getMessage(),
                        ], 500);
                    */
                }

                $user->delete();

                // Employee::where('partner_id',$user->id)->delete();
                // Partner::where('user_id',$user->id)->delete();
                // PortfolioImage::where('user_id',$user->id)->delete();
                // Product::where('user_id',$user->id)->delete();
                // Schedule::where('user_id',$user->id)->delete();

                //if ($request->session()) {
                    //$request->session()->invalidate();
                    //$request->session()->regenerateToken();
               // }

                return response()->json([
                    'success' => true,
                    'message' => __("You Account Deleted Successfully!")
                ], 200);
            }

        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }



}
