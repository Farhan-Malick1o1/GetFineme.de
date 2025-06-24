<?php

namespace App\Http\Controllers\Api\Customer;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Models\WithdrawalMethod;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
   
    //getAjaxTransaction
    public function getAjaxTransaction(Request $request){
        //dd('here');
        $transactions = UserTransaction::select()->where('user_id', Auth::user()->id)
                    ->orderBy('created_at','desc')->paginate($request->per_page ?? 10);
        
        return response()->json([
            'success' => true,
            'transactions' => $transactions,
            'total' => $transactions->total(),
            'total_page' => $transactions->lastPage()
        ], 200);
    }

}
