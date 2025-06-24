<?php

namespace App\Console\Commands;

use App\Events\NotificationMailSend;
use App\Models\Booking;
use App\Models\PlanSubscription;
use App\Models\User;
use App\Notifications\UserNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SendEmail_SMS_BeforeBookingStart extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:reminder';

    /**
     * The console command description.
     *
     * @var string
     */

    protected $description = 'Command description';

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

        //Controller::sendSms($to,$body_msg);
        //return 0;
        \Log::info('Send email to Partner and customer before booking start');
        // Calculate the date range
        $currentDate = Carbon::now();

        // Calculate times for reminders
        $twentyFourHoursLater = $currentDate->copy()->addDay();
        $twoHoursLater = $currentDate->copy()->addHours(2);

        // Retrieve bookings within the respective time frames
        $bookings24Hours = Booking::where('status', "accepted")
            ->where('booking_date', '>', $currentDate)
            ->whereBetween('booking_start_time', [$twentyFourHoursLater, $twentyFourHoursLater->copy()->endOfDay()])
            ->get();

        $bookings2Hours = Booking::where('booking_start_time', '=', $twoHoursLater->format('Y-m-d H:i:00'))
            ->get();

        /*// Calculate times for reminders
        $twentyFourHoursLater = $currentDate->copy()->addDay();
        $twoHoursLater = $currentDate->copy()->addHours(2);
        // Retrieve bookings within the respective time frames
        $bookings24Hours = Booking::where('status', "accepted")
            ->where('booking_date', '>', $currentDate)
            ->where('booking_start_time', '>=', $twentyFourHoursLater)
            ->where('booking_start_time', '<', $twentyFourHoursLater->copy()->endOfDay())
            ->get();

        $bookings2Hours = Booking::where('booking_start_time', '>=', $twoHoursLater)
            ->where('booking_start_time', '<', $twoHoursLater->copy()->addHour())
            ->get();*/

        $controller = new Controller();

        // Function to send email reminder
        function sendReminderEmail($user, $booking, $timeFrame) {
            $details_link = url($user->role_name . '/booking/' . $booking->id);

            $data = [
                'admin' => false,
                'heading' => __('Fineme booking time has been started after '.$timeFrame.' Hours'),
                'message' => __('Fineme booking time has been started after '.$timeFrame.' Hours'). __('Please check your booking details.'),
                //'message' => @lang('Ihre Buchungszeit hat nach '. $timeFrame . ' Bitte überprüfen Sie Ihre Buchungsdetails.'),
                'link' => $details_link,
                'user' => $user,
            ];

            try {
                NotificationMailSend::dispatch($data, 'email_notification');
            } catch (\Exception $e) {
                // Handle error
            }
        }

// Send reminders
        foreach ($bookings24Hours as $booking) {
            $partner = User::find($booking->partner_id);
            if(isset($booking->customer_id) && $booking->customer_id > 0) {
                $customer = User::find($booking->customer_id);
            }
            else if(isset($booking->guest_user_id) && $booking->guest_user_id > 0) {
                $customer = User::find($booking->guest_user_id);
            }

            if ($partner) {
                sendReminderEmail($partner, $booking, '24');

                $plan = PlanSubscription::where('user_id', $partner->id)->where('status', 'captured')->where('expiry_time','>=',Carbon::now())->orderBy('created_at','desc')->first();
                if(isset($plan) && isset($customer->mobile)) {
                    $body_msg = __("Fineme: Dear valued customer your booking with partner will be starting after 24 hours.");
                    try {
                        $controller->sendSms($customer->mobile, $body_msg);
                        $this->info('Booking reminders sent successfully!');
                    } catch (\Exception $e) {
                        // Handle error
                        $this->info('Error: ' . $e->getMessage());
                    }
                }

                $this->info('Booking reminders sent successfully!');
            }

            if ($customer) {
                sendReminderEmail($customer, $booking, '24');
            }
        }

        foreach ($bookings2Hours as $booking) {
            $partner = User::find($booking->partner_id);
            if(isset($booking->customer_id) && $booking->customer_id > 0) {
                $customer = User::find($booking->customer_id);
            }
            else if(isset($booking->guest_user_id) && $booking->guest_user_id > 0) {
                $customer = User::find($booking->guest_user_id);
            }
            if ($partner) {
                sendReminderEmail($partner, $booking, '2');

                $plan = PlanSubscription::where('user_id', $partner->id)->where('status', 'captured')->where('expiry_time','>=',Carbon::now())->orderBy('created_at','desc')->first();
                if(isset($plan) && isset($customer->mobile)) {
                    $body_msg = __("Fineme: Dear valued customer your booking with partner will be starting after 2 hours.");
                    try {
                        $controller->sendSms($customer->mobile, $body_msg);
                        $this->info('Booking reminders sent successfully!');
                    } catch (\Exception $e) {
                        // Handle error
                        $this->info('Error: ' . $e->getMessage());
                    }
                }

            }

            if ($customer) {
                sendReminderEmail($customer, $booking, '2');
            }
        }

    }
}
