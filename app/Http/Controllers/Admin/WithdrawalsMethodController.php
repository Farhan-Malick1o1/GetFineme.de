<?php

namespace App\Http\Controllers\Admin;

use Validator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\WithdrawalMethod;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use App\Events\NotificationMailSend;
use App\Notifications\UserNotification;

class WithdrawalsMethodController extends Controller
{
    //all method
    public function index(Request $request){

        if ($request->ajax()) {
            $data = WithdrawalMethod::select();

            //filter
            if(isset($request->status) && $request->status != "all"){
                $status = $request->status == 1 ? 'active' : 'deactive';
                $data->where('status', $status);
            }

            return DataTables::of($data)
                    ->addIndexColumn()

                    ->editColumn('created_at', function($row){
                        return strftime('%d %B %Y',strtotime($row->created_at));
                    })
                    ->editColumn('status', function($row){
                        if($row->status == 'active'){
                            $html = '<span class="badge badge-light-success fw-bolder">'.__('Active').'</span>';
                        }else if($row->status == 'deactive'){
                            $html = '<span  class="badge badge-light-danger fw-bolder">'.__('Deactive').'</span>';
                        }else{
                            $html = '<div class="d-flex justify-content-end flex-shrink-0">
                            <button data-id="'.$row->id.'" data-status="1" class="statusUpdate badge badge-light-success btn">'.__('Accept').'</button>
                            <button data-id="'.$row->id.'" data-status="2" class="statusUpdate badge mx-2 badge-light-danger btn">'.__('Reject').'</button>
                            </div>';
                        }

                        return  $html;
                    })
                    ->addColumn('action', function($row){
                        $btn = '<div aria-label="..." role="group" class="btn-group btn-group">
                        <a href="javascript:;" onclick="view('.$row->id.')" class="btn btn-success btn-sm  kt-font-light editBtn" >
                        '.__('View').'
                        </a>

                    </div>';
                        return $btn;
                    })
                    ->rawColumns(['action','status', 'created_at'])
                    ->make(true);
        }


        return view('admin.withdrawals.withdrawals_method');
    }


    //getMethod
    public function get($id){
        $data = WithdrawalMethod::find($id);
        $view = view('admin.includes.withdrawal_modal', compact('data'));
        return $view->render();
    }

    //update method status
    public function updateStatus(Request $request)
    {
        //dd($request->all());
        $method = WithdrawalMethod::find($request->id);

        if($request->status == 1){
            $method->status = 'active';
            $method->save();
            $notification_title =__('Your payment method has been accepted');
        }
        else{
            $method->status = 'deactive';
            $method->save();
            $notification_title =__('Your payment method has been rejected');
        }

        //############ Start >> send notificaiton to partner  by pusher
        $notify_user = User::find($method->user_id);
        $details_link = url($notify_user->role_name.'/payment-methods/');
        $notify_user->notify(new UserNotification($notify_user, [], $notification_title,$details_link));
        //############ End >> send notificaiton to partner  by pusher

        //1=data, 2= mail type, 3 = booking based on mail templates table,
        NotificationMailSend::dispatch($notify_user,'partner_payment_method_status', $notification_title);


        return response(['success' => true,'message' => __('Status Updated Successfully!')]);
    }


}
