<?php

namespace App\Http\Controllers\Api\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use DB;
class ProductController extends Controller
{
    //all services page
    public function index(Request $request)
    {

        $data = Product::where('user_id', Auth::user()->id)
            ->with(['parent_category:id,name', 'sub_category:id,name'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 10);
        //filter status
        if (isset($request->status) && $request->status != "all") {
            $data->where('status', $request->status);
        }

        // $categories = Category::where('status',1)->where('user_id',Auth::user()->id)->where('parent_id',0)->orderBy('name','asc')->get();
        // $employees = Auth::user()->employees;

        return response()->json([
            'success' => true,
            'products' => $data,
            // 'categories' => $categories,
            // 'employees' => $employees,
        ], 200);
    }


    public function save(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            // 'category_id' => ['required','numeric'],
            //'old_price' => ['required','min:0'],
            'duration_hours' => ['required','min:0'],
            'duration_minutes' => ['required','min:0'],
            'gender_id' => ['required'],
            'thumbnail' => ['mimes:jpg,bmp,png,jpeg'],
        ],[
            'name.required' => 'Bitte geben Sie den Dienstnamen ein',
            'gender_id.required' => 'Bitte geben Sie den Dienstnamen ein',
            // 'category_id.required' => 'Bitte geben Sie die Kategorie ein',
            // 'category_id.numeric' => 'Bitte geben Sie die Kategorie ein',
            //'price.required' => 'Bitte geben Sie den Preis ein',
            //'price.min' => 'Bitte geben Sie einen Preis größer als 0 ein',
            'duration_hours.required' => 'Bitte geben Sie die Dauer in Stunden ein',
            'duration_hours.min' => 'Bitte geben Sie eine Dauer größer als 0 ein',
            'duration_minutes.required' => 'Bitte geben Sie die Dauer in Minuten ein',
            'duration_minutes.min' => 'Bitte geben Sie eine Dauer größer als 0 ein',
            // 'details.required' => 'Bitte geben Sie die Details ein',
            'thumbnail.mimes' => 'Bitte geben Sie ein Bild hochladen',
            'service_for.required' => 'Service für ist erforderlich',

        ]);
        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{

            if(isset($request->product_id) &&  $product = Product::find($request->product_id)){ //update

                $product->name = $request->name;
                $product->price = isset($request->price) ? str_replace(',','.',$request->price) : str_replace(',','.',$request->old_price);
                $product->old_price = isset($request->old_price) ? str_replace(',','.',$request->old_price) : 0;
                $product->duration_minutes = $request->duration_minutes;
                $product->duration_hours = $request->duration_hours;
                $product->details = isset($request->details) ? $request->details : '';
                $product->gender_id = $request->gender_id;
                $product->parent_cat_id = $request->parent_cat_id;
                $product->category_id = $request->category_id;
                $product->service_type = $request->service_type;
                $product->employees = json_encode($request->employees);
                $product->status =  isset($request->status) ? $request->status : 1;
                $product->updated_at = Carbon::now();

                //image upload
                if($request->file('thumbnail')){
                    //unlink old file
                    $photo_path = base_path().'/public/'.$product->image;
                    //remove domain because of api added domain with path
                    $photo_path = str_replace(url('/'), '', $photo_path);
                    if (file_exists($photo_path)){
                        unlink($photo_path);
                    }

                    $image = $request->file('thumbnail');
                    $image_name = time().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/products');

                    $imgFile = Image::make($image->getRealPath());

                    $imgFile->resize(150, 150, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($destinationPath.'/'.$image_name);

                    $product->image = '/uploads/products/'.$image_name;
                }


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
                $product->slug = slugGenerate($request->name);
                $product->price = isset($request->price) ? str_replace(',','.',$request->price) : str_replace(',','.',$request->old_price);
                $product->old_price = isset($request->old_price) ? str_replace(',','.',$request->old_price) : 0;
                $product->duration_minutes = $request->duration_minutes;
                $product->duration_hours = $request->duration_hours;
                $product->gender_id = $request->gender_id;
                $product->details = isset($request->details) ? $request->details : '';
                $product->employees = json_encode($request->employees);
                $product->category_id = $request->category_id;
                $product->service_type = $request->service_type;
                $product->parent_cat_id = $request->parent_cat_id;
                $product->status =  isset($request->status) ? $request->status : 1;

                $product->created_at = Carbon::now();
                //image upload
                if($request->file('thumbnail')){
                    $image = $request->file('thumbnail');
                    $image_name = time().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/products');

                    $imgFile = Image::make($image->getRealPath());

                    $imgFile->resize(150, 150, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($destinationPath.'/'.$image_name);

                    //for upload original
                    // $destinationPath = public_path('/uploads/products');
                    // $image->move($destinationPath, $image_name);
                    $product->image = '/uploads/products/'.$image_name;
                }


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
    public function getProduct($id)
    {
        $data = Product::find($id);
        $data->employees = json_decode($data->employees);

        return response()->json([
            'success' => true,
            'product' => $data,
        ], 200);
        // return response($data);
    }

    //delete
    public function delete($id)
    {
//        $booking = Booking::where('status','accepted')->where('partner_id', \Illuminate\Support\Facades\Auth::user()->id)->get();
//        if(!isset($booking) || $booking == null) {

            $product = Product::find($id);

            if(isset($product) && $product != null) {
                //unlink old file
                $photo_path = base_path() . '/public/' . $product->image;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);
                if ($product->image && file_exists($photo_path)) {
                    unlink($photo_path);
                }

                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                $product->delete();
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');

                return response()->json([
                    'success' => true,
                    'message' => __('Service deleted successfully!'),
                ], 200);

            } else {
                return response()->json([
                    'success' => true,
                    'message' => __('Service deleted successfully!')
                ], 200);
            }

//        } else {
//
//            return response()->json([
//                'success' => false,
//                'message' => __('Service deleted unsuccessful!, Due to existing active booking.')
//            ], 200);
//        }
    }

}
