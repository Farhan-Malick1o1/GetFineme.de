<?php

namespace App\Http\Controllers\Partner;

use File;
use Stripe\Token;
use Stripe\Charge;
use Stripe\Stripe;
use App\Models\Cart;
use App\Models\Plan;
use App\Models\User;
use Stripe\Customer;
use App\Models\Admin;
use App\Models\Review;
use App\Models\Address;
use App\Models\Booking;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Setting;
use App\Models\AdminOwe;
use App\Models\Category;
use App\Models\Employee;
use App\Models\Schedule;
use Stripe\StripeClient;
use App\Models\LevelInfo;
use App\Models\Schedules;
use Stripe\PaymentIntent;
use App\Models\Withdrawal;
use App\Models\BookingItem;
use App\Models\ChangeEmail;
use App\Models\Instruction;
use App\Models\NewCategory;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\InstagramImage;
use App\Models\NewSubCategory;
use App\Models\PortfolioImage;
use App\Models\UserInstruction;
use App\Models\UserTransaction;
use App\Models\PlanSubscription;
use App\Models\WithdrawalMethod;
use App\Models\RescheduleBooking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Stripe\Exception\CardException;
// use Cartalyst\Stripe\Stripe;
use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use Carbon\Carbon,Validator,Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use App\Notifications\AdminNotification;
use App\Http\Controllers\Partner\StripeController;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PartnerController extends Controller
{

    // public function settingsPage()
    // {
    //     // Retrieve necessary data for the settings page
    //     $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
    //     $plans = Plan::with('user_subscription')->get();

    //     $user_id = Auth::user()->id;
    //     $excluded_categories = [
    //         'Kosmetik',
    //         'Nägel',
    //         'Friseure',
    //         'Massagen',
    //         'Fußpflege',
    //         'Barbier',
    //         'Hundefriseur',
    //         'Mobiler Friseur'
    //     ];

    //     $parent_categories = Category::where('user_id', $user_id)
    //         ->where('status', 1)
    //         ->whereNotIn('super_category', $excluded_categories)
    //         ->select('id', 'super_category')
    //         ->groupBy('super_category')
    //         ->get();


    //     $sub_categories = Category::where('user_id', $user_id)
    //         ->where('status', 1)
    //         ->select('id', 'name', 'super_category', 'parent_id')
    //         ->get();

    //     $categoriesForService = Category::where('user_id', Auth::id())
    //         ->select('id', 'super_category')
    //         ->groupBy('super_category')
    //         ->get();

    //     $employees = Auth::user()->employees;

    //     // Schedule Initialization if not exists
    //     if (Schedule::where('user_id', $user_id)->count() == 0) {
    //         $schedule_data = '[{"day":"Monday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Tuesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Wednesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Thursday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Friday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Saturday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Sunday","open_time":"8:00","close_time":"22:00","closed":0}]';
    //         $sch = new Schedule();
    //         $sch->user_id = $user_id;
    //         $sch->json_data = $schedule_data;
    //         $sch->created_at = Carbon::now();
    //         $sch->save();
    //     }

    //     // Adjust user_id based on role (employee case)
    //     if (isset(Auth::user()->role_name) && (Auth::user()->role_name == "employee" || Auth::user()->role_name == "Employee")) {
    //         $employeeDetails = Employee::where('user_id', Auth::user()->id)->first();
    //         if (isset($employeeDetails) && $employeeDetails != null) {
    //             $user_id = $employeeDetails->partner_id;
    //         }
    //     }

    //     // Fetch user schedule
    //     $data = Schedule::where('user_id', Auth::user()->id)->first();
    //     $data = json_decode($data->json_data);

    //     // Fetch portfolio data
    //     $portfolio_data = PortfolioImage::where('user_id', Auth::user()->id)->orderBy('image_order', 'asc')->get();
    //     $last_order_data = PortfolioImage::where('user_id', Auth::user()->id)->orderBy('image_order', 'desc')->first();
    //     $new_image_order = isset($last_order_data) ? $last_order_data->image_order + 1 : 1;

    //     // User and Partner info
    //     $user = auth()->user();
    //     $partner = $user->partner_info;

    //     // Calculate field completion
    //     $filled = 0;
    //     $totalFields = 12; // Increased total from 10 to 12

    //     if ($user->name) $filled++;
    //     if ($user->email) $filled++;
    //     if ($user->mobile) $filled++;
    //     if ($partner && $partner->description) $filled++;
    //     if ($partner && $partner->category_id) $filled++;
    //     if ($partner && $partner->address) $filled++;
    //     if ($partner && $partner->latitude) $filled++;
    //     if ($partner && $partner->longitude) $filled++;
    //     if ($partner && $partner->website) $filled++;
    //     if ($partner && $partner->instagram) $filled++;

    //     // Portfolio check
    //     if (\App\Models\PortfolioImage::where('user_id', $user->id)->count() > 0) $filled++;

    //     // Schedule check
    //     $scheduleUserId = $user->id;
    //     if ($user->role_name === 'employee' || $user->role_name === 'Employee') {
    //         $employee = \App\Models\Employee::where('user_id', $user->id)->first();
    //         if ($employee && $employee->partner_id) {
    //             $scheduleUserId = $employee->partner_id;
    //         }
    //     }

    //     $schedule = \App\Models\Schedule::where('user_id', $scheduleUserId)->first();
    //     if ($schedule && $schedule->json_data && json_decode($schedule->json_data)) {
    //         $filled++;
    //     }

    //     // Completion percentage
    //     $completion = round(($filled / $totalFields) * 100);

    //     // Return the settings page view
    //     return view('partner.settings', compact(
    //         'user', 'completion', 'categoriesForService', 'categories', 'employees', 'plans',
    //         'parent_categories', 'sub_categories', 'data', 'schedule', 'portfolio_data', 'new_image_order'
    //     ));
    // }

   public function settingsPage()
{
    // Retrieve necessary data for the settings page
    $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
    $plans = Plan::with('user_subscription')->get();

    $user_id = Auth::user()->id;
    $excluded_categories = [
        'Kosmetik', 'Nägel', 'Friseure', 'Massagen', 'Fußpflege', 'Barbier', 'Hundefriseur', 'Mobiler Friseur'
    ];

    // Fetch NewCategories and NewSubCategories
    $Cat = NewCategory::all();
    $SubCat = NewSubCategory::all()->groupBy('new_category_id');

    // Fetch parent and subcategories for user
    $parent_categories = Category::where('user_id', $user_id)
        ->where('status', 1)
        // ->whereNotIn('super_category', $excluded_categories)
        ->select('id', 'super_category')
        ->groupBy('super_category')
        ->get();

    $sub_categories = Category::where('user_id', $user_id)
        ->where('status', 1)
        ->select('id', 'name', 'super_category', 'parent_id')
        ->get();

    $categoriesForService = Category::where('user_id', Auth::id())
        ->select('id', 'super_category')
        ->groupBy('super_category')
        ->get();

    // Merge NewCategory data into parent_categories
    foreach ($parent_categories as &$parent_category) {
        $parent_category->new_category = $Cat->where('name', $parent_category->super_category)->first();
        $parent_category->subcategories = $SubCat->get($parent_category->new_category->id ?? 0) ?? [];
    }

    // dd($parent_categories, $SubCat, $Cat);

    $employees = Auth::user()->employees;

    // Schedule Initialization if not exists
    if (Schedule::where('user_id', $user_id)->count() == 0) {
        $schedule_data = '[{"day":"Monday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Tuesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Wednesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Thursday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Friday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Saturday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Sunday","open_time":"8:00","close_time":"22:00","closed":0}]';
        $sch = new Schedule();
        $sch->user_id = $user_id;
        $sch->json_data = $schedule_data;
        $sch->created_at = Carbon::now();
        $sch->save();
    }

    // Adjust user_id based on role (employee case)
    if (isset(Auth::user()->role_name) && (Auth::user()->role_name == "employee" || Auth::user()->role_name == "Employee")) {
        $employeeDetails = Employee::where('user_id', Auth::user()->id)->first();
        if (isset($employeeDetails) && $employeeDetails != null) {
            $user_id = $employeeDetails->partner_id;
        }
    }

    // Fetch user schedule
    $data = Schedule::where('user_id', Auth::user()->id)->first();
    $data = json_decode($data->json_data);
    // Fetch portfolio data
    $portfolio_data = PortfolioImage::where('user_id', Auth::user()->id)->orderBy('image_order', 'asc')->get();
    $last_order_data = PortfolioImage::where('user_id', Auth::user()->id)->orderBy('image_order', 'desc')->first();
    $new_image_order = isset($last_order_data) ? $last_order_data->image_order + 1 : 1;

    // User and Partner info
    $user = auth()->user();
    $partner = $user->partner_info;

    // Calculate field completion
    $filled = 0;
    $totalFields = 12; // Increased total from 10 to 12

    if ($user->name) $filled++;
    if ($user->email) $filled++;
    if ($user->mobile) $filled++;
    if ($partner && $partner->description) $filled++;
    if ($partner && $partner->category_id) $filled++;
    if ($partner && $partner->address) $filled++;
    if ($partner && $partner->latitude) $filled++;
    if ($partner && $partner->longitude) $filled++;
    if ($partner && $partner->website) $filled++;
    if ($partner && $partner->instagram) $filled++;
    $completion = round(($filled / $totalFields) * 100);
    $complete_profile = $partner->profile_quality_score;

    // Portfolio check
    if (\App\Models\PortfolioImage::where('user_id', $user->id)->count() > 0) $filled++;

    // Schedule check
    $scheduleUserId = $user->id;
    if ($user->role_name === 'employee' || $user->role_name === 'Employee') {
        $employee = \App\Models\Employee::where('user_id', $user->id)->first();
        if ($employee && $employee->partner_id) {
            $scheduleUserId = $employee->partner_id;
        }
    }

    $schedule = \App\Models\Schedule::where('user_id', $scheduleUserId)->first();
    if ($schedule && $schedule->json_data && json_decode($schedule->json_data)) {
        $filled++;
    }

    // Completion percentage
    $partnersQuery = Partner::select([
        'partners.user_id',
        'partners.slug',

    ])
    ->where('partners.user_id', Auth::user()->id);
    $partner = $partnersQuery->first();
    $hasActivePlan = \App\Models\PlanSubscription::where('user_id', auth()->id())
    ->where('status', 'captured')
    ->exists();
    $images = PortfolioImage::where('user_id', auth()->id())->latest()->get();

    $SubCatAll = NewSubCategory::with('category')->get();


    // Return the settings page view
    return view('partner.settings', compact(
        'partner', 'hasActivePlan','images',
        'Cat','SubCat','complete_profile','SubCatAll',
        'user', 'completion', 'categoriesForService', 'categories', 'employees', 'plans',
        'parent_categories', 'sub_categories', 'data', 'schedule', 'portfolio_data', 'new_image_order'
    ));
}

public function updateUserMainCategory(Request $request)
{

   $request->validate([
    'category_id' => 'required',
    'updated_category' => 'required|string|max:255',
    'oldCategory' => 'required|string|max:255',
]);

try {
    Category::where('super_category', $request->oldCategory)
        ->where('user_id', auth()->id())
        ->update(['super_category' => $request->updated_category]);

    Product::where('p_cat', $request->oldCategory)
        ->where('user_id', auth()->id())
        ->update(['p_cat' => $request->updated_category]);

    return response()->json([
        'status' => true,
           'message' => 'Kategorie wurde erfolgreich aktualisiert.',

    ]);
} catch (\Exception $e) {
    return response()->json([
        'status' => false,
        'message' => 'Beim Aktualisieren der Kategorie ist ein Fehler aufgetreten.',
        'error' => $e->getMessage(),
    ], 500);
}
}

public function updateUserSubCategory(Request $request)
{


   $request->validate([
    'category_id' => 'required',
    'updated_category' => 'required|string|max:255',
    'oldCategory' => 'required|string|max:255',
]);



try {
   $cate= Category::where('name', $request->oldCategory)
        ->where('user_id', auth()->id())->where('id',$request->category_id)
        ->update(['name' => $request->updated_category]);

    Product::where('sub_cat', $request->oldCategory)
        ->where('user_id', auth()->id())
        ->update(['sub_cat' => $request->updated_category]);

    return response()->json([
        'status' => true,
           'message' => 'Kategorie wurde erfolgreich aktualisiert.',

    ]);
} catch (\Exception $e) {
    return response()->json([
        'status' => false,
        'message' => 'Beim Aktualisieren der Kategorie ist ein Fehler aufgetreten.',
        'error' => $e->getMessage(),
    ], 500);
}
}

    public function storeParentCategory(Request $request)
    {
        // Validate the request
        $request->validate([
            'super_category' => 'required|string|max:255',
            'status' => 'required|in:0,1',
        ]);

        try {
            $category = new Category();
            $category->super_category = $request->super_category;
            $category->status = $request->status;
            $category->user_id = auth()->id(); // Ensure the user is authenticated
            $category->save();
            // session()->flash('active_tab', 'v-pills-services');

            return response()->json([
                'status' => true,
                'message' => 'Parent category saved successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while saving the category.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function storeSubCategory(Request $request)
    {
        $request->validate([
            'super_category' => 'required|string',
            'name' => 'required|string|max:255',
        ]);

        $userId = auth()->id();

        // Step 1: Try to find latest parent category with empty name
        $categoryToUpdate = Category::where('super_category', $request->super_category)
            ->where('name', '')
            ->where('user_id', $userId)
            ->latest()
            ->first();

        if ($categoryToUpdate) {
            // Update existing empty name row
            $categoryToUpdate->name = $request->name;
            $categoryToUpdate->status = 1;
            $categoryToUpdate->save();

            return response()->json([
                'status' => true,
                'message' => 'Sub-Kategorie erfolgreich gespeichert (bestehender Parent aktualisiert).',
            ]);
        } else {
            // Step 2: No empty row found — insert both parent and subcategory rows
            $parent = new Category();
            $parent->super_category = $request->super_category;
            $parent->name = $request->name;
            $parent->status = 1;
            $parent->user_id = $userId;
            $parent->save();

            return response()->json([
                'status' => true,
                'message' => 'Eine neue Subkategorie wurde zur übergeordneten Kategorie ' . $request->super_category . ' hinzugefügt.',
            ]);
        }
    }


    public function deleteSuperCategory($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return back()->with('error', 'Kategorie nicht gefunden.');
        }

        Category::where('super_category', $category->super_category)->where('user_id', auth()->id())->delete();

        return back()->with('success', 'Kategorie erfolgreich gelöscht.');
    }

   public function deleteSubCategory(Request $request, $id)
{
    $category = Category::find($id);


    if (!$category) {
        return back()->with('error', 'Kategorie nicht gefunden.');
    }

    // Delete products related to this subcategory
    Product::where('p_cat', $request->super_category)
        ->where('user_id', auth()->id())
        ->where('sub_cat', $category->name) // ✅ correct syntax
        ->delete();

    // Delete the category
    $category->delete();

    return back()->with('success', 'Kategorie erfolgreich gelöscht.');
}


    public function bookingSettingsPage(){
        $categories = \DB::table('partner_categories')->orderBy('name','asc')->where('status',1)->get();
        return view('partner.booking_settings',compact('categories'));
    }

    //partnerVerification
    public function partnerVerification(Request $request){
        $stripeKeys     =   PaymentMethod::where('name', 'Stripe')->select('key','key_secret')->first();

        if($request->ajax()){
            if($request->step == '1'){
                $validator = Validator::make($request->all(),[
                    'category_id' => ['required'],
                    'account_type' => ['required']
                ]);
            }else if ($request->step == 2) {
                $validator = Validator::make($request->all(), [
                    'name' => ['required', 'regex:/^[a-zA-Z\s]+$/'], // Allow letters and spaces
                    'shop_name' => ['required'],
                    'mobile' => ['required', 'regex:/^\d+$/'], // Use regex to ensure only digits
                ], [
                    'mobile.required' => 'Die Mobilnummer ist erforderlich.',
                    'mobile.integer' => 'Die Mobilnummer muss eine gültige Nummer sein.',
                ]);


            }
            else if($request->step == 3){
                $validator = Validator::make($request->all(),[
                    'minimum_booking_price' => ['nullable', 'integer'],
                    'experience' => ['nullable', 'integer']
                ], [
                   'minimum_booking_price.required' => 'Der Mindestbuchungspreis ist erforderlich.',
                    'minimum_booking_price.integer' => 'Der Mindestbuchungspreis muss eine gültige Zahl sein.',

                    // 'experience.required' => 'The Years of Experience is required.',
                    // 'experience.integer' => 'The Years of Experience must be a valid number.',
                ]);

            }else if($request->step == 4){
                $validator = Validator::make($request->all(),[
                    'step' => ['nullable'],
                    //  'payment_channel' => ['required']
                    //  'plan_duration' => ['required']
                ]);
            }else if($request->step == 5){
                $validator = Validator::make($request->all(),[
                    'address' => ['required'],
                    'latitude' => ['required'],
                    'longitude' => ['required']
                ]);
            }else{
                $validator = Validator::make($request->all(),[
                    'category_id' => ['required'],
                    'account_type' => ['required']
                ]);
            }
            if($validator->fails() && $request->step == 2){
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 200);
            }

            else if($validator->fails() && $request->step == 3){
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 200);
            }

            else if($validator->fails()){
                return response()->json([
                    'success' => false,
                    'message' => __('Something wrong! Fill up all field.')
                ], 200);
            }

            $user= User::find(Auth::user()->id);
            $partner = Partner::where('user_id',Auth::user()->id)->first();

            if($request->step == '1'){
                // dd($request->category_id);
                $partner->category_id = isset($request->category_id) ? $request->category_id : 1;

                    //                if($request->account_type == 'mobile'){
                    //                    $partner->is_self_service_provider = 1;
                    //                }else if($request->account_type == 'both'){
                    //                    $partner->is_self_service_provider = 0;
                    //                    $partner->isBothServiceProvider = 1;
                    //                }else{
                    //                    $partner->is_self_service_provider = 0;
                    //                }
                $user->signup_steps = $request->step;
            }

            if($request->step == '2') {
                $user->name = isset($request->name) ? $request->name : '';
                $user->mobile = isset($request->mobile) ? $request->mobile : '';

                if(isset($request->contact_via_whatsapp) && $request->contact_via_whatsapp == 1) {
                    $user->contact_via_whatsapp = $request->contact_via_whatsapp;
                }

                if(isset($request->shop_name)) {
                    $partner->shop_name = trim($request->shop_name);
                    $shopname = $request->shop_name;

                    // Replace German umlauts with their alternatives and convert to lowercase
                    $shopname = strtolower(str_replace(['ä','Ä','ö','Ö','ü','Ü','ß'], ['ae','ae', 'oe','oe', 'ue','ue', 'ss'], $shopname));

                    // Replace spaces with hyphens to create a slug
                    $slug = str_replace(' ', '-', $shopname);
                    $partner->slug = $slug;
                }

                $partner->website = isset($request->website) ? $request->website : '';
                $partner->description = isset($request->description) ? $request->description : '';

                // Step 3 fields
                $partner->experience = isset($request->experience) ? $request->experience : 0;
                $partner->minimum_booking_price = isset($request->minimum_booking_price) ? $request->minimum_booking_price : 0;
                $partner->legal_representative = isset($request->legal_representative) ? $request->legal_representative : '';
                $partner->company_register = isset($request->company_register) ? $request->company_register : '';
                $partner->company_register_no = isset($request->company_register_no) ? $request->company_register_no : '';

                // ⛳️ Important: Manually skip to step 5
                $user->signup_steps = 4;
                $user->save();
            }


            if($request->step == "4") {
                 //dd($request->step);
                // $user->signup_steps = $request->step;
                // $user->signup_steps = 5;

            }

            if($request->step == "5"){
                if(!isset($partner->address_id)){
                    $address = new Address();
                    $address->name = $request->address;
                    $address->country = isset($request->country) ? $request->country : '';
                    $address->latitude = $request->latitude;
                    $address->longitude = $request->longitude;
                    $address->city = isset($request->city) ? $request->city : '';
                    $address->zip = isset($request->zip) ? $request->zip : '';
                    $address->street = isset($request->street) ? $request->street : '';
                    $address->housenumber = isset($request->housenumber) ? $request->housenumber : '';
                    $address->created_at = Carbon::now();
                    $address->save();
                } else {
                    $address = new Address();
                    $address->name = $request->search_address;
                    $address->country = isset($request->country) ? $request->country : '';
                    $address->latitude = $request->latitude;
                    $address->longitude = $request->longitude;
                    $address->city = isset($request->city) ? $request->city : '';
                    $address->zip = isset($request->zip) ? $request->zip : '';
                    $address->street = isset($request->street) ? $request->street : '';
                    $address->housenumber = isset($request->housenumber) ? $request->housenumber : '';
                    $address->updated_at = Carbon::now();
                    $address->update();
                }

                $user->address_id = $address->id;
                $partner->address = $request->search_address;
                $partner->latitude = $request->latitude;
                $partner->longitude = $request->longitude;

                $user->is_verified_partner = 3; //auto accept

                //create partner instructions
                foreach(Instruction::whereIn('type',['support','general'])->get() as $instruction){
                    $partnerInstruction = new UserInstruction();
                    $partnerInstruction->user_id = Auth::user()->id;
                    $partnerInstruction->instruction_id = $instruction->id;
                    // $partnerInstruction->show_at = Carbon::now();
                    $partnerInstruction->save();
                }

                // $user->signup_steps = $request->step;
                $user->signup_steps = 5;
            }


            if($request->step == '6') {
                if($request->new_account_type == 'mobile') {
                    $partner->is_self_service_provider = 1;
                    $user->is_verified_partner = 1;
                } else {
                    $partner->is_self_service_provider = 0;
                    $user->is_verified_partner = 1;
                }

                $user->signup_steps = 7;
                $partner->update();
                $user->save();

                // Stripe redirect only if mobile account
                if($request->new_account_type == 'mobile') {
                    $stripe_controller = new StripeController();
                    $url = $stripe_controller->stripeConnect($request);

                    return response()->json([
                        'success' => true,
                        'message' => __('Redirecting to stripe'),
                        'redircet_url' => $url
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => __('Skipping payment step'),
                    'goto_next_step' => true,
                ]);
            }

            // if($request->step == '6'){ //add stripe
                //     if($request->new_account_type == 'mobile'){
                //         $partner->is_self_service_provider = 1;
                //     }else{
                //         $partner->is_self_service_provider = 0;
                //     }

                //     $user->signup_steps = $request->step;
                // }

                // if($request->step == '7') { //add stripe
                //     if($request->online_payment == 'yes') {
                //         $stripe_controller = new StripeController();
                //         $url = $stripe_controller->stripeConnect($request);
                //         return response()->json([
                //             'success' => true,
                //             'message' => __('Redirecting to stripe'),
                //             'redircet_url' => $url
                //         ], 200);
            //     }

            //     $user->signup_steps = $request->step;
            // }


                // cover image

            if (isset($request->price_list)) {

                // if ($partner->price_list != '') {
                //     $photo_path = base_path() . '/public/' . $partner->price_list;
                //     //remove domain because of api added domain with path
                //     $photo_path = str_replace(url('/'), '', $photo_path);
                //     if (file_exists($photo_path)) {
                //         unlink($photo_path);
                //     }
                // }

                $file = $request->file('price_list');
                $image_name = time() . '-' . rand(10000, 99999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path("uploads/price_list/"), $image_name);
                $photo_path             = public_path('uploads/price_list/') . $image_name;
                $filepath               = 'uploads/price_list/' . $image_name;
                $partner->price_list    = $filepath;

                // //send email to admin with price list file
                // $notify_admin = Admin::where('isSuperAdmin',1)->first();
                // $notification_title = $partner->shop_name. ' '.__(' upload price list.');
                // $details_link = asset($filepath);
                // $notify_admin->notify(new AdminNotification($notify_admin, $partner, $notification_title,$details_link));
                //############ End >> send notificaiton to customer  by pusher

                //1=data, 2= mail type, 3 = data based on mail templates table,

                //    comment by waseem drop to send email to admin ,16/10/2023
                // NotificationMailSend::dispatch($data,'admin_price_list_notify',$partner);

            }

            if (isset($request->cover_photo)) {

                if (isset($partner->cover_photo) && $partner->cover_photo != null && $partner->cover_photo != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
                    $photo_path = base_path() . '/public/' . $partner->cover_photo;
                    //remove domain because of api added domain with path
                    $photo_path = str_replace(url('/'), '', $photo_path);
                    if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                        unlink($photo_path);
                    }
                }

                $file = $request->file('cover_photo');
                $image_name = time() . '-' . rand(10000, 99999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path("uploads/cover_photo/"), $image_name);
                $photo_path = public_path('uploads/cover_photo/') . $image_name;

                $filepath = 'uploads/cover_photo/' . $image_name;
                $partner->cover_photo = $filepath;
                auth()->user()->avatar=$filepath;
                auth()->user()->save();
            } //profile cover_photo upload end

            //if individual service provider then upload certiificate
            if(isset($request->account_type) && $request->account_type == 'mobile'){

                // certificate upload start
                if($request->file('certificate'))
                {
                    if($user->certificate != '' && $user->certificate != "assets/logo/1673363216-21959.png")
                    {

                        $photo_path = base_path().'/public/'.$user->certificate;
                        //remove domain because of api added domain with path
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                            unlink($photo_path);
                        }
                    }

                    $file = $request->file('certificate');
                    $image_name = time().'-'.rand(10000,99999).'.'.$file->getClientOriginalExtension();
                    $file->move(public_path("uploads/certificate/"), $image_name);
                    $photo_path = public_path('uploads/certificate/') . $image_name;

                    $filepath = 'uploads/certificate/'.$image_name;
                    $partner->certificate = $filepath;
                }//profile avatar upload end
            }

            $user->update();
            $partner->update();

            //forget session
            Session::forget('welcome_message_seen');

            if($user->is_verified_partner) {
                if ($request->step == "5"){
                    //############ Start >> send notificaiton to admin  by pusher
                    $notify_admin = Admin::where('isSuperAdmin',1)->first();
                    $notification_title = $partner->shop_name. ' '.__(' created a new partner account.');
                    $details_link = url('admin/users/partner/details/'.$user->id);
                    $notify_admin->notify(new AdminNotification($notify_admin, $partner, $notification_title,$details_link));
                    //############ End >> send notificaiton to customer  by pusher

                    //1=data, 2= mail type, 3 = data based on mail templates table,
                    $data = [
                        'admin' => true,
                        'user' => $notify_admin
                    ];
                    //NotificationMailSend::dispatch($data,'admin_verification_request',$partner);  // mail not working

                    //###send notificaiton to partner
                    //1=data, 2= mail type, 3 = data based on mail templates table,
                    $data = [
                        'admin' => false,
                        'heading' => __('Welcome to FineMe!'),
                        'message' => __('You are now partner of FineMe. Please complete your account setup now , If you need support from us for complete your account setup, fell free to send us a message.'),
                        'user' => $user
                    ];

                    try {
                        NotificationMailSend::dispatch($data, 'email_notification', $partner); // mail not working
                    }catch(\Exception $e){

                    }
                }
            }

            //save session for step
            Session::put('completed_step', $request->step);
            // dd($request->step, Session::get('completed_step'));

           // Session::flash('success', __('Verification Request Submited Successfully!'));

            return response()->json([
                'success' => true,
                'redirect' => url('partner/dashboard'),
                'message'=> __('Verification Request Submited Successfully!')
            ], 200);

        }

        if(User::find(Auth::user()->id)->is_verified_partner == 1) {
            return redirect('partner/dashboard')->with(['success'=> __('Your Partner Account Is Verified Now!')]);
        }
      //        dd(Session::get('completed_step'));
        $completed_step = Session::get('completed_step') ? Session::get('completed_step') : 0;
        $categories = \DB::table('partner_categories')->orderBy('name','asc')->where('status',1)->get();
        $plans = Plan::all();
        $planPrices = array();
        foreach ($plans as $plan){
            $planPrices[$plan->id] = array(
                "monthly" => $plan->price,
                "yearly" => $plan->yearly_price
            );
        }
        $planDiscounts = array();
        foreach ($plans as $plan){
            $planDiscounts[$plan->id] = array(
                "monthly" => $plan->monthly_discount,
                "yearly" => $plan->yearly_discount
            );
        }
        if(isset($request->step) && $request->step == 'form'){

            return view('partner.verification.verification_form',compact('categories','request','completed_step', 'plans', 'planPrices','planDiscounts','stripeKeys'));
        }

        return view('partner.verification.welcome',compact('categories', 'plans', 'planPrices','planDiscounts'));
    }

    //settingsUpdate
    // public function settingsUpdate(Request $request){

    //     // $credentials = $request->validate([
    //     //     'name' => ['required'],
    //     //     'shop_name' => ['required'],
    //     //     'mobile' => ['required', 'integer' => 'The mobile number must be a valid number.'],
    //     //     'company_register_no' => [''],
    //     //     'experience' => ['required', 'integer'],
    //     //     // 'description' => ['required'],
    //     //     'address' => ['required'],
    //     //     // 'minimum_booking_price' => ['required'],
    //     //     'avatar' => ['mimes:jpeg,jpg,png'],
    //     //     'cover_photo' => ['mimes:jpeg,jpg,png'],
    //     //     // 'email' => ['required', 'email'],
    //     // ]);

    //     $credentials = $request->validate([
    //         'name' => ['required'],
    //         'shop_name' => ['nullable'],
    //         'mobile' => ['nullable'], // Validation rule
    //         'company_register_no' => ['nullable'],
    //         'experience' => ['nullable', 'integer'],
    //         // 'description' => ['required'],
    //         'address' => ['required'],
    //         'avatar' => ['mimes:jpeg,jpg,png'],
    //         'cover_photo' => ['mimes:jpeg,jpg,png'],
    //          'email' => ['nullable', 'email'],
    //     ], [
    //         'mobile.integer' => 'Die Handynummer muss eine gültige Zahl sein.', // Custom error message
    //     ]);




    //     //dd($request->allow_google_ratings, $request->all());
    //     $user           = User::find(Auth::user()->id);
    //     $user->name     = $request->name;
    //     $user->mobile   = $request->mobile;

    //     //$user->allow_google_ratings = isset($request->allow_google_ratings) ? $request->allow_google_ratings : 0;

    //     if(isset($request->allow_google_ratings) && ($request->allow_google_ratings == "on" || $request->allow_google_ratings == "1")){
    //         $user->allow_google_ratings = 1;
    //     }else{
    //         $user->allow_google_ratings = 0;
    //     }

    //     $partner = Partner::where('user_id',Auth::user()->id)->first();
    //     if(!isset($partner->address_id)){
    //         $address = new Address();
    //         $address->name = $request->search_address;
    //         $address->country = isset($request->country) ? $request->country : '';
    //         $address->latitude = $request->latitude;
    //         $address->longitude = $request->longitude;
    //         $address->city = isset($request->city) ? $request->city : '';
    //         $address->zip = isset($request->zip) ? $request->zip : '';
    //         $address->street = isset($request->street) ? $request->street : '';
    //         $address->housenumber = isset($request->housenumber) ? $request->housenumber : '';
    //         $address->created_at = Carbon::now();
    //         $address->save();
    //     }else{
    //         $address = new Address();
    //         $address->name = $request->search_address;
    //         $address->country = isset($request->country) ? $request->country : '';
    //         $address->latitude = $request->latitude;
    //         $address->longitude = $request->longitude;
    //         $address->city = isset($request->city) ? $request->city : '';
    //         $address->zip = isset($request->zip) ? $request->zip : '';
    //         $address->street = isset($request->street) ? $request->street : '';
    //         $address->housenumber = isset($request->housenumber) ? $request->housenumber : '';
    //         $address->updated_at = Carbon::now();
    //         $address->update();
    //     }

    //     $user->address_id = $address->id;
    //     $user->email = $request->email;
    //     // dd($user);
    //     $user->update();
    //     //dd($user);
    //     $partner->experience = $request->experience;
    //     if(isset($request->minimum_booking_price)){
    //         $partner->minimum_booking_price = $request->minimum_booking_price;
    //     }
    //     $partner->legal_representative = $request->legal_representative;
    //     $partner->company_register = isset($request->company_register) ? $request->company_register : '';
    //     $partner->company_register_no = $request->company_register_no;
    //     $partner->address = $request->search_address;
    //     $partner->latitude = $request->latitude;
    //     $partner->longitude = $request->longitude;
    //     if(isset($request->shop_name)) {
    //         $partner->shop_name     =   $request->shop_name;
    //         $shopname               =   $request->shop_name;
    //         // Replace German umlauts with their alternatives and convert to lowercase
    //         $shopname               =   strtolower(str_replace(['ä','Ä','ö','Ö','ü','Ü','ß'], ['ae','ae', 'oe','oe', 'ue','ue', 'ss'], $shopname));
    //         // Replace spaces with hyphens to create a slug
    //         $slug                   =   str_replace(' ', '-', $shopname);
    //         $partner->slug          =   $slug;
    //     }
    //     $partner->description = isset($request->description) ? $request->description : '';
    //     $partner->enable_auto_accept = isset($request->enable_auto_accept) ? $request->enable_auto_accept : 0;
    //     $partner->category_id = $request->category_id;
    //     // dd($request->category_id);
    //     $partner->website = isset($request->website) ? $request->website : '';
    //     $partner->handicraft_roll_entry = isset($request->handicraft_roll_entry) ? $request->handicraft_roll_entry : '';
    //     // $partner->is_self_service_provider = isset($request->is_self_service_provider) ? $request->is_self_service_provider : 0;
    //     $partner->facebook = isset($request->facebook) ? $request->facebook : '';
    //     $partner->instagram = isset($request->instagram) ? $request->instagram : '';
    //     $partner->tiktok = isset($request->tiktok) ? $request->tiktok : '';

    //     $partner->profile_quality_score = \App\Helpers\RankingHelper::calculateProfileQuality($partner);
    //     \Log::info('Profile Quality Score:', ['score' => $partner->profile_quality_score]);
    //     $partner->update();

    //     return back()->with(['success'=> __("Updated Successfully!")]);
    // }
    public function settingsUpdate(Request $request)
    {
        $credentials = $request->validate([
            'name' => ['required'],
            'shop_name' => ['nullable'],
            'mobile' => ['nullable'], // Validation rule
            'company_register_no' => ['nullable'],
            'experience' => ['nullable', 'integer'],
            'address' => ['required'],
            'avatar' => ['mimes:jpeg,jpg,png'],
            'cover_photo' => ['mimes:jpeg,jpg,png'],
            'email' => ['nullable', 'email'],
        ], [
            'mobile.integer' => 'Die Handynummer muss eine gültige Zahl sein.', // Custom error message
        ]);

        // Update User fields
        $user = User::find(Auth::user()->id);
        $user->name = $request->name;
        $user->mobile = $request->mobile; // Save mobile in the users table
        $user->email = $request->email;   // Save email in the users table

        if (isset($request->allow_google_ratings) && ($request->allow_google_ratings == "on" || $request->allow_google_ratings == "1")) {
            $user->allow_google_ratings = 1;
        } else {
            $user->allow_google_ratings = 0;
        }

        $user->update();

        // Update Partner fields
        $partner = Partner::where('user_id', Auth::user()->id)->first();

        if (!isset($partner->address_id)) {
            $address = new Address();
            $address->name = $request->search_address;
            $address->country = $request->country ?? '';
            $address->latitude = $request->latitude;
            $address->longitude = $request->longitude;
            $address->city = $request->city ?? '';
            $address->zip = $request->zip ?? '';
            $address->street = $request->street ?? '';
            $address->housenumber = $request->housenumber ?? '';
            $address->created_at = Carbon::now();
            $address->save();
        } else {
            $address = Address::find($partner->address_id);
            $address->name = $request->search_address;
            $address->country = $request->country ?? '';
            $address->latitude = $request->latitude;
            $address->longitude = $request->longitude;
            $address->city = $request->city ?? '';
            $address->zip = $request->zip ?? '';
            $address->street = $request->street ?? '';
            $address->housenumber = $request->housenumber ?? '';
            $address->updated_at = Carbon::now();
            $address->update();
        }

        $partner->experience = $request->experience;
        $partner->legal_representative = $request->legal_representative;
        $partner->company_register = $request->company_register ?? '';
        $partner->company_register_no = $request->company_register_no;
        $partner->address = $request->search_address;
        $partner->latitude = $request->latitude;
        $partner->longitude = $request->longitude;

        if (isset($request->shop_name)) {
            $partner->shop_name = $request->shop_name;
            $shopname = strtolower(str_replace(['ä', 'Ä', 'ö', 'Ö', 'ü', 'Ü', 'ß'], ['ae', 'ae', 'oe', 'oe', 'ue', 'ue', 'ss'], $request->shop_name));
            $slug = str_replace(' ', '-', $shopname);
            $partner->slug = $slug;
        }

        $partner->description = $request->description ?? '';
        $partner->enable_auto_accept = $request->enable_auto_accept ?? 0;
        $partner->category_id = $request->category_id;
        $partner->website = $request->website ?? '';
        $partner->instagram = $request->instagram ?? '';
        $partner->tiktok = $request->tiktok ?? '';

        // Log the contact fields for debugging
        \Log::info('Partner Contact Fields:', [
            'mobile' => $user->mobile, // Log from the users table
            'email' => $user->email,   // Log from the users table
            'website' => $partner->website,
            'instagram' => $partner->instagram,
        ]);

        // Calculate and update profile quality score
        $partner->profile_quality_score = \App\Helpers\RankingHelper::calculateProfileQuality($partner);
        \Log::info('Profile Quality Score:', ['score' => $partner->profile_quality_score]);

        $partner->update();
        // session()->flash('active_tab', 'v-pills-contact');
        return back()->with(['success' => __("Updated Successfully!")]);
    }
    //Booking settingsUpdate
    public function bookingSettingsUpdate(Request $request){

        $user= User::find(Auth::user()->id);

        $partner = Partner::where('user_id',Auth::user()->id)->first();

        if(isset($partner) && $partner->is_self_service_provider == 1){

            $credentials = $request->validate([
                'minimum_booking_price' => ['nullable'],
                'instant_booking' => ['nullable'],
                'no_extra_charge_km' => ['nullable'],
                'extra_km_charge_type' => ['nullable'],
                'extra_amount_per_km' => ['nullable'],
            ]);
        }
        else if(isset($partner) && $partner->is_self_service_provider != 1) {

            $credentials = $request->validate([
                'minimum_booking_price' => ['nullable'],
                'instant_booking' => ['nullable'],
            ]);
        }

        if(isset($request->minimum_booking_price) && $request->minimum_booking_price != null)
            $partner->minimum_booking_price = $request->minimum_booking_price;

        if(isset($request->instant_booking) && $request->instant_booking != null)
            $partner->enable_auto_accept    = $request->instant_booking;

        if(isset($request->extra_km_charge_type) && $request->extra_km_charge_type != null)
            $partner->extra_km_charge_type  = $request->extra_km_charge_type;

        if(isset($request->extra_amount_per_km) && $request->extra_amount_per_km != null)
            $partner->extra_amount_per_km   = $request->extra_amount_per_km;

        if(isset($request->no_extra_charge_km) && $request->no_extra_charge_km != null)
            $partner->no_extra_charge_km    = $request->no_extra_charge_km;

        $partner->update();


        return back()->with(['success'=> __("Updated Successfully!")]);
    }

    public function changePassword(Request $request)
    {
        $credentials = $request->validate([
            'old' => ['nullable'],
            'new' => ['nullable', 'confirmed'],
        ]);

        $user = User::where('id', Auth::user()->id)->first();
        if($request->old==$request->new){
            return back()->with(['error'=> __("Old and New Password is same!")]);
        }
        if(Hash::check($request->old, $user->password)){
            $user->password = Hash::make($request->new);

            $user->update();
        }else{
            return back()->with(['error'=> __("Old Password doesn't match!")]);
        }
        //1=data, 2= mail type based on mail templates table,
        try{
            NotificationMailSend::dispatch($user,'user_password_changed');
        }catch(\Exception $e){

        }
        return back()->with(['success'=> __("Password Changed Successfully!")]);
    }

    //publishShop
    public function publishShop(){
        $partner = Partner::where('user_id', Auth::user()->id)->first();
        $partner->isPublished = $partner->isPublished ? 0 : 1;
        $partner->update();
        //show alert message
        if($partner->isPublished){
            session()->flash('success', __("Your salon is published now!"));
            $heading = __("Your salon is published now!");
            $message = __("Congratulations! Your salon is published now. Now you can receive booking requests from customers.");
        }else{
            session()->flash('success', __("Your salon is unpublished now!"));
            $heading = __("Your salon is unpublished now!");
            $message = __("Your salon is unpublished now. Now you can't receive booking requests from customers.");
        }

        $data = [
            'admin' => false,
            'heading' => $heading,
            'message' => $message,
            'user' => User::where('id', Auth::user()->id)->first(),
        ];
        try{
            NotificationMailSend::dispatch($data,'email_notification',$partner);
        }catch(\Exception $e){

        }
        return redirect()->back();
    }

    //accountDeactive
    public function accountDeactive(Request $request){
        $user = Auth::user();
        if(Booking::where('partner_id',$user->id)->whereIn('status',['pending','accepted','processing'])->exists()){

            session()->flash('error', __("You can't deactive your account now."));
            return redirect()->back();

        }else{

            $user->status = 2;
            $user->update();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
            session()->flash('success', __("You Account Deactivate Successfully!"));
            return redirect()->to('/login');

        }
    }

    // /delete account parmanently
    public function accountDelete(Request $request){

        $user = Auth::user();
        if(Booking::where('customer_id',$user->id)->whereIn('status',['pending','accepted','processing'])->exists()){
            session()->flash('error', __("You cannot delete your account because you have active bookings. Please try again later."));
            return redirect()->back();

        }else{

            if($user->address_id){
                Address::where('id',$user->address_id)->delete();
            }

            $bookings = Booking::where('partner_id',$user->id)->get();
            if(isset($bookings) && $bookings != null) {
                foreach ($bookings as $booking) {
                    BookingItem::where('booking_id', $booking->id)->delete();
                    Transaction::where('booking_id', $booking->id)->delete();
                    AdminOwe::where('booking_id', $booking->id)->delete();
                    $booking->delete();
                }
            }
            //delete transactions
            PortfolioImage::where('user_id', $user->id)->delete();
            UserTransaction::where('user_id', $user->id)->delete();
            Withdrawal::where('user_id', $user->id)->delete();
            WithdrawalMethod::where('user_id', $user->id)->delete();
            Employee::where('partner_id', $user->id)->delete();
            LevelInfo::where('user_id', $user->id)->delete();
            Cart::where('partner_id',$user->id)->delete();
            RescheduleBooking::where('user_id',$user->id)->delete();
            Review::where('partner_id',$user->id)->delete();
            Product::where('user_id',$user->id)->delete();
            Schedule::where('user_id',$user->id)->delete();

            $user->delete();

            $data = [
                'admin' => false,
                'heading' => __('YDeine Anfrage zum Löschen deines Kontos ist eingegangen.'),
                'message' => __('Wir haben deinen Antrag auf dauerhafte Löschung deines Kontos erhalten. Dieses Konto wird nach 3 Tagen automatisch gelöscht. Innerhalb dieser Zeit kannst du dein Konto entweder kündigen oder löschen, dann werden alle deine Daten dauerhaft aus unserem System gelöscht.'),
                'link' => url('/privacy-policy'),
                'user' => $user,
            ];
            try{
                NotificationMailSend::dispatch($data, 'email_notification');
            }catch(\Exception $e){

            }
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            session()->flash('success', __("Your account deleted successfully.!"));
            return redirect()->to('/login');

        }
    }

    //instructionUpdate
    public function instructionUpdate(Request $request) {

       $user_instruction = UserInstruction::where('user_id',Auth::user()->id)->where('instruction_id',$request->instruction_id)->first();

       if($request->type == "yes") {
            $redirect_url = url('/').$user_instruction->instruction_info->redirect_path;
       } else {
            $redirect_url = '';
       }

       UserInstruction::where('user_id',Auth::user()->id)->where('instruction_id',$request->instruction_id)->delete();

        return response()->json([
            'success'=>true,
            "redirect_url"=> $redirect_url,
        ]);

    }
    //showPricelistPage
    public function showPricelistPage(){
        return view('partner.pricelist');
    }

    //storePricelist
    public function storePricelist(Request $request){

        $request->validate([
            'price_list' => 'required',
        ]);

        $partner = Partner::where('user_id', Auth::user()->id)->first();

        if ($request->file('price_list')) {

            try
            {
                if ($partner->price_list != '') {
                    $photo_path = base_path() . '/public/' . $partner->price_list;
                    //remove domain because of api added domain with path
                    $photo_path = str_replace(url('/'), '', $photo_path);
                    if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                        unlink($photo_path);
                    }
                }
            } catch (\Throwable $th) {
                //throw $th;
            }

            $file = $request->file('price_list');
            $image_name = time() . '-' . rand(10000, 99999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path("uploads/price_list/"), $image_name);
            $photo_path = public_path('uploads/price_list/') . $image_name;

            $filepath = 'uploads/price_list/' . $image_name;
            $partner->price_list = $filepath;

            //send email to admin with price list file
            $notify_admin = Admin::where('isSuperAdmin',1)->first();
            $notification_title = $partner->shop_name. ' '.__(' upload price list.');
            $details_link = asset($filepath);
            $notify_admin->notify(new AdminNotification($notify_admin, $partner, $notification_title,$details_link));
            //############ End >> send notificaiton to customer  by pusher

            //1=data, 2= mail type, 3 = data based on mail templates table,
            $data = [
                'admin' => true,
                'user' => $notify_admin
            ];
            try{
                NotificationMailSend::dispatch($data,'admin_price_list_notify',$partner);
            }catch(\Exception $e){

            }

        }

        $partner->update();

        session()->flash('success', __("Price list uploaded successfully!"));
        return redirect()->to('partner/dashboard');
    }

    public function plans()
    {

        $stripeKeys       =   PaymentMethod::where('name', 'Stripe')->select('key','key_secret')->first();

        $user_active_plan = "";

        $plans = Plan::with('user_subscription')->get();

        $planPrices = array();
        $planDiscounts = array();

        foreach ($plans as $plan) {

            $planPrices[$plan->id] = array(
                "monthly" => $plan->price,
                "yearly" => $plan->yearly_price
            );

            $planDiscounts[$plan->id] = array(
                "monthly" => $plan->monthly_discount,
                "yearly" => $plan->yearly_discount
            );

            if(isset($plan->user_subscription) && $plan->user_subscription != null) {
                $user_active_plan = $plan->user_subscription;
            }

        }
         // User and Partner info
         $user = auth()->user();
         $partner = $user->partner_info;
         // Calculate field completion
         $filled = 0;
         $totalFields = 12; // Increased total from 10 to 12

         if ($user->name) $filled++;
         if ($user->email) $filled++;
         if ($user->mobile) $filled++;
         if ($partner && $partner->description) $filled++;
         if ($partner && $partner->category_id) $filled++;
         if ($partner && $partner->address) $filled++;
         if ($partner && $partner->latitude) $filled++;
         if ($partner && $partner->longitude) $filled++;
         if ($partner && $partner->website) $filled++;
         if ($partner && $partner->instagram) $filled++;
         $completion = round(($filled / $totalFields) * 100);
         $complete_profile = $partner->profile_quality_score;
        //dd($user_active_plan->plan_id);
        //dd($plans,$planPrices,$planDiscounts,$user_active_plan);
        $partnersQuery = Partner::select([
            'partners.user_id',
            'partners.slug',

        ])
        ->where('partners.user_id', Auth::user()->id);
        $partner = $partnersQuery->first();
        return view('partner.plans', compact( 'partner', 'completion','complete_profile','plans','planPrices','planDiscounts','stripeKeys','user_active_plan'));
    }

    public function plan_paymentForm($id)
    {

        $plan   =   Plan::find($id);

        if ( !$plan) {
            return back()->with('success', 'Invalid plan id ');
        }

        if(env('STRIPE_KEY')){
            $stripe_key   =   env('STRIPE_KEY');
        } else {
            Artisan::call('optimize:clear');
            return redirect()->to(URL::current());
        }

        return view('partner.plan_paymentForm',compact('id','stripe_key'));

    }

    public function partner_manual_plan_cancellation(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'plan_id' => ['required']
        ]);
        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => __('Something wrong! Fill up all field.')
            ], 200);
        }
        $plan = PlanSubscription::where('user_id',Auth::user()->id)->where('plan_id',$request->plan_id)->first();
        if ( !$plan) {
            return response()->json([
                'success' => false,
                'message' => __('Invalid plan id.')
            ], 300);
        }
        $plan->cancel_plan  =   1;
        $plan->cancel_at    =   Carbon::now();
        $plan->save();

        return response()->json([
            'success' => true,
            'message' => __('Plan Cancellation Successful'),
        ], 200);
        //return redirect()->to(URL::current());
    }

    public function partner_auto_subscriptions(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'plan_id' => ['required'],
            'autosubscribe' => ['required']
        ]);
        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => __('Something wrong! Fill up all field.')
            ], 200);
        }

        $plan = PlanSubscription::where('user_id',Auth::user()->id)->where('plan_id',$request->plan_id)->where('status',"captured")->first();
        //dd($plan);
        if ( !$plan) {
            return response()->json([
                'success' => false,
                'message' => __('Invalid plan id.')
            ], 300);
        }
        if(isset($request->autosubscribe) && ($request->autosubscribe == "on" || $request->autosubscribe == "1")) {
            $plan->auto_subscription    =   1;
        } else {
            $plan->auto_subscription    =   0;
        }
        $plan->save();
        //dd($plan);
        return response()->json([
            'success' => true,
            'message' => __('Plan Auto Subscription Update Status Successful'),
        ], 200);
        //return redirect()->to(URL::current());
    }

    public function partnerPaymentSave(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'plan' => ['required'],
            'payment_channel' => ['required']
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => __('Something wrong! Fill up all fields.') . ' ' . $validator->errors()->first()
            ], 200);
        }

        $user =  Auth::user();
        $plan = Plan::find($request->plan);

        try {
            DB::beginTransaction();

            if ($plan->price != 0) {
                $duration = $request->plan_duration;
                $expiry_time = null;

                if ($duration == 'Monthly') {
                    $price = $plan->price;
                    $expiry_time = now()->addMonths(1)->format('Y-m-d H:i:s');
                } else {
                    $price = $plan->yearly_price;
                    $expiry_time = now()->addYear()->format('Y-m-d H:i:s');
                }

                $obj = new PlanSubscription();
                $obj->user_id = auth()->user()->id;
                $obj->plan_id = $plan->id;
                $obj->price = $price;
                $obj->duration = $duration;
                $obj->expiry_time = $expiry_time;
                $obj->save();

                if($user->signup_steps == 3) {
                    $user->signup_steps = 4;
                    $user->save();
                }

                if ($request->payment_channel == "paypal") {
                    $paymentWithPaypal = $this->paymentWithPaypalPlans($request, $price);

                    if ($paymentWithPaypal['status'] === true) {
                        $obj->pay_with = 'paypal';
                        $obj->payer_id = $paymentWithPaypal['payer_id'];
                        $obj->status = 'pending';
                        $obj->save();

                        DB::commit();

                        return response()->json([
                            'success' => true,
                            'message' => 'Weiterleitung zum Zahlungsbildschirm',
                            'redirect_url' => $paymentWithPaypal['data'] // Corrected key here
                        ], 200);
                    } else {
                        return response()->json([
                            'success' => false,
                            'errors' => __($paymentWithPaypal['data'])
                        ], 200);
                    }
                }

                // Stripe Payment Code (commented out for now)
                // ...
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => __($e->getMessage() ." Line no: " .$e->getLine()),
            ], 200);
        }
    }

        public function partnerDashboardPaymentSave(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'plan' => ['required'],
                'payment_channel' => ['required'],
                'plan_duration' => ['required', 'array'], // Ensure it's an array
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => __('Something wrong! Fill up all fields.') . ' ' . $validator->errors()->first()
                ], 200);
            }

            $user = Auth::user();
            $plan = Plan::find($request->plan);

            try {
                DB::beginTransaction();

                // Get the selected duration; adjust as needed
                $duration = $request->plan_duration;
                $selectedDuration = $duration['FineMe Gold'] ?? null; // Example access to specific duration
                $expiry_time = null;

                if ($selectedDuration === 'Monthly') {
                    $price = $plan->price;
                    $expiry_time = now()->addMonths(1)->format('Y-m-d H:i:s');
                } elseif ($selectedDuration === 'Yearly') {
                    $price = $plan->yearly_price;
                    $expiry_time = now()->addYear()->format('Y-m-d H:i:s');
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid plan duration selected.'
                    ], 200);
                }

                // Create subscription
                $obj = new PlanSubscription();
                $obj->user_id = $user->id;
                $obj->plan_id = $plan->id;
                $obj->price = $price;
                $obj->duration = $selectedDuration;
                $obj->expiry_time = $expiry_time;
                $obj->save();

                if ($user->signup_steps == 3) {
                    $user->signup_steps = 4;
                    $user->save();
                }

                if ($request->payment_channel === "paypal") {
                    $paymentWithPaypal = $this->paymentWithPaypalPlans($request, $price);

                    if ($paymentWithPaypal['status'] === true) {
                        $obj->pay_with = 'paypal';
                        $obj->payer_id = $paymentWithPaypal['payer_id'];
                        $obj->status = 'pending';
                        $obj->save();

                        DB::commit();

                        return response()->json([
                            'success' => true,
                            'message' => 'Weiterleitung zum Zahlungsbildschirm',
                            'redirect_url' => $paymentWithPaypal['data']
                        ], 200);
                    } else {
                        return response()->json([
                            'success' => false,
                            'errors' => __($paymentWithPaypal['data'])
                        ], 200);
                    }
                }
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Payment error: ' . $e->getMessage() . ' (Line: ' . $e->getLine() . ')');
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred: ' . $e->getMessage() . " (Line: " . $e->getLine() . ")",
                ], 200);
            }
        }


    public function changeEmailReq(Request $request)
    {
        try
        {
            DB::beginTransaction(); // <= Starting the transaction

            $credentials = $request->validate([
                'email' => ['required','email'],
            ]);

            $expiry_time = now()->addHours(2)->format('Y-m-d H:i:s');

            $user = User::where('email', $request->email)->first();

            if(User::where('email', $request->email)->first()){
                return back()->with(['error'=> __("Email Already Exist!")]);
            }
            //1=data, 2= mail type based on mail templates table,
            $otp = rand(100000, 999999);
            $user = Auth::user();
            $data = array(
                'user' => $user,
                'email' => $request->email,
                'heading' => 'Code zur Änderung der E-Mail-Adresse',
                'message' => '',
                'otp' => $otp,
            );

            $change_email = ChangeEmail::where('user_id', Auth::user()->id)->first();
            if ($change_email){
                $change_email->new_email = $request->email;
                $change_email->old_email = Auth::user()->email;
                $change_email->otp = $otp;
                $change_email->expiry_time = $expiry_time;
            }else{
                $change_email = new ChangeEmail();
                $change_email->user_id = Auth::user()->id;
                $change_email->new_email = $request->email;
                $change_email->old_email = Auth::user()->email;
                $change_email->otp = $otp;
                $change_email->expiry_time = $expiry_time;
            }

            $change_email->save();

            try{
                NotificationMailSend::dispatch($data,'otp_mail');
            }catch(\Exception $e){

            }

            DB::commit(); // <= Commit the changes
            return redirect('partner/change-email-view');

        } catch (\Exception $e) {
            DB::rollBack(); // <= Rollback in case of an exception
            return back()->with(['error'=> __($e->getMessage())]);
        }
    }

    public function changeEmailview()
    {
        return view('partner.verify_email_otp');
    }

    public function verifyEmailOtp(Request $request)
    {
        $credentials = $request->validate([
            'otp' => ['required', 'numeric', 'digits:6'],
        ]);

        $change_email = ChangeEmail::where('user_id', Auth::user()->id)->where('otp', $request->otp)->first();

        if ($change_email && now()->lt($change_email->expiry_time)) {
            $user = Auth::user();
            $user->email = $change_email->new_email;
            $user->save();
            $change_email->delete();
            return redirect()->route('partner.account-settings')->with('success', 'Email change successful!');
        }else{
            return back()->with(['error'=> __("Your OTP is expire or not found please try again!")]);
        }
    }

