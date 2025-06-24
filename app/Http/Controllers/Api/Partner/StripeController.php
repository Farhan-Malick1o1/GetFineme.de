<?php

namespace App\Http\Controllers\Api\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PaymentMethod;
use Auth,Carbon\Carbon;
use Stripe\Stripe;

class StripeController extends Controller
{
    //stripeConnect
    public function stripeConnect(Request $request){
        $pm= PaymentMethod::where('slug','stripe')->first();
        $stripe = new \Stripe\StripeClient($pm->key_secret,[
            'locale' => 'de',
        ]);
        $user = User::find(Auth::user()->id);
        $create_new_stripe_account = true;
        if(Auth::user()->stripe_connect_id){
            try {
                $account_links =  $stripe->accounts->createLoginLink($user->stripe_connect_id);
                $create_new_stripe_account = false;
            } catch (\Throwable $th) {
                $create_new_stripe_account = true;
            }

        }

        if($create_new_stripe_account){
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

        //redirect to url
       return response()->json([
            'success' => true,
            'url' => $account_links->url
        ]);

    }
}
