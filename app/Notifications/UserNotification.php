<?php
namespace App\Notifications;

use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UserNotification extends Notification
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
    public function __construct(User $user, $booking, $title, $details_link)
    {
        $this->user = $user;
        $this->booking = $booking;
        $this->title = $title;
        $this->details_link = $details_link;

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

        try {
            $url = 'https://fcm.googleapis.com/fcm/send';
            //send notification to web
            // if (isset($this->user->fcm_token) && $this->user->fcm_token != null) {
            //     $FcmToken = [$this->user->fcm_token];
            //     $serverKey = 'AAAAdByTXa0:APA91bE1__lCj5ZzywDPzNy3qQ1jyvDliwQ7AQUMLYh6s_WV7-wdc792YbuyeknMU_7tjx8ml02mh7UtXNMU4PdsCJvaYlPSiR6ZctRwqdsz8JZlfCg4y5L2pA75oAHPb7jI8Yl3U1Kj'; // Web APP Server Key

            //     $data = [
            //         "registration_ids" => $FcmToken,
            //         "notification" => [
            //             "icon" => 'https://finemedev.com/assets/logo/1644029222-60123.png',
            //             "title" => $this->title,
            //             "body" => $this->details_link,
            //             "sound" => "default",
            //             "click_action" => $this->details_link,
            //             "priority" => "high",
            //             "color" => "#rrggbb",
            //             "badge" => 0,

            //         ],
            //     ];
            //     $encodedData = json_encode($data);

            //     $headers = [
            //         'Authorization:key=' . $serverKey,
            //         'Content-Type: application/json',
            //     ];

            //     $ch = curl_init();

            //     curl_setopt($ch, CURLOPT_URL, $url);
            //     curl_setopt($ch, CURLOPT_POST, true);
            //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            //     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            //     curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            //     // Disabling SSL Certificate support temporarly
            //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            //     curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
            //     // Execute post
            //     $result = curl_exec($ch);
            //     if ($result === false) {
            //         // die('Curl failed: ' . curl_error($ch));
            //     }
            //     // Close connection
            //     curl_close($ch);
            // } //end if

            //send notification to mobile
            // if (isset($this->user->fcm_token_mobile) && $this->user->fcm_token_mobile != null) {
            $FcmTokens = [];

            if (isset($this->user->fcm_token_mobile) && $this->user->fcm_token_mobile != null) {
                $FcmTokens[] = $this->user->fcm_token_mobile;
            }
            if (isset($this->user->fcm_token) && $this->user->fcm_token != null) {
                $FcmTokens[] = $this->user->fcm_token;
            }
            $serverKey = 'AAAAdByTXa0:APA91bE1__lCj5ZzywDPzNy3qQ1jyvDliwQ7AQUMLYh6s_WV7-wdc792YbuyeknMU_7tjx8ml02mh7UtXNMU4PdsCJvaYlPSiR6ZctRwqdsz8JZlfCg4y5L2pA75oAHPb7jI8Yl3U1Kj'; // Web APP Server Key

           /* $data = [
                "registration_ids" => $FcmTokens,
                "notification" => [
                    "icon" => 'https://finemedev.com/assets/logo/1644029222-60123.png',
                    "title" => $this->title,
                    "body" => [
                        'screen' => 'booking',
                        'message' => $this->title
                    ],
                ],
            ];*/
            
             if(isset($this->booking['message']))
                $message = $this->booking['message'];
            else
                $message = $this->title;


                $data = [
                    "registration_ids" => $FcmTokens,
                    "notification" => [
                        "icon" => 'https://finemedev.com/assets/logo/1644029222-60123.png',
                        "title" => $this->title,
                        "body"  => $message,
                        "sound" => "default",
                        // "click_action" => $this->details_link,
                        "priority" => "high",
//                        "body" => [
//                            'screen' => 'booking',
//                            'message' => $this->title
//                        ],
                    ],
                ];
            
            
            $encodedData = json_encode($data);

            $headers = [
                'Authorization:key=' . $serverKey,
                'Content-Type: application/json',
            ];

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            // Disabling SSL Certificate support temporarly
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
            // Execute post
            $result = curl_exec($ch);
            if ($result === false) {
                // die('Curl failed: ' . curl_error($ch));
            }
            // Close connection
            curl_close($ch);
            // } //end if

            return true;
        } catch (\Throwable$th) {
            //throw $th;
            return true;
        }

        // $deviceTokens = [$this->fcmTokens];
        // $res = Larafirebase::withTitle('Test Title')->withBody('Test body')->sendNotification($this->fcmTokens);
        // dd($res->getBody());
        // $res = Larafirebase::fromArray(['title' => 'Test Title', 'body' => 'Test body'])->sendNotification($deviceTokens);
        // dd($res->getBody());

        // return (new FirebaseMessage)
        //     ->withTitle(__('Fineme Notification'))
        //     ->withBody($this->title)
        //     ->withImage("https://www.gstatic.com/mobilesdk/171005_mobilesdk/discovery-cards-crashlytics.png")
        //     ->withIcon("https://www.gstatic.com/mobilesdk/160503_mobilesdk/logo/2x/firebase_28dp.png")
        //     ->withSound('default')
        //     ->withClickAction("https://www.gstatic.com")
        //     ->withPriority('high')
        //     ->withAdditionalData([
        //         'color' => '#rrggbb',
        //         'badge' => 0,
        //     ])
        //     ->asMessage([$this->fcmTokens]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */

    public function toArray($notifiable)
    {
        if(isset($this->booking['id'])){
            $bookingId = $this->booking['id'];
        }else{
            $bookingId = null;
        }
        
        return [
            
            'link' => $this->details_link,
            'booking_id' => $bookingId,
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'title' => $this->title,
            'created_at' => Carbon::now(),
        ];
        
    }

}
