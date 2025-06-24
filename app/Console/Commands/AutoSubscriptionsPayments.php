<?php

namespace App\Console\Commands;

use App\Events\NotificationMailSend;
use App\Models\PaymentMethod;
use App\Models\PlanSubscription;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Console\Command;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Carbon\Carbon;
class AutoSubscriptionsPayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auto:subscription';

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

        $date   = Carbon::now();
        $today  = Carbon::today();
        // Find subscriptions that are set for auto-renewal and expire today
        $subscriptions = PlanSubscription::where('auto_subscription', 1)->where('status', "captured")
            ->whereDate('expiry_time', $today)
            ->get();

        foreach ($subscriptions as $subscription) {

            $plan = Plan::where('id',$subscription->plan_id)->first();
            if($subscription->duration == "Monthly"){
                $amount = $plan->price;
                $discount = $plan->monthly_discount;
                $expiryDate = Carbon::parse($subscription->expiry_time)->addDays(30);
                //$expiryDate = Carbon::parse($date)->addMonth(1);
            }else if($subscription->duration == "Yearly"){
                $amount = $plan->yearly_price;
                $discount = $plan->yearly_discount;
                $expiryDate = Carbon::parse($subscription->expiry_time)->addYear(1);
                //$expiryDate = Carbon::parse($date)->addYear(1);
            }
            //dd($expiryDate);
            $package_price = intval(round($amount));
           /* if(isset($amount) && $amount > 0 && $discount > 0)
            {
                $afterdiscount_percentage  = 100 - intval($discount);
                $package_price = ($amount/100) * $afterdiscount_percentage ;
                $package_price =  intval(round($package_price));
            }*/

            try {

                if(isset($subscription->pay_with) && $subscription->pay_with == "stripe" && isset($subscription->payer_id) && $subscription->payer_id != null) {

                    $secret = PaymentMethod::where('name', 'Stripe')->first();
                    Stripe::setApiKey($secret->key_secret);

                    // Create a new Stripe charge
                    /*$charge = Charge::create([
                        'customer' => trim($subscription->payer_id),
                        'amount' => $package_price,
                        'currency' => 'eur',
                    ]);*/

                    $charge = PaymentIntent::create([
                        'amount' => ($package_price * 100),
                        'currency' => 'EUR',
                        'customer' => trim($subscription->payer_id),
                        'automatic_payment_methods' => ['enabled' => true],
                        'off_session' => true,
                        'confirm' => true,
                        'description' => 'Subscription payment',
                    ]);
                    //dd($charge);
                    if ($charge->status === 'succeeded') {
                        // Update subscription expiry and status
                        $this->updatePlans($subscription,$package_price,$expiryDate);
                        $subscription->status  = "expired";
                        $subscription->auto_subscription  = 0;
                        $subscription->save();
                        $this->info('Auto renewed subscriptions successfully.');
                        $user = User::find($subscription->user_id);
                        if(isset($user)){
                            $this->sendEmailTOPartner($user);
                        }
                    }
                }
                else if(isset($subscription->pay_with) && $subscription->pay_with == "paypal" && isset($subscription->payer_id) && $subscription->payer_id != null) {
                    $paypal_secret = PaymentMethod::where('name', 'Paypal')->first();
                    // PayPal API credentials
                    $clientId       =   $paypal_secret->key;
                    $clientSecret   =   $paypal_secret->key_secret;
                    // Fetch expiring subscriptions from your database
                    try
                    {
                        $accessToken = $this->getAccessToken($clientId, $clientSecret);
                        $payer_id = trim($subscription->payer_id);
                        if ($accessToken && isset($payer_id) && $payer_id != null) {
                            $response   =   $this->makePaypalPayment($accessToken, trim($subscription->payer_id), $package_price);
                            // Handle the response, update your database as needed
                            if ($response->status === 'succeeded' || $response->status === 'success') {
                                // Update subscription expiry and status
                                $this->updatePlans($subscription,$package_price,$expiryDate);
                                $subscription->status  = "expired";
                                $subscription->auto_subscription  = 0;
                                $subscription->save();

                                $user = User::find($subscription->user_id);
                                if(isset($user)){
                                    $this->sendEmailTOPartner($user);
                                }
                            }
                        }
                    }catch(\Exception $e){
                        $this->info('Error in Cron Job Paypal Auto Subscription:  ' . $e->getMessage());
                        \Log::error("Error in Cron Job Auto Subscription For Paypal Line no:  ".$e->getLine() . $e->getMessage() );
                    }
                }

            } catch (\Exception $e) {
                // Handle exception
                //return response()->json(['error' => $e->getMessage()], 500);
                $this->info('Error in Cron Job Auto Subscription Line no: '.$e->getLine() . $e->getMessage());
                \Log::error("Error in Cron Job Auto Subscription Line no:  ".$e->getLine() . $e->getMessage() );
            }
        }

        $activePlans    =   PlanSubscription::where('status','captured')->where('auto_subscription',0)->get();

        foreach($activePlans as $plan){
            $currentTime =  Carbon::now();
            if(isset($plan->expiry_time) && $plan->expiry_time < $currentTime){
                //\Log::info(' Update Package Plan Status to Expired User id : '. $plan->user_id);
                $updateStatus = PlanSubscription::where('id',$plan->id)->update(["status" => "expired"]);
            }
        }


    }


