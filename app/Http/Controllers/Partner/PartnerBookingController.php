<?php

namespace App\Http\Controllers\Partner;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\LexOfficeApiController;

use App\Models\Admin;
use App\Models\AdminOwe;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Employee;
use App\Models\GuestUser;
use App\Models\Partner;
use App\Models\PaymentMethod;
use App\Models\PlanSubscription;
use App\Models\Product;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserGoogleCalendarEvent;
use App\Models\UserTransaction;
use App\Notifications\UserNotification;
use App\Notifications\AdminNotification;
use App\Notifications\PartnerCreateBookingNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Validator;
use Yajra\DataTables\Facades\DataTables;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use App\Models\Level;
use App\Models\PartnerDiscount;
use App\Models\LevelInfo;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;

class PartnerBookingController extends Controller
{
    protected $client;

    public function __construct(Request $request)
    {
        $client = new \Google\Client();
        // $client->setAuthConfig('local_secret.json');
        $client->addScope(Google_Service_Calendar::CALENDAR);

        $guzzleClient = new \GuzzleHttp\Client(array('curl' => array(CURLOPT_SSL_VERIFYPEER => false)));
        $client->setHttpClient($guzzleClient);
        $this->client = $client;
    }

    //allBooking

    public function allPartnerBooking(Request $request, $status)
    {
        if ($request->ajax()) {

            if ($status == 'all') {
                $data = Booking::select()->where('partner_id', Auth::user()->id);
            } else {
                $data = Booking::select()->where('partner_id', Auth::user()->id)->where('status', $status);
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
                ->editColumn('customer_id', function ($row) {
                    if (isset($row->customer->name)) {
                        $name = $row->customer->name;
                    } else if (isset($row->guest_user_id)) {
                        $username = GuestUser::find($row->guest_user_id);
                        if (isset($username) && $username->name != null) {
                            $name = $username->name;
                        } else {
                            $name = 'Guest User';
                        }
                    } else {
                        $name = 'Guest User';
                    }
                    $val = '<a href="' . url('/partner/booking/' . $row->id) . '">' . $name . '</a>';
                    return $val;
                })

                /*->editColumn('customer_id', function ($row) {
                    $val = '<a href="' . url('/partner/booking/' . $row->id) . '">' . $row->customer->name . '</a>';
                    return $val;
                })*/
                ->editColumn('status', function ($row) {
                    $btn = '<div class="badge badge-' . getStatusClass($row->status) . ' fw-bolder text-capitalize">' . __($row->status) . '</div>';

                    return $btn;
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                        <a href="' . url('/partner/booking/' . $row->id) . '" class="btn btn-success b btn-sm me-1">
                            ' . __('View') . '
                        </a>
                    </div>';
                    return $btn;
                })

                ->rawColumns(['status', 'employee_id', 'customer_id', 'action', 'created_at'])
                ->make(true);
        }
         // User and Partner info
        $user = auth()->user();
        $partner = $user->partner_info;
        // Calculate field completion
        $filled = 0;
        $totalFields = 12; // Increased total from 10 to 12

        if ($user->name) $filled++;
        if ($user->email) $filled++;
        if ($user->mobile) $filled++;
        if ($partner && $partner->description) $filled++;
        if ($partner && $partner->category_id) $filled++;
        if ($partner && $partner->address) $filled++;
        if ($partner && $partner->latitude) $filled++;
        if ($partner && $partner->longitude) $filled++;
        if ($partner && $partner->website) $filled++;
        if ($partner && $partner->instagram) $filled++;
        $completion = round(($filled / $totalFields) * 100);
        $complete_profile = $partner->profile_quality_score;
        $categories = \DB::table('partner_categories')->orderBy('name','asc')->where('status',1)->get();
        $partnersQuery = Partner::select([
            'partners.user_id',
            'partners.slug',
          
        ])
        ->where('partners.user_id', Auth::user()->id);  
        $partner = $partnersQuery->first();
        return view('partner.booking.index',compact( 'partner','categories' , 'complete_profile', 'completion'));
    }

    //bookingDetails
    public function bookingDetails($id)
    {

        $booking = Booking::where('id', $id)->where('partner_id', Auth::user()->id)->first();

        /*$booking = Booking::with('bookingItems.product')->where('id', $id)->where('partner_id', Auth::user()->id)->first();

        if ($booking && $booking->bookingItems->isNotEmpty()) {
            $products = $booking->bookingItems->map(function ($item) {
                return $item->product;
            });
        }*/

        //dd($booking->bookingItems['product']);

        if (empty($booking)) {
            return back()->withErrors('No booking found!');
        }

        // "Feb 14, 2022 14:30:25"
        $appointment_date_time = $booking->booking_date . ' ' . $booking->booking_start_time;
        $appointment_date_time = date("M d, Y H:i:s", strtotime($appointment_date_time));

        $user_calendar_data = UserGoogleCalendarEvent::where('user_id', Auth::user()->id)->where('booking_id', $booking->id)->first();

        return view('partner.booking.details', compact('booking', 'appointment_date_time', 'user_calendar_data'));
    }

    //assignEmployee
    public function assignEmployee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => ['required'],
            'booking_id' => ['required'],
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        } else {

            $booking = Booking::find($request->booking_id);

            $booking->employee_id = $request->employee_id;

            if ($booking->update()) {
                //send notification to employee
                //############ Start >> send notificaiton to partner  by pusher
                $notify_user = User::find($booking->employee_id);
                $notification_title = __('You are assign for a new booking at') . " " . $booking->booking_date . " " . $booking->booking_start_time;
                $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                //############ End >> send notificaiton to partner  by pusher
                //send notification to customer
                //############ Start >> send notificaiton to partner  by pusher
                $notify_user = User::find($booking->customer_id);
                $notification_title = $booking->employee->name . " " . __('is assigned for your booking.');
                $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                //############ End >> send notificaiton to partner  by pusher

                return response()->json([
                    'success' => true,
                    'message' => __('Employee assign successfully!'),
                ], 200);
            } else {
                return response()->json([
                    'error' => true,
                    'message' => __('Failed!.'),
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
                    $notify_user = User::find($booking->customer_id);
                    $notification_title = __($booking->partner->name) . ' ' . __('changed booking time.');
                    $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                    $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                    //############ End >> send notificaiton to partner  by pusher

                    //1=data, 2= mail type, 3 = booking based on mail templates table,
                    $data = [
                        'admin' => false,
                        'heading' => $notification_title,
                        'message' => __('Your booking time has been changed. Please check your booking details.'),
                        'link' => $details_link,
                        'user' => $notify_user,
                    ];
                    NotificationMailSend::dispatch($data, 'email_notification');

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

                    //##########check partner have any discount or not
                    if (PartnerDiscount::where('user_id', $partner->id)->where('expired_at', '>=', Carbon::now()->toDateTimeString())->exists()) {
                        $partner_discount = PartnerDiscount::where('user_id', $partner->id)->where('expired_at', '>=', Carbon::now()->toDateTimeString())->first();

                        $partner_receveid_percentage = 100 - $partner_discount->comission;
                        $partner_received_amount = ($total_amount * $partner_receveid_percentage) / 100;
                        $admin_received_amount = $total_amount - $partner_received_amount;
                    } else {
                        $partner_receveid_percentage = $partner->PARTNER_RECEIVED_PARCENTAGE > 0 ? $partner->PARTNER_RECEIVED_PARCENTAGE : getOption('PARTNER_RECEIVED_PARCENTAGE');
                        $partner_received_amount = ($total_amount * $partner_receveid_percentage) / 100;
                        $admin_received_amount = $total_amount - $partner_received_amount;
                    }
                    //update booking commission
                    $booking->commission_percentage = (100 - $partner_receveid_percentage);

                    //update admin total earning
                    $admin = Admin::where('role_id', 1)->first();
                    Admin::where('id', $admin->id)->update([
                        'total_earning' => $admin->total_earning + $admin_received_amount,
                    ]);

                    if ($booking->payment_method == 'cash') {
                        // cash payment mean system owner owe 13% from partner
                        // mark transaction as successed
                        Transaction::where('booking_id', $booking->id)->update([
                            'status' => 'succeeded',
                        ]);
                        //update payment_status
                        $booking->payment_status = 'Paid';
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
                        // add by waseem

                        $lexoffice = $this->createInvoiceForLexOffice($booking);
                    }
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
                            [
                                'payment_intent' => $transaction->transaction_id,
                                'amount' => ($refund_amount * 100),
                                'reason' => 'requested_by_customer',
                                'reverse_transfer' => true,
                            ]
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

                    // $payment=$this->lexOfficeApiController->payment_api();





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
    //end method

    //createInvoiceForLexOffice
    public function createInvoiceForLexOffice($booking)
    {


        //booking item
        try {
            $booking_item = $booking->bookingItems;
            $booking_item_array = [];
            foreach ($booking_item as $item) {
                $booking_item_array[] = [
                    'type' => "text",
                    'name' => $item->product->name,
                    'description' => 'Preis: ' . currencyFormat($item->amount)
                ];
            }
            //add fixed item
            $total_provision = ($booking->total_amount * (100 - $booking->partner->PARTNER_RECEIVED_PARCENTAGE)) / 100;
            $totalTaxAmount = ($total_provision * 19) / 100;
            //add 8 days with current day
            // $dueDate = Carbon::now()->addDays(8)->format('d.m.Y');
            $dueDate = Carbon::now()->addDays(8)->format('Y-m-d');
            $dueDate1 = Carbon::now()->addDays(8)->format('Y-m-d\TH:i:s.vP');
            $booking_item_array[] = [
                "id" => null,
                "type" => "custom",
                "name" => "Partner Provision",
                "description" => (100 - $booking->partner->PARTNER_RECEIVED_PARCENTAGE) . "% FineMe Provision.",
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
                'Authorization' => 'Bearer ' . env('LEX_OFFICE_API'),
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
          "voucherDate": "' . Carbon::now()->format("Y-m-d\TH:i:s.000\Z") . '",
          "dueDate":  ' . $dueDate . ',
          "address": {
            "contactId": null,
            "name": "' . $booking->partner->address->name . '",
            "supplement": "",
            "street": "' . $booking->partner->address->street . '",
            "city": "' . $booking->partner->address->city . '",
            "zip": "' . $booking->partner->address->zip . '",
            "countryCode": "DE"
          },
          "lineItems": ' . $lineItems . ',
          "totalPrice": {
            "currency": "EUR",
            "totalNetAmount": ' . $total_provision . ',
            "totalGrossAmount": ' . $total_provision . ',
            "taxRatePercentage": 19,
            "totalTaxAmount": ' . $totalTaxAmount . ',
            "totalDiscountAbsolute": null,
            "totalDiscountPercentage": null
          },
          "taxConditions": {
            "taxType": "net",
            "taxTypeNote": null
          },
          "paymentConditions": {
            "paymentTermLabel": "Bitte zahlen Sie diesen Betrag ohne Abzug bis zum ' . $dueDate . ' unter Angabe der Rechnungsnummer auf das unten angegebene Konto.Bitte beachten Sie, dass bei Zahlungsverzug Mahngebühren erhoben werden.",
            "paymentTermDuration": 8,
            "paymentDiscountConditions": {
              "discountPercentage": 0,
              "discountRange": 0
            }
          },
          "shippingConditions": {
          "shippingDate": "' . $dueDate1 . '",
            "shippingEndDate": null,
            "shippingType": "delivery"
          },
          "title": "Rechnung",
          "introduction": "Unsere Provision stellen wir dir hiermit in Rechnung",
          "remark": "Vielen Dank für die gute Zusammenarbeit"
        }';

            $request = new GuzzleRequest('POST', 'https://api.lexoffice.io/v1/invoices?finalize=true', $headers, $body);
            $res = $client->sendAsync($request)->wait();
            $res = json_decode($res->getBody());
            $booking->lexoffice_invoice_id = $res->id;
            $booking->lexoffice_status = $res->voucherStatus;
            $booking->save();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }


    public function printInvoice($booking_id)
    {
        $booking = Booking::find($booking_id);
        return view('partner.booking.invoice', compact('booking'));
    }


    //Rechnung drucken
    public function printInvoice_old($booking_id)
    {

        // dd($invoice->files->documentFileId);
        if (env('LEX_OFFICE_API')) {
            $LEX_OFFICE_API = env('LEX_OFFICE_API');
        } else {
            $LEX_OFFICE_API = 'UXsHZOE-UKdrvYVERoW7D3eiWaw40X0OXpLrU9rkdkuRKhij';
        }

        $booking = Booking::with('transaction')->where('id', $booking_id)->first();
        //dd($booking);
        //  get pdf file and store in db .
        if ($booking->pdf_file != null) {
            $path   =   $booking->pdf_file;
            return response()->file($path, ['Content-Type' => 'application/pdf']);
            //  return view('pdf.pdf_file', compact( 'path'));
        }
        //        dd($booking);
        if ($booking->lexoffice_invoice_id != null) {

            try {

                //    $client = new Client();
                //     $headers = [
                //     'Authorization' => 'Bearer '.env('LEX_OFFICE_API'),
                //     'Accept' => 'application/json'
                //     ];


                $client = new Client();
                $headers = [
                    'Authorization' => 'Bearer UXsHZOE-UKdrvYVERoW7D3eiWaw40X0OXpLrU9rkdkuRKhij',
                    'Accept' => 'application/json'
                ];
                // Make a GET request to retrieve invoice information
                $request    = new GuzzleRequest('GET', 'https://api.lexoffice.io/v1/invoices/' . $booking->lexoffice_invoice_id, $headers);
                $res        = $client->sendAsync($request)->wait();
                $invoice    = json_decode($res->getBody());

                // $invoice->files->documentFileId
                //  $documentFileId=  '63539df1-f70f-4d7b-907e-3e84b1fd0e93';
                // Check if the invoice has a documentFileId AND voucherStatus STAUTS is open
                if (isset($invoice->files->documentFileId) && $invoice->voucherStatus == 'open') {
                    $headers    =  [
                        'Authorization' => 'Bearer ' . $LEX_OFFICE_API,
                        'Accept' => 'application/pdf'
                    ];

                    // Make a GET request to retrieve the PDF file
                    $request_pdf    =   new GuzzleRequest('GET', 'https://api.lexoffice.io/v1/files/' . $invoice->files->documentFileId, $headers);
                    $res_pdf        =   $client->sendAsync($request_pdf)->wait();
                    // dd($res_pdf->getStatusCode());
                    // Check for HTTP errors
                    if ($res_pdf->getStatusCode() == 200) {

                        $pdf_content    =   $res_pdf->getBody();
                        // $pdf_content = $res_pdf->getBody()->getContents();
                        // Check if the content appears to be a valid PDF (assuming it's not empty)

                        // Define the path where you want to save the PDF file in your public folder
                        $public_folder_path     =   public_path('pdfs'); // Change 'pdfs' to your desired folder name

                        // Create the directory if it doesn't exist
                        if (!file_exists($public_folder_path)) {
                            mkdir($public_folder_path, 0777, true);
                        }

                        // Generate a unique filename for the PDF, or you can use the original filename if available
                        $pdf_filename   =   uniqid('invoice_') . '.pdf'; // You can change the prefix as needed

                        // Save the PDF to the public folder
                        file_put_contents($public_folder_path . '/' . $pdf_filename, $pdf_content);

                        // Store the file path in the database using an Eloquent model
                        $pdf_file           =   'pdfs/' . $pdf_filename;
                        $booking->pdf_file  =   $pdf_file; // Set the path relative to the public folder
                        $booking->save();

                        return response()->file($pdf_file, ['Content-Type' => 'application/pdf']);

                        // return view('pdf.pdf_file', compact($pdf_file));
                        // return view('partner.booking.lexoffice_invoice', compact('booking','invoice'));
                    } else {
                        //  invalid id
                        return redirect()->route('partner.booking-details', ['booking_id' => $booking_id])->with('error', 'invalid invoice id ');
                        return view('partner.booking.invoice', compact('booking'));
                        // Handle HTTP errors from the API response
                        // You may want to log an error or take appropriate action here
                    }
                } else {
                    return redirect()->route('partner.booking-details', ['booking_id' => $booking_id])->with('error', 'Invoice in draft ,can not open pdf file  ');

                    return view('partner.booking.invoice', compact('booking'));
                    //  voucherStatus in draft
                    // Handle the case where the invoice does not have a documentFileId
                    // You may want to log an error or take appropriate action here
                }
            } catch (\Throwable $th) {
                //throw $th;
                return redirect()->route('partner.booking-details', ['booking_id' => $booking_id])->with('error', 'Server error invalid invoice id  ');
                // return view('partner.booking.invoice', compact('booking'));
            }
        } else {
            return redirect()->route('partner.booking-details', ['booking_id' => $booking_id])->with('error', 'Invaid invoice id  ');
            // return view('partner.booking.invoice', compact('booking'));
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
        $review->type = Auth::user()->role_name;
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

    //----------------- Start >> showCreateBookingPage Actions ------------------------------------------------------
    public function showCreateBookingPage()
    {
        $categories = Category::where('user_id', Auth::user()->id)->where('status', 1)->where('parent_id', 0)->orderBy('order_main', 'asc')->get();
        $user = Auth::user();
        $partnerActivePlan = "";
        $current_date = Carbon::now();
        if (isset(Auth::user()->id)) {
            $partnerActivePlan = PlanSubscription::where('user_id', Auth::user()->id)->where('status', 'captured')->where('expiry_time', '>=', $current_date)->orderBy('created_at', 'desc')->first();
        }
        $employees = "";
        $employee_user = "";
        if (isset($partnerActivePlan) && $partnerActivePlan != null) {

            $employees = Employee::with('user_info')
                ->where('partner_id', $user->id)
                ->orderBy('user_id', 'ASC')
                ->get();
        } else {
            // $employees = Employee::with('user_info')
            //     ->where('partner_id', $user->id)
            //     ->orderBy('user_id', 'ASC')
            //     ->first();
            // // dd($employees);

            // if ($employees->user_id) {
            //     $employee_user = User::find($employees->user_id);
            // }
          $employee_user = User::find($user->id);

        }
        //dd($employees);

        /*$employees_new = User::with(['employees' => function($query) use ($user) {
                $query->where('partner_id', $user->id);
                $query->with('user_info');
            }])
            ->whereHas('employees', function($query) use ($user) {
                $query->where('partner_id', $user->id);
            })
            ->get();*/
        //dd($employeesNew);
        $parent_categories = Category::where('user_id', Auth::user()->id)->where('status', 1)->where('parent_id', 0)->orderBy('order_main', 'asc')->get();
        if (count($parent_categories) > 0) {
            $sub_categories = Category::where('user_id', Auth::user()->id)->where('status', 1)->where('parent_id', $parent_categories->first()->id)->orderBy('order_sub', 'asc')->get();
        } else {
            $sub_categories = [];
        }


        if (Auth::check()) {

            if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart_items = Cart::where('user_id', Auth::user()->id)->first()->cart_items;
                $cart_items = json_decode($cart_items);
            } else {
                $cart_items = [];
            }
        } else {
            if (session()->has('partner_user_id')) {
                $partner_user_id = session()->get('partner_user_id');
                $user = User::find($partner_user_id);
            } else {
                return back()->withErrors(__('No Service Provider Found!'));
            }

            //if not login
            if (session()->has('cart_items')) {
                $cart_items = session()->get('cart_items');
                $cart_items = json_decode($cart_items);
            } else {
                $cart_items = [];
            }
        }

        if (!empty($cart_items)) {
            //update the cart items for skipping same product show multiple time
            $collection_cart_items = collect($cart_items);
            $grouped_items = $collection_cart_items->groupBy('product_id');

            $cart_items = [];
            foreach ($grouped_items as $grouped_item) {

                $cart_items[] = [
                    'product_id' => $grouped_item->first()->product_id,
                    'price' => $grouped_item->first()->price,
                    'name' => $grouped_item->first()->name,
                    'quantity' => $grouped_item->count(),
                    'duration_minutes' => $grouped_item->first()->duration_minutes,
                    'duration_hours' => $grouped_item->first()->duration_hours,
                ];
            }
        }

        return view('partner.manual-booking.create', compact('cart_items', 'categories', 'employees', 'user', 'parent_categories', 'sub_categories', 'partnerActivePlan', 'employee_user'));
    }

    public function getPartnerServicesAjax(Request $request)
    {
        $items = Product::where('user_id', $request->user_id)
            ->where('status', 'active')
            ->when($request->parent_cat_id != 'all', function ($query) use ($request) {
                $query->where('parent_cat_id', $request->parent_cat_id);
            })
            ->when($request->category_id != 'all', function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->name != '', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->paginate($request->per_page);

        if (Auth::user()) {
            if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart = Cart::where('user_id', Auth::user()->id)->first();
                $cart_items = json_decode($cart->cart_items);
                $partner_user_id = $cart->partner_id;

                $cart_item_ids = [];
                if (count($cart_items) > 0) {
                    foreach ($cart_items as $cart_item) {
                        $cart_item_ids[] = $cart_item->product_id;
                    }
                }
            } else {
                $cart_item_ids = [];
            }
        } else { //if not login
            if (session()->has('cart_items')) {
                $partner_user_id = session()->get('partner_user_id');
                $cart_items = session()->get('cart_items');
                $cart_items = json_decode($cart_items);

                $cart_item_ids = [];
                if (count($cart_items) > 0) {
                    foreach ($cart_items as $cart_item) {
                        $cart_item_ids[] = $cart_item->product_id;
                    }
                }
            } else {
                $cart_item_ids = [];
            }
        }

        $view = view('partner.manual-booking.items', [
            'items' => $items,
            'cart_item_ids' => $cart_item_ids,
        ])->render();

        return response([
            'html' => $view,
            'total' => $items->total(),
            'total_page' => $items->lastPage(),
        ]);
    }

    //CreatePosBooking
    public function CreatePosBooking(Request $request)
    {
        $request->validate([
            'booking_start_time' => 'required'
        ]);
        //create booking
        $cart = Cart::where('user_id', Auth::user()->id)->first();
        if ($cart == null) {
            return redirect()->back()->with('error', __("Please Add Service In Your Cart!"));
        }
        //        dd('pass validation');
        $cart_items = json_decode($cart->cart_items);

        $partner_user = Auth::user();

        $collection_cart_items = collect($cart_items);
        //total price
        $total_original_price = $total_amount = $collection_cart_items->sum('price');
        $duration_hours = $collection_cart_items->sum('duration_hours');
        $duration_minutes = $collection_cart_items->sum('duration_minutes');
        // hours to minute convert
        $booking_duration = ($duration_hours * 60) + $duration_minutes; //minutes

        $minutes_to_add = $booking_duration;
        $booking_end_time = new \DateTime($request->booking_start_time);
        $booking_end_time->add(new \DateInterval('PT' . $minutes_to_add . 'M'));

        $booking = new Booking();
        $booking->customer_id = Auth::user()->id; // partner is now booking customer
        $booking->partner_id = Auth::user()->id;
        $booking->employee_id = $request->employee_id;
        $booking->booking_date = date('Y-m-d', strtotime($request->booking_date));
        $booking->booking_start_time = $request->booking_start_time;
        $booking->booking_end_time = $booking_end_time->format('H:i:s');
        $booking->booking_duration = $booking_duration;
        $booking->payment_method = 'cash';
        $booking->insurance = isset($request->insurance) ? $request->insurance : '';
        $booking->reason_for_visit = isset($request->reason_for_visit) ? $request->reason_for_visit : '';
        $booking->customer_name = isset($request->customer_name) ? $request->customer_name : '';
        $booking->customer_email = isset($request->customer_email) ? $request->customer_email : '';
        $booking->original_amount = $total_original_price;

        $discount_amount = isset($request->discount) ? $request->discount : 0; //set default 0
        //credit calculation

        //check vat
        if (getOption('BOOKING_VAT_PERCENTAGE') > 0) {
            $total_amount = $total_amount + ($total_amount * getOption('BOOKING_VAT_PERCENTAGE') / 100);
            $booking->vat = $total_amount * getOption('BOOKING_VAT_PERCENTAGE') / 100;
        }

        $booking->total_amount = $total_amount;
        $booking->note = isset($request->note) ? $request->note : '';
        $booking->type = 'Offline'; // offline mean pos order
        $booking->status = 'accepted';
        $booking->created_at = Carbon::now();
        $booking->save();

        //create booking item
        foreach ($collection_cart_items as $cart_item) {
            $booking_item = new BookingItem();
            $booking_item->booking_id = $booking->id;
            $booking_item->product_id = $cart_item->product_id;
            $booking_item->quantity = 1;
            $booking_item->unit_price = $cart_item->price;
            $booking_item->amount = $cart_item->price;
            $booking_item->created_at = Carbon::now();
            $booking_item->save();
        }

        //create transaction
        $transaction = new Transaction();
        $transaction->transaction_id = transactionIdGenerate();
        $transaction->booking_id = $booking->id;
        $transaction->customer_id = Auth::user()->id;
        $transaction->payment_method = 'cash';
        $transaction->amount = $booking->total_amount;
        $transaction->status = 'pending';
        $transaction->created_at = Carbon::now();
        $transaction->save();

        //remove session and cart
        Cart::where('user_id', Auth::user()->id)->delete();

        if (session()->has('cart_items')) {
            session()->forget('cart_items');
        }
        if (session()->has('partner_user_id')) {
            session()->forget('partner_user_id');
        }
        if (session()->has('coupon')) {
            session()->forget('coupon');
        }

        if ($request->customer_email) {
            $customer = User::where('email', $request->customer_email)->first();
            if ($customer) {
                /*

                //  send sms using twillio
                if(isset($customer->mobile)){
                    $to = $customer->mobile;
                    // Check if $to does not start with '+'
                    if(substr($to, 0, 1) !== '+') {
                        // Add '+' at the start
                        $to = '+' . $to;
                    }
                    $booking_date = $booking->booking_date;
                    $body_msg = @lang("Dear $customer->name your appointment is fixed on $booking_date with FineMe Partner.");
                    try {
                        $this->sendSms($to,$body_msg);
                    }catch(\Exception $e){

                    }

                }
                */

                try {
                    NotificationMailSend::dispatch($customer, 'partner_creates_booking_behalf_of_customer');
                } catch (\Exception $e) {
                }
            } else {
                $customer = [
                    'email' => $request->customer_email,
                    'name' => $request->customer_name
                ];
                //dd($customer);
                //                NotificationMailSend::dispatch((object)$customer, 'partner_new_booking_request');
                try {
                    NotificationMailSend::dispatch((object)$customer, 'partner_creates_booking_behalf_of_customer');
                } catch (\Exception $e) {
                }
            }
        }

        // success return
        return redirect('partner/booking/' . $booking->id)->with('success', __("Your appoinment booked successfully!"));
    }

    public function google_calendar_booking(Request $request)
    {
        try {
            session_start();
            Session::put('google_calendar_redirect_url', 'partner/google-calendar-booking?booking_id=' . $request->booking_id);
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
                    $user_calendar_event->user_id = $booking->partner_id;
                    $user_calendar_event->booking_id = $booking->id;
                    $user_calendar_event->event_id = $eventId;
                    $user_calendar_event->save();
                    return redirect()->route('partner.booking-details', ['booking_id' => $request->booking_id])->with('success', 'Event Created on google calendar successfully');
                } else {
                    // Event creation failed
                    return redirect()->route('partner.booking-details', ['booking_id' => $request->booking_id])->with('error', 'Server error Something is wrong');
                }
            } else {
                return redirect()->route('oauthCallback');
            }
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->route('partner.booking-details', ['booking_id' => $request->booking_id])->with('error', 'Server error Something is wrong');
            // return view('partner.booking.invoice', compact('booking'));
        }
    }

    public function save_extra_km(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'partner_distance_km' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 200);
        } else {
            $booking = Booking::where('id', $request->booking_id)->first();
            if ($booking) {
                $booking->partner_distance_km = $request->partner_distance_km;
                $booking->save();
                return response()->json([
                    'success' => true,
                    'message' => __('Km Save Siccessfully!'),
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => __('Record Not Found!'),
                ], 200);
            }
        }
    }
}
