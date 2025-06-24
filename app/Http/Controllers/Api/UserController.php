<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Booking;
use App\Models\Employee;
use App\Models\Instruction;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Address;
use App\Models\User;
use App\Models\Level;
use App\Notifications\AdminNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //userDashboard
    public function userDashboard()
    {
        $total_services = Product::where('user_id', Auth::user()->id)->count();
        $recent_bookings = Booking::where('customer_id', Auth::user()->id)->whereIn('status', ['pending', 'accepted', 'processing'])->count();
        $completed_booking = Booking::where('customer_id', Auth::user()->id)->whereIn('status', ['completed'])->count();

        return response()->json([
            'success' => true,
            'toatal_services' => $total_services,
            'recent_bookings' => $recent_bookings,
            'completed_booking' => $completed_booking,
        ], 200);

    }

    //get booking events for calender
    public function getBookingByDate(Request $request)
    {
        $booking = Booking::where('customer_id', Auth::user()->id)
            ->with([
                'partner' => function ($query) {$query->select('id', 'name');},
                'employee:id,name,email,mobile,avatar',
                'bookingItems.product:name,id,duration_hours,duration_minutes',
            ])
            ->where('booking_date', '=', $request->booking_date)->get();

        return response()->json([
            'success' => true,
            'data' => $booking,
        ], 200);
    }

    //accountDeactive
    public function accountDeactive(Request $request)
    {
        $user = Auth::user();
        if (Booking::where('customer_id', $user->id)->whereIn('status', ['pending', 'accepted', 'processing'])->exists()) {

            return response()->json([
                'success' => false,
                'message' => __("You can't deactive your account now."),
            ], 200);

        } else {
            $user->status = 2;
            $user->update();


            return response()->json([
                'success' => true,
                'message' => __("You Account Deactivate Successfully!"),
            ], 200);

        }
    }

    //getUser
    public function getUser($id)
    {
        $user = User::where('id', $id)->with('address')->first();
        if (empty($user)) {
            abort(404);
            return response()->json([
                'success' => false,
                'message' => __("Failed"),
            ], 200);
        }

        $partnerInfo    =   "";
        if ($user->role_name == "partner") {

            $data = User::with(['address', 'partner_info'])->where('id', $user->id)->first();

        } else if ($user->role_name == "employee") {

            $getPartnerInfo = Employee::where('user_id',Auth::user()->id)->first();
            if(isset($getPartnerInfo)){
                $partner_id = $getPartnerInfo->partner_id;
                $partnerInfo = User::with(['address', 'partner_info'])->where('id', $partner_id)->first();
            }

            $data = User::with(['address'])->where('id', Auth::user()->id)->first();
        } else {
            $data = User::with(['address'])->where('id', $user->id)->first();
        }

        $data['avatar'] = asset($data['avatar']);
        $data['partnerInfo'] = $partnerInfo;
        $data['is_verified_partner'] = $data->is_verified_partner == 1 ? true : false;

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    //push-notification/update
    public function pushNotificationStatus(Request $request){
        $user = User::findOrFail($request->user_id);
        $user->fcm_token_mobile = $request->status == 1 ? $request->fcm_token_mobile : null ;
        $user->update();

        return response()->json([
            'success' => true,
            'message' => __("Push Notification Status Updated Successfully!"),
        ], 200);
    }

    //getLevel
    public function getLevel(Request $request)
    {
        $completed_booking =  Booking::where('customer_id',Auth::user()->id)->whereIn('status',['completed'])->count();


        return response()->json([
            'success' => true,
            'data' => [
                'level' => [
                    "id" => Auth::user()->level,
                    "name" =>Level::find(Auth::user()->level)->name,
                ],
                'total_spend' => Auth::user()->total_spend,
            ],
        ], 200);
    }

    //customerVerification
    public function customerVerification(Request $request)
    {
        //        dd($request->all();
        $user= User::find(Auth::user()->id);

        $user->name =  isset($request->name) ? $request->name : '';
        $user->mobile =  isset($request->mobile) ? $request->mobile : '';
        $user->signup_steps = 2;
        $user->gender = $request->gender;

        if($request->new_account_type == 'mobile' || $request->account_type == 'mobile'){
            $user->looking_for = 1;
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

        }else{
            $user->looking_for = 2;
        }

        $user->is_verified_partner = 1; //auto accept

        $user->update();


        return response()->json([
            'success' => true,
            'message' => __('Verification Request Submited Successfully!'),
            'status' => Auth::user()->status, //0,1
            'role_name' => Auth::user()->role_name,
            'name' => Auth::user()->name,
            'username' => Auth::user()->username,
            'id' => Auth::user()->id,
        ], 200);
    }

    public function getPartnerSubscription($id)
    {
        $partner = User::with('planSubscription')->where('id', $id)->first();
        return response()->json([
            'success' => true,
            'message' => __('Get Partner Subscription Successfully!'),
            'data' => $partner
        ], 200);
    }
}
