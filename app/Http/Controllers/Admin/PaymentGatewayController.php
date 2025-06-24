<?php

namespace App\Http\Controllers\Admin;

use Image;
use App\Helper;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use DataTables,Validator,Auth;
use App\Http\Controllers\Controller;

class PaymentGatewayController extends Controller
{
     //all payment gateway
     public function index(Request $request){
        if ($request->ajax()) {
            //dd('ok');
            $data = PaymentMethod::select();

            //filter
            if(isset($request->status) && $request->status != "all"){
                $data->where('enabled',$request->status);
            }

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('enabled', function($row){
                        if($row->enabled == "1"){
                            $btn = '<div class="badge badge-light-success fw-bolder">'.__('Enabled').'</div>';
                        }else{
                            $btn = '<div class="badge badge-light-danger fw-bolder">'.__('Disable').'</div>';

                        }
                        return $btn;
                    })
                    ->editColumn('created_at', function($row){
                        return strftime('%d %B %Y',strtotime($row->created_at));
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
                        <a href="javascript:;" onclick="deleteGateway('.$row->id.')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen027.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </a>
                    </div>';
                        return $btn;
                    })
                    ->rawColumns(['action','enabled', 'created_at'])
                    ->make(true);
        }

        return view('admin.payment_gateway.index');
    }

    public function save(Request $request){
        //dd($request->toArray());

        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'type' => ['required'],
            'enabled' => ['required'],
            'sandbox' => ['required'],
            'fee' => ['required'],
            'email' => ['required'],
            'key' => ['required'],
            'key_secret' => ['required'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{

            if(isset($request->payment_gateway_id) &&  $payment_method = PaymentMethod::find($request->payment_gateway_id)){ //update

                $payment_method->name = $request->name;
                $payment_method->type = $request->type;
                $payment_method->fee = $request->fee;
                $payment_method->email = $request->email;
                $payment_method->key_secret = $request->key_secret;
                $payment_method->key = $request->key;
                $payment_method->sandbox = $request->sandbox;
                $payment_method->enabled =  $request->enabled;
                $payment_method->updated_at = Carbon::now();
                if ($payment_method->update())
                {
                    return response()->json([
                        'success' => true,
                        'message'=> __('Payment Method updated successfully!')
                    ], 200);
                }else{
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed!.')
                    ]);

                }

             }
            //else{ //create new
            //     $payment_method = new Product();
            //     $payment_method->user_id = Auth::user()->id;
            //     $payment_method->name = $request->name;
            //     $payment_method->slug = Helper::slugGenerate($request->name);
            //     $payment_method->price = $request->price;
            //     $payment_method->duration_minutes = $request->duration_minutes;
            //     $payment_method->duration_hours = $request->duration_hours;
            //     $payment_method->details = $request->details;
            //     $payment_method->category_id = $request->category_id;
            //     $payment_method->status =  $request->status;

            //     $payment_method->created_at = Carbon::now();
            //     //image upload
            //     if($request->file('thumbnail')){
            //         $image = $request->file('thumbnail');
            //         $image_name = time().'.'.$image->getClientOriginalExtension();

            //         $destinationPath = public_path('/uploads/products');

            //         $imgFile = Image::make($image->getRealPath());

            //         $imgFile->resize(150, 150, function ($constraint) {
            //             $constraint->aspectRatio();
            //         })->save($destinationPath.'/'.$image_name);

            //         //for upload original
            //         // $destinationPath = public_path('/uploads/products');
            //         //$image->move($destinationPath, $image_name);
            //         $payment_method->image = '/uploads/products/'.$image_name;
            //     }


            //     if ($payment_method->save())
            //     {
            //         return response()->json([
            //             'success' => true,
            //             'message'=> 'Service saved successfully!'
            //         ], 200);
            //     }else{
            //         return response()->json([
            //             'error' => true,
            //             'message' => 'Failed!.'
            //         ]);

            //     }

            //}

        }

    }

    //getProduct
    public function getGateway($id){
        $data = PaymentMethod::find($id);
        return response($data);
    }

    //delete
    public function delete($id){
        //dd($id);
        $payment_method = PaymentMethod::find($id);
         //unlink old file
        //  $photo_path = base_path().'/public/'.$payment_method->image;
        //  if (file_exists($photo_path)){
        //      unlink($photo_path);
        //  }

         $payment_method->delete();

        return response()->json([
                        'success' => true,
                        'message'=> __('Payment Method deleted successfully!')
                    ], 200);
    }
}
