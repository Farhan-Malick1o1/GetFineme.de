<?php

namespace App\Http\Controllers\Api;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Booking;
use App\Models\Partner;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserTransaction;
use App\Notifications\UserNotification;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class BookingController extends Controller
{

    //allBooking
    public function allBooking(Request $request, $status)
    {


        if ($status == 'all') {
            $data = Booking::where('customer_id', Auth::user()->id)
                ->with([
                    'partner' => function ($query) {$query->select('id', 'name');},
                    'employee' => function ($query1) {$query1->select('id', 'name');},
                    'bookingItems.product:name,id,duration_hours,duration_minutes',
                ])
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 10);

        } else if ($status == 'recent') {
            $data = Booking::where('customer_id', Auth::user()->id)->where('status', '!=', 'completed')->where('status', '!=', 'cancel')
                ->with([
                    'partner' => function ($query) {$query->select('id', 'name');},
                    'employee' => function ($query1) {$query1->select('id', 'name');},
                    'bookingItems.product:name,id,duration_hours,duration_minutes',
                ])
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 10);
        } else {
            $data = Booking::where('customer_id', Auth::user()->id)->where('status', $status)
                ->with([
                    'partner:' => function ($query) {$query->select('id', 'name');},
                    'employee' => function ($query1) {$query1->select('id', 'name');},
                    'bookingItems.product:name,id,duration_hours,duration_minutes',
                ])
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 10);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
            'status' => $status,
        ], 200);
    }

    //bookingDetails
    public function bookingDetails(Request $request, $id)
    {
        $booking = Booking::with([
            'partner_info:id,user_id,shop_name,latitude,longitude',
            'partner_info.user:id,username,name,email,mobile,avatar,address_id',
            'employee',
            'bookingItems.product:name,id,duration_hours,duration_minutes',
            'review',
        ])
            ->where('id', $id)->where('customer_id', Auth::user()->id)
            ->first();

        $partner = Partner::select('id', 'category_id', 'shop_name','extra_amount_per_km')->where('user_id', $booking->partner_id)
            ->when($request->longitude and $request->latitude, function ($query) use ($request) {
                $query->addSelect(DB::raw("(6371000 * acos(
        cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
        sin(radians($request->latitude)) * sin(radians(latitude))
    )) AS distance"));
            })
            ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
            ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
            ->first();
        $booking->partner_info->distance = $partner->distance;
        $booking->partner_info->total_reviews = $partner->total_reviews;
        $booking->partner_info->average_ratings = $partner->average_ratings;
        $booking->partner_info->category_name = $partner->category->name;
        $booking->partner_info->user->address = Address::where('id', $booking->partner_info->user->address_id)->value('name');
        $booking->payment_status = __($booking->payment_status);
        $booking->payment_method = __($booking->payment_method);

        if (empty($booking)) {
            return response()->json([
                'success' => true,
                'message' => __('No booking found!'),
            ], 200);
        }
        // "Feb 14, 2022 14:30:25"
        $appointment_date_time = $booking->booking_date . ' ' . $booking->booking_start_time;
        $appointment_date_time = date("M d, Y H:i:s", strtotime($appointment_date_time));

        $reviews = Review::with(['user' => function ($query) {
            $query->select('id', 'name', 'avatar');
        }])->where('booking_id',$id)->get();

        //customer_review
        $customer_review = null;
        foreach ($reviews as $review) {
            if($review->user->id == $booking->customer_id){
                $customer_review = $review;
            }
        }
        //partner_review
        $partner_review = null;
        foreach ($reviews as $review) {
            if($review->user->id == $booking->partner_id){
                $partner_review = $review;
            }
        }


        return response()->json([
            'success' => true,
            'booking' => $booking,
            'customer_review' => $customer_review,
            'partner_review' => $partner_review,
            'appointment_date_time' => $appointment_date_time,
        ], 200);
    }

    //updateStatus
    public function updateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => ['required'],
            'booking_id' => ['required'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        } else {
            $booking = Booking::find($request->booking_id);
            $appointment_date_time = $booking->booking_date . ' ' . $booking->booking_start_time;
            $appointment_date_time = date("M d, Y H:i:s", strtotime($appointment_date_time));
            $current_time = date("M d, Y H:i:s", strtotime('+1 day')); //add 24hours before
            if (strtotime($current_time) < strtotime($appointment_date_time)) {

                if ($booking->status != "completed" && $booking->status != "refunded" && $booking->status != "cancel") {
                    //if want to cancel
                    if ($request->status == 'cancel' || $request->status == "cancel") { //if booking cancel then add partner balance

                        $customer = User::find($booking->customer_id);

                        if ($booking->payment_method == 'paypal' || $booking->payment_method == "paypal") { //refund start
                            // mark transaction as refunded
                            $transaction = Transaction::where('booking_id', $booking->id)->first();

                            //calculate refund amount
                            $fees = $transaction->amount * getOption('REFUND_FEE_PARCENTAGE') / 100;
                            $refund_amount = $transaction->amount - $fees;

                            //paypal part start
                            $provider = new PayPalClient;
                            $provider->setApiCredentials(config('paypal'));
                            $provider->getAccessToken();
                            // $order = $provider->showOrderDetails($transaction->transaction_id);
                            $response = $provider->refundCapturedPayment(
                                $transaction->transaction_id,
                                'FM-' . $booking->id,
                                $refund_amount,
                                __('Booking Fund Refunded.')
                            );

                            if (isset($response['id']) && $response['id'] != null) {
                                //create transaction for customer
                                $transaction = new UserTransaction();
                                $transaction->transaction_id = $response['id'];
                                $transaction->booking_id = $booking->id;
                                $transaction->user_id = $customer->id;
                                $transaction->amount = $refund_amount;
                                $transaction->type = 'credit';
                                $transaction->details = __('Booking Fund Refunded.');
                                $transaction->created_at = Carbon::now();
                                $transaction->save();

                                if (getOption('REFUND_FEE_PARCENTAGE') > 0) {
                                    //create transaction for customer
                                    $transaction = new UserTransaction();
                                    $transaction->transaction_id = transactionIdGenerate();
                                    $transaction->booking_id = $booking->id;
                                    $transaction->user_id = $customer->id;
                                    $transaction->amount = $fees;
                                    $transaction->type = 'debit';
                                    $transaction->details = __('Booking Fund Refunded Fees.');
                                    $transaction->created_at = Carbon::now();
                                    $transaction->save();
                                }

                                //update the completed transaction status
                                Transaction::where('booking_id', $booking->id)->update([
                                    'status' => 'refunded',
                                ]);

                                //send notification to customer
                                //############ Start >> send notificaiton to partner  by pusher
                                $notify_customer = User::find($booking->customer_id);
                                $notification_title = __('Your payment amount is refunded');
                                $details_link = url($notify_customer->role_name . '/transactions');
                                $notify_customer->notify(new UserNotification($notify_customer, $booking, $notification_title, $details_link));
                                //############ End >> send notificaiton to customer  by pusher

                                try{
                                //1=data, 2= mail type, 3 = booking based on mail templates table,
                                    NotificationMailSend::dispatch($notify_customer, 'payment_refunded', $booking);
                                }catch(\Exception $e){
                                    // Note : If send email have issue than it will ignore automatically.
                                }
                            } else {
                                return response()->json([
                                    'success' => false,
                                    'message' => __('Booking Cancel/Refund Failed!.'),
                                ], 200);
                            }

                        } //end paypal refund

                        if ($booking->payment_method == 'klarna' || $booking->payment_method == "klarna") { //refund start
                            // mark transaction as refunded
                            $transaction = Transaction::where('booking_id', $booking->id)->first();

                            //calculate refund amount
                            $fees = $transaction->amount * getOption('REFUND_FEE_PARCENTAGE') / 100;
                            $refund_amount = $transaction->amount - $fees;

                            //klarna part start
                            $payment = PaymentMethod::where('slug', 'klarna')->firstOrFail();

                            $stripe = new \Stripe\StripeClient($payment->key_secret);
                            $response = $stripe->refunds->create(
                                ['payment_intent' => $transaction->transaction_id, 'amount' => ($refund_amount * 100)]
                            );

                            if (isset($response->id) && $response->id != null) {
                                //create transaction for customer
                                $transaction = new UserTransaction();
                                $transaction->transaction_id = $response->id;
                                $transaction->booking_id = $booking->id;
                                $transaction->user_id = $customer->id;
                                $transaction->amount = $refund_amount;
                                $transaction->type = 'credit';
                                $transaction->details = __('Booking Fund Refunded.');
                                $transaction->created_at = Carbon::now();
                                $transaction->save();

                                if (getOption('REFUND_FEE_PARCENTAGE') > 0) {
                                    //create transaction for customer
                                    $transaction = new UserTransaction();
                                    $transaction->transaction_id = transactionIdGenerate();
                                    $transaction->booking_id = $booking->id;
                                    $transaction->user_id = $customer->id;
                                    $transaction->amount = $fees;
                                    $transaction->type = 'debit';
                                    $transaction->details = __('Booking Fund Refunded Fees.');
                                    $transaction->created_at = Carbon::now();
                                    $transaction->save();
                                }

                                //update the completed transaction status
                                Transaction::where('booking_id', $booking->id)->update([
                                    'status' => 'refunded',
                                ]);

                                //send notification to customer
                                //############ Start >> send notificaiton to partner  by pusher
                                $notify_customer = User::find($booking->customer_id);
                                $notification_title = __('Your payment amount is refunded');
                                $details_link = url($notify_customer->role_name . '/transactions');
                                $notify_customer->notify(new UserNotification($notify_customer, $booking, $notification_title, $details_link));
                                //############ End >> send notificaiton to customer  by pusher

                                //1=data, 2= mail type, 3 = booking based on mail templates table,
                                try{
                                    NotificationMailSend::dispatch($notify_customer, 'payment_refunded', $booking);
                                }catch(\Exception $e){
                                    // Note : If send email have issue than it will ignore automatically.
                                }
                            } else {
                                return response()->json([
                                    'success' => false,
                                    'message' => __('Booking Cancel/Refund Failed!.'),
                                ], 402);
                            }

                        } //end klarna refund

                    } //endif

                    $booking->status = 'cancel';
                    if ($booking->update()) {
                        //############ Start >> send notificaiton to partner  by pusher
                        $notify_user = User::find($booking->partner_id);
//                        $notification_title = __('Your appointment is') . ' <strong class="text-capitalize">' . __($booking->status) . '</strong>';
                        $notification_title = __('Your appointment is') ." " . __($booking->status);
                        $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                        $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                        //############ End >> send notificaiton to partner  by pusher

                        //send notification to customer
                        //############ Start >> send notificaiton to partner  by pusher
                        $notify_customer = User::find($booking->customer_id);
//                        $notification_title = __('Your appointment is') . ' <strong class="text-capitalize">' . __($booking->status) . '</strong>';
                        $notification_title = __('Your appointment is') ." " . __($booking->status);
                        $details_link = url($notify_customer->role_name . '/booking/' . $booking->id);
                        $notify_customer->notify(new UserNotification($notify_customer, $booking, $notification_title, $details_link));
                        //############ End >> send notificaiton to customer  by pusher

                        //1=data, 2= mail type, 3 = booking based on mail templates table,
                        try{
                            NotificationMailSend::dispatch($notify_user, 'booking_status_changed', $booking);
                        }catch(\Exception $e){
                            // Note : If send email have issue than it will ignore automatically.
                        }

                        try{
                            //1=data, 2= mail type, 3 = booking based on mail templates table,
                            NotificationMailSend::dispatch($notify_customer, 'booking_status_changed', $booking);
                        }catch(\Exception $e){
                            // Note : If send email have issue than it will ignore automatically.
                        }

                        return response()->json([
                            'success' => true,
                            'message' => __('Booking Status Updated Successfully!'),
                        ], 200);

                    } else {

                        return response()->json([
                            'success' => false,
                            'message' => __('Failed!.'),
                        ], 402);

                    }
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => __('You can not change the status.'),
                    ], 402);

                }
            } else { //can't calcel the order because time expired
                return response()->json([
                    'success' => false,
                    'message' => __('You can not cancel this order now.You can cancel this order only before 24 hours from appointment time'),
                ], 402);
            }

        }
    }

    //reschedule booking
    public function bookingReschedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_date' => ['required'],
            'booking_start_time' => ['required'],
            'status' => ['required'],
            'booking_id' => ['required'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        } else {
            $booking = Booking::find($request->booking_id);

            if ($booking->status != "completed" && $booking->status != "refunded" && $booking->status != "cancel") {

                $minutes_to_add = $booking->booking_duration;
                $booking_end_time = new \DateTime($request->booking_start_time);
                $booking_end_time->add(new \DateInterval('PT' . $minutes_to_add . 'M'));

                $booking->booking_date = date('Y-m-d', strtotime($request->booking_date));
                $booking->booking_start_time = $request->booking_start_time;
                $booking->booking_end_time = $booking_end_time->format('H:i:s');

                if ($booking->update()) {
                    //############ Start >> send notificaiton to partner  by pusher
                    $notify_user = User::find($booking->partner_id);
//                    $notification_title = '<strong class="text-capitalize">' . __($booking->customer->name) . '</strong> ' . __('changed booking time.');
                    $notification_title =  __($booking->customer->name) . ' ' . __('changed booking time.');
                    $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                    $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                    //############ End >> send notificaiton to partner  by pusher

                    try{
                        //1=data, 2= mail type, 3 = booking based on mail templates table,
                        NotificationMailSend::dispatch($notify_user, 'booking_status_changed', $booking);
                    }catch(\Exception $e){
                        // Note : If send email have issue than it will ignore automatically.
                    }
                    return response()->json([
                        'success' => true,
                        'message' => __('Booking Schedule Updated Successfully!'),
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => __('Failed!.'),
                    ], 402);

                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => __('You can not change the status.'),
                ], 402);

            }

        }
    }

    public function printInvoice($booking_id)
    {
        $booking = Booking::find($booking_id);
        return response()->json([
            'success' => true,
            'booking' => $booking,
        ], 200);

    }

    //sendFeedback
    public function sendFeedback(Request $request)
    {
        $request->validate([
            'star' => 'required',
            'feedback' => 'required',
            'booking_id' => 'required',
        ]);
        if (Review::where('booking_id', $request->booking_id)->where('user_id', Auth::user()->id)->exists()) {
            return back()->withErrors(__('Review already sent!'));
        }
        $booking = Booking::find($request->booking_id);
        $review = new Review();
        $review->booking_id = $request->booking_id;
        $review->user_id = Auth::user()->id;
        $review->partner_id = $booking->partner_id;
        $review->star = $request->star;
        $review->type = Auth::user()->role_name;
        $review->feedback = $request->feedback;

        //############ Start >> send notificaiton to partner  by pusher
        $notify_user = User::find($booking->partner_id);
        $notification_title =  $booking->customer->name . ' ' . __('left a') . ' ' . $request->star . ' ' . __('star review');
        $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
        $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
        //############ End >> send notificaiton to partner  by pusher
        if ($review->save()) {
            return response()->json([
                'success' => true,
                'message' => __('Review sent successfully!'),
            ], 200);
        }
    }
}
