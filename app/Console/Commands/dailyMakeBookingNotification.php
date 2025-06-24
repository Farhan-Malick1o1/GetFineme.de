<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\User;
use App\Notifications\UserNotification;
class dailyMakeBookingNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:booking';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Machen Sie eine neue Buchung';
    //protected $description = 'Make New Booking';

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
        $users = User::where('role_name','customer')->where('status',1)->get();
        //$users = User::where('role_name','customer')->where('email','Saeedahmed2023@gmail.com')->get();
        //$users = User::where('role_name','customer')->where('email','mudassar.mscit@gmail.com')->get();
        //dd($users);
        foreach($users as $user) {

            if($user->fcm_token_mobile && $user->fcm_token_mobile != null){

                if(isset($user->name))
                    $customerName = $user->name;
                else if(isset($user->username))
                    $customerName = $user->username;
                else
                    $customerName = "Kunde";
                    //$customerName = "customer";

                //############ Start >> send firebase notification to customer
                //$message =  "Dear $customerName, FineMe welcomes you, Please have a look in our partners services and reserved for your desired partners services thank you.";
                $message =  "Sehr geehrter $customerName, FineMe heißt Sie herzlich willkommen. Bitte werfen Sie einen Blick in die Dienstleistungen unserer Partner und reservieren Sie die Dienstleistungen Ihrer gewünschten Partner. Vielen Dank.";
                $data = [
                    'admin' => false,
                    //'heading' => __('FineMe Make New Booking'),
                    'heading' => __('FineMe Neue Buchung vornehmen'),
                    'message' => __($message),
                    //'link' => url('/booking'),
                    'user' => $user,
                ];
                //$notification_title = __('FineMe Make New Booking');
                $notification_title = __('FineMe Neue Buchung vornehmen');
                $details_link = "";
                $notify = $user->notify(new UserNotification($user, $data, $notification_title, $details_link));

            }
//            $out = new \Symfony\Component\Console\Output\ConsoleOutput();
//            $out->writeln("Hello from Terminal, Cron Job Completed success fully.");

        }
        //return 0;
    }
}
