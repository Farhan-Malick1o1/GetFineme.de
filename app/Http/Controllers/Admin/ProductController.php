<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Setting;
use App\Helper;
use DataTables,Validator,Auth;
use Carbon\Carbon;
use Image;



class ProductController extends Controller
{
    //all services page
    public function index(Request $request){
        if ($request->ajax()) {
            // dd('ok');
            $data = Product::select();

            if(isset($request->status) && $request->status != "all"){
                $data->where('status', $request->status);
            }

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('category_id', function($row){
                        $btn = '<div class="badge badge-light-info fw-bolder">'.$row->category->name.'</div>';
                        return $btn;
                    })
                    ->editColumn('user_id', function($row){
                        $val = '<a href="#">'.$row->partner->shop_name.'</a>';
                        return $val;
                    })
                    ->editColumn('price', function($row){
                        return Setting::getOption('currency').$row->price;
                    })
                    ->editColumn('created_at', function($row){
                        return strftime('%d %B %Y',strtotime($row->created_at));
                    })
                    ->editColumn('duration', function($row){
                        $result = '';
                        if($row->duration > 60){
                            $result .=  round($row->duration/'60', '2').' hour ';
                        }
                        if($row->duration < 60){
                            $result .= $row->duration.' minutes';
                        }
                        return $result;
                    })
                    ->editColumn('status', function($row){
                        if($row->status == "active"){
                            $btn = '<div class="badge badge-light-success fw-bolder">'.__('Active').'</div>';
                        }else{
                            $btn = '<div class="badge badge-light-danger fw-bolder">'.__('Deactive').'</div>';

                        }
                        return $btn;
                    })
                    ->editColumn('name', function($row){
                        $img = '<div class="d-flex align-items-center">
                            <!--begin::Thumbnail-->
                            <a href="#" class="symbol symbol-50px">
                                <span class="symbol-label" style="background-image:url('.asset($row->image).');"></span>
                            </a>
                            <!--end::Thumbnail-->
                            <div class="ms-5">
                                <!--begin::Title-->
                                <a href="#" class="text-gray-800 text-hover-primary fs-5 fw-bolder">'.$row->name.'</a>
                                <!--end::Title-->
                            </div>
                        </div>';
                        return $img;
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
                    ->rawColumns(['action','status','category_id','created_at','duration','name', 'user_id'])
                    ->make(true);
        }

        $categories = Category::where('status', 1)->orderBy('name','asc')->get();

        return view('admin.products.index',compact('categories'));
    }

    public function save(Request $request){

        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'category_id' => ['required'],
            'price' => ['required','min:0'],
            'duration_hours' => ['required','min:0'],
            'duration_minutes' => ['required','min:0'],
            // 'details' => ['required'],
            'status' => ['required'],
            'thumbnail' => ['mimes:jpg,bmp,png,jpeg'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{

            if(isset($request->product_id) &&  $product = Product::find($request->product_id)){ //update

                $product->name = $request->name;
                $product->price = str_replace(',','.',$request->price);
                $product->old_price = isset($request->old_price) ? str_replace(',','.',$request->old_price) : 0;
                $product->duration_minutes = $request->duration_minutes;
                $product->duration_hours = $request->duration_hours;
                $product->details = isset($request->details) ? $request->details : '';
                $product->category_id = $request->category_id;
                $product->status =  $request->status;
                $product->updated_at = Carbon::now();

                //image upload
                // if($request->file('thumbnail')){
                //     //unlink old file
                //     $photo_path = base_path().'/public/'.$product->image;
                //     if (file_exists($photo_path)){
                //         unlink($photo_path);
                //     }

                //     $image = $request->file('thumbnail');
                //     $image_name = time().'.'.$image->getClientOriginalExtension();

                //     $destinationPath = public_path('/uploads/products');

                //     $imgFile = Image::make($image->getRealPath());

                //     $imgFile->resize(150, 150, function ($constraint) {
                //         $constraint->aspectRatio();
                //     })->save($destinationPath.'/'.$image_name);
                //     //$image->move($destinationPath, $image_name);
                //     $product->image = '/uploads/products/'.$image_name;
                // }


                if ($product->update())
                {
                    return response()->json([
                        'success' => true,
                        'message'=> __('Service updated successfully!')
                    ], 200);
                }else{
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed!.')
                    ]);

                }

            }else{ //create new
                $product = new Product();
                $product->user_id = Auth::user()->id;
                $product->name = $request->name;
                $product->slug = Helper::slugGenerate($request->name);
                $product->price = str_replace(',','.',$request->price);
                $product->old_price = isset($request->old_price) ? str_replace(',','.',$request->old_price) : 0;
                $product->duration_minutes = $request->duration_minutes;
                $product->duration_hours = $request->duration_hours;
                $product->details = isset($request->details) ? $request->details : '';
                $product->category_id = $request->category_id;
                $product->status =  $request->status;

                $product->created_at = Carbon::now();
                //image upload
                //if($request->file('thumbnail')){
                //     $image = $request->file('thumbnail');
                //     $image_name = time().'.'.$image->getClientOriginalExtension();

                //     $destinationPath = public_path('/uploads/products');

                //     $imgFile = Image::make($image->getRealPath());

                //     $imgFile->resize(150, 150, function ($constraint) {
                //         $constraint->aspectRatio();
                //     })->save($destinationPath.'/'.$image_name);

                //     //for upload original
                //     // $destinationPath = public_path('/uploads/products');
                //     //$image->move($destinationPath, $image_name);
                //     $product->image = '/uploads/products/'.$image_name;
                // }


                if ($product->save())
                {
                    return response()->json([
                        'success' => true,
                        'message'=> __('Service saved successfully!')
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

    //getProduct
    public function getProduct($id){
        $data = Product::find($id);
        return response($data);
    }

    //delete
    public function delete($id){
        //dd($id);
        $product = Product::find($id);
         //unlink old file
         // $photo_path = base_path().'/public/'.$product->image;
         // if (file_exists($photo_path)){
         //     unlink($photo_path);
         // }

         $product->delete();

        return response()->json([
                        'success' => true,
                        'message'=> __('Service deleted successfully!')
                    ], 200);
    }

}
