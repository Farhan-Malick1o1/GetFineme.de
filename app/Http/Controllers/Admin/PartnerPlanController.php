<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\PlanSubscription;
use Illuminate\Http\Request;
use DataTables,Validator,Auth;
use Carbon\Carbon;

class PartnerPlanController extends Controller
{
    //all category
    public function index(Request $request,$id=null){
        //dd($id);
        if ($request->ajax()) {
            $data = PlanSubscription::with('plan')->where('user_id',$request->user_id)->select();
            //filter
            if(isset($request->status) && $request->status != "all") {
                if ($request->status == "captured") {
                    $data->where('status', $request->status);
                } else {
                    $data->where('status','!=', "captured");
                }
            }

            return DataTables::of($data)
                ->addIndexColumn()

                ->editColumn('plan_id', function($row){
                    return $row->plan->name;
                })

                ->editColumn('price', function($row){
                    return $row->price;
                })

				->editColumn('duration', function($row){
                    return $row->duration;
                })

				->editColumn('expiry_time', function($row){
                    return strftime('%d %B %Y',strtotime($row->expiry_time));
                })

				->editColumn('pay_with', function($row){
                    return $row->pay_with;
                })

				->editColumn('auto_subscription', function($row){
					if($row->auto_subscription == "1" || $row->auto_subscription == 1){
                        $btn = '<div class="badge badge-light-success fw-bolder">'.__("Active").'</div>';
                    }else{
                        $btn = '<div class="badge badge-light-danger fw-bolder">'.__("Deactive").'</div>';

                    }
                    return $btn;
                })

                ->editColumn('created_at', function($row){
                    return strftime('%d %B %Y',strtotime($row->created_at));
                })

                ->editColumn('status', function($row){
                    if($row->status == "captured"){
                        $btn = '<div class="badge badge-light-success fw-bolder">'.__("Active").'</div>';
                    }else{
                        $btn = '<div class="badge badge-light-danger fw-bolder">'.__("Deactive").'</div>';
                    }
                    return $btn;
                })

                ->addColumn('action', function($row){
                    $btn = '<div class="d-flex justify-content-start flex-shrink-0">
                        <a href="javascript:;" onclick="edit('.$row->id.')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                            <!--begin::Svg Icon | path: icons/duotune/art/art005.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black"></path>
                                    <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </a>
                    </div>';
                    return $btn;
                })
                ->rawColumns(['action','status','plan_id','duration', 'expiry_time' ,'pay_with','auto_subscription','created_at','shop_name'])
                ->make(true);
        }

		$plans = Plan::where('price','>',0)->where('status',1)->get();
        if(isset($id)){
            $user_id = $id;
        }else{
            $user_id = $request->user_id;
        }
        return view('admin.partner_plan.index', compact('plans', 'user_id'));
    }

    public function save(Request $request){
        $validator = Validator::make($request->all(), [
            'plan_id' => ['required'],
            //'price' => ['required'],
            'duration' => ['required'],
            'user_id' => ['required'],

        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{

            $date       = Carbon::now();
            $plan       = Plan::find($request->plan_id);

            if($request->duration == "Monthly"){
                $amount = $plan->price;
                $discount = $plan->monthly_discount;
                $expiryDate = $date->addMonth(1);
            }else if($request->duration == "Yearly"){
                $amount = $plan->yearly_price;
                $discount = $plan->yearly_discount;
                $expiryDate = $date->addYear(1);
            }
            $price = $this->getPlanAmount($amount, $discount);

            $subplan    = PlanSubscription::find($request->id);

            if(isset($subplan)){ //update

                $subplan->plan_id       = $request->plan_id;
                $subplan->price         = $price;
                $subplan->duration      = $request->duration;
                $subplan->expiry_time   = $expiryDate;
                $subplan->user_id       = $request->user_id;
                $subplan->status        = $request->status;
                $subplan->pay_with      = "Admin";
                $subplan->updated_at    = Carbon::now();

                if ($subplan->update())
                {
                    return response()->json([
                        'success' => true,
                        'message'=> __('Plan updated successfully!')
                    ], 200);
                }else{
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed!.')
                    ]);

                }

            }else{ //create new

//                dd($request->all());
                $subplan                = new PlanSubscription();
                $subplan->plan_id       = $request->plan_id;
                $subplan->price         = $price;
                $subplan->duration      = $request->duration;
                $subplan->expiry_time   = $expiryDate;
                $subplan->user_id       = $request->user_id;
				$subplan->status        =  "captured";
                $subplan->pay_with      = "Admin";
                $subplan->created_at    = Carbon::now();
                //image upload

                if ($subplan->save())
                {
                    return response()->json([
                        'success' => true,
                        'message'=> __("Plan saved successfully!")
                    ], 200);
                }else{
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed!.')
                    ]);

                }

            }

        }

    }

    //getPlan
    public function getPlan($id){

        $data = PlanSubscription::with('plan')->where('id',$id)->first();
        return response($data);
    }

    public function getPlanAmount($amount, $discount){

        $discount_val = 0;
        if(isset($amount) && $amount > 0 && $discount > 0)
        {
            $afterdiscount_percentage  = 100 - intval($discount);
            $discount_val = ($amount * 100)/$afterdiscount_percentage;
        }else{
            $discount_val = $amount;
        }
        return $discount_val;
    }

    //deleteCategory
    public function delete($id){
        $plan = PlanSubscription::find($id);
        //unlink old file

        $plan->delete();

        return response()->json([
            'success' => true,
            'message'=> __('Plan deleted successfully!')
        ], 200);
    }
}
