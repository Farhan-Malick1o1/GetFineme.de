<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Partner;
use DB,Auth,Carbon\Carbon;
use App\Models\Admin;
use App\Models\AdminOwe;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Employee;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\UserTransaction;
use App\Notifications\UserNotification;
use App\Notifications\AdminNotification;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use App\Models\Level;
use App\Models\LevelInfo;
use App\Events\NotificationMailSend;

class CommonController extends Controller
{
    //ajaxImageUpload
    public function ajaxImageUpload(Request $request){
        $user= User::find(Auth::user()->id);
        if($request->name == 'avatar'){ //if upload avatar image
            if($user->avatar != '' && $user->avatar != getOption('default_avatar'))
            {
                if($user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
                    $photo_path = base_path() . '/public/' . $user->avatar;
                    if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                        unlink($photo_path);
                    }
                }
            }

            $folderPath = public_path('uploads/avatar/');
            $image_name = uniqid() . '.png';
            $filepath = 'uploads/avatar/'.$image_name;
            $image_parts = explode(";base64,", $request->image);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            $file = $folderPath . $image_name;

            file_put_contents($file, $image_base64);

            $user->avatar = $filepath;
            $user->update();
            $src =  asset($filepath);
        }
        //end if
        if($request->name == 'cover_photo') { //if upload cover_photo image
            $partner = Partner::where('user_id',Auth::user()->id)->first();

            if($partner->cover_photo != '' && $partner->cover_photo != getOption('default_shop_cover_photo'))
            {
                if($user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
                    $photo_path = base_path() . '/public/' . $partner->cover_photo;
                    if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                        unlink($photo_path);
                    }
                }
            }
            $folderPath = public_path('uploads/cover_photo/');
            $image_name = uniqid() . '.png';
            $filepath = 'uploads/cover_photo/'.$image_name;
            $image_parts = explode(";base64,", $request->image);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            $file = $folderPath . $image_name;

            file_put_contents($file, $image_base64);

            $partner->cover_photo = $filepath;

            $partner->update();

            // add by waseem
            $user->avatar = $filepath;
            $user->update();
            $src =  asset($filepath);
        }//end if



        return response()->json(['success'=>'success','src' => $src]);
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
                    $data = [
                        'admin' => false,
                        'heading' => __('Your Level Changed'),
                        'message' => __('You have reached to level') . ' ' . $check_if_have_level->name,
                        'user' => $user,
                    ];
                    try{
                        NotificationMailSend::dispatch($data, 'email_notification');
                    }catch(\Exception $e){
                        // Note : If send email have issue than it will ignore automatically.
                    }

                    //send notification to admin
                    //############ Start >> send notificaiton to admin  by firebase
                    $admin = Admin::first();
                    $notification_title = __('Customer') . ' ' . $user->name . ' ' . __('has reached to level') . ' ' . $check_if_have_level->name;
                    $details_link = url('admin/levels');
                    $admin->notify(new AdminNotification($admin, $level_info, $notification_title, $details_link));
                    //############ End >> send notificaiton to admin  by firebase

                    //1=data, 2= mail type, 3 = booking based on mail templates table,
                    $data = [
                        'admin' => true,
                        'heading' => __('Customer Level Changed'),
                        'message' => __('Customer') . ' ' . $user->name . ' ' . __('has reached to level') . ' ' . $check_if_have_level->name,
                        'user' => $admin,
                    ];
                    try{
                        NotificationMailSend::dispatch($data, 'email_notification');
                    }catch(\Exception $e){
                        // Note : If send email have issue than it will ignore automatically.
                    }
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
                        //############ Start >> send notificaiton to partner  by pusher
                        $notification_title = __('You have reached to level') . ' ' . $check_if_have_level->name;
                        $details_link = url($user->role_name . '/level');
                        // $user->notify(new UserNotification($user, $level_info, $notification_title, $details_link));
                        //############ End >> send notificaiton to partner  by pusher

                        //1=data, 2= mail type, 3 = booking based on mail templates table,
                        $data = [
                            'admin' => false,
                            'heading' => __('Your Level Changed'),
                            'message' => __('You have reached to level') . ' ' . $check_if_have_level->name,
                            'user' => $user,
                        ];
                        try{
                            NotificationMailSend::dispatch($data, 'email_notification');
                        }catch(\Exception $e){
                            // Note : If send email have issue than it will ignore automatically.
                        }
                        //send notification to admin
                        //############ Start >> send notificaiton to admin  by pusher
                        $admin = Admin::first();
                        $notification_title = __('Partner') . ' ' . $user->name . ' ' . __('has reached to level') . ' ' . $check_if_have_level->name;
                        $details_link = url('admin/levels');

                        $admin->notify(new AdminNotification($admin, $level_info, $notification_title, $details_link));
                        //############ End >> send notificaiton to admin  by pusher

                        //1=data, 2= mail type, 3 = booking based on mail templates table,
                        $data = [
                            'admin' => true,
                            'heading' => __('Partner Level Changed'),
                            'message' => __('Partner') . ' ' . $user->name . ' ' . __('has reached to level') . ' ' . $check_if_have_level->name,
                            'user' => $admin,
                        ];
                        try{
                            NotificationMailSend::dispatch($data, 'email_notification');
                        }catch(\Exception $e){
                            // Note : If send email have issue than it will ignore automatically.
                        }

                    }
            }
        }


    //createInvoiceForLexOffice
    public function createInvoiceForLexOffice($booking)
    {
        // dd(env('LEX_OFFICE_API'));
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
        $dueDate1 = Carbon::now()->addDays(8)->format('Y-m-d\TH:i:s.vP');

        // $now = Carbon::now();
        // $modifiedDate = $now->addDays(8);
        // // Convert to the desired format with UTC timezone
        // $formattedDate = $modifiedDate->format("Y-m-d\TH:i:s.000\Z");
        // $shippingDate = '"' . $formattedDate . '"';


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


//  'Authorization' => 'Bearer XEpvWoe8B5MtdkzKQqdAFjUmrYk',
        if(env('LEX_OFFICE_API')){
            $LEX_OFFICE_API=env('LEX_OFFICE_API');

        }else{
            $LEX_OFFICE_API='UXsHZOE-UKdrvYVERoW7D3eiWaw40X0OXpLrU9rkdkuRKhij';
        }
        $client = new Client();
        $headers = [
          'Authorization' => 'Bearer '.$LEX_OFFICE_API,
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
            "shippingDate": "'.$dueDate1.'",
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
        $booking->save();
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);

        }
    }

    //sessionSet
    public function sessionSet($key){
        session([$key => true]);

        if($key == 'welcome_message_seen'){
            return redirect()->to(url(Auth::user()->role_name . '/schedule-settings'));
        }
    }
}
