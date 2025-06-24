<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Setting;
use App\Helper;
use DataTables,Validator,Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

use Image;
use DB;
class ProductController extends Controller
{
    //all services page
    // public function index(Request $request){
    //     if ($request->ajax()) {
    //         $data = Product::select()->where('user_id',Auth::user()->id);
    //          //filter status
    //          if(isset($request->status) && $request->status != "all"){
    //             $data->where('status',$request->status);
    //         }
    //         return DataTables::of($data)
    //                 ->addIndexColumn()
    //                 ->editColumn('category_id', function($row){
    //                     $btn = '<div class="badge badge-light-info fw-bolder">'.@$row->category->name.'</div>';
    //                     return $btn;
    //                 })
    //                 ->editColumn('parent_cat_id', function($row){
    //                     $parent = Category::where('id',$row->parent_cat_id)->first();
    //                     $btn = '<div class="badge badge-light-success fw-bolder">'.@$parent->name.'</div>';
    //                     return $btn;
    //                 })
    //                 ->editColumn('service_type', function($row){
    //                     if($row->service_type == "on-demand"){
    //                         $btn = 'Preis Auf Anfrage';
    //                     }else{
    //                         $btn = 'Preis festlegen';
    //                     }
    //                     return $btn;
    //                 })
    //                 ->editColumn('old_price', function($row){
    //                     return Setting::getOption('currency').$row->old_price;
    //                 })
    //                 ->editColumn('price', function($row){
    //                     return Setting::getOption('currency').$row->price;
    //                 })
    //                 ->editColumn('created_at', function($row){
    //                     return $row->created_at->diffForHumans();
    //                 })
    //                 ->editColumn('duration', function($row){
    //                     return durationFormat($row->duration_minutes, $row->duration_hours);
    //                 })

    //                 ->editColumn('status', function($row){
    //                     if($row->status == "active"){
    //                         $btn = '<div class="badge badge-light-success fw-bolder">Active</div>';
    //                     }else{
    //                         $btn = '<div class="badge badge-light-danger fw-bolder">Deactive</div>';

    //                     }
    //                     return $btn;
    //                 })
    //                 ->editColumn('name', function($row){
    //                     $img = '<a href="#" class="text-gray-800 text-hover-primary fs-5 fw-bolder">'.$row->name.'</a>';
    //                     return $img;
    //                 })
    //                 ->addColumn('action', function($row){
    //                     $btn = '<div class="d-flex justify-content-start flex-shrink-0">
    //                     <a href="javascript:;" onclick="edit('.$row->id.')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
    //                         <!--begin::Svg Icon | path: icons/duotune/art/art005.svg-->
    //                         <span class="svg-icon svg-icon-3">
    //                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
    //                                 <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black"></path>
    //                                 <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="black"></path>
    //                             </svg>
    //                         </span>
    //                         <!--end::Svg Icon-->
    //                     </a>
    //                     <a href="javascript:;" onclick="deleteProduct('.$row->id.')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm">
    //                         <!--begin::Svg Icon | path: icons/duotune/general/gen027.svg-->
    //                         <span class="svg-icon svg-icon-3">
    //                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
    //                                 <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
    //                                 <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
    //                                 <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
    //                             </svg>
    //                         </span>
    //                         <!--end::Svg Icon-->
    //                     </a>

    //                 </div>';
    //                     return $btn;
    //                 })
    //                 ->rawColumns(['action','status','category_id','parent_cat_id','created_at','duration','name'])
    //                 ->make(true);
    //     }

    //     $categories = Category::where('status',1)->where('user_id',Auth::user()->id)->where('parent_id',0)->orderBy('name','asc')->get();
    //     $employees = Auth::user()->employees;


