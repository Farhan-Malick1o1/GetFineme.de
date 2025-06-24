<?php

namespace App\Listeners;

use App\Events\NotificationMailSend;
use App\Mail\MasterMail;
use App\Models\Setting;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotificationMailSendListener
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
     * @param  \App\Events\NotificationMailSend  $event
     * @return void
     */
    public function handle(NotificationMailSend $event)
    {

        // Log the type of email that is being handled
        Log::info('Handling email dispatch for mail type: ' . $event->mail_type);


        $mail_type = $event->mail_type;
        $data = $event->data; //user
        //         dd($data->verification_link);

        if ($mail_type == "created_new_employee") {
            $emp_password = $event->booking;
        } else if ($mail_type == "partner_payment_method_status" || $mail_type == "partner_payout_status") {
            $heading_title = $event->booking;
        } else {
            $booking = $event->booking;
        }

        if ($mail_type == "reset_password" || $mail_type == "reset_password_verification_code") {

            $user = $data['user'];
            $token = $data['token'];

            // for admin
            $admin = $data['admin'];

            if ($admin) {

                $mail_data = array(
                    "email_type" => $mail_type,
                    'from_mail' => Setting::getOption('from_mail'),
                    'from_name' => Setting::getOption('from_name'),
                    "name" => isset($user->name) ? $user->name : '',
                    "to_email" => isset($user->email) ? $user->email : '',
                    "email" => isset($user->email) ? $user->email : '',
                    "link" => url('/') . '/admin/reset-password/' . $token,
                );

            } else {
                $mail_data = array(
                    "email_type" => $mail_type,
                    'from_mail' => Setting::getOption('from_mail'),
                    'from_name' => Setting::getOption('from_name'),
                    "name" => isset($user->name) ? $user->name : '',
                    "to_email" => isset($user->email) ? $user->email : '',
                    "email" => isset($user->email) ? $user->email : '',
                    "link" => url('/reset-password/' . $token),
                    "verification_code" => $token,

                );
            }
        }
         else if ($mail_type == 'password_changed') {
            $user = $data;
            $mail_data = array(
                "email_type" => $mail_type,
                'from_mail' => Setting::getOption('from_mail'),
                'from_name' => Setting::getOption('from_name'),
                "name" => isset($user->name) ? $user->name : '',
                "to_email" => isset($user->email) ? $user->email : '',
                "email" => isset($user->email) ? $user->email : '',
                "link" => url('/login'),

            );
        }
        else if ($mail_type == 'partner_verification_status') {
            $user = $data;
            if ($user->is_verified_partner == 1) {
                $heading = __("Your request is accepted.");
                $message = __('Your partner verification request is accepted. You can access all services now. Enjoy') . " :)";
            } else {
                $heading = __("Your request is rejected.");
                $message = __("Your partner verification request is rejected. Check all information again and provide your valid information.");
            }

            $mail_data = array(
                "email_type" => $mail_type,
                'from_mail' => Setting::getOption('from_mail'),
                'from_name' => Setting::getOption('from_name'),
                "name" => isset($user->name) ? $user->name : '',
                "to_email" => isset($user->email) ? $user->email : '',
                "email" => isset($user->email) ? $user->email : '',
                "heading" => $heading,
                "message" => $message,
                "link" => url('/partner/dashboard'),

            );
        }
        else if ($mail_type == 'otp_mail') {
            $user = $data['user'];
            $heading = $data['heading'];
            $message = $data['message'];
            $mail_data = array(
                "email_type" => $mail_type,
                'from_mail' => Setting::getOption('from_mail'),
                'from_name' => Setting::getOption('from_name'),
                "name" => isset($user->name) ? $user->name : '',
                "to_email" => isset($data['email']) ? $data['email'] : '',
                "email" => isset($data['email']) ? $data['email'] : '',
                "heading" => $heading,
                "message" => $message,
                "link" => isset($data['otp']) ? $data['otp'] : '',

            );
        }
        else if ($mail_type == 'email_notification') {
            Log::info('Preparing to send email for email_notification type.');

            $user = $data['user'];
            $heading = $data['heading'];
            $message = $data['message'];
            $address = isset($data['address']) ? $data['address'] : 'N/A'; // Make sure address is set
            $link = isset($data['link']) ? $data['link'] : url('/');
            
            $mail_data = array(
                "email_type" => $mail_type,
                'from_mail' => Setting::getOption('from_mail'),
                'from_name' => Setting::getOption('from_name'),
                "name" => isset($user->name) ? $user->name : '',
                "to_email" => isset($user->email) ? $user->email : '',
                "email" => isset($user->email) ? $user->email : '',
                "booking_date" => isset($booking->booking_date) ? $booking->booking_date : '',
                "booking_start_time" => isset($booking->booking_start_time) ? $booking->booking_start_time : '',
                "booking_end_time" => isset($booking->booking_end_time) ? $booking->booking_end_time : '',
                "heading" => $heading,
                "message" => $message,
                "address" => $address, // Add address in the mail data
                "link" => $link,
            );
            // dd($mail_data);
            Log::info('Prepared mail data: ', $mail_data);
        }
        
        else if (isset($data) && is_array($data) && isset($data['admin']) &&  $data['admin']) {
            Log::info('Preparing to send email from admin.');

            $user = $data['user'];
            if ($mail_type == "admin_verification_request") {
                $link = url('/admin/users/partners');
            } else {
                $link = url('/admin/users/partners');
            }

            $mail_data = array(
                "email_type" => $mail_type,
                'from_mail' => Setting::getOption('from_mail'),
                'from_name' => Setting::getOption('from_name'),
                "name" => isset($user->name) ? $user->name : '',
                "to_email" => isset($user->email) ? $user->email : '',
                "email" => isset($user->email) ? $user->email : '',
                "link" => $link,
            );
            Log::info('Prepared mail data: ', $mail_data);
        } else {

            $mail_data = array(
                "email_type" => $mail_type,
                'from_mail' => Setting::getOption('from_mail'),
                'from_name' => Setting::getOption('from_name'),
                "name" => isset($data->name) ? $data->name : '',
                "to_email" => isset($data->email) ? $data->email : '',
                "email" => isset($data->email) ? $data->email : '',
                "emp_password" => isset($emp_password) ? $emp_password : '',
                "phone" => isset($data->phone) ? $data->phone : '',
                "subject" => isset($data->subject) ? $data->subject : '',
                "service" => isset($data->service) ? $data->service : '',
                "message" => isset($data->message) ? $data->message : '',
                "heading_title" => isset($heading_title) ? $heading_title : '',
                "booking_status" => isset($booking->status) ? $booking->status : '',
                "booking_date" => isset($booking->booking_date) ? $booking->booking_date : '',
                "booking_start_time" => isset($booking->booking_start_time) ? $booking->booking_start_time : '',
                "booking_end_time" => isset($booking->booking_end_time) ? $booking->booking_end_time : '',
                "booking_link" => isset($booking->id) ? url($data->role_name . '/booking') . '/' . $booking->id : '',
                "booking_location" =>  isset($booking->partner_info) ? $booking->partner_info->address : '',
                "shop_name" =>  isset($booking->partner_info) ? $booking->partner_info->shop_name : '',
                "link" => url('/login'),

            );

        }

        MasterMail::masterMail($mail_data);
    }
}
