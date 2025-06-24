<?php

namespace App\Http\Controllers\Partner;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\PlanSubscription;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PaymentMethod;
use Auth, Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Charge;
use Stripe\Token;
use Stripe\Customer;
use Stripe\Exception\CardException;
use Stripe\StripeClient;
use Stripe\PaymentIntent;

class StripeController extends Controller
{
    //stripeConnect
    public function stripeConnect(Request $request)
    {
        $pm   =   PaymentMethod::where('slug', 'stripe')->first();

        $stripe = new \Stripe\StripeClient($pm->key_secret, [
            'locale' => 'de',
        ]);

        $user = User::find(Auth::user()->id);

        $create_new_stripe_account = true;

        if (Auth::user()->stripe_connect_id) {
            try {
                $account_links = $stripe->accounts->createLoginLink($user->stripe_connect_id);
                $create_new_stripe_account = false;
            } catch (\Throwable $th) {
                $create_new_stripe_account = true;
            }
        }

        if ($create_new_stripe_account) {
            $res = $stripe->accounts->create([
                'type' => 'express',
                'country' => 'DE',
                'email' => Auth::user()->email,
                'capabilities' => [
                    'card_payments' => ['requested' => true],
                    'transfers' => ['requested' => true],
                ],

            ]);

            $user->stripe_connect_id = $res->id;
            $user->save();

            $account_links = $stripe->accountLinks->create(
                [
                    'account' => $user->stripe_connect_id,
                    'refresh_url' => url('/partner/earnings'),
                    'return_url' => url('/partner/earnings'),
                    'type' => 'account_onboarding',
                ]
            );
        }

        //check if request is ajax
        if ($request->ajax()) {
            return $account_links->url;
        } else {
            return redirect($account_links->url);
        }

    }
    public function stripeConnectWithoutRegistration(Request $request)
    {
        // Validate the plan type input
        $request->validate([
            'plan' => 'required|string|in:free,business,enterprise',
        ]);

        // Get the plan from the request
        $plan = $request->input('plan');

        try {
            // Create a new Stripe Connect account for the user
            // For testing purposes, use 'standard'. In production, you may use 'express'.
            $account = Account::create([
                'type' => 'express', // Or 'standard'
                'country' => 'DE', // Country code (e.g., 'DE' for Germany)
                'email' => 'user@example.com', // You can dynamically generate or retrieve the email
                'business_type' => 'individual', // Customize this depending on the user
            ]);

            // Create an account link for onboarding
            $accountLink = AccountLink::create([
                'account' => $account->id,
                'refresh_url' => route('stripe.connect.refresh'), // Replace with your actual route
                'return_url' => route('stripe.connect.success'),  // Replace with your actual route
                'type' => 'account_onboarding',
            ]);

            // Return the onboarding URL to the frontend
            return response()->json(['url' => $accountLink->url]);

        } catch (\Exception $e) {
            \Log::error('Stripe Error: ' . $e->getMessage());
            return response()->json(['error' => 'Something went wrong! Please try again later.'], 500);
        }
        
    }
    
