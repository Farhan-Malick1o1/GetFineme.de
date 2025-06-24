<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\VerificationToken;

class SendVerificationMail
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $verification_token;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(VerificationToken $verification_token)
    {
        $this->verification_token = $verification_token ;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return [];// no need broadcast now
    }
}
