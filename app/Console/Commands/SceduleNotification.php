<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\VerificationToken;
use App\Models\PartnerDiscount;
use Carbon\Carbon;
use App\Events\NotificationMailSend;
use App\Models\Address;
use App\Models\Admin;
use App\Models\AdminOwe;
use App\Models\AdminPermission;
use App\Models\Benifit;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Coupon;
use App\Models\EmailTemplate;
use App\Models\Employee;
use App\Models\FAQ;
use App\Models\Language;
use App\Models\Level;
use App\Models\LevelInfo;
use App\Models\Newsletter;
use App\Models\Notification;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PartnerCategory;
use App\Models\PaymentMethod;
use App\Models\Permission;
use App\Models\PortfolioImage;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\RescheduleBooking;
use App\Models\Review;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\PublicHoliday;
use App\Models\ServiceType;
use App\Models\Setting;
use App\Models\Status;
use App\Models\ThemeManagement;
use App\Models\UserTransaction;
use App\Models\Withdrawal;
use App\Models\WithdrawalMethod;

class SceduleNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedule:notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Schedule Notification';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // \Log::info('Schedule Notification');
        //send notification to partner who is not verified after 1 hour
        $users = User::where('email_verified_at',null)->where('isResendVerification',0)->where('created_at', '<', Carbon::now()->subHours(2)->toDateTimeString())->get();
        //send notification email
        foreach($users as $user){
            $data = [
                'admin' => false,
                'user' => $user,
                'heading' => __('Please verify you email address.'),
                'message' => __('You forget to verify your email address. Please verify your email address to get full access of our services.'),
                'link' => url('partner/dashboard'),
            ];
            VerificationToken::where('user_id', $user->id)->delete();
            //send verification mail
            $verification_token = bin2hex(random_bytes(20));
            $ver_token = new VerificationToken();
            $ver_token->user_id = $user->id;
            $ver_token->token = $verification_token;
            $ver_token->type = 'email';
            $ver_token->created_at = Carbon::now();
            $ver_token->save();

            User::where('id',$user->id)->update(['isResendVerification'=>1]);
        }

        // 48 hours later notification send to part with discount offer
        $users = User::where('role_name','partner')->where('is_verified_partner',0)->where('created_at', '<', Carbon::now()->subHours(48)->toDateTimeString())->get();
        //create a discount offer for them
        foreach($users as $user){
            //check if after 30 days don't accept the discount
           if(PartnerDiscount::where('user_id',$user->id)->exists()){//if exists
                $discount = PartnerDiscount::where('user_id',$user->id)->first();
                //check if 1 month expired then send again with 15 days more offer
                if($discount->expired_at < Carbon::now()->toDateTimeString()){
                    $discount->delete();

                    $discount = new PartnerDiscount();
                    $discount->user_id = $user->id;
                    $discount->comission = 0;
                    $discount->expired_at = Carbon::now()->addDays(40)->toDateTimeString();
                    $discount->save();

                    //send notification email
                    $data = [
                        'admin' => false,
                        'user' => $user,
                        'heading' => __('Du hast ein Rabattangebot.'),
                        'message' => __('Du erhältst ein Rabattangebot für 40 Tage. Bitte vervollständige dein Profil, um 40 Tage lang die Vermittlungsprovision zu sparen.'),
                        'link' => url('partner/account-verification'),
                    ];
                    try{
                        //send email notification
                        NotificationMailSend::dispatch($data,'email_notification',$user);
                    }catch(\Exception $e){
                        // Note : If send email have issue than it will ignore automatically.
                    }
                }
           }else{ //this is for new
                $discount = new PartnerDiscount();
                $discount->user_id = $user->id;
                $discount->comission = 0;
                $discount->expired_at = Carbon::now()->addDays(30)->toDateTimeString();
                $discount->save();

                //send notification email
                $data = [
                    'admin' => false,
                    'user' => $user,
                    'heading' => __('Du hast ein Rabattangebot.'),
                    'message' => __('Du erhältst ein Rabattangebot für 30 Tage. Bitte vervollständige dein Profil, um 30 Tage lang die Vermittlungsprovision zu sparen.'),
                    'link' => url('partner/account-verification'),
                ];

                try{
                    //send email notification
                    NotificationMailSend::dispatch($data,'email_notification',$user);
                }catch(\Exception $e){
                    // Note : If send email have issue than it will ignore automatically.
                }

                //send firebase notification

           }
        }

        ///delete parmanently data which data is older than 3 days ago
        $users = User::whereDate('deleted_at','<=' , Carbon::today()->subDays(1))->withTrashed()->get();

        // try {
            foreach($users as $user) {
                if($user->address_id){
                    Address::where('id',$user->address_id)->forceDelete();
                }
                if($user->role_name == 'customer'){
                    $bookings = Booking::where('customer_id',$user->id)->get();
                    foreach($bookings as $booking){
                        BookingItem::where('booking_id',$booking->id)->forceDelete();
                        Transaction::where('booking_id',$booking->id)->forceDelete();
                        $booking->forceDelete();
                    }
                    Transaction::where('customer_id',$user->id)->forceDelete();

                }else{
                    $bookings = Booking::where('partner_id',$user->id)->get();
                    foreach($bookings as $booking){
                        BookingItem::where('booking_id',$booking->id)->forceDelete();
                        Transaction::where('booking_id',$booking->id)->forceDelete();
                        $booking->forceDelete();
                    }
                }


                Cart::where('user_id',$user->id)->forceDelete();
                RescheduleBooking::where('user_id',$user->id)->forceDelete();
                LevelInfo::where('user_id',$user->id)->forceDelete();
                Review::where('user_id',$user->id)->forceDelete();
                UserTransaction::where('user_id',$user->id)->forceDelete();
                Withdrawal::where('user_id',$user->id)->forceDelete();


                if($user->avatar != '')
                {
                    $photo_path = base_path().'/public/'.$user->avatar;
                   //remove domain because of api added domain with path
                   $photo_path = str_replace(url('/'), '', $photo_path);
                    if (file_exists($photo_path)){
                        try {
                            unlink($photo_path);
                        } catch (\Throwable $th) {
                            //throw $th;
                        }
                    }
                }

                if($user->role_name == "partner"){
                    Employee::where('partner_id',$user->id)->forceDelete();
                    Partner::where('user_id',$user->id)->forceDelete();
                    $images = PortfolioImage::where('user_id',$user->id)->withTrashed()->get();
                    foreach($images as $image){
                        //unlink old file
                        $photo_path = base_path().'/public/'.$image->image;
                        //remove domain from url
                        $photo_path = str_replace(url('/'), '', $photo_path); // have to remove domain because for api the image path is a link
                        if (file_exists($photo_path)){
                           try {
                            //code...
                             unlink($photo_path);
                           } catch (\Throwable $th) {
                            //throw $th;
                           }
                        }
                    }
                    PortfolioImage::where('user_id',$user->id)->forceDelete();
                    Product::where('user_id',$user->id)->forceDelete();
                    Schedule::where('user_id',$user->id)->forceDelete();
                }

                $user->forceDelete();

                $data = [
                    'admin' => false,
                    'heading' => __('Dein Konto ist dauerhaft gelöscht.'),
                    'message' => __('Aufgrund deiner Anfrage zur Kontolöschung haben wir die Löschung veranlasst. Deine kompletten Daten wurden aus unserem System gelöscht.  Wenn du mit uns gerne fortfahren möchtest, erstelle bitte erneut ein neues Konto.'),
                    'link' => url('/privacy-policy'),
                    'user' => $user,
                ];
                try{
                    NotificationMailSend::dispatch($data, 'email_notification');
                }catch(\Exception $e){
                    // Note : If send email have issue than it will ignore automatically.
                }
            }
        // } catch (\Throwable $th) {
        //     throw $th;
        // }


        //end

        //update public holidays
        // if(Carbon::now()->format('d-m') == '01-01'){
        //     //fetch holidays from this api https://openholidaysapi.org/PublicHolidays?countryIsoCode=DE&languageIsoCode=EN&validFrom=2023-01-01&validTo=2023-12-31
        //     $holidays = json_decode(file_get_contents('https://openholidaysapi.org/PublicHolidays?countryIsoCode=DE&languageIsoCode=EN&validFrom=2023-01-01&validTo=2023-12-31'));
        //     PublicHoliday::truncate();
        //     foreach($holidays as $holiday){
        //         $publicHoliday = new PublicHoliday();
        //         $publicHoliday->name = $holiday->name[0]->text;
        //         $publicHoliday->date = $holiday->startDate;
        //         $publicHoliday->save();
        //     }
        // }

    }
}
