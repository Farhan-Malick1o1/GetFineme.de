<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\AdminOwe;
use App\Models\Withdrawal;
use App\Models\User;
use App\Models\PlanSubscription;
use App\Models\Partner;
use App\Models\Booking;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    //dashboard page view
    public function dashboard(){
        $total_transactions= Transaction::where('status','succeeded')->sum('amount');
        $total_unpaid_comission= AdminOwe::where('status','unpaid')->sum('amount');
        $total_withdrawal_request= Withdrawal::where('status','pending')->sum('amount');

        $total_customers= User::where('role_name','customer')->count();

        $total_partners = User::where('role_name','partner')->count();

        $total_bookings = Booking::count();

        $total_completed_bookings = Booking::where('status','completed')->count();

        $total_earnings = PlanSubscription::where('status','captured')->sum('price');

        return view('admin.dashboard',compact('total_transactions','total_unpaid_comission','total_withdrawal_request','total_customers','total_partners','total_completed_bookings','total_bookings','total_earnings'));
    }

}
