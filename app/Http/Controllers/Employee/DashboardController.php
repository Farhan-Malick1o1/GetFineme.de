<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\OffDay;
use Illuminate\Http\Request;
use App\Models\Booking;
use Auth,Carbon\Carbon;

class DashboardController extends Controller
{
    //dashboard
    public function dashboard(){

        $offDays = OffDay::where('user_id', Auth::user()->id)->get();
        $fulloffDays = OffDay::where('user_id', Auth::user()->id)
            ->whereNull('off_time')
            ->get();

        $upcomming_booking = Booking::where('employee_id',Auth::user()->id)->whereIn('status',['pending','accepted','processing'])->count();
        $completed_booking =  Booking::where('employee_id',Auth::user()->id)->whereIn('status',['completed'])->count();
        return view('employee.dashboard',compact(['upcomming_booking','completed_booking','offDays','fulloffDays']));
    }


    public function getBookingEvents(){
        $current_date = date('Y-m-d',strtotime(Carbon::now()));
        $bookings = Booking::where('employee_id',Auth::user()->id)->where('booking_date','>=', $current_date)->get();

        $booking_events = [];
        foreach($bookings as $booking){
            $start_date = $booking->booking_date.'T'.$booking->booking_start_time;
            $end_date = $booking->booking_date.'T'.$booking->booking_end_time;
            $customerName = "";
            if(isset($booking->customer->name))
            {
                $customerName = $booking->customer->name;
            }else if(isset(Auth::user()->name)){
                $customerName = Auth::user()->name;
            }
            $booking_events[] = [
            'title' => __('Appointment with').' ' .$customerName.' ('.$booking->status.')',
            'start' =>  $start_date,
            'end' => $end_date,
            'className' => "fc-event-solid-danger fc-event-light",
            'description' => __('Appointment with').' ' .$customerName,
                'url' => url('employee/booking/'.$booking->id),
            ];
        }
        return response()->json($booking_events);
    }

    public function save_off_days_employee(Request $request)
    {
        $credentials = $request->validate([
            'off_days' => ['required'],
        ]);

        // Convert the comma-separated string to an array
        $offDaysArray = explode(',', $request->off_days);

        $existingBookings = Booking::whereIn('booking_date', $offDaysArray)->where('status', '!=', 'cancel')->get();
        // Convert the string of dates into an array
        $datesArray = explode(',', $request->off_days);

        $chck_duration_set = OffDay::where('user_id', Auth::user()->id)->whereIn('date', $datesArray)
            ->whereNotNull('off_time')
            ->get();

        if ($chck_duration_set->isNotEmpty()){
            return back()->with(['error'=> __('you have set duration on selected dates')]);
        }
        if ($existingBookings->isEmpty()){
            OffDay::where('user_id', Auth::user()->id)->delete();
            foreach ($offDaysArray as $offDay) {
                // Create a new OffDay record for each date
                $offDayModel = new OffDay();
                $offDayModel->user_id = Auth::user()->id;
                $offDayModel->date = Carbon::createFromFormat('Y-m-d', $offDay)->toDateString();
                $offDayModel->save();
            }
        }else{
            return back()->with(['error'=> __('you have booking on selected dates')]);
        }

        session()->flash('success', __("Off Days Added successfully!"));
        return redirect()->to('employee/dashboard');
    }

}
