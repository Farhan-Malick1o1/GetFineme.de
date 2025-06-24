<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Withdrawal;
use App\Models\User;
use App\Models\UserTransaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use App\Events\NotificationMailSend;
use App\Notifications\UserNotification;

class WithdrawalsController extends Controller
{
    //all Withdrawals
    public function index(Request $request){

        if ($request->ajax()) {
            $data = Withdrawal::select();

            if(isset($request->status) && $request->status != "all"){
                $data->where('status', $request->status);
            }

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('user_id', function($row){
                        $val = ''.$row->user->name.'';
                        return $val;
                    })
                    ->editColumn('created_at', function($row){
                        return strftime('%d %B %Y',strtotime($row->created_at));
                    })
                    ->editColumn('withdrawal_method', function($row){
                        return $row->withdrawalMethod->method;
                    })
                    ->editColumn('amount', function($row){
                        return currencyFormat($row->amount);
                    })
                    ->editColumn('status', function($row){
                        if($row->status == "pending"){
                            $btn = '<div class="badge badge-light-warning fw-bolder">'.__('Pending').'</div>';
                        }else if($row->status == "accepted"){
                            $btn = '<div class="badge badge-light-success fw-bolder">'.__('Accepted').'</div>';
                        }else{
                            $btn = '<div class="badge badge-light-danger fw-bolder">'.__('Rejected').'</div>';
                        }
                        return $btn;
                    })
                    ->editColumn('tnx_id', function($row){
                        if($row->tnx_id == ""){
                            $btn = '<div class="badge badge-light-warning fw-bolder">'.__('Null').'</div>';
                        }else{
                            $btn = '<div class="badge badge-light-success fw-bolder">#'.$row->tnx_id.'</div>';
                        }
                        return $btn;
                    })
                    ->addColumn('action', function($row){
                        if($row->status == "pending"){
                            $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                            <a href="javascript:;" onclick="edit('.$row->id.')" class="btn btn-primary">'.__('Accept/Reject').'</a>
                            </div>';
                        }else{
                            if($row->status == "pending"){
                                $btn = '<div class="badge badge-light-warning fw-bolder">'.__('Pending').'</div>';
                            }else if($row->status == "accepted"){
                                $btn = '<div class="badge badge-light-success fw-bolder">'.__('Accepted').'</div>';
                            }else{
                                $btn = '<div class="badge badge-light-danger fw-bolder">'.__('Rejected').'</div>';
                            }
                        }
                        return $btn;
                    })
                    ->rawColumns(['action','status','user_id', 'tnx_id', 'created_at','withdrawal_method','amount'])
                    ->make(true);
        }


        return view('admin.withdrawals.index');
    }

    public function save(Request $request){
        $validator = Validator::make($request->all(), [
            'tnx_id' => ['required'],
            'status' => ['required'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{

            if(isset($request->withdrawal_id) &&  $withdrawal = Withdrawal::find($request->withdrawal_id)){ //update
                if($withdrawal->status == "pending"){
                    $withdrawal->tnx_id = $request->tnx_id;
                    $withdrawal->status =  $request->status;
                    $withdrawal->updated_at = Carbon::now();
                    if($request->status == "accepted"){
                            $notification_title =__('Your payout request has been accepted');
                           //create transaction for partner
                            $transaction = new UserTransaction();
                            $transaction->transaction_id = transactionIdGenerate();
                            $transaction->booking_id =  0;
                            $transaction->user_id =  $withdrawal->user_id;
                            $transaction->amount = $withdrawal->amount;
                            $transaction->type = 'credit';
                            $transaction->details = __('Withdrawal Completed Successfully');
                            $transaction->created_at = Carbon::now();
                            $transaction->save();
                    }else if($request->status == "rejected"){
                        $notification_title =__('Your payout request has been rejected');
                        //create transaction for partner
                         $transaction = new UserTransaction();
                         $transaction->transaction_id = transactionIdGenerate();
                         $transaction->booking_id =  0;
                         $transaction->user_id =  $withdrawal->user_id;
                         $transaction->amount = $withdrawal->amount;
                         $transaction->type = 'credit';
                         $transaction->details = __('Withdrawal Request Has Been Canceled');
                         $transaction->created_at = Carbon::now();
                         $transaction->save();
    
                         $user = User::find($withdrawal->user_id);
                         $user->balance = $user->balance + $withdrawal->amount;
                         $user->save();
                    }
        
        
                    if ($withdrawal->update())
                    {
                        //############ Start >> send notificaiton to partner  by pusher
                        $notify_user = User::find($withdrawal->user_id);
                        $details_link = url($notify_user->role_name.'/earnings');
                        $notify_user->notify(new UserNotification($notify_user, [], $notification_title,$details_link));
                        //############ End >> send notificaiton to partner  by pusher

                        //1=data, 2= mail type, 3 = booking based on mail templates table,
                        NotificationMailSend::dispatch($notify_user,'partner_payout_status', $notification_title);

                        return response()->json([
                            'success' => true,
                            'message'=> __('Withdrawal updated successfully!')
                        ], 200);
                    }
                }

            }
        }

        return response()->json([
            'error' => true,
            'message' => __('Failed!')
        ]);

    }

    //getCategory
    public function get($id){
        $data = Withdrawal::find($id);
        return response($data);
    }
}