    public function savePKG($request)
    {
        $plan = Plan::find($request->plan);
            // DB::beginTransaction();
        $duration = $request->PKGD;
        $expiry_time = null;

        $previousActivePlan = PlanSubscription::where('user_id',auth()->user()->id)->where('status','captured')->orderbyDesc('created_at')->first();
        // Initialize the difference in days to 0
        $differenceInDays = 0;
        $currentDate = Carbon::now();
        if (isset($previousActivePlan) && $previousActivePlan != null) {
            $expiry_date = $previousActivePlan->expiry_time;
            // Convert the expiry date to a Carbon instance
            $targetDate = Carbon::parse($expiry_date);
            // Calculate the difference in days
            $differenceInDays = $currentDate->diffInDays($targetDate, false); // false ensures the difference can be negative

            if ($differenceInDays <= 0) {
                $differenceInDays = 0;
            }
        }

        // Determine the price and expiry time based on the plan duration
        if ($duration == 'Monthly') {

            $price = $plan->price;

            $expiry_time = Carbon::now()->addMonth()->format('Y-m-d H:i:s');

            /*
            if ($differenceInDays > 0) {
                // Extend the expiry time by one year and add remaining days
                $expiry_time = Carbon::now()->addYear()->addDays($differenceInDays)->format('Y-m-d H:i:s');
            }
            */
        } else {
            $price = $plan->yearly_price;
            $expiry_time = Carbon::now()->addYear()->format('Y-m-d H:i:s');
            /*
            if ($differenceInDays > 0) {
                // Extend the expiry time by one year and add remaining days
                $expiry_time = Carbon::now()->addYear()->addDays($differenceInDays)->format('Y-m-d H:i:s');
            }
            */
        }
        $obj                = new PlanSubscription();
        $obj->user_id       = auth()->user()->id;
        $obj->plan_id       = $plan->id;
        $obj->price         = $price;
        $obj->duration      = $duration;
        $obj->pay_with      = "stripe";
        $obj->expiry_time   = $expiry_time;
        $obj->save();

        return $obj;
    }

    public function createSCustomer(Request $request)
    {
        $tokenId        = $request->stripeToken;
        $savePackage    = $this->savePKG($request);
        $amount         = $savePackage->price;
        
        $secret         = PaymentMethod::where('name', 'Stripe')->first();

        Stripe::setApiKey($secret->key_secret);

        $customer       = null;

        try {

            $customer = Customer::Create([
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'description' => Auth::user()->username,
                "source" => $tokenId,
            ]);

        } catch (CardException $e) {

            $error = $e->getError()->message;

        } catch (\Exception $e) {

            $error = $e->getMessage();
        }

        $result = [];

       if(isset($customer['id'])){

           $result =  $this->createChargeStripe($customer['id'],$amount);
            //dd($result['stripe']['status']);
           if(isset($result['status']) && $result['status'] == "succeeded"){

               $savePackage->status     = "captured";
               $savePackage->payer_id   = $customer['id'];
               $savePackage->save();

               if(Auth::user()->signup_steps == 3) {
                   Auth::user()->signup_steps   = 4;
               }
               Auth::user()->stripe_id  = $customer['id'];
               Auth::user()->save();
               $user = Auth::user();

               $this->sendEmailTOPartner($user);

               return response()->json([
                   'success' => true,
                   'message' => __('Payment Successful'),
               ], 200);


               /*$result['error'] = "false";
               $result['success'] = "true";
                //dd($result);
               return  $result;*/

           }
           //dd($result['status']);
       }

        return response()->json([
            'success' => false,
            'errors' => __('Payment failed, Strip charge payment failed.')
        ], 200);

       /*
       $result['success'] = "false";
       $result['error'] = "true";
       return  $result;
       */
    }


    public function createChargeStripe($customerId, $amount)
    {
        $secret = PaymentMethod::where('name', 'Stripe')->first();
        Stripe::setApiKey($secret->key_secret);
        $charge = null;
        try {

            $charge = PaymentIntent::create([
                'amount' => ($amount * 100),
                'currency' => 'EUR',
                'customer' => $customerId,
                'automatic_payment_methods' => ['enabled' => true],
                'off_session' => true,
                'confirm' => true,
                'description' => 'Subscription payment',
            ]);

            /*

            $charge = \Stripe\Charge::create([
                'amount' => $amount * 100, // Amount in cents
                'currency' => 'EUR',
                'customer' => $customerId, // Customer ID
                'description' => 'Payment description',
                'automatic_payment_methods' => ['enabled' => true],
            ]);
            */
        } catch (CardException $e) {
            $charge['error'] = $e->getError()->message;
        } catch (\Exception $e) {
            $charge['error'] = $e->getMessage();
        }
        return $charge;
    }

    public function sendEmailTOPartner($user)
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
