<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Helper;
use App\Models\PortfolioImage;
use DataTables,Validator,Auth;
use Carbon\Carbon;
use Image;

class PortfolioController extends Controller
{
    //all category
    public function index(Request $request){

        /*if ($request->ajax()) {
            $data = PortfolioImage::where('user_id', Auth::user()->id)->select();
            //filter status
            if(isset($request->status) && $request->status != "all"){
                $data->where('status',$request->status);
            }

            return DataTables::of($data)
                    //->addIndexColumn()
                    ->editColumn('image_order', function($row){
                        return $row->image_order;
                    })
                    ->editColumn('image', function($row){
                        $img = '<div class="d-flex align-items-center">
                            <!--begin::icon-->
                            <a href="#" class="symbol symbol-50px">
                                <span class="symbol-label" style="background-image:url('.asset($row->image).');"></span>
                            </a>
                            <!--end::icon-->
                        </div>';
                        return $img;
                    })

                    ->editColumn('name', function($row){
                        return $row->name;
                    })

                    ->editColumn('description', function($row){
                        return $row->description;
                    })



                    ->editColumn('status', function($row){
                        if($row->status == "active"){
                            $btn = '<div class="badge badge-light-success fw-bolder">Active</div>';
                        }else{
                            $btn = '<div class="badge badge-light-danger fw-bolder">Deactive</div>';

                        }
                        return $btn;
                    })
                    ->editColumn('created_at', function($row){
                        return $row->created_at->diffForHumans();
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
                        <a href="javascript:;" onclick="deletePortfolio('.$row->id.')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm">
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
                    ->rawColumns(['action','image','name','description','image_order','status','created_at'])
                    ->make(true);
        }*/


        $portfolio_data         =   PortfolioImage::where('user_id', Auth::user()->id)->orderBy('image_order','asc')->get();

        $last_order_data         =   PortfolioImage::where('user_id', Auth::user()->id)->orderBy('image_order','desc')->first();
        $new_image_order        =   1;
        if(isset($last_order_data) && $last_order_data->image_order) {
            $new_image_order    =   $last_order_data->image_order + 1;
        }
//dd($portfolio_data);
        return view('partner.portfolio.index',compact('portfolio_data','new_image_order'));
    }

    // public function save(Request $request) {

    //     $validator = Validator::make($request->all(), [
    //         // 'name' => ['required'],
    //         'icon' => ['mimes:jpg,bmp,png,jpeg','max:'.getOption('MAX_FILE_SIZE_ALLOW')],
    //     ]);

    //     if($validator->fails()){
    //         return response()->json([
    //             'success' => false,
    //             'errors' => $validator->errors()
    //         ], 200);

    //     } else {

    //         $portfolio_image_order    =   PortfolioImage::where('user_id',Auth::user()->id)->orderBy('image_order','desc')->first();

    //         $image_order = 1;

    //         if(isset($request->portfolio_id) &&  $portfolio_image = PortfolioImage::find($request->portfolio_id)){ //update
    //            //dd($request->portfolio_id);
    //             //image upload
    //             if($request->file('icon')){
    //                 //unlink old file
    //                 $photo_path = base_path().'/public/'.$portfolio_image->image;
    //                 //remove domain from url
    //                 $photo_path = str_replace(url('/'), '', $photo_path); // have to remove domain because for api the image path is a link

    //                 if (file_exists($photo_path)){
    //                     unlink($photo_path);
    //                 }

    //                 $image = $request->file('icon');

    //                 $image_name = time().'.'.$image->getClientOriginalExtension();

    //                 $destinationPath = public_path('/uploads/portfolio');

    //                 $imgFile = Image::make($image->getRealPath());

    //                 $imgFile->save($destinationPath.'/'.$image_name);

    //                 $portfolio_image->image = '/uploads/portfolio/'.$image_name;
    //             }

    //            $portfolio_image->name = $request->name ? $request->name : $image_name;

    //             $portfolio_image->description = $request->description ? $request->description : "";

