<?php

namespace App\Http\Controllers\Api\Partner;

use App\Http\Controllers\Controller;
use App\Models\PortfolioImage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

class PortfolioController extends Controller
{
    //all category
    public function index(Request $request)
    {

        $data = PortfolioImage::where('user_id', Auth::user()->id)->orderBy('image_order', 'asc')->paginate($request->per_page ?? 10);
        //filter status
        if (isset($request->status) && $request->status != "all") {
            $data->where('status', $request->status);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'icon' => ['mimes:jpg,bmp,png,jpeg', 'max:' . getOption('MAX_FILE_SIZE_ALLOW')],
        ], [
            'name.required' => 'Der Name ist erforderlich',
        ]);
        \Log::info($request->all());

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 300);
        } else {

            $portfolio_image_order    =   PortfolioImage::where('user_id',Auth::user()->id)->orderBy('image_order','asc')->first();

            $image_order = 1;

            if(isset($request->portfolio_id) &&  $portfolio_image = PortfolioImage::find($request->portfolio_id)){ //update
                //dd($request->portfolio_id);

                 //image upload
                 if($request->file('icon')){
                     //unlink old file
                     $photo_path = base_path().'/public/'.$portfolio_image->image;
                     //remove domain from url
                     $photo_path = str_replace(url('/'), '', $photo_path); // have to remove domain because for api the image path is a link

                     if (file_exists($photo_path)){
                         unlink($photo_path);
                     }

                     $image = $request->file('icon');
                     $image_name = time().'.'.$image->getClientOriginalExtension();

                     $destinationPath = public_path('/uploads/portfolio');

                     $imgFile = Image::make($image->getRealPath());

                     $imgFile->save($destinationPath.'/'.$image_name);

                     $portfolio_image->image = '/uploads/portfolio/'.$image_name;
                 }

                $portfolio_image->name = $request->name ? $request->name : $image_name;

                $portfolio_image->description = $request->description ? $request->description : "";

                if(isset($request->image_order) && $request->image_order > 0) {
                    $image_order    =   $request->image_order;
                }
                /*else if(isset($portfolio_image_order->image_order) && $portfolio_image_order->image_order > 0){
                    $image_order    =   $portfolio_image_order->image_order + 1;
                }*/

                $portfolio_image->image_order = $image_order;

                $portfolio_image->user_id =  Auth::user()->id;

                $portfolio_image->updated_at = Carbon::now();

                if ($portfolio_image->update())
                {
                     return response()->json([
                         'success' => true,
                         'message'=> __('Portfolio updated successfully!')
                     ], 200);

                } else {

                     return response()->json([
                         'error' => true,
                         'message' => __('Failed!.')
                     ]);

                }

            } else { //create new

                $portfolio_image    =   new PortfolioImage();
                //image upload
                if($request->file('icon')){
                    $image = $request->file('icon');
                    $image_name = time().'.'.$image->getClientOriginalExtension();
                    $destinationPath = public_path('/uploads/portfolio');
                    $imgFile = Image::make($image->getRealPath());
                    $imgFile->save($destinationPath.'/'.$image_name);
                    $portfolio_image->image = '/uploads/portfolio/'.$image_name;
                }

                $portfolio_image->name          =   $request->name ? $request->name : $image_name;

                $portfolio_image->description   =   $request->description ? $request->description : "";
//
                if(isset($request->image_order) && $request->image_order > 0) {
                    $image_order    =   $request->image_order;
                } else if(isset($portfolio_image_order->image_order) && $portfolio_image_order->image_order > 0){
                    $image_order    =   $portfolio_image_order->image_order + 1;
                }

                $portfolio_image->image_order   =   $image_order;

                $portfolio_image->user_id       =   Auth::user()->id;

                $portfolio_image->created_at    =   Carbon::now();

                if ($portfolio_image->save())
                {
                     return response()->json([
                         'success' => true,
                         'message'=> __("Portfolio saved successfully!")
                     ], 200);

                } else {

                     return response()->json([
                         'error' => true,
                         'message' => __('Failed!.')
                     ]);

                }

            }

        }

    }

    //getCategory
    public function getPortfolio($id)
    {
        $data = PortfolioImage::find($id);

        return response()->json([
            'success' => true,
            'portfolio_data' => $data,
        ], 200);
    }

    //deleteCategory
    public function delete($id)
    {
        if (!PortfolioImage::where('id', $id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => __('Portfolio not found!'),
            ], 300);
        }
        $portfolio_image = PortfolioImage::findOrFail($id);
        //unlink old file
        $photo_path = base_path() . '/public/' . $portfolio_image->image;
         //remove domain because of api added domain with path
         $photo_path = str_replace(url('/'), '', $photo_path);
        if (file_exists($photo_path)) {
            unlink($photo_path);
        }

        $portfolio_image->delete();

        return response()->json([
            'success' => true,
            'message' => __('Portfolio deleted successfully!'),
        ], 200);
    }

    public function updatePortfolioOrder(Request $request)
    {
        if(isset($request->order)) {

            foreach ($request->order as $key => $order) {
                PortfolioImage::where('id', $order)->update(['image_order' => $key + 1]);
            }

            return response()->json([
                'success' => true,
                'message' => __('Portfolio Order updated successfully!'),
            ], 200);

        } else {
            return response()->json([
                'error' => true,
                'message' => __('Failed!.')
            ]);
        }
    }
}
