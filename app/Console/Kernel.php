<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{

    protected $commands = [
        Commands\dailyMakeBookingNotification::class,
        Commands\SendEmailToUnVerifiedPartners::class,
        Commands\SendEmail_SMS_BeforeBookingStart::class,
        Commands\AutoSubscriptionsPayments::class,
    ];
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('schedule:notification')->everyMinute();
        $schedule->command('booking:reminder')->everyMinute();
        $schedule->command('make:booking')->daily();
        $schedule->command('sendEmail:UnverifiedPartners')->daily();
        $schedule->command('auto:subscription')->dailyAt('00:00');

        //$schedule->command('command:EmailtoUncompletePartner')->weekly();
        // $schedule->command('command:EmailtoUncompletePartner')->everyMinute();

    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
