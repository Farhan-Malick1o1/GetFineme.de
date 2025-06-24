<?php

namespace App\Http\Controllers\Api\Partner;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CommonController;
use App\Models\Admin;
use App\Models\AdminOwe;
use App\Models\Booking;
use App\Models\Setting;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Partner;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserTransaction;
use App\Notifications\UserNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Yajra\DataTables\Facades\DataTables;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use App\Models\Level;
use App\Models\LevelInfo;
use App\Models\PartnerDiscount;

class PartnerBookingController extends Controller
{
    //allBooking
    public function allPartnerBooking(Request $request, $status)
    {
        if ($status == 'all') {
            $data = Booking::where('partner_id', Auth::user()->id)
                ->with([
                    'customer' => function ($query) {$query->select('id', 'name');},
                    'employee:id,name,email,mobile,avatar',
                    'bookingItems.product:name,id,duration_hours,duration_minutes',
                ])
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 10);
        } else {
            $data = Booking::where('partner_id', Auth::user()->id)->where('status', $status)
                ->with([
                    'customer' => function ($query) {$query->select('id', 'name');},
                    'employee:id,name,email,mobile,avatar',
                    'bookingItems.product:name,id,duration_hours,duration_minutes',
                ])
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 10);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    //bookingDetails
    public function bookingDetails($id)
    {
        $booking = Booking::with([ 'employee:id,name,email,mobile,avatar', 'bookingItems.product:name,id,duration_hours,duration_minutes'])->where('id', $id)->where('partner_id', Auth::user()->id)->first();
        if (empty($booking)) {
            return response()->json([
                'success' => false,
                'message' => __('Booking not found!'),
            ], 404);
        }
        $booking->payment_status = __($booking->payment_status);
        $booking->payment_method = __($booking->payment_method);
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
        $customer = User::find($booking->customer_id);
        $booking->customer = [
            'id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'mobile' => $customer->mobile,
            'avatar' => $customer->avatar,
            'address' => $customer->address,
        ];

        // <a href="'.url('/admin/booking/booking-details/'.$row->id).

        return response()->json([
            'success' => true,
            'booking' => $booking,
            'customer_review' => $customer_review,
            'partner_review' => $partner_review,
            'appointment_date_time' => $appointment_date_time,
            'invoice_link'=>  url('/partner/booking/invoice/'.$id)
        ], 200);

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
                //############ Start >> send notificaiton to partner  by firebase
                if($booking->employee_id != 0 || $booking->employee_id != null){
                    $notify_user = User::find($booking->employee_id);
                    $notification_title = __('You are assign for a new booking at') . " " . $booking->booking_date . " " . $booking->booking_start_time;
                    $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                    $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));

                    //############ End >> send notificaiton to partner  by firebase

