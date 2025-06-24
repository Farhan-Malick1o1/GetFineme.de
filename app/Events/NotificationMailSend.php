<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationMailSend
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $data;
    public $mail_type;
    public $booking;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($data,$mail_type,$booking = [])
    {
        $this->data = $data;
        // dd($data,$mail_type);
        $this->mail_type = $mail_type ;
        $this->booking = empty($booking) ? [] : $booking ;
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
