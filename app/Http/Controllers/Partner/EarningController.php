<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Models\Withdrawal;
use App\Models\Booking;
use App\Models\WithdrawalMethod;
use Auth,Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
class EarningController extends Controller
{
    //earnings
    public function earnings(){
                      
        $total_withdrawn = Auth::user()->partner_info->total_earnings - Auth::user()->balance;
        $withdraw_methods =  WithdrawalMethod::where('user_id',Auth::user()->id)->where('status','active')->orderBy('isPrimary','desc')->get();
          $client = new Client();
                $headers = [
                'Authorization' => 'Bearer '.env('LEX_OFFICE_API'),
                'Accept' => 'application/json'
                ];
                    $today = Carbon::today();
                    // $bookinData=Booking::where('partner_id',auth()->user()->id)->where('lexoffice_invoice_id','!=',null)->whereIn('lexoffice_status',['draft',null])->get();
                    $bookinData=Booking::where('partner_id',auth()->user()->id)->where('lexoffice_invoice_id','!=',null)
                    ->whereDate('updated_at', '!=', $today)->get();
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
                       return view('partner.earnings.index',compact('total_withdrawn','withdraw_methods'));
                    }
                }
                
                // dd($lexoffice_invoice_id,$res->voucherStatus);

        return view('partner.earnings.index',compact('total_withdrawn','withdraw_methods'));
    }

    //getAjaxTransaction
    public function getAjaxTransaction(Request $request){

            $transactions = UserTransaction::with('booking')->where('user_id',Auth::user()->id)->orderBy('created_at','desc')->paginate($request->per_page);
            
            $view = view('includes.partner.transactions-list', [
                'transactions' => $transactions
            ])->render();
      

            return response([
                'html' => $view,
                'total' => $transactions->total(),
                'total_page' => $transactions->lastPage()
            ]);
    }

}
