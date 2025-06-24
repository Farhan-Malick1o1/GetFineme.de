<?php

namespace App\Http\Controllers\Employee;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminOwe;
use App\Models\Booking;
use App\Models\GuestUser;
use App\Models\Partner;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserTransaction;
use App\Notifications\UserNotification;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Validator;
use Yajra\DataTables\Facades\DataTables;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use App\Models\Level;
use App\Models\LevelInfo;


class BookingController extends Controller
{
    //allBooking
    public function allPartnerBooking(Request $request, $status)
    {
        if ($request->ajax()) {

            if ($status == 'all') {
                $data = Booking::select()->where('employee_id', Auth::user()->id);
            } else {
                $data = Booking::select()->where('employee_id', Auth::user()->id)->where('status', $status);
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
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->diffForHumans();
                })

                ->editColumn('customer_id', function($row) {
                    if (isset($row->customer->name)) {
                        $name = $row->customer->name;
                    } else if(isset($row->guest_user_id)){
                        $username = GuestUser::find($row->guest_user_id);
                        if(isset($username) && $username->name != null){
                            $name = $username->name;
                        }else{
                            $name = 'Guest User';
                        }
                    } else {
                        $name = 'Guest User';
                    }
                    $val = '<a href="' . url(Auth::user()->role_name .'/booking/' . $row->id) . '">' . $name . '</a>';
                    return $val;
                })

                /*->editColumn('customer_id', function ($row) {
                    $val = '<a href="' . url(Auth::user()->role_name . '/booking/' . $row->id) . '">' . $row->customer->name . '</a>';
                    return $val;
                })*/
                ->editColumn('status', function ($row) {
                    $btn = '<div class="badge badge-' . getStatusClass($row->status) . ' fw-bolder text-capitalize">' . __($row->status) . '</div>';

                    return $btn;
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                        <a href="' . url(Auth::user()->role_name . '/booking/' . $row->id) . '" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                            <span class="svg-icon svg-icon-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M15 12c0 1.654-1.346 3-3 3s-3-1.346-3-3 1.346-3 3-3 3 1.346 3 3zm9-.449s-4.252 8.449-11.985 8.449c-7.18 0-12.015-8.449-12.015-8.449s4.446-7.551 12.015-7.551c7.694 0 11.985 7.551 11.985 7.551zm-7 .449c0-2.757-2.243-5-5-5s-5 2.243-5 5 2.243 5 5 5 5-2.243 5-5z" fill="black"/></svg>
                            </span>
                        </a>
                    </div>';
                    return $btn;
                })

                ->rawColumns(['status', 'employee_id', 'customer_id', 'action', 'created_at'])
                ->make(true);
        }

