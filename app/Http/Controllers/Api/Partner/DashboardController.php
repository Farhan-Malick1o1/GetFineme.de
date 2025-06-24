<?php

namespace App\Http\Controllers\Api\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //dashboard
    public function dashboard()
    {
        $total_revenue = currencyFormat(Auth::user()->partner_info->total_earnings);
        $total_services = Product::where('user_id', Auth::user()->id)->count();
        $recent_bookings = Booking::where('partner_id', Auth::user()->id)->whereIn('status', ['pending', 'accepted', 'processing'])->count();
        $all_bookings = Booking::where('partner_id', Auth::user()->id)->count();

        return response()->json([
            'success' => true,
            'total_revenue' => $total_revenue,
            'recent_bookings' => $recent_bookings,
            'all_bookings' => $all_bookings,
            'total_services' => $total_services,
        ], 200);

    }

    public function getBookingByDate(Request $request)
    {

        if(isset($request->user_id)) {
            $user_id    =   $request->user_id;
        } else {
            $user_id    =   Auth::user()->id;
        }

        $user           =   User::find($user_id);

        if(isset($user) && $user->role_name == "employee") {

            $booking    = Booking::where('employee_id', $user_id)
                ->with([
                    'customer' => function ($query) {$query->select('id', 'name');},
                    'employee:id,name,email,mobile,avatar',
                    'bookingItems.product:name,id,duration_hours,duration_minutes',
                ])
                ->where('booking_date', '=', $request->booking_date)->get();

        } else {

            $booking = Booking::where('partner_id', $user_id)
                ->with([
                    'customer' => function ($query) {
                        $query->select('id', 'name');
                    },
                    'employee:id,name,email,mobile,avatar',
                    'bookingItems.product:name,id,duration_hours,duration_minutes',
                ])
                ->where('booking_date', '=', $request->booking_date)->get();

        }

        return response()->json([
            'success' => true,
            'data' => $booking,
        ], 200);

    }
}