// Function to get access token
    function getAccessToken($clientId, $clientSecret) {

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.paypal.com/v1/oauth2/token");
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $clientId.":".$clientSecret);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");

        $response   =   curl_exec($ch);
        curl_close($ch);

        if(empty($response))
        {
           return false;
        } else {
            $jsonData = json_decode($response);

            return $jsonData->access_token;
        }
    }

// Function to make payment
    function makePaypalPayment($accessToken, $customerId, $amount) {
        $paymentData = array(
            'intent' => 'sale',
            'payer' => array(
                'payment_method' => 'paypal'
            ),
            'transactions' => array(array(
                'amount' => array(
                    'total' => $amount,
                    'currency' => 'EUR'
                ),
                'description' => 'Subscription Payment'
            )),
            'redirect_urls' => array(
                'return_url' => 'http://example.com/your_redirect_url/',
                'cancel_url' => 'http://example.com/your_cancel_url/'
            )
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.paypal.com/v1/payments/payment");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken
        ));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($paymentData));

        $response = curl_exec($ch);
        curl_close($ch);
        logger($response);
        return json_decode($response);
    }

    function updatePlans($subscription,$package_price,$expiryDate){
        //dd($charge);
        // Update subscription expiry and status
        $new_subscription               = new PlanSubscription();
        $new_subscription->plan_id      = $subscription->plan_id;
        $new_subscription->user_id      = $subscription->user_id;
        $new_subscription->pay_with     = "stripe";
        $new_subscription->price        = $package_price;
        $new_subscription->duration     = $subscription->duration;
        $new_subscription->payer_id     = $subscription->payer_id;
        $new_subscription->expiry_time  = $expiryDate;
        $new_subscription->auto_subscription = 1;
        $new_subscription->status = "captured";
        $new_subscription->save();

        return true;
    }

    function sendEmailTOPartner($user)
    {

        $data = [
            'admin' => false,
            'user' => (object)$user,
            'heading' => __('Fineme: Partner package auto-subscription:'),
            'message' => __('Fineme: Dear valued partner your package auto-subscription for plan successful, Please check your plans.'),
            //'image_url' => asset('frontend/images/email_template_picture.jpeg'),
            'link' => url('partner/plans'),
        ];

        try {
            NotificationMailSend::dispatch($data, 'email_notification', $user);
        } catch (\Exception $e) {
            echo " Email Exception 12 : " . $e->getMessage() . " Line No : " . $e->getLine();
            // Note : If send email have issue than it will ignore automatically.
        }
    }
}
