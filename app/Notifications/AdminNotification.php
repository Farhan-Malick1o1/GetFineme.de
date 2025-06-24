<?php
namespace App\Notifications;

use App\Models\Admin;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;use Illuminate\Notifications\Messages\BroadcastMessage;use Illuminate\Notifications\Notification;
use Kutia\Larafirebase\Messages\FirebaseMessage;

class AdminNotification extends Notification implements ShouldBroadcast
{
    use Queueable;
    protected $user;
    protected $booking;
    protected $title;
    protected $details_link;
    protected $fcmTokens;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Admin $user, $booking, $title, $details_link)
    {
        $this->user = $user;
        $this->booking = $booking;
        $this->title = $title;
        $this->details_link = $details_link;
        $this->fcmTokens = $user->fcm_token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database', 'firebase'];
    }

    public function toFirebase($notifiable)
    {
        $deviceTokens = [$this->fcmTokens];
        // return Larafirebase::fromArray(['title' => 'Test Title', 'body' => 'Test body'])->sendNotification($deviceTokens);

        return (new FirebaseMessage)
            ->withTitle(__('Fineme Notification'))
            ->withBody($this->title)
            ->withImage("https://www.gstatic.com/mobilesdk/171005_mobilesdk/discovery-cards-crashlytics.png")
            ->withIcon("https://www.gstatic.com/mobilesdk/160503_mobilesdk/logo/2x/firebase_28dp.png")
            ->withSound('default')
            ->withClickAction("https://www.gstatic.com")
            ->withPriority('high')
            ->withAdditionalData([
                'color' => '#rrggbb',
                'badge' => 0,
            ])
            ->asMessage([$this->fcmTokens]);
    }

    // public function toBroadcast($notifiable)
    // {

    //     $notification = [
    //         "data" => [
    //             'link' => $this->details_link,
    //             'user_id' => $this->user->id,
    //             'user_name' => $this->user->name,
    //             'title' => $this->title,
    //             'created_at' => Carbon::now(),
    //         ],
    //     ];

    //     return new BroadcastMessage([
    //         'notification' => $notification,
    //     ]);
    // }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */

    public function toArray($notifiable)
    {
        return [
            'link' => $this->details_link,
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'title' => $this->title,
            'created_at' => Carbon::now(),
        ];
    }

}
