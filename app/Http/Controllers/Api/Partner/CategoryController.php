<?php

namespace App\Http\Controllers\Api\Partner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    //all category
    public function index(Request $request)
    {

        $data = Category::with(['parent_category:id,name','super_category'])->where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->paginate($request->per_page ?? 10);

        //filter
        if (isset($request->status) && $request->status != "all") {
            $data->where('status', $request->status);
        }

        $parent_cats = Category::where('user_id', '=', Auth::user()->id)->where('parent_id', '0')->orderBy('order_main', 'asc')->get();
        return response()->json([
            'success' => true,
            'data' => $data,
            'parent_cats' => $parent_cats,
        ], 200);
    }

    public function save(Request $request)
    {
        // exit('poikkk');
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'status' => ['required'],
            'icon' => ['mimes:jpg,bmp,png,jpeg'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 300);
        } else {

            if (isset($request->category_id) && $category = Category::find($request->category_id)) { //update
                //dd($request->category_id);
                $category->name = $request->name;
                $category->parent_id = isset($request->parent_id) ? $request->parent_id : 0;
                $category->status = $request->status;
                $category->super_category = $request->super_category;
                $category->updated_at = Carbon::now();

                //image upload
                // if($request->file('icon')){
                //     //unlink old file
                //     $photo_path = base_path().'/public/'.$category->image;
                //     if (file_exists($photo_path)){
                //         unlink($photo_path);
                //     }

                //     $image = $request->file('icon');
                //     $image_name = time().'.'.$image->getClientOriginalExtension();

                //     $destinationPath = public_path('/uploads/category');

                // $imgFile = Image::make($image->getRealPath());

                // $imgFile->resize(150, 150, function ($constraint) {
                //     $constraint->aspectRatio();
                // })->save($destinationPath.'/'.$image_name);

                //     $image->move($destinationPath, $image_name);
                //     $category->image = '/uploads/category/'.$image_name;
                // }

                if ($category->update()) {
                    return response()->json([
                        'success' => true,
                        'message' => __('Category updated successfully!'),
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => __('Failed!.'),
                    ], 300);

                }

            } else { //create new

                $category = new Category();

                $category->name = $request->name;
                $category->status = $request->status;
                $category->user_id = Auth::user()->id;
                $category->parent_id = isset($request->parent_id) ? $request->parent_id : 0;
                $category->created_at = Carbon::now();
                $category->super_category = $request->super_category;

                if ($category->save()) {
                    return response()->json([
                        'success' => true,
                        'message' => __("Category saved successfully!"),
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => __('Failed!.'),
                    ], 300);

                }

            }

        }

    }

    //getCategory
    public function getCategory($id)
    {
        $data = Category::find($id);
        return response()->json([
            'success' => true,
            'category' => $data,
        ], 200);
    }

    //getParentCategory
    public function getParentCategory()
    {
        $data = Category::where('parent_id', '0')->get();
        return response()->json([
            'success' => true,
            'parent_cats' => $data,
        ], 200);
    }

    //deleteCategory
    public function delete($id)
    {
        $category = Category::where('id', $id)->where('user_id', Auth::user()->id)->first();
        //unlink old file
        //  $photo_path = base_path().'/public/'.$category->image;
        //  if (file_exists($photo_path)){
        //      unlink($photo_path);
        //  }
//        $category->status = 0;
//        $category->update();
        $category->recursiveDelete();

        return response()->json([
            'success' => true,
            'message' => __("Category deleted successfully!"),
        ], 200);
    }

    //parentCategories
    public function parentCategories()
    {

        $categories = Category::where('user_id', Auth::user()->id)->where('status', 1)->orderBy('order_main', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ], 200);
    }

    //subCategories
    public function subCategories($parent_cat_id)
    {

        $subCategories = Category::where('user_id', Auth::user()->id)->where('parent_id', $parent_cat_id)->orderBy('order_sub', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $subCategories,
        ], 200);
    }

    //deleteCategory
    public function setCategoryOrder($id=null){

        if(isset($id) && $id != null){
            $type = "SubCategory";
            $categories = Category::where('parent_id',$id)->where('user_id',Auth::user()->id)
                ->where('status',1)->orderBy('order_sub','asc')->get();
        }else{
            $type = "MainCategory";
            $categories = Category::where('parent_id',0)->where('user_id',Auth::user()->id)
                ->where('status',1)->orderBy('order_main','asc')->get();
        }
        $data = [];

        $data['parent_id'] = $id;
        $data['category_type'] = $type;
        $data['categories'] = $categories;

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
        //return view('partner.category.drag_drop',compact('categories','type','id'));

    }

    public function updateCategoryOrder(Request $request)
    {
        //dd($request->all());
        if(isset($request->parentId) && $request->parentId != null) {

            if(isset($request->order) && $request->order != null) {
                foreach ($request->order as $key => $order) {
                    Category::where('id', $order)->update(['order_sub' => $key + 1]);
                }
            }

        } else {

            if(isset($request->order) && $request->order != null) {
                foreach ($request->order as $key => $order) {
                    Category::where('id', $order)->update(['order_main' => $key + 1]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => __('Category Order updated successfully!'),
        ], 200);
        //return response()->json(['success' => true, 'message' => 'Order updated successfully']);
    }

}
