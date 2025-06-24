<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Http;
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function sendSms($to,$body_msg)
    {
        // Your Account Sid and Auth Token from twilio.com/console
        $accountSid = getenv('TWILIO_SID',"ACeb9588e9dc1fba578f7f5e53fd86fcf8");
        $authToken  = getenv('TWILIO_TOKEN',"f33e5e59bd5ce27dba046c340a371ba6");
        $fromNo     = getenv('TWILIO_FROM_No',"+12402524623");

        $client     = new Client($accountSid, $authToken);
        try
        {
            // Use the client to do fun stuff like send text messages!
            $client->messages->create(
            // the number you'd like to send the message to
                $to,
                array(
                    // A Twilio phone number you purchased at twilio.com/console
                    'from' => $fromNo,
                    // the body of the text message you'd like to send
                    'body' => $body_msg
                )
            );

            return true;
        }
        catch (Exception $e)
        {
            echo "Error SMS Not Sent : " . $e->getMessage();
        }
    }


    public function getCompanyGoogleRatings($companyName)
    {

        $api_key = getOption('GOOGLE_MAP_API_KEY');
        //https://maps.googleapis.com/maps/api/place/textsearch/json?query=Fineme&sensor=true&key=AIzaSyAnCBabQvD0I74Kqtq6iKedPp_FiidK2dA
        $url = 'https://maps.googleapis.com/maps/api/place/textsearch/json';
        $response = Http::get($url, [
            'query' => $companyName,
            'sensor' => 'true',
            'key' => $api_key
        ]);
        $res = [];
        if ($response->successful()) {
            $data = $response->json();
            if (!empty($data['results'])) {
                $res['status'] = $data['results'][0]['status'] ?? 'No status available';
                $res['google_rating'] = $data['results'][0]['rating'] ?? 'No rating available';
                $res['google_user_ratings_total'] = $data['results'][0]['user_ratings_total'] ?? 'No total user rate available';
                $res['google_company_name'] = $data['results'][0]['name'] ?? 'No company name available';
                $res['google_company_address'] = $data['results'][0]['formatted_address'] ?? 'No address available';
                $res['google_business_status'] = $data['results'][0]['business_status'] ?? 'No business status available';

                return $res;

            } else {
                return 'No results found';
            }
        } else {
            return 'Error fetching data from Google Maps API';
        }
    }




}
