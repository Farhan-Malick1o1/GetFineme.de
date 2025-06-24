<?php

namespace App\Http\Controllers;

use App\Events\NotificationMailSend;
use App\Models\Booking;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserGoogleCalendarEvent;
use App\Models\UserTransaction;
use App\Notifications\UserNotification;
use Auth;
use Carbon\Carbon;
use Google\Model;
use Google\Service\Calendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Validator;
use Yajra\DataTables\Facades\DataTables;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;

class BookingController extends Controller
{

    protected $client;
    public function __construct(Request $request)
    {
        $client = new \Google\Client();
        // $client->setAuthConfig('saloon_client_secret.json');
        $client->addScope(Google_Service_Calendar::CALENDAR);

        $guzzleClient = new \GuzzleHttp\Client(array('curl' => array(CURLOPT_SSL_VERIFYPEER => false)));
        $client->setHttpClient($guzzleClient);
        $this->client = $client;
    }

    //allBooking
    public function allBooking(Request $request, $status)
    {
        if ($request->ajax()) {

            if ($status == 'all') {
                $data = Booking::select()->where('customer_id', Auth::user()->id);
            } else if ($status == 'recent') {
                $data = Booking::select()->where('customer_id', Auth::user()->id)->where('status', '!=', 'completed')->where('status', '!=', 'cancel');
            } else {
                $data = Booking::select()->where('customer_id', Auth::user()->id)->where('status', $status);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('employee_id', function ($row) {
                    if ($row->employee_id == 0) {
                        return '<span class="badge badge-danger">' . __('No Employee Assigned') . '</span>';
                    } else {
                        $val = '' . $row->employee->name . '';

                    }
                    return $val;
                })
                ->editColumn('total_amount', function ($row) {
                    return getOption('currency') . $row->total_amount;
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->diffForHumans();
                })
                ->editColumn('partner_id', function ($row) {
                    $val = '<div class="badge badge-light-success fw-bolder">' . isset($row->partner->partner_info->shop_name) ? $row->partner->partner_info->shop_name : '' . '</div>';
                    return $val;
                })
                ->editColumn('status', function ($row) {
                    $btn = '<div class="badge badge-' . getStatusClass($row->status) . ' fw-bolder text-capitalize">' . __($row->status) . '</div>';

                    return $btn;
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                     <a href="' . url('/customer/booking/' . $row->id) . '" class="btn btn-bg-light btn-active-color-info btn-sm me-1">' . __('Details') . '

                     </a>
                 </div>';
                    return $btn;
                })

                ->rawColumns(['created_at', 'status', 'employee_id', 'partner_id', 'action', 'total_amount'])
                ->make(true);
        }
//        dd($status);
        return view('user.booking.index', compact('status'));
    }

    //bookingDetails
    public function bookingDetails($id)
    {

        $booking = Booking::where('id', $id)->where('customer_id', Auth::user()->id)->first();

        /*$booking = Booking::with('bookingItems.product')->where('id', $id)->where('customer_id', Auth::user()->id)->first();

        if ($booking && $booking->bookingItems->isNotEmpty()) {
            $products = $booking->bookingItems->map(function ($item) {
                return $item->product;
            });
        }*/

        if (empty($booking)) {
            return back()->withErrors(__('No booking found!'));
        }
        // "Feb 14, 2022 14:30:25"
        $appointment_date_time = $booking->booking_date . ' ' . $booking->booking_start_time;
        $appointment_date_time = date("M d, Y H:i:s", strtotime($appointment_date_time));

        $user_calendar_data = UserGoogleCalendarEvent::where('user_id', Auth::user()->id)->where('booking_id', $booking->id)->first();
//        dd($user_calendar_data);
        return view('user.booking.details', compact('booking', 'appointment_date_time','user_calendar_data'));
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

                                //1=data, 2= mail type, 3 = booking based on mail templates table,
                                try{
                                    NotificationMailSend::dispatch($notify_customer, 'payment_refunded', $booking);
                                }catch(\Exception $e){
                                    // Note : If send email have issue than it will ignore automatically.
                                }
                            } else {
                                return response()->json([
                                    'error' => true,
                                    'message' => __('Booking Cancel/Refund Failed!.'),
                                ]);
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
                                    'error' => true,
                                    'message' => __('Booking Cancel/Refund Failed!.'),
                                ]);
                            }

                        } //end klarna refund

                    } //endif

                    $booking->status = 'cancel';
                    if ($booking->update()) {
                        //############ Start >> send notificaiton to partner  by pusher
                        $notify_user = User::find($booking->partner_id);
                        $notification_title = __('Your appointment is') . ' ' . __($booking->status);
                        $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                        $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                        //############ End >> send notificaiton to partner  by pusher

                        //send notification to customer
                        //############ Start >> send notificaiton to partner  by pusher
                        $notify_customer = User::find($booking->customer_id);
                        $notification_title = __('Your appointment is') . ' ' . __($booking->status);
                        $details_link = url($notify_customer->role_name . '/booking/' . $booking->id);
                        $notify_customer->notify(new UserNotification($notify_customer, $booking, $notification_title, $details_link));
                        //############ End >> send notificaiton to customer  by pusher

                        try{
                            //1=data, 2= mail type, 3 = booking based on mail templates table,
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
                            'error' => true,
                            'message' => __('Failed!.'),
                        ]);

                    }
                } else {
                    return response()->json([
                        'error' => true,
                        'message' => __('You can not change the status.'),
                    ]);

                }
            } else { //can't calcel the order because time expired
                return response()->json([
                    'error' => true,
                    'message' => __('You can not cancel this order now.You can cancel this order only before 24 hours from appointment time'),
                ]);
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
                    $notification_title = __($booking->customer->name) . ' ' . __('changed booking time.');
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
                        'error' => true,
                        'message' => __('Failed!.'),
                    ]);

                }
            } else {
                return response()->json([
                    'error' => true,
                    'message' => __('You can not change the status.'),
                ]);

            }

        }
    }

    public function printInvoice($booking_id)
    {
        $booking = Booking::find($booking_id);
        return view('partner.booking.invoice', compact('booking'));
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
        $notification_title = $booking->customer->name . ' ' . __('left a') . ' ' . $request->star . ' ' . __('star review');
        $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
        $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
        //############ End >> send notificaiton to partner  by pusher

        if ($review->save()) {
            return back()->with('success', __('Review sent successfully!'));
        }
    }

    public function google_calendar_booking(Request $request)
    {
        try {
            session_start();
            Session::put('google_calendar_redirect_url', 'customer/google-calendar-booking?booking_id=' . $request->booking_id);
            $booking = Booking::where('id', $request->booking_id)->first();
            if (isset($_SESSION['access_token']) && $_SESSION['access_token']) {
                // Check if the access token is expired
                $this->client->setAccessToken($_SESSION['access_token']);
                if ($this->client->isAccessTokenExpired()) {
                    return redirect()->route('oauthCallback');
                }
                $this->client->setAccessToken($_SESSION['access_token']);
                $service = new Google_Service_Calendar($this->client);

                $calendarId = 'primary';
                $startDateTime = $booking->booking_date . "T" . $booking->booking_start_time . ":00-07:00"; //'2023-12-27T09:00:00-07:00';
                $endDateTime = $booking->booking_date . "T" . $booking->booking_end_time . "-07:00";
                //            dd($startDateTime, $endDateTime);
                $event = new Google_Service_Calendar_Event([
                    'summary' => 'FineMe Test Appointment',
                    'description' => 'FineMe Test Appointment Test Description',
                    'start' => ['dateTime' => $startDateTime],
                    'end' => ['dateTime' => $endDateTime],
                    'reminders' => ['useDefault' => true],
                ]);
                $results = $service->events->insert($calendarId, $event);
                // Check if the event ID is present in the response
                if ($results->getId()) {
                    // Event created successfully
                    $eventId = $results->getId();
                    $user_calendar_event = new UserGoogleCalendarEvent();
                    $user_calendar_event->user_id = $booking->customer_id;
                    $user_calendar_event->booking_id = $booking->id;
                    $user_calendar_event->event_id = $eventId;
                    $user_calendar_event->save();
                    return redirect()->route('customer.booking-details',['booking_id' => $request->booking_id])->with('success','Event Created on google calendar successfully');
                } else {
                    // Event creation failed
                    return redirect()->route('customer.booking-details',['booking_id' => $request->booking_id])->with('error','Server error Something is wrong');
                }
            } else {
                return redirect()->route('oauthCallback');
            }
        }catch (\Throwable $th) {
            //throw $th;
            return redirect()->route('customer.booking-details',['booking_id' => $request->booking_id])->with('error','Server error Something is wrong');
            // return view('partner.booking.invoice', compact('booking'));
        }
    }
}