/*
    private function createToken($cardData)
    {

        // Set your Stripe secret key
        $secret = PaymentMethod::where('name', 'Stripe')->first();
        Stripe::setApiKey($secret->key_secret);

        $token = null;
        $card = null;
        try {

            $stripe = new \Stripe\StripeClient($secret->key_secret);
//            $token =   $stripe->paymentMethods->create([
//                'type' => 'card',
//                'card' => [
////                    'number' => '4242424242424242',
//                    'number' => $cardData->cardNumber,
//                    'exp_month' => $cardData->expiryMonth,
//                    'exp_year' => $cardData->expiryYear,
//                    'cvc' => $cardData->cvcNumber,
//                ],
//            ]);

            //dd($token);

            // Create a token using the card details
            $token = Token::create([
                'card' => [
                    'number' => $cardData->cardNumber,
                    'exp_month' => $cardData->expiryMonth,
                    'exp_year' => $cardData->expiryYear,
                    'cvc' => $cardData->cvcNumber
                ]
            ]);

            $customer = Customer::Create([
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'description' => Auth::user()->username,
                "source" => $token['id'],
            ]);

            $last4digit = $token->card['last4'];
            $card_id = $token->card['id'];
            $brand = $token->card['brand'];
            $object = $token->card['object'];  // value will be card and other methods

            $card = [
                'user_id' => Auth::id(),
                'last4digit' => $last4digit,
                'exp_month' => $cardData->expiryMonth,
                'exp_year' => $cardData->expiryYear,
                'customer_id' => $customer['id'],
                'token_id' => $token['id'],
                'brand' => $brand,
                'object' => $object, // value will be card and other methods
                'status' => 1,
            ];

        } catch (CardException $e) {
            $token['error'] = $e->getError()->message;
        } catch (Exception $e) {
            $token['error'] = $e->getMessage();
        }
        //return $token;
        return  $card;
    }


    private function createCharge($customerId,$amount,$tokenId=null)
    {
        // Set your Stripe secret key
        $secret     =   PaymentMethod::where('name', 'Stripe')->first();
        Stripe::setApiKey($secret->key_secret);
        $charge     =   null;

        try {

            $charge = PaymentIntent::create([
                'amount' => ($amount*100),
                'currency' => 'EUR',
                'customer' => $customerId,
                //'source' => $source_id,
                'automatic_payment_methods' => ['enabled' => true],
                'off_session' => true,
                'confirm' => true,
                'description' => 'Subscription payment',
            ]);


//            $charge = Charge::create([
//                'amount' => 100*$amount, // Amount in cents
//                'currency' => 'EUR',
//                'description' => 'Subscription payment',
//                'source' => $tokenId,
//            ]);


        } catch (Exception $e) {
            $charge['error'] = $e->getMessage();
        }
        return $charge;

    }*/

    private function paymentWithPaypal($cardData,$price){
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
//        dd($paypalToken);
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('success.payment'),
                "cancel_url" => route('cancel.payment'),
                "payment_method" => [
                    "payee_preferred" => "IMMEDIATE_PAYMENT_REQUIRED"
                ],
                "user_action" => "PAY_NOW"
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => "EUR",
                        "value" => $price
                    ]
                ]
            ]
        ]);
        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return $data = array(
                        'status' => true,
                        'data' => $links['href'],
                        'payer_id' => $response['id'],
                    );
