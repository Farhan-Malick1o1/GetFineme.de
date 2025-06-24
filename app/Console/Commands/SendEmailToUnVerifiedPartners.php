<?php

namespace App\Console\Commands;

use App\Models\Partner;
use App\Models\PlanSubscription;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Events\NotificationMailSend;
use App\Models\User;
use Illuminate\Support\Facades\Log;
class SendEmailToUnVerifiedPartners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sendEmail:UnverifiedPartners';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Email to New Partners, That they can complete their profile';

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
        \Log::info('Send email to un-verified partners');
        // Calculate the date range
        $endDate = Carbon::now()->subDays(1); // 1 day ago
        $startDate = Carbon::now()->subDays(2); // 2 days ago

        $users = User::with(['partner_info' => function ($query) {
                    $query->select('completed_step');
                }])
                ->select('id', 'name', 'email', 'created_at')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();

        /*$users = User::with('partner_info')
            ->where('role_name', 'partner')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();*/

        /*$users = Partner::with(['user' => function ($query) {
                    $query->where('role_name', 'partner');
                    $query->select('name', 'email');
                }])
                ->select('completed_step')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();*/

            //print_r($users);
        if(isset($users) && $users != null)
        {
            //\Logger::info($users);
            foreach($users as $user)
            {
                //dd($user);
                if ((isset($user->partner_info->completed_step) && $user->partner_info->completed_step < 9 ) || $user->partner_info->completed_step == null || !isset($user->partner_info->completed_step)) {

                    \Log::info("Email: $user->email");

                    $userdata = [
                        'name' => $user->name,
                         'email' => $user->email
                    ];

                    $data = [
                        'admin' => false,
                        'user' => (object)$userdata,
                        'heading' => __('Erinnerung: Dein FineMe-Profil ist noch nicht vollständig'),
                        'message' => __('wir möchten, dass dein FineMe-Profil glänzt! Es fehlen noch einige Details – vervollständige sie einfach über unsere Plattform oder kontaktiere unseren WhatsApp-Support unter der Nummer 0159-06705359, um maximale Sichtbarkeit und mehr Aufträge zu erhalten. Unser Team steht bereit, um dir schnell und unkompliziert zu helfen. Nutze die Chance, von Kunden besser gefunden zu werden. Bei Fragen sind wir nur eine Nachricht entfernt.'),
                        'image_url' => asset('frontend/images/email_template_picture.jpeg'),
                        'link' => url('partner/dashboard'),
                    ];

                    try{

                        NotificationMailSend::dispatch($data,'partner_incomplete_profile',$user);

                    }catch(\Exception $e){

                        echo " Email Exception 12 : " . $e->getMessage() . " Line No : ". $e->getLine();
                        // Note : If send email have issue than it will ignore automatically.
                    }
                }
            }
        }

        /*\Log::info(' Disabled Inactive Plans Cron JOB Starts');

        $usersPlans = User::where('status',1)->where('role_name',"partner")->get();
        if(isset($usersPlans) && $usersPlans != null){
            foreach($usersPlans as $user)
            {
                $activePlans    =   PlanSubscription::where('user_id',$user->id)->where('status','captured')->get();
                foreach($activePlans as $plan){
                    $currentTime =  Carbon::now();
                    if(isset($plan->expiry_time) && $plan->expiry_time < $currentTime){
                        //\Log::info(' Update Package Plan Status to Expired User id : '. $plan->user_id);
                        $updateStatus = PlanSubscription::where('id',$plan->id)->update(["status" => "expired"]);
                    }
                }
            }
        }*/
    }

}
