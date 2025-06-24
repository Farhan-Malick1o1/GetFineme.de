<?php

namespace App\Http\Controllers\Api\Partner;

use DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Models\WithdrawalMethod;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WithdrawalController extends Controller
{
    //showPaymentMethodsPage
    public function showPaymentMethodsPage(){
        $methods = WithdrawalMethod::where('user_id',Auth::user()->id)->orderBy('isPrimary','desc')->get();

        return response()->json([
            'success' => true,
            'methods' => $methods
        ], 200);
    }

    //getSingleMethod
    public function getSingleMethod($id){
        $method = WithdrawalMethod::find($id);

        return response()->json([
            'success' => true,
            'method' => $method
        ], 200);
    }

    //delete
    public function delete($id){
        $method = WithdrawalMethod::find($id)->delete();
        return response()->json([
            'success' => true,
            'message'=> __('Payment method deleted successfully!')
        ], 200);
    }

    //makePrimary
    public function makePrimary(Request $request){
        WithdrawalMethod::where('user_id',Auth::user()->id)->update(['isPrimary' => 0]);
        $method = WithdrawalMethod::find($request->id);
        $method->isPrimary = 1;
        $method->update();

        return response()->json([
            'success' => true,
            'message'=> __('Payment method marked as primary!')
        ], 200);
    }

    //saveBank
    public function saveBank(Request $request){
        $validator = Validator::make($request->all(), [
            'account_type' => ['required'],
            'bank_country' => ['required'],
            'bank_name' => ['required'],
            // 'branch_name' => ['required'],
            'routing_number' => ['required'],
            'account_holder_name' => ['required'],
            'account_number' => ['required'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 300);
        }

        if(isset($request->id) &&  $w_method = WithdrawalMethod::find($request->id)){ //update
           
            $w_method->user_id = Auth::user()->id;
            $w_method->account_type = $request->account_type;
            $w_method->bank_country = $request->bank_country;
            $w_method->bank_name = $request->bank_name;
            // $w_method->branch_name = $request->branch_name;
            $w_method->routing_number = $request->routing_number;
            $w_method->account_holder_name = $request->account_holder_name;
            $w_method->account_number = $request->account_number;
            $w_method->created_at = Carbon::now();

          
            if ($w_method->update())
            {
                return response()->json([
                    'success' => true,
                    'message'=> __('Bank updated successfully!')
                ], 200);
            }else{
                return response()->json([
                    'error' => true,
                    'message' => __('Failed!.')
                ], 303);

            }

        }else{ //create new

            $w_method = new WithdrawalMethod();
            $w_method->user_id = Auth::user()->id;
            $w_method->account_type = $request->account_type;
            $w_method->bank_country = $request->bank_country;
            $w_method->bank_name = $request->bank_name;
            // $w_method->branch_name = $request->branch_name;
            $w_method->routing_number = $request->routing_number;
            $w_method->account_holder_name = $request->account_holder_name;
            $w_method->account_number = $request->account_number;
            $w_method->method =  'bank';
            $w_method->status =  'pending';
            $w_method->created_at = Carbon::now();

            if ($w_method->save())
            {
                return response()->json([
                    'success' => true,
                    'message'=> __('Bank saved successfully!')
                ], 200);
            }else{
                return response()->json([
                    'error' => true,
                    'message' => __('Failed!.')
                ], 303);

            }

        }


    }//end method


    //withdrawRequestSend
    public function withdrawRequestSend(Request $request){
        $validator = Validator::make($request->all(), [
            'withdrawal_method' => ['required'],
            'amount' => ['required'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }
        if($request->amount >= getOption('MINIMUM_WITHDRAW_LIMIT') && $request->amount <= Auth::user()->balance){
            $withdrawal = new Withdrawal();
            $withdrawal->tnx_id = transactionIdGenerate();
            $withdrawal->user_id = Auth::user()->id;
            $withdrawal->withdrawal_method = $request->withdrawal_method;
            $withdrawal->amount = $request->amount;
            $withdrawal->status =  'pending';
            $withdrawal->created_at = Carbon::now();
            
            $user = Auth::user();
            $user->balance = $user->balance - $request->amount;
            $user->save();

            //create transaction for partner
            $transaction = new UserTransaction();
            $transaction->transaction_id = transactionIdGenerate();
            $transaction->booking_id =  0;
            $transaction->user_id =  Auth::user()->id;
            $transaction->amount = $request->amount;
            $transaction->type = 'debit';
            $transaction->details = __('Withdrawal Initiated');
            $transaction->created_at = Carbon::now();
            $transaction->save();

            if ($withdrawal->save())
            {
                return response()->json([
                    'success' => true,
                    'message'=> __("Withdraw request sent successfully!")
                ], 200);
            }

        }

        return response()->json([
            'success' => false,
            'message' => __("Withdraw Request Failed!.")
        ], 303);

    }//end method

}