                    //send notification to customer
                    //############ Start >> send notificaiton to partner  by firebase
                    $notify_user = User::find($booking->customer_id);
                    $notification_title = $booking->employee->name . " " . __('is assigned for your booking.');
                    $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                    $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                    //############ End >> send notificaiton to partner  by firebase
                }


                return response()->json([
                    'success' => true,
                    'message' => __('Employee assign successfully!'),
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => __('Failed!.'),
                ], 303);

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
            ], 303);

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
                    //############ Start >> send notificaiton to partner  by firebase
                    $notify_user = User::find($booking->customer_id);
                    $notification_title = __($booking->partner->name) . ' ' . __('changed booking time.');
                    $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                    $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                    //############ End >> send notificaiton to partner  by firebase

                    //1=data, 2= mail type, 3 = booking based on mail templates table,
                    NotificationMailSend::dispatch($notify_user, 'booking_status_changed', $booking);

                    return response()->json([
                        'success' => true,
                        'message' => __('Booking Schedule Updated Successfully!'),
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => __('Failed!.'),
                    ], 303);

                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => __('You can not change the status.'),
                ], 303);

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
                    if(PartnerDiscount::where('user_id',$partner->id)->where('expired_at','>=',Carbon::now()->toDateTimeString())->exists())
                    {
                        $partner_discount = PartnerDiscount::where('user_id',$partner->id)->where('expired_at','>=',Carbon::now()->toDateTimeString())->first();

                        $partner_receveid_percentage = 100 - $partner_discount->comission;
                        $partner_received_amount = ($total_amount * $partner_receveid_percentage) / 100;
                        $admin_received_amount = $total_amount - $partner_received_amount;
                    }else{
                        $partner_receveid_percentage = $partner->PARTNER_RECEIVED_PARCENTAGE > 0 ? $partner->PARTNER_RECEIVED_PARCENTAGE : getOption('PARTNER_RECEIVED_PARCENTAGE');
                        $partner_received_amount = ($total_amount * $partner_receveid_percentage) / 100;
                        $admin_received_amount = $total_amount - $partner_received_amount;
                    }
                    //update booking commission
                    $booking->commission_percentage = (100- $partner_receveid_percentage);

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
                    if($booking->status == "pending"){
                        $notification_title = __("Your booking is in progress");
                    }else{
                        $notification_title = __('Your booking is') . ' ' . __($booking->status);
                    }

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



    //Rechnung drucken
    public function printInvoice($booking_id)
    {

        $booking = Booking::where('id',$booking_id)->first();
        //  get pdf file and store in db .
        if($booking->pdf_file != null){
            $path=$booking->pdf_file;
             return response()->json([
                'error' => true,
                'message' => 'pdf file path ',
                'data'=>['path'=> $path]
            ], 200);
            // return response()->file($path, ['Content-Type' => 'application/pdf']);

        }

        if($booking->lexoffice_invoice_id != null){

            try {

                //    $client = new Client();

                //     $headers = [
                //     'Authorization' => 'Bearer '.env('LEX_OFFICE_API'),
                //     'Accept' => 'application/json'
                //     ];

                // $request = new GuzzleRequest('GET', 'https://api.lexoffice.io/v1/invoices/'.$booking->lexoffice_invoice_id, $headers);
                // $res = $client->sendAsync($request)->wait();
                // $invoice = json_decode($res->getBody());



             $client = new Client();

            $headers = [
                'Authorization' => 'Bearer ' .$LEX_OFFICE_API,
                'Accept' => 'application/json'
            ];
            // Make a GET request to retrieve invoice information
            $request = new GuzzleRequest('GET', 'https://api.lexoffice.io/v1/invoices/' . $booking->lexoffice_invoice_id, $headers);
            $res = $client->sendAsync($request)->wait();
            $invoice = json_decode($res->getBody());

            // $invoice->files->documentFileId
            //  $documentFileId=  '63539df1-f70f-4d7b-907e-3e84b1fd0e93';
            // Check if the invoice has a documentFileId AND voucherStatus STAUTS is open
            if (isset($invoice->files->documentFileId) && $invoice->voucherStatus=='open') {
                  $headers = [
                        'Authorization' => 'Bearer ' . $LEX_OFFICE_API,
                        'Accept' => 'application/pdf'
                    ];

                // Make a GET request to retrieve the PDF file
                $request_pdf = new GuzzleRequest('GET', 'https://api.lexoffice.io/v1/files/' . $invoice->files->documentFileId, $headers);
                $res_pdf = $client->sendAsync($request_pdf)->wait();
                    // dd($res_pdf->getStatusCode());
                // Check for HTTP errors
                if ($res_pdf->getStatusCode() == 200) {
                    $pdf_content = $res_pdf->getBody();
                    // $pdf_content = $res_pdf->getBody()->getContents();
                    // Check if the content appears to be a valid PDF (assuming it's not empty)

                    // Define the path where you want to save the PDF file in your public folder
                    $public_folder_path = public_path('pdfs'); // Change 'pdfs' to your desired folder name

                    // Create the directory if it doesn't exist
                    if (!file_exists($public_folder_path)) {
                        mkdir($public_folder_path, 0777, true);
                    }

                    // Generate a unique filename for the PDF, or you can use the original filename if available
                    $pdf_filename = uniqid('invoice_') . '.pdf'; // You can change the prefix as needed

                    // Save the PDF to the public folder
                    file_put_contents($public_folder_path . '/' . $pdf_filename, $pdf_content);

                    // Store the file path in the database using an Eloquent model
                    $pdf_file='pdfs/' . $pdf_filename;
                    $booking->pdf_file =  $pdf_file; // Set the path relative to the public folder
                    $booking->save();
                       return response()->json([
                            'error' => true,
                            'message' => 'pdf file path ',
                            'data'=>['path'=> $pdf_file]
                        ], 200);
                       return response()->file($pdf_file, ['Content-Type' => 'application/pdf']);

                } else {
                    //  invalid id
                      return response()->json([
                        'error' => true,
                        'message' => 'invalid invoice id   ',
                        ], 422);

                    // Handle HTTP errors from the API response
                    // You may want to log an error or take appropriate action here
                }

                } else {
                    return response()->json([
                    'error' => true,
                        'message' => 'Invoice in draft ,can not open pdf file   ',
                        ], 422);

                    //  voucherStatus in draft
                    // Handle the case where the invoice does not have a documentFileId
                    // You may want to log an error or take appropriate action here
                }




            } catch (\Throwable $th) {
                //throw $th;
                return response()->json([
                    'error' => true,
                    'message' => 'Server error invalid invoice id  ',
                ], 422);

            }


        }else{
            return response()->json([
                'error' => true,
                'message' => 'lexoffice id not found ',
            ], 422);
            return redirect()->route('partner.booking-details',['booking_id' => $booking_id])->with('error','Invaid invoice id  ');

        }

        // return response()->json([
        //     'success' => true,
        //     'booking' => $booking,
        // ], 200);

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
            return response()->json([
                'success' => false,
                'message' => 'You already left a review for this booking',
            ], 200);
        }
        $booking = Booking::find($request->booking_id);
        $review = new Review();
        $review->booking_id = $request->booking_id;
        $review->user_id = Auth::user()->id;
        $review->partner_id = $booking->partner_id;
        $review->star = $request->star;
        $review->type = Auth::user()->role_name;
        $review->feedback = $request->feedback;

        //############ Start >> send notificaiton to customer  by firebase
        $notify_user = User::find($booking->customer_id);
        $notification_title =  $booking->partner->name . ' ' . __('left a') . ' ' . $request->star . ' ' . __('star review') . '';
        $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
        $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
        //############ End >> send notificaiton to customer  by firebase

        if ($review->save()) {
            return response()->json([
                'success' => true,
                'message' => __('Review sent successfully!'),
            ], 200);

        }
    }

    //CreatePosBooking
    public function CreatePosBooking(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'employee_id' => 'required',
            'booking_date' => 'required',
            'booking_start_time' => 'required',
            'customer_name' => 'required',
            'customer_email' => 'required',
            'mobile' => 'required',
            'payment_method' => 'required',
        ], [
            'mobile.required' => 'Die Telefonnummer ist erforderlich',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 303);
        }

        if (Auth::check()) {

            if (Auth::user()->mobile == "" || Auth::user()->mobile == null) {
                $user = Auth::user();
                $user->mobile = $request->mobile;
                $user->update();
            }

            if (isset($request->address)) {
                $address = new Address();
                $address->name = $request->address;
                $address->country = 'German';
                $address->latitude = $request->latitude;
                $address->longitude = $request->longitude;
                $address->created_at = Carbon::now();

                if (!isset(Auth::user()->address_id)) {
                    $address->save();
                    //update customer address id
                    $customer = Auth::user();
                    $customer->address_id = $address->id;
                    $customer->update();
                } else {
                    $address->update();
                }
            }

            //create booking

            if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart = Cart::where('user_id', Auth::user()->id)->first();
                $cart_items = json_decode($cart->cart_items);
            } else if ($request->cart_items) {
                $cart_items = $request->cart_items;
                if (empty($cart_items)) {
                    return response()->json([
                        'success' => false,
                        'message' => __("Cart is empty!"),
                    ], 400);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => __("Cart is empty!"),
                ], 200);
            }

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

            $discount_amount = 0; //set default 0

            //check coupon
            if (isset($request->coupon) && Coupon::where('code', $request->coupon)->where('status', 1)->exists()) {
                $coupon = Coupon::where('code', $request->coupon)->where('status', 1)->first();
                if ($coupon->expire_date >= Carbon::now()) {
                    $coupon_discount_amount = (($total_amount * $coupon->percentage) / 100);
                    if ($coupon_discount_amount > $coupon->max_discount_amount) {
                        $coupon_discount_amount = $coupon->max_discount_amount;
                    }

                    $total_amount = $total_amount - $coupon_discount_amount;
                    $booking->discount = $coupon_discount_amount + $discount_amount;
                    $booking->coupon_id = $coupon->id;
                }
            }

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
                $cart_item = $cart_item;
                $cart_item = (object) $cart_item;

                $booking_item = new BookingItem();
                $booking_item->booking_id = $booking->id;
                $booking_item->product_id = $cart_item->product_id;
                $booking_item->quantity = $cart_item->quantity;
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
            $transaction->payment_method = $request->payment_method;
            $transaction->amount = $booking->total_amount;
            $transaction->status = 'pending';
            $transaction->created_at = Carbon::now();
            $transaction->save();

            //############ Start >> send notificaiton to partner  by firebase
            $notify_user = User::find($booking->partner_id);
            $notification_title = __('New Booking Appoinmented by') . " " . $booking->customer->name;
            $details_link = url($notify_user->role_name .'/booking/' . $booking->id);
            $partner_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
            //############ End >> send notificaiton to partner  by firebase

            if($request->customer_email) {
                $customer = User::where('email', $request->customer_email)->first();
                if($customer){
//                    NotificationMailSend::dispatch($customer, 'partner_new_booking_request');
                    try{
                        NotificationMailSend::dispatch($customer, 'partner_creates_booking_behalf_of_customer');
                    }catch(\Exception $e){

                    }
                }else{
                    $customerName = "";
                    if($request->customer_name)
                        $customerName = $request->customer_name;

                    $customer = [
                        'email' => $request->customer_email,
                        'name' => $customerName
                    ];
//                    NotificationMailSend::dispatch((object)$customer, 'partner_new_booking_request');
                    try{
                        NotificationMailSend::dispatch((object)$customer, 'partner_creates_booking_behalf_of_customer');
                    }catch(\Exception $e){

                    }
                }
            }


            if ($notify_user = User::find($booking->employee_id)) {
                //############ Start >> send notificaiton to employee  by firebase
                $notification_title = __('New Booking Appoinmented by') . " " . $booking->customer->name ;
                $details_link = url($notify_user->role_name . '/booking/' . $booking->id);
                $notify_user->notify(new UserNotification($notify_user, $booking, $notification_title, $details_link));
                //############ End >> send notificaiton to employee  by firebase
            }

            //send to cash payment
            //remove session and cart
            Cart::where('user_id', Auth::user()->id)->delete();

            if (session()->has('cart_items')) {
                session()->forget('cart_items');
            }
            if (session()->has('coupon')) {
                session()->forget('coupon');
            }

            return response()->json([
                "success" => true,
                'message' => __('Booking created successfully!'),
                'booking_id' => $booking->id,
            ]);

        } else {
            return response()->json([
                "success" => false,
                'message' => '__("Please login before checkout!")',
            ]);
        }

    }


    public function extraKMDistance(Request $request)
    {
        try{

             $validator = Validator::make($request->all(), [
                'partner_distance_km' => 'required',
                'booking_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 303);
            }

            $booking = Booking::with([ 'employee:id,name,email,mobile,avatar', 'bookingItems.product:name,id,duration_hours,duration_minutes'])
                ->where('id', $request->booking_id)
                ->where('partner_id', Auth::user()->id)
                ->first();

            if(isset($booking))
            {
                $partner =  Partner::where('user_id', $booking->partner_id)->first();

                $totalDistanceInKms         =   floatval($request->partner_distance_km);
                $extra_km_free_of_charge    =   floatval($partner->no_extra_charge_km);
                $extraAmountPerKm           =   floatval($partner->extra_amount_per_km);
                $extraAmount                =   0;
                if(isset($totalDistanceInKms) && $totalDistanceInKms > $extra_km_free_of_charge) {
                    if (isset($partner->extra_km_charge_type) && $partner->extra_km_charge_type == "flat_rate") {
                        $extraAmount = $extraAmountPerKm;
                    } else {
                        $extraAmount = $extraAmountPerKm * $request->partner_distance_km;
                    }
                }
                $booking->partner_distance_km       = $request->partner_distance_km;
                $booking->extra_distance_amount     = $extraAmount;
                $booking->total_amount              = $booking->original_amount + $extraAmount;
                $booking->save();

                //############ Start >> send notificaiton to partner  by firebase
                $notify_customer = User::find($booking->customer_id);
                $notification_title = __('Zusätzliche KM und Gebühren kommen hinzu') . " " . $booking->partner->name;
                $details_link = url($notify_customer->role_name .'booking' . $booking->id);
                $notify_customer->notify(new UserNotification($notify_customer, $booking, $notification_title, $details_link));
                //############ End >> send notificaiton to partner  by firebase
                return response()->json([
                    'success' => true,
                    'booking' => $booking,
                ], 200);

            } else {

                 return response()->json([
                        'success' => false,
                        'message' => __('Booking Not Find!.'),
                    ], 303);

            }

        } catch(Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => $ex->getMessage(),
            ], 500);
        }

    }

}
