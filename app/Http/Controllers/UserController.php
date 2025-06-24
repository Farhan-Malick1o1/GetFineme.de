<?php

namespace App\Http\Controllers;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Partner\StripeController;
use App\Models\Admin;
use App\Models\Instruction;
use App\Models\Partner;
use App\Models\User;
use App\Notifications\AdminNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Schedule;
use App\Models\Address;
use App\Models\RescheduleBooking;
use App\Models\LevelInfo;
use App\Models\Review;
use App\Models\UserTransaction;
use App\Models\Transaction;
use App\Models\Withdrawal;
use Carbon\Carbon,Auth,Validator,Session;


class UserController extends Controller
{
    //userDashboard
    public function userDashboard(){
        $total_servces = Product::where('user_id',Auth::user()->id)->count();
        $upcomming_booking = Booking::where('customer_id',Auth::user()->id)->whereIn('status',['pending','accepted','processing'])->count();
        $completed_booking =  Booking::where('customer_id',Auth::user()->id)->whereIn('status',['completed'])->count();

        return view('user.dashboard',compact(['total_servces','upcomming_booking','completed_booking']));
    }

    function customer_bonus()  {

        $total_servces = Product::where('user_id',Auth::user()->id)->count();
        $upcomming_booking = Booking::where('customer_id',Auth::user()->id)->whereIn('status',['pending','accepted','processing'])->count();
        $completed_booking =  Booking::where('customer_id',Auth::user()->id)->whereIn('status',['completed'])->count();

        return view('user.bonus',compact(['total_servces','upcomming_booking','completed_booking']));

    }

    //get booking events for calender
    public function getBookingEvents(){

        $current_date = date('Y-m-d',strtotime(Carbon::now()));
        $bookings = Booking::where('customer_id',Auth::user()->id)->where('booking_date','>=', $current_date)->get();

        $booking_events = [];
        foreach($bookings as $booking){
          $start_date = $booking->booking_date.'T'.$booking->booking_start_time;
          $end_date = $booking->booking_date.'T'.$booking->booking_end_time;
          $booking_events[] = [
            'title' => __('Appointment with').' ' .$booking->partner->partner_info->shop_name.' ('.$booking->status.')',
            'start' =>  $start_date,
            'end' => $end_date,
            'className' => "fc-event-solid-danger fc-event-light",
            'description' => __('Appointment with').' ' .$booking->partner->partner_info->shop_name,
              'url' => url(auth()->user()->role_name.'/booking/'.$booking->id),
          ];
        }
        return response()->json($booking_events);
    }

    //accountDeactive
    public function accountDeactive(Request $request){
        $user = Auth::user();
        if(Booking::where('customer_id',$user->id)->whereIn('status',['pending','accepted','processing'])->exists()){
            session()->flash('error', __("You can't deactive your account now."));
            return redirect()->back();

        }else{
            $user->status = 2;
            $user->update();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
            session()->flash('success', __("You Account Deactivate Successfully!"));
            return redirect()->to('/login');

        }

    }

    // /delete account parmanently
    public function accountDelete(Request $request){

        $user = Auth::user();
        if(Booking::where('customer_id',$user->id)->whereIn('status',['pending','accepted','processing'])->exists()){
            session()->flash('error', __("You cannot delete your account because you have active bookings. Please try again later."));
            return redirect()->back();

        }else{
            if($user->address_id){
                Address::where('id',$user->address_id)->delete();
            }

            $bookings = Booking::where('customer_id',$user->id)->get();
            if(isset($bookings) && $bookings != null) {
                foreach ($bookings as $booking) {
                    BookingItem::where('booking_id', $booking->id)->delete();
                    //Transaction::where('booking_id', $booking->id)->delete();
                    $booking->delete();
                }
            }

            Cart::where('user_id',$user->id)->delete();
            RescheduleBooking::where('user_id',$user->id)->delete();
            LevelInfo::where('user_id',$user->id)->delete();
            Review::where('user_id',$user->id)->delete();
            UserTransaction::where('user_id',$user->id)->delete();
            Withdrawal::where('user_id',$user->id)->delete();
            $data = [
                'admin' => false,
                'heading' => __('Deine Anfrage zum Löschen deines Kontos ist eingegangen.'),
                'message' => __('Wir haben deinen Antrag auf dauerhafte Löschung deines Kontos erhalten. Dieses Konto wird nach 3 Tagen automatisch gelöscht. Innerhalb dieser Zeit kannst du dein Konto entweder kündigen oder löschen, dann werden alle deine Daten dauerhaft aus unserem System gelöscht.'),
                'link' => url('/privacy-policy'),
                'user' => $user,
            ];
            NotificationMailSend::dispatch($data, 'email_notification');

            $user->delete();

            // Employee::where('partner_id',$user->id)->delete();
            // Partner::where('user_id',$user->id)->delete();
            // PortfolioImage::where('user_id',$user->id)->delete();
            // Product::where('user_id',$user->id)->delete();
            // Schedule::where('user_id',$user->id)->delete();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
            session()->flash('success', __("Your account deleted successfully.!"));
            return redirect()->to('/login');

        }
    }