    //     return view('partner.service.service_index',compact('categories','employees'));
    // }
    public function index(Request $request){
        if ($request->ajax()) {
            $data = Product::select()->where('user_id', Auth::user()->id);
    
            // Filter by status
            if (isset($request->status) && $request->status != "all") {
                $data->where('status', $request->status);
            }
    
            return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('category_id', function($row) {
                        $btn = '<div class="badge badge-light-info fw-bolder">' . @$row->category->name . '</div>';
                        return $btn;
                    })
                    ->editColumn('parent_cat_id', function($row) {
                        $parent = Category::where('id', $row->parent_cat_id)->first();
                        $btn = '<div class="badge badge-light-success fw-bolder">' . @$parent->super_category . '</div>';
                        return $btn;
                    })
                    ->editColumn('service_type', function($row) {
                        return $row->service_type == "on-demand" ? 'Preis Auf Anfrage' : 'Preis festlegen';
                    })
                    ->editColumn('old_price', function($row) {
                        return Setting::getOption('currency') . $row->old_price;
                    })
                    ->editColumn('price', function($row) {
                        return Setting::getOption('currency') . $row->price;
                    })
                    ->editColumn('created_at', function($row) {
                        return $row->created_at->diffForHumans();
                    })
                    ->editColumn('duration', function($row) {
                        return durationFormat($row->duration_minutes, $row->duration_hours);
                    })
                    ->editColumn('status', function($row) {
                        return $row->status == "active" 
                            ? '<div class="badge badge-light-success fw-bolder">Active</div>' 
                            : '<div class="badge badge-light-danger fw-bolder">Deactive</div>';
                    })
                    ->editColumn('name', function($row) {
                        return '<a href="#" class="text-gray-800 text-hover-primary fs-5 fw-bolder">' . $row->name . '</a>';
                    })
                    ->addColumn('action', function($row) {
                        return '<div class="d-flex justify-content-start flex-shrink-0">
                            <a href="javascript:;" onclick="edit(' . $row->id . ')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                            <span class="svg-icon svg-icon-3">
                                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                      <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black"></path>
                                      <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="black"></path>
                                  </svg>
                              </span>
                            </a>
                            <a href="javascript:;" onclick="deleteProduct(' . $row->id . ')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm">
                                <span class="svg-icon svg-icon-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
                                        <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
                                        <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
                                    </svg>
                                </span>
                            </a>
                        </div>';
                    })
                    ->rawColumns(['action', 'status', 'category_id', 'parent_cat_id', 'created_at', 'duration', 'name'])
                    ->make(true);
        }
        $categories = Category::where('user_id', Auth::id())
        ->select('id', 'super_category')
        ->groupBy('super_category') // To get unique categories only
        ->get();
        // dd($categories);    
    
        $subcategories = Category::where('user_id', Auth::id())->select('id', 'name', 'super_category')->get();

        
        
        // // Fetch unique main categories
        // $categories = Category::where('status', 1)
        //     ->where('user_id', Auth::user()->id)
        //     ->where('parent_id', 0)
        //     ->orderBy('name', 'asc')
        //     ->groupBy('super_category') // Fetch distinct main categories
        //     ->get();
    
        // // Fetch subcategories
        // $subcategories = Category::where('status', 1)
        //     ->where('user_id', Auth::user()->id)
        //     ->where('parent_id', '=', 0)
        //     ->orderBy('name', 'asc')
        //     ->get();
    
        $employees = Auth::user()->employees;
    
        return view('partner.service.service_index', compact('categories', 'subcategories', 'employees'));
    }
    
    public function getServiceOrder(){


        $products = Product::where('user_id',Auth::user()->id)->where('status','active')->orderBy('order_by','asc')->get();
        //filter status


       return view('partner.service.sorting',compact('products'));

   }
   public function setServiceOrder(Request $request){


        if(isset($request->order) && $request->order != null) {
            foreach ($request->order as $key => $order) {
                Product::where('id', $order)->update(['order_by' => $key + 1]);
            }
        }


    return response()->json(['success' => true, 'message' => 'Order updated successfully']);

}
    // public function save(Request $request){

