<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdminOwe;
use App\Models\FAQ;
use App\Models\Feedback;
use App\Models\RequestForPartner;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class AdminOwesController extends Controller
{
    public function unpaid(Request $request){

        if ($request->ajax()) {
            $data = AdminOwe::groupBy('partner_id')->where('status', 'unpaid')->select();

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('partner_id', function($row){
                        $html = '<div class="d-flex align-items-center">
                                <div class="symbol symbol-45px me-5">
                                    <img src="'.asset($row->partner->avatar).'" alt="'.$row->partner->partner_info->shop_name.'">
                                </div>
                                <div class="d-flex justify-content-start flex-column">
                                    <a href="'.url('salon/'.$row->partner->slug).'" target="_blank" class="text-dark fw-bolder text-hover-primary fs-6">'.$row->partner->partner_info->shop_name.'</a>

                                </div>
                            </div>';
                        return $html;
                    })
                    ->editColumn('address', function($row){
                        return $row->partner->partner_info->address;
                    })
                    ->editColumn('mobile', function($row){
                        return $row->partner->mobile;
                    })
                    ->editColumn('email', function($row){
                        return $row->partner->email;
                    })
                    ->editColumn('created_at', function($row){
                        return strftime('%d %B %Y',strtotime($row->created_at));
                    })
                    ->addColumn('total_amount', function($row){
                        $value = AdminOwe::where('partner_id', $row->partner_id)->sum('amount');
                        return currencyFormat($value);
                    })
                    ->editColumn('status', function($row){
                        if($row->status == "unpaid"){
                            $btn = '<div class="badge badge-light-danger fw-bolder">'.__("Unpaid").'</div>';
                        }else{
                            $btn = '<div class="badge badge-light-success fw-bolder">'.__("Paid").'</div>';

                        }
                        return $btn;
                    })
                    ->addColumn('action', function($row){
                        $btn = '<div class="d-flex justify-content-start flex-shrink-0">
                        <a href="javascript:;" onclick="changeStatus('.$row->partner_id.')"  class="btn btn-danger btn-sm me-1">
                           '.__('Mark as paid').'
                        </a>
                        <a href="'.url('admin/admin-owes/unpaid/invoice/'.$row->partner_id).'"  class="btn btn-warning btn-sm me-1">
                        '.__('Print').'
                        </a>
                        </div>';
                        return $btn;
                    })
                    ->rawColumns(['action','status','partner_id', 'total_amount', 'created_at','mobile','email','address'])
                    ->make(true);
        }


        return view('admin.admin_owes.unpaid');
    }

    public function paid(Request $request){

        if ($request->ajax()) {
            $data = AdminOwe::groupBy('partner_id')->where('status', 'paid')->select();

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('partner_id', function($row){
                        $html = '<div class="d-flex align-items-center">
                                <div class="symbol symbol-45px me-5">
                                    <img src="'.asset($row->partner->avatar).'" alt="'.$row->partner->partner_info->shop_name.'">
                                </div>
                                <div class="d-flex justify-content-start flex-column">
                                    <a href="'.url('salon/'.$row->partner->slug).'" target="_blank" class="text-dark fw-bolder text-hover-primary fs-6">'.$row->partner->partner_info->shop_name.'</a>

                                </div>
                            </div>';
                        return $html;
                    })
                    ->editColumn('address', function($row){
                        return $row->partner->partner_info->address;
                    })
                    ->editColumn('mobile', function($row){
                        return $row->partner->mobile;
                    })
                    ->editColumn('email', function($row){
                        return $row->partner->email;
                    })
                    ->editColumn('updated_at', function($row){
                         return strftime('%d %B %Y',strtotime($row->updated_at));
                    })
                    ->addColumn('total_amount', function($row){
                        $value = AdminOwe::where('partner_id', $row->partner_id)->sum('amount');
                        return currencyFormat($value);
                    })
                    ->editColumn('status', function($row){
                        if($row->status == "unpaid"){
                            $btn = '<div class="badge badge-light-danger fw-bolder">'.__("Unpaid").'</div>';
                        }else{
                            $btn = '<div class="badge badge-light-success fw-bolder">'.__("Paid").'</div>';

                        }
                        return $btn;
                    })
                    ->addColumn('action', function($row){
                        $btn = '<div class="d-flex justify-content-start flex-shrink-0">
                        <a href="'.url('admin/admin-owes/paid/invoice/'.$row->partner_id).'"  class="btn btn-warning btn-sm me-1">
                        '.__('Print').'
                        </a>
                        </div>';
                        return $btn;
                    })
                    ->rawColumns(['action','status','partner_id', 'total_amount', 'address','updated_at','mobile','email'])
                    ->make(true);
        }


        return view('admin.admin_owes.paid');
    }

    public function changeUnpaidStatus($id)
    {
        //dd($id);
        $user = User::find($id);
        $commission = AdminOwe::where(['partner_id'=> $id, 'status' => 'unpaid'])->update([
            'status' => 'paid'
        ]);

        $user->owe_balance = 0;
        $user->update();

        return response(['success' => true,'message' => __('Status Updated Successfully!')]);
    }

    //unpaid invoice
    public function commissionInvoice($type,$id) {
        $partner = User::find($id);
        $commission = AdminOwe::where(['partner_id'=> $id, 'status' => $type])->orderBy('created_at','asc')->get();
        $total_amount = AdminOwe::where(['partner_id'=> $id, 'status' => $type])->sum('amount');
        return view('admin.admin_owes.invoice',compact('partner','commission','total_amount','type'));
    }

    // Request for partner list, comming from app side by h-adil
    public function requestForPartner(Request $request)
    {
        if ($request->ajax()) {
            $data = RequestForPartner::select('request_for_partners.*', 'users.name as user_name') // Assuming the user's name is in the 'name' column of the 'users' table
            ->leftJoin('users', 'request_for_partners.user_id', '=', 'users.id');
//            dd($data);
            //filter
            if(isset($request->status) && $request->status != "all"){
                $data->where('language', $request->status);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function($row){
                    return strftime('%d %B %Y',strtotime($row->created_at));
                })
                ->rawColumns(['created_at'])
                ->make(true);
        }


        return view('admin.request_partner.index');
    }

    // Feedback List, comming from front-side by h-adil
    public function feedback(Request $request)
    {
        if ($request->ajax()) {
            $data = Feedback::select('feedback.*', 'users.name as user_name') // Assuming the user's name is in the 'name' column of the 'users' table
            ->leftJoin('users', 'feedback.user_id', '=', 'users.id');
//            dd($data);
            //filter
            if(isset($request->status) && $request->status != "all"){
                $data->where('language', $request->status);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function($row){
                    return strftime('%d %B %Y',strtotime($row->created_at));
                })
                ->rawColumns(['created_at'])
                ->make(true);
        }


        return view('admin.feedback.index');
    }


}
