<?php

namespace App\Http\Controllers\Admin;

use Image;
use App\Helper;
use Carbon\Carbon;
use App\Models\Setting;
use App\Models\NewCategory;
use App\Models\Category;
use Illuminate\Http\Request;
use DataTables,Validator,Auth;
use App\Http\Controllers\Controller;
use App\Models\RequestedCategory;
use App\Models\RequestedSubcategory;


class CategoryController extends Controller
{
    //all category
     public function index(Request $request){

        if ($request->ajax()) {
            $data = Category::select();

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
                    ->editColumn('shop_name', function($row){
                        if (isset($row->user->partner_info->shop_name)){
                            return $row->user->partner_info->shop_name;
                        }else{
                            return 'No Partner Found';
                        }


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
                        <a href="javascript:;" onclick="deleteCategory('.$row->id.')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm">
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
                    ->rawColumns(['action','status','name', 'created_at','shop_name'])
                    ->make(true);
        }


        return view('admin.category.index');
    }

    public function save(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'status' => ['required'],
            'icon' => ['mimes:jpg,bmp,png,jpeg'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{

            if(isset($request->category_id) &&  $category = Category::find($request->category_id)){ //update
               //dd($request->category_id);
                $category->name = $request->name;
                $category->status =  $request->status;
                $category->updated_at = Carbon::now();

                //image upload
                if($request->file('icon')){
                    //unlink old file
                    $photo_path = base_path().'/public/'.$category->image;
                    if (file_exists($photo_path)){
                        unlink($photo_path);
                    }

                    $image = $request->file('icon');
                    $image_name = time().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/category');

                    // $imgFile = Image::make($image->getRealPath());

                    // $imgFile->resize(150, 150, function ($constraint) {
                    //     $constraint->aspectRatio();
                    // })->save($destinationPath.'/'.$image_name);

                    $image->move($destinationPath, $image_name);
                    $category->image = '/uploads/category/'.$image_name;
                }


                if ($category->update())
                {
                    return response()->json([
                        'success' => true,
                        'message'=> __('Category updated successfully!')
                    ], 200);
                }else{
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed!.')
                    ]);

                }

            }else{ //create new

                $category = new Category();

                $category->name = $request->name;
                $category->status =  $request->status;

                $category->created_at = Carbon::now();
                //image upload
                if($request->file('icon')){
                    $image = $request->file('icon');
                    $image_name = time().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/category');

                    // $imgFile = Image::make($image->getRealPath());

                    // $imgFile->resize(150, 150, function ($constraint) {
                    //     $constraint->aspectRatio();
                    // })->save($destinationPath.'/'.$image_name);

                    //for upload original
                    // $destinationPath = public_path('/uploads/products');
                    $image->move($destinationPath, $image_name);
                    $category->image = '/uploads/category/'.$image_name;
                }


                if ($category->save())
                {
                    return response()->json([
                        'success' => true,
                        'message'=> __("Category saved successfully!")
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

    //getCategory
    public function getCategory($id){
        $data = Category::find($id);
        return response($data);
    }

    //deleteCategory
    public function delete($id){
        $category = Category::find($id);
         //unlink old file
         $photo_path = base_path().'/public/'.$category->image;
         if (file_exists($photo_path)){
             unlink($photo_path);
         }

         $category->delete();

        return response()->json([
                        'success' => true,
                        'message'=> __('Category deleted successfully!')
                    ], 200);
    }



    // Categories and sub categories CRUD

    public function showCategoriesAndSubCategories()
    {
        // Fetch categories with their subcategories
        $categories = NewCategory::with('subCategories')->get();
    
        return view('admin.catAndSubCat.categories_and_subcategories', compact('categories'));
    }

    public function createCategoriesAndSubCategories()
    {
        return view('admin.catAndSubCat.create_categories_and_subcategories');
    }

    public function storeCategoriesAndSubCategories(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'subcategories.*' => 'nullable|string|max:255',
        ]);

        $category = NewCategory::create(['category_name' => $request->category_name]);

        if ($request->has('subcategories')) {
            foreach ($request->subcategories as $subCategoryName) {
                if ($subCategoryName) {
                    $category->subCategories()->create(['sub_category' => $subCategoryName]);
                }
            }
        }

        return redirect()->route('showCategoriesAndSubCategories')->with('success', 'Category and subcategories created successfully.');
    }

    public function editCategoriesAndSubCategories($id)
    {
        $category = NewCategory::with('subCategories')->findOrFail($id);
        return view('admin.catAndSubCat.edit_categories_and_subcategories', compact('category'));
    }

    public function updateCategoriesAndSubCategories(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'subcategories.*' => 'nullable|string|max:255',
        ]);

        $category = NewCategory::findOrFail($id);
        $category->update(['category_name' => $request->category_name]);

        // Sync subcategories
        $category->subCategories()->delete(); // delete existing subcategories
        if ($request->has('subcategories')) {
            foreach ($request->subcategories as $subCategoryName) {
                if ($subCategoryName) {
                    $category->subCategories()->create(['sub_category' => $subCategoryName]);
                }
            }
        }

        return redirect()->route('showCategoriesAndSubCategories')->with('success', 'Category and subcategories updated successfully.');
    }


    public function deleteCategoriesAndSubCategories($id)
    {
        $category = NewCategory::findOrFail($id);
        $category->subCategories()->delete(); // delete related subcategories
        $category->delete(); // delete the category

        return redirect()->route('showCategoriesAndSubCategories')->with('success', 'Category and subcategories deleted successfully.');
    }

    
    public function showRequestedCategories_subCat()
    {
        $categories = RequestedCategory::with(['subcategories', 'user'])->get();
    
        return view('admin.RequestedCategory.categories_and_subcategories', compact('categories'));
    }
    public function approveCategory($id)
    {
        // Find the category by its ID
        $category = RequestedCategory::findOrFail($id);
    
        // Update the approval status to 'approved' for the category
        $category->update(['approval' => 'approved']);
    
        // Also update the approval status of all related subcategories
        foreach ($category->subcategories as $subcategory) {
            $subcategory->update(['approval' => 'approved']);
        }
        // Redirect back with success message
        return redirect()->back()->with('success', 'Category and its subcategories approved successfully!');
    }

    public function deleteRequestedCategoriesAndSubCategories($id)
    {
        $category = RequestedCategory::findOrFail($id);
        $category->subcategories()->delete(); // delete related subcategories
        $category->delete(); // delete the category

        return redirect()->back()->with('success', 'Category and subcategories deleted successfully.');
    }







    
}