<?php

namespace App\Http\Controllers\Partner;

use Image;
use App\Helper;
use Carbon\Carbon;
use App\Models\Setting;
use App\Models\Category;
use App\Models\NewCategory;
use App\Models\NewSubCategory;
use App\Models\PartnerCategory;
use Illuminate\Http\Request;
use DataTables,Validator,Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\RequestedCategory;
use App\Models\RequestedSubcategory;

    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Facades\Http;

use App\Http\Controllers\Controller;



class CategoryController extends Controller
{
    //all category
     public function index(Request $request){

        if ($request->ajax()) {
            $data = Category::select()->where('user_id',Auth::user()->id);

            //filter
            if(isset($request->status) && $request->status != "all"){
                $data->where('status', $request->status);
            }
            if(isset($request->type) && $request->type != "all"){
                if($request->type == "parent"){
                    $data->where('parent_id', 0);
                }else{
                    $data->where('parent_id', '!=', 0);
                }
            }

            return DataTables::of($data)
                    ->addIndexColumn()
                    // ->editColumn('name', function($row){
                    //     $img = '<div class="d-flex align-items-center">
                    //         <!--begin::icon-->
                    //         <a href="#" class="symbol symbol-50px">
                    //             <span class="symbol-label" style="background-image:url('.asset($row->image).');"></span>
                    //         </a>
                    //         <!--end::icon-->
                    //         <div class="ms-5">
                    //             <!--begin::Title-->
                    //             <a href="#" class="text-gray-800 text-hover-primary fs-5 fw-bolder">'.$row->name.'</a>
                    //             <!--end::Title-->
                    //         </div>
                    //     </div>';
                    //     return $img;
                    // })
                    ->editColumn('created_at', function($row){
                        return $row->created_at->diffForHumans();
                    })
                    ->editColumn('status', function($row){
                        if($row->status == "1"){
                            $btn = '<div class="badge badge-light-success fw-bolder">'.__('Active').'</div>';
                        }else{
                            $btn = '<div class="badge badge-light-danger fw-bolder">'.__('Deactive').'</div>';

                        }
                        return $btn;
                    })
                    ->editColumn('parent_id', function($row){
                        if($row->parent_id == 0){
                            $name = PartnerCategory::where('id',$row->super_category)->exists() ?PartnerCategory::find($row->super_category)->name : '';
                            $btn = '<div class="badge badge-light-primary fw-bolder">'.__('Parent Category').'</div><br><div class="badge badge-light-primary fw-bolder mt-1">'.__('Super Category').' <i>'.__($name).'</i></div>';
                        }else{
                            $name = Category::where('id',$row->parent_id)->exists() ?Category::find($row->parent_id)->name : '';
                            $btn = '<div class="badge badge-light-success fw-bolder">'.__('Sub category of').' <i>'.__($name).'</i></div>';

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
                        </a>';
                        if ($row->parent_id == 0) {
                            $btn .= '<a href="' . route("partner.setCategoryOrder", $row->id) . '" class="btn btn-primary btn-sm me-1">'
                                 .  __('Sub Categories Set-order') . '</a>';
                        }
                        $btn .= '</div>';
                        return $btn;
                    })
                    ->rawColumns(['action','status','name','parent_id', 'created_at'])
                    ->make(true);
        }

        $parent_cats = Category::where('user_id', '=',Auth::user()->id)->where('parent_id','0')->orderBy('name', 'asc')->get();
        $super_categories = PartnerCategory::all();
        return view('partner.category.index',compact('parent_cats','super_categories'));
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
               // dd($request->all());
                $category->name = $request->name;
                $category->parent_id =  isset($request->parent_id) ? $request->parent_id : 0;
                $category->status =  $request->status;
                $category->super_category =  $request->super_category;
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

                //     // $imgFile = Image::make($image->getRealPath());

                //     // $imgFile->resize(150, 150, function ($constraint) {
                //     //     $constraint->aspectRatio();
                //     // })->save($destinationPath.'/'.$image_name);

                //     $image->move($destinationPath, $image_name);
                //     $category->image = '/uploads/category/'.$image_name;
                // }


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
                // dd($request->all());
                $category = new Category();

                $category->name = $request->name;
                $category->status =  $request->status;
                $category->user_id =  Auth::user()->id;
                $category->parent_id =  isset($request->parent_id) ? $request->parent_id : 0;
                $category->super_category =  $request->super_category;
                $category->created_at = Carbon::now();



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
        $category = Category::where('id',$id)->where('user_id',Auth::user()->id)->first();


        $category->recursiveDelete();
        //        $category->delete();

        return response()->json([
            'success' => true,
            'message'=> __("Category deleted successfully!")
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

        return view('partner.category.drag_drop',compact('categories','type','id'));

    }

    public function updateCategoryOrder(Request $request)
    {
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

        return response()->json(['success' => true, 'message' => 'Order updated successfully']);
    }
   
    // public function ToShowCategoriesAndSubCategories(Request $request)
    // {

    //     // Fetch all categories and group subcategories by category ID
    //     $Cat = NewCategory::all();
    //     $SubCat = NewSubCategory::all()->groupBy('new_category_id'); // Group subcategories by their category ID
    
    //     // Get the currently logged-in user's ID
    //     $userId = auth()->id();
    
    //     // Fetch the user's selected categories and subcategories
    //     $selectedCategories = Category::where('user_id', $userId)->pluck('super_category')->toArray();
    //     $selectedSubcategories = Category::where('user_id', $userId)->pluck('name')->toArray();
    //     $colors = ['#FF6347', '#335d80', '#22b722', '#de31ff', '#0ecfe8', '#ffc300', '#01b7ad'];


    //     return view('partner.category.index', compact('colors', 'Cat', 'SubCat', 'selectedCategories', 'selectedSubcategories'));
    // }

    public function ToShowCategoriesAndSubCategories(Request $request)
    {
        // Fetch all categories and group subcategories by category ID
        $Cat = NewCategory::all();
        $SubCat = NewSubCategory::all()->groupBy('new_category_id'); // Group subcategories by their category ID
        
        // Get the currently logged-in user's ID
        $userId = auth()->id();
        
        // Fetch the user's selected categories and subcategories
        $selectedCategories = Category::where('user_id', $userId)->pluck('super_category')->toArray();
        $selectedSubcategories = Category::where('user_id', $userId)->pluck('name')->toArray();
        
        // Fetch the approved requested categories for the current user
        $requestedCategories = RequestedCategory::where('user_id', $userId)
            ->where('approval', 'approved')
            ->get();
        
        // Fetch the subcategories for the approved requested categories
        $requestedSubcategories = RequestedSubcategory::whereIn('requested_category_id', $requestedCategories->pluck('id'))
            ->where('approval', 'approved')
            ->get();
        
        // Group requested subcategories by requested_category_id
        $RequestedSubCat = $requestedSubcategories->groupBy('requested_category_id');
        
        // Color palette
        $colors = ['#FF6347', '#335d80', '#22b722', '#de31ff', '#0ecfe8', '#ffc300', '#01b7ad'];

        return view('partner.category.index', compact(
            'colors', 
            'Cat', 
            'SubCat', 
            'selectedCategories', 
            'selectedSubcategories', 
            'requestedCategories', 
            'RequestedSubCat' // Pass grouped subcategories to the view
        ));
    }
    public function saveCategoriesForPartner(Request $request )
    {
        // Validate your request data
        $request->validate([
            'category_names' => 'required|array',
            'subcategory_names' => 'array',
        ]);
    
        // Get the selected categories and subcategories
        $selectedCategories = $request->category_names;
        $selectedSubcategories = $request->subcategory_names ?? [];
    
        // Check if at least one subcategory is selected for each category
        foreach ($selectedCategories as $categoryName) {
            // Agar selected category ke liye koi bhi subcategory select nahi hui hai, to error throw karenge
            if (!isset($selectedSubcategories[$categoryName]) || count($selectedSubcategories[$categoryName]) == 0) {
                return back()->withInput()->withErrors([
                    'subcategory_names' => "Bitte wähle mindestens eine Unterkategorie für die Kategorie " . $categoryName . " aus.",
                ]);
                
            }
        }
    
        // Save categories and subcategories as before
        $userId = auth()->id();
    
        // Remove unselected categories and subcategories from the database
        Category::where('user_id', $userId)
            ->whereNotIn('super_category', $selectedCategories)
            ->delete();
    
        foreach ($selectedCategories as $categoryName) {
            // Remove any unselected subcategories for this category
            if (isset($selectedSubcategories[$categoryName])) {
                Category::where('user_id', $userId)
                    ->where('super_category', $categoryName)
                    ->whereNotIn('name', $selectedSubcategories[$categoryName])
                    ->delete();
    
                foreach ($selectedSubcategories[$categoryName] as $subCategoryName) {
                    Category::firstOrCreate([
                        'user_id' => $userId,
                        'super_category' => $categoryName,
                        'name' => $subCategoryName,
                    ]);
                }
            } else {
                Category::firstOrCreate([
                    'user_id' => $userId,
                    'super_category' => $categoryName,
                    'name' => null,
                ]);
            }
        }
    
        return back()->with('success', 'Kategorien und Unterkategorien wurden erfolgreich aktualisiert!');
    }
    
    
public function uploadImage(Request $request)
{
    // Log the incoming request data
    Log::info('Upload request received:', $request->all());

    // Validate the uploaded image
    $request->validate([
        'price_list' => 'required|image|mimes:webp,jpeg,png,jpg,gif|max:2048',
    ]);

    // Store the image and get the path
    $image = $request->file('price_list');
    $imagePath = $image->store('price_lists');
    Log::info('Image stored at path:', ['path' => $imagePath]);

    // Extract text from the image using Tesseract
    $text = $this->extractTextFromImage(storage_path('app/' . $imagePath));
    Log::info('Extracted text from image:', ['text' => $text]);

    // Retrieve the user's ID
    $userId = $request->user()->id;

    // Send the extracted text and user ID to OpenAI for processing
    $categoriesResponse = $this->processTextWithOpenAI($text, $userId);

    // Handle response and save categories
    if (!empty($categoriesResponse)) {
        $categoryMapping = [
            'Kosmeti' => ['Make-Up', 'beauty products', 'beauty aids', 'maquillage', 'warpaint', 'face paint', 'slap'],
            'Männer' => ['men\'s grooming', 'men\'s hair', 'men\'s nails'],
            'Haare' => ['haircuts', 'color treatments', 'extensions'],
            'Nails' => ['manicure', 'pedicure', 'nail care'],
            'Haarentfernung' => ['waxing', 'sugaring', 'permanent hair removal'],
            'Schulungen' => ['training sessions', 'coaching', 'workshops'],
            'Hochzeit' => ['bridal styling', 'wedding packages', 'groom styling'],
        ];

        foreach ($categoriesResponse as $categoryName => $subcategories) {
            // Match category name with the mapping and save as the correct category
            $standardCategory = $this->mapCategoryToStandard($categoryName, $categoryMapping);
            
            Log::info('Saving Category', ['super_category' => $standardCategory, 'subcategories' => $subcategories]);

            // If subcategories are found, save them
            if (empty($subcategories)) {
                Category::firstOrCreate([
                    'super_category' => $standardCategory,
                    'name' => "null",
                    'user_id' => $userId,
                ]);
            } else {
                foreach ($subcategories as $subcategory) {
                    Log::info('Saving Subcategory', ['super_category' => $standardCategory, 'subcategory' => $subcategory]);
                    Category::firstOrCreate([
                        'super_category' => $standardCategory,
                        'name' => $subcategory,
                        'user_id' => $userId,
                    ]);
                }
            }
        }
        
        return redirect()->back()->with('success', 'Categories and subcategories created successfully.');
    } else {
        Log::error('Failed to process categories', ['response' => $categoriesResponse]);
        return redirect()->back()->with('error', 'Failed to process categories. Please try again.');
    }
}

private function mapCategoryToStandard($categoryName, $categoryMapping)
{
    foreach ($categoryMapping as $standardCategory => $synonyms) {
        // If category matches any synonym, return the standard category name
        if (in_array(strtolower($categoryName), array_map('strtolower', $synonyms))) {
            return $standardCategory;
        }
    }

    // If no match found, return the original category name (fallback)
    return $categoryName;
}

private function processTextWithOpenAI($text, $userId)
{
    $liveApiKey = env('OPENAI_API_KEY');

    // Improved prompt with specific subcategory requirements
    $prompt = "Please extract and categorize the following text into categories and subcategories using synonyms where applicable. Use this format:

               Category: [Category Name]
               Subcategories: [Subcategory1, Subcategory2, ...]
            
               Match synonyms of these categories and subcategories exactly as per the provided list:
            
               - Kosmeti: Make-Up, Schönheitsprodukte, Schönheitsmittel, Schminke, Kriegsbemalung, Gesichtsbemalung, Make-Up
               - Männer: Männerpflege, Männerhaare, Männerfrisuren, Männernägel, Männerkosmetik, Männerstyling
               - Haare: Haarschnitt, Frisuren, Haarfarbe, Haarbehandlung, Haarverlängerung, Haarstyling, Haarpflege
               - Nägel: Maniküre, Pediküre, Nagelpflege, Nagelbehandlung, Nageldesign, Nagelstudio
               - Haarentfernung: Waxing, Sugaring, dauerhafte Haarentfernung, Epilation, Rasur, Enthaarung, Laser-Haarentfernung
               - Schulungen: Schulungen, Coaching, Workshops, Seminare, Fortbildung, Trainings, Weiterbildung, Kurse
               - Hochzeit: Brautstyling, Hochzeitsstyling, Brautkleid, Hochzeitsfrisur, Hochzeitsvorbereitungen, Hochzeitspakete, Hochzeitsplanung, Hochzeitsservice
            
               If no exact or synonym match is found, exclude the term. Do not include prices, sizes (M, L, XL), or irrelevant text.
                   1. Only include categories and subcategories that match this exact list or synonyms:
            
                   - Kosmeti: Gesichts- & Körperbehandlungen, Wimpernbehandlungen, Augenbrauenbehandlungen, Kosmetische Beratung, Permanent Make-Up, Make-Up, Medizinisch & Zahnmedizinisch, Zahnaufhellung, Tanning, Unterspritzungen, pakete, Alle Behandlungen
                   - Männer: Männerhaarschnitt, Styling Men's, Bartrasur & Pflege, Haarentfernung, Männernägel, Männer-Gesichtsbehandlungen, Männerpakete, Alle Behandlungen
                   - Haare: Frauenhaarschnitt, Farbe, Tönung & Strähnen, Styling, Haarverlängerung, Afro Beauty, Haarkur & Pflege, Kinderhaarschnitt, Balayage, Haarpakete, Alle Behandlungen
                   - Nails: Maniküre, Nageldesign, Pediküre, Alle Behandlungen
                   - Haarentfernung: Waxing, Sugaring, Dauerhafte Haarentfernung, Alle Behandlungen
                   - Schulungen: Permanent-Make-Up Schulungen, Make-Up Schulungen, Gesicht- & Körperbehandlung Schulung, Wimpern & Augenbrauen Schulungen, Haarentfernung Schulungen, Nägel Schulungen, Massage Schulungen, Haar Schulungen, Coaching, Alle Behandlungen
                   - Hochzeit: Braut-Styling, Bräutigam-Styling, Hochzeitspakete, Alle Behandlungen
            
                   2. Only include categories and subcategories that match the list above.
                   3. Exclude prices and any unrelated text.
                   4. Do not include any prices and exclude any instances of ‘\’, ‘M’, ‘L’, ‘XL’ in the response. I need clear, structured data from you.
                   5. Compare the retrieved categories and subcategories with the existing list provided. Correct typos, match synonyms, and use identical phrasing to match the categories/subcategories on our site exactly.
                   6. Only include fields that match with our existing categories and subcategories, adjusting for similar meanings or synonyms wherever applicable. If there is no matching category or subcategory, exclude it from the final response.
            
               Here is the text:
           {$text}";

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $liveApiKey,
    ])->post('https://api.openai.com/v1/chat/completions', [
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            [
                'role' => 'user',
                'content' => $prompt,
            ],
        ],
    ]);

    if ($response->successful()) {
        $responseData = $response->json();

        if (isset($responseData['choices'][0]['message']['content'])) {
            $messageContent = $responseData['choices'][0]['message']['content'];
            Log::info('Extracted message content:', ['content' => $messageContent]);

            // Parse categories from message content
            return $this->parseCategories($messageContent);
        } else {
            Log::error('OpenAI response does not contain expected content.', ['response' => $responseData]);
            return [];
        }
    } else {
        Log::error('OpenAI API request failed', [
            'error' => $response->json(),
            'status' => $response->status()
        ]);
        return [];
    }
}

private function parseCategories($messageContent)
{
    $lines = explode("\n", trim($messageContent));
    $categories = [];
    $currentCategory = null;

    foreach ($lines as $line) {
        if (preg_match('/^Category: (.+)$/', $line, $matches)) {
            $currentCategory = trim($matches[1]);
            $categories[$currentCategory] = [];
        } elseif (preg_match('/^Subcategories: (.+)$/', $line, $matches) && $currentCategory) {
            $subcategories = explode(', ', $matches[1]);
            $categories[$currentCategory] = array_map('trim', $subcategories);
        }
    }

    return $categories;
}

private function extractTextFromImage($imagePath)
{
    $output = shell_exec("tesseract $imagePath stdout");
    return trim($output);
}
    
    

public function storeRequestedCategory(Request $request)
{
    $request->validate([
        'category' => 'required|string|max:255',
        'subcategories' => 'required|array|min:1',
        'subcategories.*' => 'string|max:255',
    ]);

    $category = RequestedCategory::create([
        'user_id' => Auth::id(),
        'category' => $request->category,
    ]);

    foreach ($request->subcategories as $subcategory) {
        RequestedSubcategory::create([
            'requested_category_id' => $category->id, // Changed to match migration
            'subcategory' => $subcategory,
        ]);
    }

    return response()->json(['success' => 'Category request submitted successfully!']);
}

    

}