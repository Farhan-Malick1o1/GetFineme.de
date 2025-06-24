<?php

namespace App\Jobs\StripeWebhooks;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Spatie\WebhookClient\Models\WebhookCall;

class HandleAccountUpdated implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /** @var \Spatie\WebhookClient\Models\WebhookCall */
    public $webhookCall;

    public function __construct(WebhookCall $webhookCall)
    {
        $this->webhookCall = $webhookCall;
    }

    public function handle()
    {
        \Log::info(json_encode($this->webhookCall->payload));
        if($this->webhookCall->payload['type'] == 'account.updated'){
            //update user table
            $user = \App\Models\User::where('stripe_connect_id', $this->webhookCall->payload['account'])->first();
            if($user){
                $user->stripe_connect_status = $this->webhookCall->payload['data']['object']['charges_enabled'];
                $user->save();
            }
        }
    }
}