//                    return redirect()->away($links['href']);
                }
            }
            return $data = array(
                'status' => false,
                'data' => 'Something went wrong.'
            );
        } else {
            return $data = array(
                'status' => false,
                'data' => 'Something went wrong.'
            );
        }
    }

    private function paymentWithPaypalPlans($cardData,$price){
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('success.paymentPlans'),
                "cancel_url" => route('cancel.paymentPlans'),
                "payment_method" => [
                    "payee_preferred" => "IMMEDIATE_PAYMENT_REQUIRED"
                ],
                "user_action" => "PAY_NOW"
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => "EUR",
                        "value" => $price
                    ]
                ]
            ]
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return $data = array(
                        'status' => true,
                        'data' => $links['href'],
                        'payer_id' => $response['id'],
                    );
//                    return redirect()->away($links['href']);
                }
            }
            return $data = array(
                'status' => false,
                'data' => 'Something went wrong.'
            );

//            return redirect()
//                ->route('cancel.payment')
//                ->with('error', 'Something went wrong.');
        } else {
            return $data = array(
                'status' => false,
                'data' => 'Something went wrong.'
            );
//            return redirect()
//                ->route('create.payment')
//                ->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }

    public function paymentCancel()
    {
        return redirect()
            ->to('partner/account-verification?step=form')
            ->with('error', $response['message'] ?? 'You have canceled the transaction.');
    }

    public function paymentCancelPlans()
    {
        return redirect()
            ->to('partner/plans')
            ->with('error', $response['message'] ?? 'You have canceled the transaction.');

    }

    public function paymentSuccess(Request $request)
    {
        $provider       = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response       = $provider->capturePaymentOrder($request['token']);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            $plan_subscription = PlanSubscription::where('user_id', Auth::user()->id)
                ->where('payer_id', $request['token'])
                ->where('status', 'pending')
                ->first();

            if ($plan_subscription) {
                $plan_subscription->status = 'captured';
                $plan_subscription->save();
            }

            Session::put('completed_step', '4');

            return redirect()
                ->to('partner/account-verification?step=form')
                ->with('success', 'Transaction complete.');

        } else {

            return redirect()
                ->to('partner/account-verification?step=form')
                ->with('error', $response['message'] ?? 'Something went wrong.');

        }
    }

    public function paymentSuccessPlans(Request $request)
    {
        $provider = new PayPalClient;

        $provider->setApiCredentials(config('paypal'));

        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request['token']);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            $plan_subscription = PlanSubscription::where('user_id', Auth::user()->id)
                ->where('payer_id', $request['token'])
                ->where('status', 'pending')
                ->first();

            if ($plan_subscription){
                $plan_subscription->status = 'captured';
                $plan_subscription->save();
            }

            Session::put('completed_step', '4');

            return redirect()
                ->to('partner/plans')
                ->with('success', 'Transaction complete.');

        } else {

            return redirect()
                ->to('partner/plans')
                ->with('error', $response['message'] ?? 'Something went wrong.');

        }
    }