    //     $validator = Validator::make($request->all(), [
    //         'name' => ['required'],
    //     //   'category_id' => ['required','numeric'],
    //         //'old_price' => ['required','min:0'],
    //         'duration_hours' => ['required','min:0'],
    //         'duration_minutes' => ['required','min:0'],
    //         'gender_id' => ['required'],
    //         'thumbnail' => ['mimes:jpg,bmp,png,jpeg'],
    //     ],[
    //         'name.required' => 'Bitte geben Sie den Dienstnamen ein',
    //         // 'category_id.required' => 'Bitte geben Sie die Kategorie ein',
    //         'gender_id.required' => 'Bitte geben Sie den Dienstnamen ein',
    //         // 'category_id.numeric' => 'Bitte wählen Sie die Unterkategorie aus',
    //         //'price.required' => 'Bitte geben Sie den Preis ein',
    //         //'price.min' => 'Bitte geben Sie einen Preis größer als 0 ein',
    //         'duration_hours.required' => 'Bitte geben Sie die Dauer in Stunden ein',
    //         'duration_hours.min' => 'Bitte geben Sie eine Dauer größer als 0 ein',
    //         'duration_minutes.required' => 'Bitte geben Sie die Dauer in Minuten ein',
    //         'duration_minutes.min' => 'Bitte geben Sie eine Dauer größer als 0 ein',
    //         // 'details.required' => 'Bitte geben Sie die Details ein',
    //         'thumbnail.mimes' => 'Bitte geben Sie ein Bild hochladen',
    //         'service_for.required' => 'Service für ist erforderlich',

    //     ]);

    //     if($validator->fails()){

    //         return response()->json([
    //             'success' => false,
    //             'errors' => $validator->errors()
    //         ], 200);

    //     } else {

    //         if(isset($request->product_id) &&  $product = Product::find($request->product_id)){ //update

    //             $product->name = $request->name;
    //                 //                $product->price = isset($request->price) ? str_replace(',','.',$request->price) : str_replace(',','.',$request->old_price);
    //             if(isset($request->service_type) && $request->service_type == "on-demand")
    //             {
    //                 $product->price = 0;
    //                 $product->old_price = 0;

    //             }else
    //             {
    //                 $product->price = isset($request->price) ? str_replace(',','.',$request->price) : str_replace(',','.',$request->old_price);
    //                 $product->old_price = isset($request->old_price) ? str_replace(',','.',$request->old_price) : 0;
    //             }

    //             $product->duration_minutes = $request->duration_minutes;
    //             $product->duration_hours = $request->duration_hours;
    //             $product->details = isset($request->details) ? $request->details : '';
    //             $product->gender_id = $request->gender_id;
    //             $product->p_cat = $request->parent_cat_id;
    //             $product->sub_cat = $request->category_id;
    //             // $product->category_id = $request->category_id;
    //             $product->service_type = $request->service_type;
    //             $product->employees = json_encode($request->employees);
    //             $product->status =  isset($request->status) ? $request->status : 1;
    //             $product->updated_at = Carbon::now();

    //             //image upload
    //             if($request->file('thumbnail')){
    //                 //unlink old file
    //                 $photo_path = base_path().'/public/'.$product->image;
    //                 //remove domain because of api added domain with path
    //                 $photo_path = str_replace(url('/'), '', $photo_path);
    //                 if (file_exists($photo_path)){
    //                     unlink($photo_path);
    //                 }

    //                 $image = $request->file('thumbnail');
    //                 $image_name = time().'.'.$image->getClientOriginalExtension();

    //                 $destinationPath = public_path('/uploads/products');

    //                 $imgFile = Image::make($image->getRealPath());

    //                 $imgFile->resize(150, 150, function ($constraint) {
    //                     $constraint->aspectRatio();
    //                 })->save($destinationPath.'/'.$image_name);

    //                 $product->image = '/uploads/products/'.$image_name;
    //             }


    //             if ($product->update())
    //             {

    //                 return response()->json([
    //                     'success' => true,
    //                     'message'=> __('Service updated successfully!')
    //                 ], 200);

    //             } else {

    //                 return response()->json([
    //                     'error' => true,
    //                     'message' => __('Failed!.')
    //                 ]);

    //             }

    //         } else { //create new
    //             Log::info('Request Data:', $request->all());

    //             //dd($request->service_type);
    //             $product = new Product();
    //             $product->user_id = Auth::user()->id;
    //             $product->name = $request->name;
    //             $product->slug = slugGenerate($request->name);
    //             if(isset($request->service_type) && $request->service_type == "on-demand")
    //             {
    //                 $product->price = 0;
    //                 $product->old_price = 0;
    //             }
    //             else
    //             {
    //                 $product->price = isset($request->price) ? str_replace(',','.',$request->price) : str_replace(',','.',$request->old_price);
    //                 $product->old_price = isset($request->old_price) ? str_replace(',','.',$request->old_price) : 0;
    //             }

