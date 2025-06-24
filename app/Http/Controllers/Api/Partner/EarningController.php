<?php

namespace App\Http\Controllers\Api\Partner;

use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Models\WithdrawalMethod;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
class EarningController extends Controller
{
    //earnings
    //earnings
    public function earnings(){
          $client = new Client();
            
                $headers = [
                'Authorization' => 'Bearer '.env('LEX_OFFICE_API'),
                'Accept' => 'application/json'
                ];
          
                    $today = Carbon::today();
                    // $bookinData=Booking::where('partner_id',auth()->user()->id)->where('lexoffice_invoice_id','!=',null)->whereIn('lexoffice_status',['draft',null])->get();
                    $bookinData=Booking::where('partner_id',auth()->user()->id)->where('lexoffice_invoice_id','!=',null)
                    ->whereDate('updated_at', '!=', $today)->get();
               
              
        $total_withdrawn = Auth::user()->partner_info->total_earnings - Auth::user()->balance;
        $withdraw_methods =  WithdrawalMethod::where('user_id',Auth::user()->id)->where('status','active')->orderBy('isPrimary','desc')->get();
        // $transactions = UserTransaction::select()->where('user_id',Auth::user()->id)->orderBy('created_at','desc')->paginate($request->per_page?? 10);
       // add by waseem
        $transactions = UserTransaction::with('booking')->where('user_id',Auth::user()->id)->orderBy('created_at','desc')->paginate($request->per_page?? 10);
          $transactions_Data = $transactions->map(function ($item) {
            $data['id']=$item->id;
            $data['transaction_id']=$item->transaction_id;
            $data['booking_id']=$item->booking_id;
            $data['user_id']=$item->user_id;
            $data['amount']=$item->amount;
            $data['details']=$item->details;
            $data['type']=$item->type;
            $data['lexoffice_invoice_id']=$item->booking->transaction_id;
            $data['lexoffice_status']=$item->booking->lexoffice_status;
            $data['invoice_link']="https://fineme.de/partner/booking/invoice/".$item->booking_id;
            $data['platform_commission']=number_format($item->booking->total_amount - $item->amount,2);
            return $data ;
        });
          if (sizeof( $bookinData)>0) {
                      try {
                    foreach ($bookinData as $key => $value) {
                       if($value->lexoffice_status==null || $value->lexoffice_status!='paid'  || $value->lexoffice_status!='Paid'){
                            $request = new GuzzleRequest('GET', 'https://api.lexoffice.io/v1/invoices/'.$value->lexoffice_invoice_id, $headers);
                            $res = $client->sendAsync($request)->wait();
                            $res = json_decode($res->getBody());
                            $value->lexoffice_status= $res->voucherStatus;
                            $value->updated_at=$today;
                            $value->update();
                        }
                    }
                     } catch (\Throwable $th) {
                            return response()->json([
                                'success' => true,
                                'balance' => Auth::user()->balance,
                                'due_admin_commission' => Auth::user()->owe_balance,
                                'total_withdrawn' => $total_withdrawn,
                                'net_income' => $total_withdrawn + Auth::user()->balance,
                                'withdraw_methods' => $withdraw_methods,
                                'transactions' => $transactions_Data,
                            ], 200);
                     
                    }
                }
        return response()->json([
            'success' => true,
            'balance' => Auth::user()->balance,
            'due_admin_commission' => Auth::user()->owe_balance,
            'total_withdrawn' => $total_withdrawn,
            'net_income' => $total_withdrawn + Auth::user()->balance,
            'withdraw_methods' => $withdraw_methods,
            'transactions' => $transactions_Data,
        ], 200);
        
    }

    //getAjaxTransaction
    public function getAjaxTransaction(Request $request){
        $transactions = UserTransaction::select()->where('user_id',Auth::user()->id)->orderBy('created_at','desc')->paginate($request->per_page);
        
        return response()->json([
            'success' => true,
            'transactions' => $transactions,
            'total' => $transactions->total(),
            'total_page' => $transactions->lastPage()
        ], 200);
    }

}
