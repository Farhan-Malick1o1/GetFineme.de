<?php

namespace App\Listeners;

use App\Events\SendVerificationMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\User;
use App\Models\Setting;
use App\Mail\MasterMail;

class SendVerificationMailListener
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
     * @param  \App\Events\SendVerificationMail  $event
     * @return void
     */
    public function handle(SendVerificationMail $event)
    {
        $verification_token = $event->verification_token;
        $user  = User::find($verification_token->user_id);
        
        $mail_data = array(
            "email_type" => 'verification_mail',
            'from_mail'      => Setting::getOption('from_mail'),
            'from_name'      => Setting::getOption('from_name'),
            "name" => $user->name,
            "to_email" => $user->email,
            "verification_link" => Setting::getOption('app_url').(substr(Setting::getOption('app_url'), -1) == '/' ? '' : '/').'verification/email/'.$verification_token->token,

        );
        $mail_return = MasterMail::masterMail($mail_data);

    }
}
