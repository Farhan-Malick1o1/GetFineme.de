<?php

namespace App\Http\Controllers\Api\Employee;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //dashboard
    public function dashboard()
    {
        $recent_bookings = Booking::where('employee_id', Auth::user()->id)->whereIn('status', ['pending', 'accepted', 'processing'])->count();
        $all_bookings = Booking::where('employee_id', Auth::user()->id)->count();

        return response()->json([
            'success' => true,
            'recent_bookings' => $recent_bookings,
            'all_bookings' => $all_bookings,
        ], 200);

    }

    public function getBookingByDate(Request $request)
    {
        $booking = Booking::where('employee_id', Auth::user()->id)
            ->with([
                'customer' => function ($query) {$query->select('id', 'name');},
                'employee:id,name,email,mobile,avatar',
                'bookingItems.product:name,id,duration_hours,duration_minutes',
            ])
            ->where('booking_date', '=', $request->booking_date)->get();

        return response()->json([
            'success' => true,
            'data' => $booking,
        ], 200);
    }
}