public function updateTime(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'day' => 'required|string',
        'open_time' => 'required|date_format:H:i',
        'close_time' => 'required|date_format:H:i',
    ]);



    $schedule = Schedule::where('user_id', $request->user_id)->first();
    if (!$schedule) {
        return response()->json(['success' => false, 'message' => 'Schedule not found']);
    }

    $jsonData = json_decode($schedule->json_data, true);

    foreach ($jsonData as &$dayData) {
        if (strtolower($dayData['day']) === strtolower($request->day)) {
            $dayData['open_time'] = $request->open_time;
            $dayData['close_time'] = $request->close_time;
            break;
        }
    }

    $schedule->json_data = json_encode($jsonData);
    $schedule->save();

    return response()->json(['success' => true]);
}


}


/*$plan = Plan::find($request->plan);
                try {
                    DB::beginTransaction();
                    if ($plan->price != 0){
                        if ($request->payment_channel == "stripe") {
                            $validator = Validator::make($request->all(), [
                                'plan_duration' => ['required'],
                                'plan' => ['required'],
                                'cardOwnerName' => ['required'],
                                'cardNumber' => ['required'],
                                'expiryMonth' => ['required'],
                                'expiryYear' => ['required'],
                                'cvcNumber' => ['required'],
                            ]);
                            if ($validator->fails()) {
                                return response()->json([
                                    'success' => false,
                                    'message' => __('Something wrong! Fill up all field.')
                                ], 200);
                            }
                        }

                        $duration = $request->plan_duration[$plan->name];
//                        dd($duration);
                        $expiry_time = null;
                        if ($duration == 'Monthly'){
                            $price = $plan->price;
                            $expiry_time = now()->addMonths(1)->format('Y-m-d H:i:s');
                        }else{
                            $price = $plan->yearly_price;
                            $expiry_time = now()->addYear()->format('Y-m-d H:i:s');
                        }

                        $obj    =   new PlanSubscription();
                        $obj->user_id=auth()->user()->id;
                        $obj->plan_id=$plan->id;
                        $obj->price=$price;
                        $obj->duration=$duration;
                        $obj->expiry_time=$expiry_time;
                        $obj->save();

                        if ($request->payment_channel == "stripe"){

                            $token = $this->createToken($request);

                            if (!empty($token['error'])) {
                                return response()->json([
                                    'success' => false,
                                    'message' => __($token['error'])
                                ], 200);
                            }

                            if (empty($token['id'])) {
                                return response()->json([
                                    'success' => false,
                                    'message' => __('Payment failed.')
                                ], 200);
                            }

                            if (isset($token['customer_id'])) {
                                $tokenId = $token['token_id'];
                                $customerId = $token['customer_id'];

                                $obj->payer_id = $customerId;
                                $obj->save();

                                $user = User::find(Auth::id());
                                if (isset($tokenId))
                                    $user->stripe_connect_id = $tokenId;
                                if (isset($customerId))
                                    $user->stripe_id = $customerId;
                                if (isset($token['last4digit']))
                                    $user->card_last_four = $token['last4digit'];
                                if (isset($token['brand']))
                                    $user->card_brand = $token['brand'];
                                $user->save();

                                $charge = $this->createCharge($customerId, $price, $tokenId);
                                //old
                                //$charge = $this->createCharge($token['id'], $price);

                                if (!empty($charge) && $charge['status'] == 'succeeded') {
                                    $obj->pay_with = 'stripe';
                                    $obj->status = 'captured';
                                    $obj->save();
                                    DB::commit();
                                } else {
                                    return response()->json([
                                        'success' => false,
                                        'errors' => __('Payment failed.')
                                    ], 200);
                                }

                            } else {
                                return response()->json([
                                    'success' => false,
                                    'errors' => __('Payment failed.')
                                ], 200);
                            }
                        }else{
                            $paymentWithPaypal = $this->paymentWithPaypal($request,$price);
//                            dd($paymentWithPaypal,'adil');
                            if($paymentWithPaypal['status'] = true) {
                                $obj->pay_with='paypal';
                                $obj->payer_id=$paymentWithPaypal['payer_id'];
                                $obj->status='pending';
                                $obj->save();
                                DB::commit();
                                return response()->json([
                                    'success' => true,
                                    'message' => 'Weiterleitung zum Zahlungsbildschirm',
                                    'redircet_url' => $paymentWithPaypal['data']
                                ], 200);
                            } else {
                                return response()->json([
                                    'success' => false,
                                    'errors' => __($paymentWithPaypal['data'])
                                ], 200);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    DB::rollBack(); // <= Rollback in case of an exception
                    return response()->json([
                        'success' => false,
                        'message' => __($e->getMessage()),
                    ], 200);
                }*/



//$user->signup_steps = $request->step;