    //             $product->duration_minutes = $request->duration_minutes;
    //             $product->duration_hours = $request->duration_hours;
    //             $product->details = isset($request->details) ? $request->details : '';
    //             $product->gender_id = $request->gender_id;
    //             $product->employees = json_encode($request->employees);
    //             $product->sub_cat = $request->category_id;
    //             $product->service_type = $request->service_type;
    //             // $product->parent_cat_id = $request->parent_cat_id;
    //             $product->p_cat = $request->parent_cat_id;
                
    //             $product->status =  isset($request->status) ? $request->status : 1;
    //             $product->created_at = Carbon::now();
    //             //image upload
    //             if($request->file('thumbnail')) {
    //                 $image = $request->file('thumbnail');
    //                 $image_name = time().'.'.$image->getClientOriginalExtension();

    //                 $destinationPath = public_path('/uploads/products');

    //                 $imgFile = Image::make($image->getRealPath());

    //                 $imgFile->resize(150, 150, function ($constraint) {
    //                     $constraint->aspectRatio();
    //                 })->save($destinationPath.'/'.$image_name);

    //                 //for upload original
    //                 // $destinationPath = public_path('/uploads/products');
    //                 // $image->move($destinationPath, $image_name);
    //                 $product->image = '/uploads/products/'.$image_name;
    //             }


    //             if ($product->save())
    //             {
    //                 return response()->json([
    //                     'success' => true,
    //                     'message'=> __('Service saved successfully!')
    //                 ], 200);

    //             }else{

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
    $validator = Validator::make($request->all(), [
        'name' => ['required'],
        'duration_hours' => ['required', 'min:0'],
        'duration_minutes' => ['required', 'min:0'],
        'gender_id' => ['required'],
        'thumbnail' => ['mimes:jpg,bmp,png,jpeg'],
    ], [
        'name.required' => 'Bitte geben Sie den Dienstnamen ein',
        'gender_id.required' => 'Bitte geben Sie den Dienstnamen ein',
        'duration_hours.required' => 'Bitte geben Sie die Dauer in Stunden ein',
        'duration_hours.min' => 'Bitte geben Sie eine Dauer größer als 0 ein',
        'duration_minutes.required' => 'Bitte geben Sie die Dauer in Minuten ein',
        'duration_minutes.min' => 'Bitte geben Sie eine Dauer größer als 0 ein',
        'thumbnail.mimes' => 'Bitte geben Sie ein Bild hochladen',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 200);
    }

    $partner = Auth::user()->partner_info;