    //             if(isset($request->image_order) && $request->image_order > 0) {
    //                 $image_order    =   $request->image_order;
    //             }
    //             /*else if(isset($portfolio_image_order->image_order) && $portfolio_image_order->image_order > 0){
    //                 $image_order    =   $portfolio_image_order->image_order + 1;
    //             }*/

    //             $portfolio_image->image_order = $image_order;

    //             $portfolio_image->user_id =  Auth::user()->id;

    //             $portfolio_image->updated_at = Carbon::now();

    //             if ($portfolio_image->save())
    //             {
    //                 return response()->json([
    //                     'success' => true,
    //                     'message'=> __('Portfolio updated successfully!')
    //                 ], 200);
    //             }else{
    //                 return response()->json([
    //                     'error' => true,
    //                     'message' => __('Failed!.')
    //                 ]);

    //             }

    //         }else{ //create new

    //             $portfolio_image = new PortfolioImage();

    //             //image upload
    //             if($request->file('icon')) {
    //                 $image = $request->file('icon');
    //                 $image_name = time().'.'.$image->getClientOriginalExtension();

    //                 $destinationPath = public_path('/uploads/portfolio');

    //                 $imgFile = Image::make($image->getRealPath());

    //                 $imgFile->save($destinationPath.'/'.$image_name);

    //                 $portfolio_image->image = '/uploads/portfolio/'.$image_name;
    //             }

    //             $portfolio_image->name = $request->name ? $request->name : $image_name;

    //             $portfolio_image->description = $request->description ? $request->description : "";


    //             if(isset($request->image_order) && $request->image_order > 0) {
    //                 $image_order    =   $request->image_order;
    //             } else if(isset($portfolio_image_order->image_order) && $portfolio_image_order->image_order > 0){
    //                 $image_order    =   $portfolio_image_order->image_order + 1;
    //             }

    //             $portfolio_image->image_order = $image_order;

    //             $portfolio_image->user_id =  Auth::user()->id;

    //             $portfolio_image->created_at = Carbon::now();

    //             if ($portfolio_image->save())
    //             {
    //                 return response()->json([
    //                     'success' => true,
    //                     'message'=> __("Portfolio saved successfully!")
    //                 ], 200);
    //             }
    //             else
    //             {
    //                 return response()->json([
    //                     'error' => true,
    //                     'message' => __('Failed!.')
    //                 ]);

    //             }

    //         }

    //     }

