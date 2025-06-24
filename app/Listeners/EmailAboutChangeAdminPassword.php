<?php

namespace App\Listeners;

use App\Events\AdminPasswordChange;
use App\Mail\AdminPasswordChangeMessage;
use App\Mail\MasterMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class EmailAboutChangeAdminPassword
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(AdminPasswordChange $event)
    {
        Mail::to($event->email)->send(new AdminPasswordChangeMessage());
    }
}
