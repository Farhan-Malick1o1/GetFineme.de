<?php

namespace App\Http\Controllers\Employee;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Address;
use Illuminate\Http\Request;
use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;


class EmployeeController extends Controller
{
    public function profileSetting()
    {
        return view('employee.profile');
    }

    public function updateProfile(Request $request){

        //dd($request->toArray());

        $credentials = $request->validate([
            'name' => ['required'],
            'username' => ['required'],
            'email' => ['required','email'],
            'mobile' => ['required'],
            'address' => ['required'],
        ]
       /* , [
            'name.required' => 'Das Name-Feld ist erforderlich.',
            'email.required' => 'Das E-Mail-Feld ist erforderlich.',
            'email.email' => 'Die E-Mail-Adresse muss eine gültige E-Mail-Adresse sein.',
            'mobile.required' => 'Ihre Handynummer ist erforderlich.',
            'username.required' => 'Das User Name-Feld ist erforderlich.',
            'address' => 'Das Address-Feld ist erforderlich.',
        ]*/
        );

        $user= User::find(Auth::user()->id);
        //check if username is not exists
        if(User::where('username', $request->username)->where('id', '!=', $user->id)->exists()){
            return back()->with(['error'=> __("Username already exists!")]);
        }
        //check if email is not exists
        if(User::where('email', $request->email)->where('id', '!=', $user->id)->exists()){
            return back()->with(['error'=> __("Email already exists!")]);
        }


        if(!isset($user->address_id)){
            $address = new Address();
            $address->name = $request->search_address;
            $address->country ='German';
            $address->latitude = $request->latitude;
            $address->longitude = $request->longitude;
            $address->created_at = Carbon::now();
            $address->save();
        }else{
            $address = new Address();
            $address->name = $request->search_address;
            $address->country ='German';
            $address->latitude = $request->latitude;
            $address->longitude = $request->longitude;
            $address->updated_at = Carbon::now();
            $address->update();
        }


        $user->address_id = $address->id;
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        if(isset($request->descriptions) && $request->descriptions != null){
            $user->descriptions = $request->descriptions;
        }
        $user->update();

        return back()->with(['success'=> __("Profile Updated Successfully!")]);
    }

    public function changePassword(Request $request)
    {
        $credentials = $request->validate([
            'old' => ['required'],
            'new' => ['required', 'confirmed'],

        ]);

        $user = User::where('id', Auth::user()->id)->first();

        if(Hash::check($request->old, $user->password)){
            $user->password = Hash::make($request->new);
            $user->update();
        }
        //1=data, 2= mail type based on mail templates table,
        NotificationMailSend::dispatch($user,'user_password_changed');
        return back()->with(['success'=> __("Password Changed Successfully!")]);
    }

      //accountDeactive
     public function accountDeactive(Request $request){
        $user = Auth::user();
        $user->status = 2;
        $user->update();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        session()->flash('success', __("You Account Deactivate Successfully!"));
        return redirect()->to('/login');
     }

    function backToPartnerAccount(Request $request)
    {
        $partner_id = $request->session()->get('partner_id');
        if ($request->session()->get('back_to_partner')) {
            $request->session()->put('back_to_partner', false);
        }

        $user = User::where('id',$partner_id)->first();

        Auth::guard('web')->login($user);

        //if (Auth::guard('web')->user()->role_name == "partner") {
        $redirect_url = route('partner.dashboard');

        return redirect($redirect_url);
        //}

    }



    //----------------- Start >> showCreateBookingPage Actions ------------------------------------------------------
    public function showCreateBookingPage()
    {

        $user       =   Auth::user();
        $user_id    =   $user->id;
        $employees  =   Employee::with('user_info')->where('user_id', $user_id)->get();

        if($employees[0]->partner_id)
        $partner_id =   $employees[0]->partner_id;

        $categories =   Category::where('user_id', $partner_id)->where('status', 1)->where('parent_id', 0)->orderBy('name', 'asc')->get();

        //dd($categories,$employees);
        //$employees  =   Employee::with('user_info')->where('partner_id', $user->id)->orderBy('user_id', 'ASC')->get();

        /*$employees_new = User::with(['employees' => function($query) use ($user) {
                $query->where('partner_id', $user->id);
                $query->with('user_info');
            }])
            ->whereHas('employees', function($query) use ($user) {
                $query->where('partner_id', $user->id);
            })
            ->get();*/
        //dd($employeesNew);
        $parent_categories = Category::where('user_id', $partner_id)->where('status', 1)->where('parent_id', 0)->orderBy('name', 'asc')->get();
        if (count($parent_categories) > 0) {
            $sub_categories = Category::where('user_id', $partner_id)->where('status', 1)->where('parent_id', $parent_categories->first()->id)->orderBy('name', 'asc')->get();
        } else {
            $sub_categories = [];
        }

        //dd($parent_categories,$sub_categories);
        if (Auth::check()) {

            if (Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart_items = Cart::where('user_id', Auth::user()->id)->first()->cart_items;
                $cart_items = json_decode($cart_items);
            } else {
                $cart_items = [];
            }
        } else {
            if (session()->has('partner_user_id')) {
                $partner_user_id = session()->get('partner_user_id');
                $user = User::find($partner_user_id);
            } else {
                return back()->withErrors(__('No Service Provider Found!'));
            }

            //if not login
            if (session()->has('cart_items')) {
                $cart_items = session()->get('cart_items');
                $cart_items = json_decode($cart_items);
            } else {
                $cart_items = [];
            }
        }

        if (!empty($cart_items)) {
            //update the cart items for skipping same product show multiple time
            $collection_cart_items = collect($cart_items);
            $grouped_items = $collection_cart_items->groupBy('product_id');

            $cart_items = [];
            foreach ($grouped_items as $grouped_item) {

                $cart_items[] = [
                    'product_id' => $grouped_item->first()->product_id,
                    'price' => $grouped_item->first()->price,
                    'name' => $grouped_item->first()->name,
                    'quantity' => $grouped_item->count(),
                    'duration_minutes' => $grouped_item->first()->duration_minutes,
                    'duration_hours' => $grouped_item->first()->duration_hours,
                ];
            }

        }

        return view('employee.manual-booking.create', compact('cart_items', 'categories', 'employees', 'user','parent_categories','sub_categories'));
    }













}