    // }
    public function save(Request $request)
    {
        \Log::info('Save Portfolio Request:', $request->all());
    
        $validator = Validator::make($request->all(), [
            'icon' => ['mimes:jpg,bmp,png,jpeg', 'max:' . getOption('MAX_FILE_SIZE_ALLOW')],
        ]);
    
        if ($validator->fails()) {
            \Log::error('Validation Failed:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        } else {
            \Log::info('Validation Passed');
    
            $portfolio_image_order = PortfolioImage::where('user_id', Auth::user()->id)->orderBy('image_order', 'desc')->first();
            $image_order = 1;
    
            if (isset($request->portfolio_id) && $portfolio_image = PortfolioImage::find($request->portfolio_id)) {
                \Log::info('Updating Existing Portfolio Image:', ['portfolio_id' => $request->portfolio_id]);
    
                // Update existing portfolio image
                if ($request->file('icon')) {
                    $photo_path = base_path() . '/public/' . $portfolio_image->image;
                    $photo_path = str_replace(url('/'), '', $photo_path);
    
                    if (file_exists($photo_path)) {
                        unlink($photo_path);
                    }
    
                    $image = $request->file('icon');
                    $image_name = time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/uploads/portfolio');
                    $imgFile = Image::make($image->getRealPath());
                    $imgFile->save($destinationPath . '/' . $image_name);
                    $portfolio_image->image = '/uploads/portfolio/' . $image_name;
                }
    
                $portfolio_image->name = $request->name ? $request->name : $image_name;
                $portfolio_image->description = $request->description ?? "";
                $portfolio_image->image_order = $request->image_order ?? $image_order;
                $portfolio_image->user_id = Auth::user()->id;
                $portfolio_image->updated_at = Carbon::now();
    
                if ($portfolio_image->save()) {
                    \Log::info('Portfolio Image Updated Successfully:', ['portfolio_id' => $portfolio_image->id]);
    
                    // Recalculate profile quality score
                    $partner = Auth::user()->partner_info;
                    if ($partner) {
                        \App\Helpers\RankingHelper::calculateProfileQuality($partner);
                    }
    
                    return response()->json([
                        'success' => true,
                        'message' => __('Portfolio updated successfully!')
                    ], 200);
                } else {
                    \Log::error('Failed to Update Portfolio Image');
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed!')
                    ]);
                }
            } else {
                \Log::info('Creating New Portfolio Image');
    
                // Create new portfolio image
                $portfolio_image = new PortfolioImage();
    
                if ($request->file('icon')) {
                    $image = $request->file('icon');
                    $image_name = time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/uploads/portfolio');
                    $imgFile = Image::make($image->getRealPath());
                    $imgFile->save($destinationPath . '/' . $image_name);
                    $portfolio_image->image = '/uploads/portfolio/' . $image_name;
                }
    
                $portfolio_image->name = $request->name ? $request->name : $image_name;
                $portfolio_image->description = $request->description ?? "";
                $portfolio_image->image_order = $request->image_order ?? ($portfolio_image_order->image_order + 1 ?? 1);
                $portfolio_image->user_id = Auth::user()->id;
                $portfolio_image->created_at = Carbon::now();
    
                if ($portfolio_image->save()) {
                    \Log::info('Portfolio Image Created Successfully:', ['portfolio_id' => $portfolio_image->id]);
    
                    // Recalculate profile quality score
                    $partner = Auth::user()->partner_info;
                    if ($partner) {
                        \App\Helpers\RankingHelper::calculateProfileQuality($partner);
                    }
    
                    return response()->json([
                        'success' => true,
                        'message' => __('Portfolio saved successfully!')
                    ], 200);
                } else {
                    \Log::error('Failed to Create Portfolio Image');
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed!')
                    ]);
                }
            }
        }
    }



    //getCategory
    public function getPortfolio($id){
        $data = PortfolioImage::find($id);
        return response($data);
    }

    //deleteCategory
    // public function delete($id){
    //     $portfolio_image = PortfolioImage::find($id);
    //      //unlink old file
    //      $photo_path = base_path().'/public/'.$portfolio_image->image;
    //     //remove domain from url
    //     $photo_path = str_replace(url('/'), '', $photo_path); // have to remove domain because for api the image path is a link
    //      if (file_exists($photo_path)){
    //          unlink($photo_path);
    //      }

    //      $portfolio_image->delete();

    //     return response()->json([
    //         'success' => true,
    //         'message'=> 'Protfolio deleted successfully!'
    //     ], 200);
    // }
    public function delete($id)
    {
        $portfolio_image = PortfolioImage::find($id);
    
        if ($portfolio_image) {
            // Unlink old file
            $photo_path = base_path() . '/public/' . $portfolio_image->image;
            $photo_path = str_replace(url('/'), '', $photo_path);
    
            if (file_exists($photo_path)) {
                unlink($photo_path);
            }
    
            $portfolio_image->delete();
    
            // Recalculate profile quality score
            $partner = Auth::user()->partner_info;
            if ($partner) {
                \App\Helpers\RankingHelper::calculateProfileQuality($partner);
            }
    
            return response()->json([
                'success' => true,
                'message' => __('Portfolio deleted successfully!')
            ], 200);
        } else {
            return response()->json([
                'error' => true,
                'message' => __('Portfolio not found!')
            ]);
        }
    }
    public function updatePortfolioOrder(Request $request)
    {

        foreach ($request->order as $key => $order) {
            PortfolioImage::where('id', $order)->update(['image_order' => $key + 1]);
        }

        // Validate the request data
        /*$request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:portfolios,id', // Adjust the table name as needed
            'order.*.image_order' => 'required|integer'
        ]);

        // Process each reordered item
        foreach ($request->order as $item) {
            Portfolio::where('id', $item['id'])->update(['image_order' => $item['image_order']]);
        }*/

        return response()->json(['success' => true, 'message' => 'Order updated successfully']);
    }

}