    public function customerVerification(Request $request)
    {
//        dd($request->all());
        if($request->ajax()){
            if($request->step == '1'){
//                dd($request->all());
                $validator = Validator::make($request->all(),[
                    'name' => ['required'],
                    'email' => ['required'],
                    'mobile' => ['required', 'regex:/^\d+$/'],
                    'gender' => ['required']
                ]);
            }else if($request->step == 2){
                $validator = Validator::make($request->all(),[
                    'new_account_type' => ['required'],

                ]);
            }else if($request->step == 4){
                $validator = Validator::make($request->all(),[
                    'address' => ['required'],
                    'latitude' => ['required'],
                    'longitude' => ['required']
                ]);
            }else{
                $validator = Validator::make($request->all(),[
                    'category_id' => ['required'],
                    'account_type' => ['required']
                ]);
            }


            if($validator->fails()){
                return response()->json([
                    'success' => false,
                    'message' => __('Something wrong! Fill up all field.')
                ], 200);
            }

            $user= User::find(Auth::user()->id);
//            $partner = Partner::where('user_id',Auth::user()->id)->first();
//
            if($request->step == '1'){
                $user->name =  isset($request->name) ? $request->name : '';
                $user->mobile =  isset($request->mobile) ? $request->mobile : '';
                $user->signup_steps = $request->step;
                $user->gender = $request->gender;
            }

            if($request->step == '2'){
                if($request->new_account_type == 'mobile'){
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

                    $user->is_verified_partner = 1; //auto accept
                }else{
                    $user->looking_for = 0;
                }
                $user->signup_steps = $request->step;
            }

            $user->update();
//            $partner->update();


            //forget session
            Session::forget('welcome_message_seen');


            if($user->is_verified_partner){
                //############ Start >> send notificaiton to admin  by pusher
                $notify_admin = Admin::where('isSuperAdmin',1)->first();
                $notification_title = $user->name. ' '.__(' created a new customer account.');
                $details_link = url('admin/users/customer/details/'.$user->id);
                $notify_admin->notify(new AdminNotification($notify_admin, $user, $notification_title,$details_link));
                //############ End >> send notificaiton to customer  by pusher

                //1=data, 2= mail type, 3 = data based on mail templates table,
                $data = [
                    'admin' => true,
                    'user' => $notify_admin
                ];
                // NotificationMailSend::dispatch($data,'admin_verification_request',$partner);  // mail not working

                //###send notificaiton to partner
                //1=data, 2= mail type, 3 = data based on mail templates table,
                $data = [
                    'admin' => false,
                    'heading' => __('Welcome to FineMe!'),
                    'message' => __('You are now partner of FineMe. Please complete your account setup now , If you need support from us for complete your account setup, fell free to send us a message.'),
                    'user' => $user
                ];
                // NotificationMailSend::dispatch($data,'email_notification',$partner); // mail not working
            }

            //save session for step
            Session::put('completed_step', $request->step);
            Session::flash('success', __('Verification Request Submited Successfully!'));

            return response()->json([
                'success' => true,
                'redirect' => url('/'),
                'message'=> __('Verification Request Submited Successfully!')
            ], 200);

        }

        if(User::find(Auth::user()->id)->is_verified_partner == 1){

            return redirect('customer/dashboard')->with(['success'=> __('Your Partner Account Is Verified Now!')]);
        }
        $completed_step = Session::get('completed_step') ? Session::get('completed_step') : 0;
        $categories = \DB::table('partner_categories')->orderBy('name','asc')->where('status',1)->get();
        if(isset($request->step) && $request->step == 'form'){

            return view('user.verification.verification_form',compact('categories','request','completed_step'));
        }

        return view('user.verification.welcome',compact('categories'));
    }




}