        return view('employee.booking.index');
    }

    //bookingDetails
    public function bookingDetails($id)
    {
        $booking = Booking::where('id', $id)->where('employee_id', Auth::user()->id)->first();

        /*$booking = Booking::with('bookingItems.product')->where('id', $id)->where('employee_id', Auth::user()->id)->first();

        if ($booking && $booking->bookingItems->isNotEmpty()) {
            $products = $booking->bookingItems->map(function ($item) {
                return $item->product;
            });
        }*/

//dd($booking);
        if (empty($booking)) {
            return back()->withErrors('No booking found!');
        }
        // "Feb 14, 2022 14:30:25"
        $appointment_date_time = $booking->booking_date . ' ' . $booking->booking_start_time;
        $appointment_date_time = date("M d, Y H:i:s", strtotime($appointment_date_time));

        return view('employee.booking.details', compact('booking', 'appointment_date_time'));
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
                    $notify_user = User::find($booking->customer_id);
                    $notification_title = __($booking->customer->name) . ' ' . __('changed booking time.');
                    $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                    $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                    //############ End >> send notificaiton to partner  by pusher

                    //1=data, 2= mail type, 3 = booking based on mail templates table,
                    NotificationMailSend::dispatch($notify_user, 'booking_status_changed', $booking);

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
            $partner = User::find($booking->partner_id);
            if ($booking->status != "completed") {
                if ($request->status == 'completed' || $request->status == "completed") { //if booking completed then add partner balance
                    $total_amount = $booking->total_amount; // this amount customer paid
                    $partner_receveid_percentage = $partner->PARTNER_RECEIVED_PARCENTAGE > 0 ? $partner->PARTNER_RECEIVED_PARCENTAGE : getOption('PARTNER_RECEIVED_PARCENTAGE');
                    $partner_received_amount = ($total_amount * $partner_receveid_percentage) / 100;

                    $admin_received_amount = $total_amount - $partner_received_amount;

                    //update admin total earning
                    $admin = Admin::where('role_id', 1)->first();
                    Admin::where('id', $admin->id)->update([
                        'total_earning' => $admin->total_earning + $admin_received_amount,
                    ]);

                    if ($booking->payment_method == 'cash' || $booking->payment_method == "cash") { // cash payment mean system owner owe 13% from partner
                        // mark transaction as successed
                        Transaction::where('booking_id', $booking->id)->update([
                            'status' => 'succeeded',
                        ]);

                        //create transaction for partner
                        $transaction = new UserTransaction();
                        $transaction->transaction_id = transactionIdGenerate();
                        $transaction->booking_id = $booking->id;
                        $transaction->user_id = $partner->id;
                        $transaction->amount = $partner_received_amount;
                        $transaction->type = 'credit';
                        $transaction->details = __('Booking Revenue.');
                        $transaction->created_at = Carbon::now();
                        $transaction->save();

                        // admin will be collect his 13% from partner monthly
                        //update partner total earning
                        Partner::where('id', $partner->partner_info->id)->update([
                            'total_earnings' => $partner->partner_info->total_earnings + $partner_received_amount,
                            'total_orders' => $partner->partner_info->total_orders + 1,
                        ]);

                         //update customer total spend
                         User::where('id', $booking->customer_id)->update([
                            'total_spend' => $booking->customer->total_spend + $total_amount,
                        ]);

                        //add partner owe balance
                        $partner->owe_balance = $partner->owe_balance + $admin_received_amount;
                        $partner->update();

                        $admin_owe = new AdminOwe();
                        $admin_owe->booking_id = $booking->id;
                        $admin_owe->partner_id = $partner->id; // partner mean users
                        $admin_owe->amount = $admin_received_amount; // 13%
                        $admin_owe->status = 'unpaid'; // paid and unpaid
                        $admin_owe->created_at = Carbon::now();
                        $admin_owe->save();

                    } else { // partner owe 87% to the sysem owner
                        //update partner total earning
                        Partner::where('id', $partner->partner_info->id)->update([
                            'total_earnings' => $partner->partner_info->total_earnings + $partner_received_amount,
                            'total_orders' => $partner->partner_info->total_orders + 1,
                        ]);
                         //update customer total spend
                         User::where('id', $booking->customer_id)->update([
                            'total_spend' => $booking->customer->total_spend + $total_amount,
                        ]);

                        //add partner balance
                        $partner->balance = $partner->balance + $partner_received_amount;
                        $partner->update();


                        //create transaction for partner
                        $transaction = new UserTransaction();
                        $transaction->transaction_id = transactionIdGenerate();
                        $transaction->booking_id = $booking->id;
                        $transaction->user_id = $partner->id;
                        $transaction->amount = $partner_received_amount;
                        $transaction->type = 'credit';
                        $transaction->details = __('Booking Revenue.');
                        $transaction->created_at = Carbon::now();
                        $transaction->save();

                    }

                     //update level
                     $this->updateLevel($booking->customer_id);
                     $this->updateLevel($booking->partner_id);

                    //send the information to lexoffie api for create invoice
                    $lexoffice = $this->createInvoiceForLexOffice($booking);

                }

                //if want to cancel
                if ($request->status == "cancel" || $request->status == "rejected") { //if booking cancel then add partner balance

                    $partner = User::find($booking->partner_id);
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
                            'Booking Fund Refunded.'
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
                            NotificationMailSend::dispatch($notify_customer, 'payment_refunded', $booking);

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
                            NotificationMailSend::dispatch($notify_customer, 'payment_refunded', $booking);

                        } else {
                            return response()->json([
                                'error' => true,
                                'message' => __('Booking Cancel/Refund Failed!.'),
                            ]);
                        }

                    } //end klarna refund

                }

                $booking->status = $request->status;
                if ($booking->update()) {
                    if ($request->status == "accepted") {
                        //add bonous credit
                        $PER_CREDITS_PRICE_REQUIRED = getOption('PER_CREDITS_PRICE_REQUIRED'); // 10EURO now
                        if ($booking->total_amount >= $PER_CREDITS_PRICE_REQUIRED) {
                            //credit calculation
                            $bonous_credits = $booking->total_amount / $PER_CREDITS_PRICE_REQUIRED;
                            if ((int) $bonous_credits >= getOption('MAX_BONOUS_CREDITS')) {
                                $bonous_credits = getOption('MAX_BONOUS_CREDITS');
                            }
                            $user = User::find($booking->customer_id);
                            $user->credit = $user->credit + (int) $bonous_credits;
                            $user->update();
                        }
                    }

                    //send notification to customer
                    //############ Start >> send notificaiton to partner  by pusher
                    $notify_user = User::find($booking->customer_id);
                    $notification_title = __('Your booking is') . ' ' . __($booking->status);
                    $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                    $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                    //############ End >> send notificaiton to partner  by pusher

                    //1=data, 2= mail type, 3 = booking based on mail templates table,
                    NotificationMailSend::dispatch($notify_user, 'booking_status_changed', $booking);

                    return response()->json([
                        'success' => true,
                        'message' => __('Booking Status Updates Successfully!'),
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
      //updateLevel
      public function updateLevel($user){
        $user = User::find($user);
        if($user->role_name == 'customer'){
            //check if user is eligible for next level
            $check_if_have_level = Level::where('total_spend','<=',$user->total_spend)->where('id','>',$user->level)->orderBy('id','asc')->first();
            if($check_if_have_level){
                $user->level = $check_if_have_level->id;
                $user->update();

                //create level info for add features
                $level_info = new LevelInfo();
                $level_info->user_id = $user->id;
                $level_info->level = $check_if_have_level->id;
                $level_info->gift_features = json_encode(["gift","transactions"]);
                $level_info->details = __('You have reached to level') . ' ' . $check_if_have_level->name;
                $level_info->save();

                //send notification to customer
                //############ Start >> send notificaiton to customer  by firebase
                $notification_title = __('You have reached to level') . ' ' . $check_if_have_level->name;
                $details_link = url($user->role_name . '/level');
                // $user->notify(new UserNotification($user, $level_info, $notification_title, $details_link));
                //############ End >> send notificaiton to customer  by firebase

                //1=data, 2= mail type, 3 = booking based on mail templates table,
                // NotificationMailSend::dispatch($user, 'level_changed', $level_info);

                //send notification to admin
                //############ Start >> send notificaiton to admin  by firebase
                $admin = Admin::first();
                $notification_title = __('Customer') . ' ' . $user->name . ' ' . __('has reached to level') . ' ' . $check_if_have_level->name;
                $details_link = url('admin/levels');
                $admin->notify(new AdminNotification($admin, $level_info, $notification_title, $details_link));
                //############ End >> send notificaiton to admin  by firebase

                //1=data, 2= mail type, 3 = booking based on mail templates table,
                // NotificationMailSend::dispatch($admin, 'level_changed', $level_info);

            }

        }else{ //for partner
                //check if user is eligible for next level
                $check_if_have_level = Level::where('completed_booking','<=',$user->partner_info->total_orders)->where('id','>',$user->level)->orderBy('id','asc')->first();
                if($check_if_have_level){
                    $user->level = $check_if_have_level->id;
                    $user->update();

                    //create level info for add features
                    $level_info = new LevelInfo();
                    $level_info->user_id = $user->id;
                    $level_info->level = $check_if_have_level->id;
                    $level_info->gift_features = json_encode(["gift","transactions"]);
                    $level_info->details = __('You have reached to level') . ' ' . $check_if_have_level->name;
                    $level_info->save();

                    //send notification to partner
                    //############ Start >> send notificaiton to partner  by firebase
                    $notification_title = __('You have reached to level') . ' ' . $check_if_have_level->name;
                    $details_link = url($user->role_name . '/level');
                    // $user->notify(new UserNotification($user, $level_info, $notification_title, $details_link));
                    //############ End >> send notificaiton to partner  by firebase

                    //1=data, 2= mail type, 3 = booking based on mail templates table,
                    NotificationMailSend::dispatch($user, 'level_changed', $level_info);

                    //send notification to admin
                    //############ Start >> send notificaiton to admin  by firebase
                    $admin = Admin::first();
                    $notification_title = __('Partner') . ' ' . $user->name . ' ' . __('has reached to level') . ' ' . $check_if_have_level->name;
                    $details_link = url('admin/levels');

                    $admin->notify(new AdminNotification($admin, $level_info, $notification_title, $details_link));
                    //############ End >> send notificaiton to admin  by firebase

                    //1=data, 2= mail type, 3 = booking based on mail templates table,
                    // NotificationMailSend::dispatch($admin, 'level_changed', $level_info);


                }
        }
    }

    //createInvoiceForLexOffice
    public function createInvoiceForLexOffice($booking){
        //booking item
        try {
            $booking_item = $booking->bookingItems;
        $booking_item_array = [];
        foreach($booking_item as $item){
            $booking_item_array[] = [
                'type' => "text",
                'name' => $item->product->name,
                'description' => 'Preis: '.currencyFormat($item->amount)
            ];
        }
        //add fixed item
        $total_provision = ($booking->total_amount * (100 - $booking->partner->PARTNER_RECEIVED_PARCENTAGE) ) / 100 ;
        $totalTaxAmount = ($total_provision * 19) / 100;
        //add 8 days with current day
        $dueDate = Carbon::now()->addDays(8)->format('d.m.Y');

        $booking_item_array[] = [
            "id" => null,
            "type" => "custom",
            "name" => "Partner Provision",
            "description" => (100 -$booking->partner->PARTNER_RECEIVED_PARCENTAGE)."% FineMe Provision.",
            "quantity" => 1,
            "unitName" => "Stück",
            "unitPrice" => [
                "currency" => "EUR",
                "netAmount" => $total_provision,
                "grossAmount" => $total_provision,
                "taxRatePercentage" => 19
            ],
            "discountPercentage" => 0,
            "lineItemAmount" => $total_provision
         ];

         $lineItems = json_encode($booking_item_array);




        $client = new Client();
        $headers = [
          'Authorization' => 'Bearer XEpvWoe8B5MtdkzKQqdAFjUmrYk',
          'Accept' => 'application/json',
          'Content-Type' => 'application/json'
        ];

        $body = '{
          "id": null,
          "organizationId": null,
          "createdDate": null,
          "updatedDate": null,
          "version": null,
          "archived": false,
          "voucherStatus": null,
          "voucherNumber": null,
          "voucherDate": "'.Carbon::now()->format("Y-m-d\TH:i:s.000\Z").'",
          "dueDate": null,
          "address": {
            "contactId": null,
            "name": "'.$booking->partner->address->name.'",
            "supplement": "",
            "street": "'.$booking->partner->address->street.'",
            "city": "'.$booking->partner->address->city.'",
            "zip": "'.$booking->partner->address->zip.'",
            "countryCode": "DE"
          },
          "lineItems": '.$lineItems.',
          "totalPrice": {
            "currency": "EUR",
            "totalNetAmount": '.$total_provision.',
            "totalGrossAmount": '.$total_provision.',
            "taxRatePercentage": 19,
            "totalTaxAmount": '.$totalTaxAmount.',
            "totalDiscountAbsolute": null,
            "totalDiscountPercentage": null
          },
          "taxConditions": {
            "taxType": "net",
            "taxTypeNote": null
          },
          "paymentConditions": {
            "paymentTermLabel": "Bitte zahlen Sie diesen Betrag ohne Abzug bis zum '.$dueDate.' unter Angabe der Rechnungsnummer auf das unten angegebene Konto.Bitte beachten Sie, dass bei Zahlungsverzug Mahngebühren erhoben werden.",
            "paymentTermDuration": 8,
            "paymentDiscountConditions": {
              "discountPercentage": 0,
              "discountRange": 0
            }
          },
          "shippingConditions": {
            "shippingDate": "2017-04-22T00:00:00.000+02:00",
            "shippingEndDate": null,
            "shippingType": "delivery"
          },
          "title": "Rechnung",
          "introduction": "Unsere Provision stellen wir dir hiermit in Rechnung",
          "remark": "Vielen Dank für die gute Zusammenarbeit"
        }';

        $request = new GuzzleRequest('POST', 'https://api.lexoffice.io/v1/invoices', $headers, $body);
        $res = $client->sendAsync($request)->wait();
        $res = json_decode($res->getBody());
        $booking->lexoffice_invoice_id = $res->id;
        $booking->save();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
    //Rechnung drucken
    public function printInvoice($booking_id)
    {
        // $booking = Booking::find($booking_id);
        // return view('partner.booking.invoice', compact('booking'));
         $booking = Booking::find($booking_id);
        if($booking->lexoffice_invoice_id != null){
            try {
                $client = new Client();
                $headers = [
                'Authorization' => 'Bearer '.env('LEX_OFFICE_API'),
                'Accept' => 'application/json'
                ];
                $request = new GuzzleRequest('GET', 'https://api.lexoffice.io/v1/invoices/'.$booking->lexoffice_invoice_id, $headers);
                $res = $client->sendAsync($request)->wait();
                $invoice = json_decode($res->getBody());
                return view('partner.booking.lexoffice_invoice', compact('booking','invoice'));
            } catch (\Throwable $th) {
                //throw $th;
                return view('partner.booking.invoice', compact('booking'));
            }
        }else{
            return view('partner.booking.invoice', compact('booking'));
        }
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
        $review->type = 'partner';
        $review->feedback = $request->feedback;

        //############ Start >> send notificaiton to customer  by pusher
        $notify_user = User::find($booking->customer_id);
        $notification_title = $booking->partner->name . ' ' . __('left a') . ' ' . $request->star . ' ' . __('star review') . '';
        $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
        $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
        //############ End >> send notificaiton to customer  by pusher

        if ($review->save()) {
            return back()->with('success', __('Review sent successfully!'));
        }
    }

}
