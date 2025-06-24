<?php

namespace App\Mail;

use DB;

class MasterMail
{

    public static function masterMail(array $mailData)
    {
        $temp = DB::table('email_templates')->where('email_type', '=', $mailData['email_type'])->first();

        //dd($mailData, $temp->email_body);

        $body = preg_replace("/{name}/", $mailData['name'], $temp->email_body);

        if (isset($mailData['booking_date'])) {
            $body = preg_replace("/{booking_date}/", $mailData['booking_date'], $body);
        }
        if (isset($mailData['booking_start_time'])) {
            $body = preg_replace("/{booking_start_time}/", $mailData['booking_start_time'], $body);
        }
        if (isset($mailData['booking_end_time'])) {
            $body = preg_replace("/{booking_end_time}/", $mailData['booking_end_time'], $body);
        }

        if (isset($mailData['verification_link'])) {
            $body = preg_replace("/{verification_link}/", $mailData['verification_link'], $body);
        }
        if (isset($mailData['otp_mail'])) {
            $body = preg_replace("/{otp_mail}/", $mailData['otp_mail'], $body);
        }

        if (isset($mailData['verification_code'])) {
            $body = preg_replace("/{verification_code}/", $mailData['verification_code'], $body);
        }
        if (isset($mailData['password_reset_link'])) {
            $body = preg_replace("/{password_reset_link}/", $mailData['password_reset_link'], $body);
        }
        if (isset($mailData['link'])) {
            $body = preg_replace("/{link}/", $mailData['link'], $body);
        }
        if (isset($mailData['booking_link'])) {
            $body = preg_replace("/{booking_link}/", $mailData['booking_link'], $body);
        }
        if (isset($mailData['booking_status'])) {
            $body = preg_replace("/{booking_status}/", $mailData['booking_status'], $body);
        }
        if (isset($mailData['username'])) {
            $body = preg_replace("/{username}/", $mailData['username'], $body);
        }
        if (isset($mailData['order_id'])) {
            $body = preg_replace("/{order_id}/", $mailData['order_id'], $body);
        }
        if (isset($mailData['emp_password'])) {
            $body = preg_replace("/{emp_password}/", $mailData['emp_password'], $body);
        }
        if (isset($mailData['email'])) {
            $body = preg_replace("/{email}/", $mailData['email'], $body);
        }

        if (isset($mailData['transaction_id'])) {
            $body = preg_replace("/{transaction_id}/", $mailData['transaction_id'], $body);
        }
        if (isset($mailData['payment_method'])) {
            $body = preg_replace("/{payment_method}/", $mailData['payment_method'], $body);
        }
        if (isset($mailData['total_amount'])) {
            $body = preg_replace("/{total_amount}/", $mailData['total_amount'], $body);
        }

        if (isset($mailData['phone'])) {
            $body = preg_replace("/{phone}/", $mailData['phone'], $body);
        }

        if (isset($mailData['subject'])) {
            $body = preg_replace("/{subject}/", $mailData['subject'], $body);
        }
        if (isset($mailData['service'])) {
            $body = preg_replace("/{service}/", $mailData['service'], $body);
        }

        if (isset($mailData['heading'])) {
            $body = preg_replace("/{heading}/", $mailData['heading'], $body);
        }

        if ($temp->email_type == 'booking_status_changed') {
            $calendar = '';
            if ($mailData['booking_status'] == "pending") {
                $subject = "Deine Buchung ist in Bearbeitung";
            } else if ($mailData['booking_status'] == "accepted") {
                $dateToStart = new \DateTime($mailData['booking_start_time'] . " " . $mailData['booking_date'], new \DateTimeZone('UTC'));
                $booking_start_time = $dateToStart->format('Ymd\THis\Z');

                $dateToEnd = new \DateTime($mailData['booking_end_time'] . " " . $mailData['booking_date'], new \DateTimeZone('UTC'));
                $booking_end_time = $dateToEnd->format('Ymd\THis\Z');

                $subject = "Deine Buchung wurde bestätigt";

                $shopName = urlencode('Appointment with ' . $mailData['shop_name']);
                $location = urlencode($mailData['booking_location']);
                $googleCalendarUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$shopName}&dates={$booking_start_time}/{$booking_end_time}&location={$location}";

                $calendar = '
                <td align="center" class="ctaButton" style="background-color: #eeb609; padding: 12px 35px; border-radius: 50px;">
                    <a class="text" href="' . $googleCalendarUrl . '" style="color:#FFFFFF; font-family:\'Poppins\', Helvetica, Arial, sans-serif; font-size:13px; font-weight:600; font-style:normal; letter-spacing:1px; line-height:20px; text-transform:uppercase; text-decoration:none; display:block" target="_blank">
                        Google Kalender
                    </a>
                </td>
                ';

            } else if ($mailData['booking_status'] == "cancel") {
                $subject = "Deine Buchung wurde storniert";
            } else if ($mailData['booking_status'] == "processing") {
                $subject = "Deine Buchung wird bearbeitet";
            } else if ($mailData['booking_status'] == "completed") {
                $subject = "Deine Buchung wurde abgeschlossen";
            } else if ($mailData['booking_status'] == "refunded") {
                $subject = "Dein Geld wird zurückerstattet";
            }
            $body = preg_replace("/{booking_calendar}/", $calendar, $body);
            $body = preg_replace("/{heading}/", $subject, $body);
        }

        if ($temp->email_type == 'partner_payment_method_status' || $temp->email_type == 'partner_payout_status') {
            $body = preg_replace("/{heading}/", $mailData['heading_title'], $body);
            $body = preg_replace("/{message}/", $mailData['heading_title'], $body);
        } else if (isset($mailData['message'])) {
            $body = preg_replace("/{message}/", $mailData['message'], $body);
        }

        //dd($body);

        $data = [
            'email_body' => $body,
        ];

        $objDemo = new \stdClass();

        if (isset($mailData['from_name'])) {
            $objDemo->title = $mailData['from_name'];
        }
        if (isset($mailData['from_mail'])) {
            $objDemo->from = $mailData['from_mail'];
        }

        $objDemo->to = $mailData['to_email'];

        if ($temp->email_type == 'booking_status_changed') {
            $objDemo->subject = __('Ihre Buchung wurde ') . __($mailData['booking_status']);
        } else if ($temp->email_type == 'email_notification') {
            $objDemo->subject = $mailData['heading'];
        } else if ($temp->email_type == 'partner_payment_method_status' || $temp->email_type == 'partner_payout_status') {
            $objDemo->subject = $mailData['heading_title'];
        } else {
            $objDemo->subject = $temp->email_subject;
        }

        // try{
        \Mail::send('emails.mail', $data, function ($message) use ($objDemo) {
            $message->from($objDemo->from, $objDemo->title);
            $message->to($objDemo->to);
            $message->subject($objDemo->subject);
        });

        // }

        // catch (\Exception $e){

        // }

    }

}