    if (isset($request->product_id) && $product = Product::find($request->product_id)) {
        // Update existing product
        $product->name = $request->name;
        if (isset($request->service_type) && $request->service_type == "on-demand") {
            $product->price = 0;
            $product->old_price = 0;
        } else {
            $product->price = isset($request->price) ? str_replace(',', '.', $request->price) : str_replace(',', '.', $request->old_price);
            $product->old_price = isset($request->old_price) ? str_replace(',', '.', $request->old_price) : 0;
        }
        $product->duration_minutes = $request->duration_minutes;
        $product->duration_hours = $request->duration_hours;
        $product->details = isset($request->details) ? $request->details : '';
        $product->gender_id = $request->gender_id;
        $product->p_cat = $request->parent_cat_id;
        $product->sub_cat = $request->category_id;
        $product->service_type = $request->service_type;
        $product->employees = json_encode($request->employees);
        $product->status = isset($request->status) ? $request->status : 1;
        $product->updated_at = Carbon::now();

        // Image upload
        if ($request->file('thumbnail')) {
            $photo_path = base_path() . '/public/' . $product->image;
            $photo_path = str_replace(url('/'), '', $photo_path);
            if (file_exists($photo_path)) {
                unlink($photo_path);
            }

            $image = $request->file('thumbnail');
            $image_name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/uploads/products');
            $imgFile = Image::make($image->getRealPath());
            $imgFile->resize(150, 150, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath . '/' . $image_name);
            $product->image = '/uploads/products/' . $image_name;
        }

        if ($product->update()) {
            // Recalculate profile quality score
            if ($partner) {
                \App\Helpers\RankingHelper::calculateProfileQuality($partner);
            }

            return response()->json([
                'success' => true,
                'message' => __('Service erfolgreich aktualisiert!')
            ], 200);
        } else {
            return response()->json([
                'error' => true,
                'message' => __('Failed!.')
            ]);
        }
    } else {
        // Create new product
        $product = new Product();
        $product->user_id = Auth::user()->id;
        $product->name = $request->name;
        $product->slug = slugGenerate($request->name);
        if (isset($request->service_type) && $request->service_type == "on-demand") {
            $product->price = 0;
            $product->old_price = 0;
        } else {
            $product->price = isset($request->price) ? str_replace(',', '.', $request->price) : str_replace(',', '.', $request->old_price);
            $product->old_price = isset($request->old_price) ? str_replace(',', '.', $request->old_price) : 0;
        }
        $product->duration_minutes = $request->duration_minutes;
        $product->duration_hours = $request->duration_hours;
        $product->details = isset($request->details) ? $request->details : '';
        $product->gender_id = $request->gender_id;
        $product->employees = json_encode($request->employees);
        $product->sub_cat = $request->category_id;
        $product->service_type = $request->service_type;
        $product->p_cat = $request->parent_cat_id;
        $product->status = isset($request->status) ? $request->status : 1;
        $product->created_at = Carbon::now();

        // Image upload
        if ($request->file('thumbnail')) {
            $image = $request->file('thumbnail');
            $image_name = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/uploads/products');
            $imgFile = Image::make($image->getRealPath());
            $imgFile->resize(150, 150, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath . '/' . $image_name);
            $product->image = '/uploads/products/' . $image_name;
        }

        if ($product->save()) {
            // Recalculate profile quality score
            if ($partner) {
                \App\Helpers\RankingHelper::calculateProfileQuality($partner);
            }

            return response()->json([
                'success' => true,
                'message' => __('Service erfolgreich hinzugefügt!')
            ], 200);
        } else {
            return response()->json([
                'error' => true,
                'message' => __('Failed!.')
            ]);
        }
    }
}

    //getProduct
    public function getProduct($id){
        $data = Product::find($id);
        $data->employees = json_decode($data->employees);
        return response($data);
    }

    //delete
//     public function delete($id){

//         /*Schema::table('booking_items', function (Blueprint $table) {
//             $table->foreign('product_id')
//                 ->references('id')->on('products')
//                 ->onDelete('cascade');
//         });*/

//         //$booking = Booking::with('partner')->where('status','accepted')->where('partner_id', Auth::user()->id)->get();


//         //if(!isset($booking) || $booking == null) {
//             $product = Product::find($id);

//             if(isset($product) && $product != null) {
//                 //unlink old file
//                 $photo_path = base_path() . '/public/' . $product->image;
//                 //remove domain because of api added domain with path
//                 $photo_path = str_replace(url('/'), '', $photo_path);
//                 if ($product->image && file_exists($photo_path)) {
//                     unlink($photo_path);
//                 }

//                 DB::statement('SET FOREIGN_KEY_CHECKS=0;');
//                 $product->delete();
//                 DB::statement('SET FOREIGN_KEY_CHECKS=1;');

//                 return response()->json([
//                     'success' => true,
//                     'message' => __('Service deleted successfully!')
//                 ], 200);

//             } else {
//                 return response()->json([
//                     'success' => true,
//                     'message' => __('Service deleted successfully!')
//                 ], 200);
//             }

// //        } else {
// //
// //            return response()->json([
// //                'success' => false,
// //                'message' => __('Service deleted unsuccessful!, Due to existing active booking.')
// //            ], 300);
// //        }

//     }

public function delete($id)
{
    $product = Product::find($id);

    if (isset($product) && $product != null) {
        // Unlink old file
        $photo_path = base_path() . '/public/' . $product->image;
        $photo_path = str_replace(url('/'), '', $photo_path);
        if ($product->image && file_exists($photo_path)) {
            unlink($photo_path);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        $product->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Recalculate profile quality score
        $partner = Auth::user()->partner_info;
        if ($partner) {
            \App\Helpers\RankingHelper::calculateProfileQuality($partner);
        }

        return response()->json([
            'success' => true,
            'message' => __('Service erfolgreich gelöscht!')
        ], 200);
    } else {
        return response()->json([
            'success' => false,
            'message' => __('Service nicht gefunden!')
        ], 404);
    }
}

}
