<?php

namespace App\Console\Commands;

use App\Models\PlanSubscription;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Events\NotificationMailSend;
use App\Models\User;

class EmailtoIncompletePartner extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:EmailtoIncompletePartner';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email to those partner whoes have incomplete profile ';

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
        \Log::info(' email');
        $endDate = Carbon::now()->subDays(1); // 1 day ago
        $startDate = Carbon::now()->subDays(2); // 2 days ago

        $users = User::with('partner_info')
            ->where('role_name', 'partner')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        //$users = User::with('partner_info')->where('role_name','partner')->get();
        //send notification email
        foreach($users as $user)
        {
            /*if (!$user->partner_info) {

                $data = [
                    'admin' => false,
                    'user' => $user,
                    'heading' => __('Please Complete  your profile .'),
                    'message' => __('still you dont have complete your profile detail click bellow lick to complete your profile detail.'),
                    'link' => url('partner/dashboard'),
                ];
                NotificationMailSend::dispatch($data,'email_notification',$user);

            } else {*/
                if ($user->partner_info->completed_step !=9) {
                    $data = [
                        'admin' => false,
                        'user' => $user,
                        'heading' => __('Please Complete  your profile .'),
                        'message' => __('still you dont have complete your profile detail click bellow lick to complete your profile detail.'),
                        'link' => url('partner/dashboard'),
                    ];
                    try {
                        NotificationMailSend::dispatch($data, 'email_notification', $user);
                    }catch(\Exception $e){
                    // Note : If send email have issue than it will ignore automatically.
                    }
                }
            //}

        }

    }
}
