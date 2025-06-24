<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use DataTables,Validator,Auth;
use Carbon\Carbon;

class PlanController extends Controller
{
    //all category
    public function index(Request $request){

        if ($request->ajax()) {
            $data = Plan::select();

            //filter
            if(isset($request->status) && $request->status != "all"){
                $data->where('status', $request->status);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('name', function($row){
                    $img = '<div class="d-flex align-items-center">
                            <!--begin::icon-->
                            <a href="#" class="symbol symbol-50px">
                                <span class="symbol-label" style="background-image:url('.asset($row->image).');"></span>
                            </a>
                            <!--end::icon-->
                            <div class="ms-5">
                                <!--begin::Title-->
                                <a href="#" class="text-gray-800 text-hover-primary fs-5 fw-bolder">'.$row->name.'</a>
                                <!--end::Title-->
                            </div>
                        </div>';
                    return $img;
                })
                ->editColumn('price', function($row){
                    return $row->price;
                })
                ->editColumn('created_at', function($row){
                    return strftime('%d %B %Y',strtotime($row->created_at));
                })
                ->editColumn('status', function($row){
                    if($row->status == "1"){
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
                ->rawColumns(['action','status','name', 'created_at','shop_name'])
                ->make(true);
        }


        return view('admin.plan.index');
    }

    public function save(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'price' => ['required'],
            'status' => ['required'],
            'duration' => ['required'],
            'icon' => ['mimes:jpg,bmp,png,jpeg'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{

            if(isset($request->plan_id) &&  $plan = Plan::find($request->plan_id)){ //update
                //dd($request->category_id);
                $plan->name = $request->name;
                $plan->price = $request->price;
                $plan->monthly_discount = $request->monthly_discount;
                $plan->yearly_price = $request->yearly_price;
                $plan->yearly_discount = $request->yearly_discount;
                $plan->data = json_encode($request->desc);
                $plan->status =  $request->status;
                $plan->duration =  $request->duration;
                $plan->updated_at = Carbon::now();

                //image upload
                if($request->file('icon')){
                    //unlink old file
                    $photo_path = base_path().'/public/'.$plan->image;
                    if (file_exists($photo_path)){
                        unlink($photo_path);
                    }

                    $image = $request->file('icon');
                    $image_name = time().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/plan');

                    // $imgFile = Image::make($image->getRealPath());

                    // $imgFile->resize(150, 150, function ($constraint) {
                    //     $constraint->aspectRatio();
                    // })->save($destinationPath.'/'.$image_name);

                    $image->move($destinationPath, $image_name);
                    $plan->image = '/uploads/plan/'.$image_name;
                }


                if ($plan->update())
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

                $plan = new Plan();

                $plan->name = $request->name;
                $plan->price = $request->price;
                $plan->monthly_discount = $request->monthly_discount;
                $plan->yearly_price = $request->yearly_price;
                $plan->yearly_discount = $request->yearly_discount;
                $plan->data = json_encode($request->desc);

                $plan->status =  $request->status;
                $plan->duration =  $request->duration;
                $plan->created_at = Carbon::now();
                //image upload
                if($request->file('icon')){
                    $image = $request->file('icon');
                    $image_name = time().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/plan');

                    // $imgFile = Image::make($image->getRealPath());

                    // $imgFile->resize(150, 150, function ($constraint) {
                    //     $constraint->aspectRatio();
                    // })->save($destinationPath.'/'.$image_name);

                    //for upload original
                    // $destinationPath = public_path('/uploads/products');
                    $image->move($destinationPath, $image_name);
                    $plan->image = '/uploads/plan/'.$image_name;
                }


                if ($plan->save())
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
        $data = Plan::find($id);
        return response($data);
    }

    //deleteCategory
    public function delete($id){
        $plan = Plan::find($id);
        //unlink old file
        $photo_path = base_path().'/public/'.$plan->image;
        if (file_exists($photo_path)){
            unlink($photo_path);
        }

        $plan->delete();

        return response()->json([
            'success' => true,
            'message'=> __('Category deleted successfully!')
        ], 200);
    }
}
