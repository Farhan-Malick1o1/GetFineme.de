<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Models\WithdrawalMethod;
use Auth,Carbon\Carbon;

class TransactionController extends Controller
{
    //earnings
    public function transactions(){
        return view('user.transactions.index');
    }

    //getAjaxTransaction
    public function getAjaxTransaction(Request $request){
            $transactions = UserTransaction::select()->where('user_id',Auth::user()->id)->orderBy('created_at','desc')->paginate($request->per_page);
            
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
