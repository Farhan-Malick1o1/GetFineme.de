<?php

namespace App\Http\Controllers\Api\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Employee;
use App\Models\OffDay;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ScheduleController extends Controller
{
    public function index()
    {

        $user_id = Auth::user()->id;

        if(isset(Auth::user()->role_name) && (Auth::user()->role_name == "employee" || Auth::user()->role_name == "Employee")) {
            $employeeDetails = Employee::where('user_id',Auth::user()->id)->first();
            if(isset($employeeDetails) && $employeeDetails != null){
                $user_id = $employeeDetails->partner_id;
            }
        }

        $data   =   Schedule::where('user_id', $user_id)->first();

        $dataVal = [];

        $dataVal['data'] = json_decode($data->json_data);

        $dataVal['isBlockedHoliday'] = $data->isBlockedHoliday;

        return response()->json([
            'success' => true,
            'data' => $dataVal,
        ], 200);

    }

    public function save(Request $request)
    {

        $merge_data = [];

        foreach ($request->day as $key => $day) {
            $merge_data[] = [
                'day' => $day,
                'open_time' => isset($request->open_time[$key]) ? $request->open_time[$key] : 0,
                'close_time' => isset($request->close_time[$key]) ? $request->close_time[$key] : 0,
                'short_note' => isset($request->short_note[$key]) ? $request->short_note[$key] : "",
                'closed' => isset($request->closed[$key]) ? 0 : 1,
		        //'closed' => isset($request->closed[$key]) ? $request->closed[$key] : 0,
            ];
        }

        $sch = Schedule::where('user_id', Auth::user()->id)->first();
        $sch->user_id = Auth::user()->id;
        $sch->isBlockedHoliday = $request->isBlockedHoliday ? $request->isBlockedHoliday : 0;
        $sch->json_data = json_encode($merge_data);
        $sch->update_by_partner = 1;
        $sch->created_at = Carbon::now();

        if ($sch->update()) {
            return response()->json([
                'success' => true,
                'message' => __('Schedule updated successfully!'),
            ], 200);

        } else {
            return response()->json([
                'success' => false,
                'message' => __('Failed!'),
            ], 300);
        }

    }

    public function get_off_days($id=null)
    {

        if(isset($id) && $id != null){
            $user_id = $id;
        } else {
            $user_id = Auth::user()->id;
        }

//        $current_date = date('Y-m-d',strtotime(Carbon::now()));
//        $user = User::find($user_id);
        /*if($user && $user->role_name == "partner"){
            $bookings = Booking::where('partner_id',$user_id)->where('booking_date','>=', $current_date)->get();
        } else {
            $bookings = Booking::where('employee_id',$user_id)->where('booking_date','>=', $current_date)->get();
        }
        $data = [];

        $data['active_booking'] = $bookings;

        $offDay = OffDay::where('user_id', $user_id)->get();

        $data['off_days'] = $offDay;*/

        $offDay = OffDay::where('user_id', $user_id)->get();

        if ($offDay){
            return response()->json([
                'success' => true,
                'data' => $offDay,
                'message' => __('Get Off Days and Active Bookings'),
            ], 200);
        }else{

            return response()->json([
                'success' => false,
                'message' => __('Failed! Not Found'),
            ], 300);
        }
    }


    public function get_off_days_with_booking($id=null)
    {

        if(isset($id) && $id != null){
            $user_id = $id;
        } else {
            $user_id = Auth::user()->id;
        }

        $current_date = date('Y-m-d',strtotime(Carbon::now()));
        $user = User::find($user_id);
        if($user && $user->role_name == "partner"){
            $bookings = Booking::where('partner_id',$user_id)->where('booking_date','>=', $current_date)->get();
        } else {
            $bookings = Booking::where('employee_id',$user_id)->where('booking_date','>=', $current_date)->get();
        }
        $data = [];

        $data['active_booking'] = $bookings;

        $offDay = OffDay::where('user_id', $user_id)->get();

        $data['off_days'] = $offDay;

        if ($offDay || $bookings){

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => __('Get Off Days and Active Bookings'),
            ], 200);

        }else{
            return response()->json([
                'success' => false,
                'message' => __('Failed! Not Found'),
            ], 300);
        }
    }

    public function get_off_time_by_date(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => ['required', 'date_format:Y-m-d'],
        ]);
        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->first()
            ], 300);
        }
        $offDay = OffDay::where('date', $request->date)->where('user_id', Auth::user()->id)->first();

        if ($offDay){
            return response()->json([
                'success' => true,
                'message' => 'Get Off Time',
                'data' => $offDay,
            ], 200);
        }else{
            return response()->json([
                'success' => false,
                'message' => __('Failed! Not Found'),
            ], 300);
        }
    }

    public function off_day_time(Request $request)
    {
        // Validation rules
        $rules = [
            'date' => 'required|date_format:Y-m-d',
            'off_type' => 'required',
        ];

        // If off_type is "duration", add validation rules for off_time_start and off_time_end
        if ($request->input('off_type') === 'duration') {
            $rules['off_time_start.*'] = 'required|date_format:H:i';
            $rules['off_time_end.*'] = 'required|date_format:H:i|after:off_time_start.*';

            // If off_time_start and off_time_end are not set, send an error message
            if (!$request->has('off_time_start') || !$request->has('off_time_end')) {
                return response()->json([
                    'success' => false,
                    'errors' => 'Please add off_time_start and off_time_end.'
                ], 300);
            }
        }

        // Custom error messages
        $messages = [
            'off_time_end.*.after' => 'The Off Time End must be after Off Time Start.',
        ];

        // Validate the request data
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->first()
            ], 300);
        } else {
            //             dd($request->all());
            $offDay = OffDay::where('date', $request->date)->where('user_id', Auth::user()->id)->first();
            // Reset Off Day Date
            if ($request->input('off_type') === "reset_date"){
                if ($offDay){
                    $offDay->delete();
                    return response()->json([
                        'success' => true,
                        'message' => __('Reset Date Successfully.')
                    ], 200);
                }else{
                    return response()->json([
                        'success' => false,
                        'message' => __('Something went wrong.')
                    ], 200);
                }
            }

            $bookings = Booking::where('partner_id', Auth::user()->id)->where('booking_date', $request->date)->get();

            if ($offDay && $request->off_type === 'full') {
                return response()->json([
                    'success' => false,
                    'errors' => __('Failed! Off Day already exists.')
                ], 300);
            } else {
                // check booking exist or not on given date and duration
                if ($bookings->isNotEmpty() && $request->input('off_type') === "full"){
                    return response()->json([
                        'success' => false,
                        'errors' => __('Failed! You have booking on this date')
                    ], 300);
                }

                if ($offDay && $request->input('off_type') === "duration"){
                    $offDateTime = $offDay;
                } else {
                    $offDateTime = new OffDay; // Create a new OffDay instance
                }

                if ($request->input('off_type') === "full") {
                    $message = "Off Day saved successfully.";
                    $fullday_off_note = $request->input('fullday_off_note');

                    if(isset($fullday_off_note) && $fullday_off_note != null){
                        $offDateTime->fullday_off_note = $fullday_off_note;
                    }
                } else {

                    $offTimeStart = $request->input('off_time_start');
                    $offTimeEnd = $request->input('off_time_end');
                    $shortNote = $request->input('short_note');

                    $numDurations  = count($offTimeStart);
                    // Initialize variables to track previous duration
                    $prevStartTime = null;
                    $prevEndTime = null;
                    $prevShortNote = null;
                    // Iterate over each duration
                    for ($i = 0; $i < $numDurations; $i++) {
                        $currentStartTime   = strtotime($offTimeStart[$i]);
                        $currentEndTime     = strtotime($offTimeEnd[$i]);
                        if(isset($shortNote[$i]) && $shortNote[$i] != null){
                            $currentShortNote   = $shortNote[$i];
                        }else{
                            $currentShortNote   = "";
                        }

                        // Check if current duration is greater than previous duration
                        if ($prevEndTime !== null && $currentStartTime < $prevEndTime) {
                            return response()->json([
                                'success' => false,
                                'errors' => __('Failed! There is an error with slots that overlaps with the requested time slots.')
                            ], 300);
                        }

                        // Update previous duration
                        $prevStartTime = $currentStartTime;
                        $prevEndTime = $currentEndTime;
                        $prevShortNote = $currentShortNote;
                    }

                    // If off_type is "duration", store off-time data
                    $message = "Off Time stored successfully.";
                    $offTimes = [];
                    foreach ($request->input('off_time_start') as $key => $startTime) {
                        $endTime        = $request->input('off_time_end')[$key];
                        $shortNote      = "";
                        if(isset($request->input('short_note')[$key]) && $request->input('short_note')[$key] != null)
                        {
                            $shortNote      = $request->input('short_note')[$key];
                        }

                        $isOverlap = false;
                        // Check for overlap
                        foreach ($bookings as $booking) {
                            $bookingStartTime = $booking->booking_start_time;
                            $bookingEndTime = $booking->booking_end_time;

                            if (($startTime >= $bookingStartTime && $startTime < $bookingEndTime) ||
                                ($endTime > $bookingStartTime && $endTime <= $bookingEndTime) ||
                                ($startTime <= $bookingStartTime && $endTime >= $bookingEndTime)) {
                                $isOverlap = true;
                                break;
                            }

                        }

                        if ($isOverlap) {
                            return response()->json([
                                'success' => false,
                                'errors' => __('Failed! There is an existing booking that overlaps with the requested time slots.')
                            ], 300);
                        }

                        $offTimes[] = ['open_time' => $startTime, 'close_time' => $endTime, 'short_note' => $shortNote];
                    }

                    $offDateTime->off_time = json_encode($offTimes);

                }

                /*if(isset(Auth::user()->role_name) && Auth::user()->role_name == "partner" || Auth::user()->role_name == "Partner"){

                }*/
                // Set user ID and date
                $offDateTime->user_id   =   Auth::user()->id;
                $offDateTime->date      =   $request->date;
                $offDateTime->save(); // Save the off-day/off-time data

                return response()->json([
                    'success' => true,
                    'message' => 'add off time successfully',
                    'data' => $offDateTime,
                ], 200);
            }
        }
    }
//     public function off_day_time(Request $request)
// {
//     // Validation rules
//     $rules = [
//         'date' => 'required|date_format:Y-m-d',
//         'off_type' => 'required',
//     ];

//     // If off_type is "duration", validate multiple start and end times
//     if ($request->input('off_type') === 'duration') {
//         $rules['off_time_start.*'] = 'required|date_format:H:i';
//         $rules['off_time_end.*'] = 'required|date_format:H:i|after:off_time_start.*';

//         // Ensure both start and end times are provided
//         if (!$request->has('off_time_start') || !$request->has('off_time_end')) {
//             return response()->json([
//                 'success' => false,
//                 'errors' => 'Please add off_time_start and off_time_end.'
//             ], 300);
//         }
//     }

//     // Custom error messages
//     $messages = [
//         'off_time_end.*.after' => 'The Off Time End must be after Off Time Start.',
//     ];

//     // Validate the request data
//     $validator = Validator::make($request->all(), $rules, $messages);

//     if ($validator->fails()) {
//         return response()->json([
//             'success' => false,
//             'errors' => $validator->errors()->first()
//         ], 300);
//     }

//     // Reset Off Day Date
//     if ($request->input('off_type') === "reset_date") {
//         $offDay = OffDay::where('date', $request->date)
//                         ->where('user_id', Auth::user()->id)
//                         ->first();
//         if ($offDay) {
//             $offDay->delete();
//             return response()->json([
//                 'success' => true,
//                 'message' => __('Reset Date Successfully.')
//             ], 200);
//         } else {
//             return response()->json([
//                 'success' => false,
//                 'message' => __('Something went wrong.')
//             ], 200);
//         }
//     }

//     // Check for existing off day or bookings
//     $bookings = Booking::where('partner_id', Auth::user()->id)
//                        ->where('booking_date', $request->date)
//                        ->get();

//     // Check if OffDay already exists for "full" off_type
//     if ($request->off_type === 'full') {
//         $offDay = OffDay::where('date', $request->date)
//                         ->where('user_id', Auth::user()->id)
//                         ->first();

//         if ($offDay) {
//             return response()->json([
//                 'success' => false,
//                 'errors' => __('Failed! Off Day already exists.')
//             ], 300);
//         }
//     }

//     // Initialize new OffDay instance or reuse existing one
//     $offDay = OffDay::firstOrNew([
//         'date' => $request->date,
//         'user_id' => Auth::user()->id
//     ]);

//     // Handle "full" off_type
//     if ($request->input('off_type') === "full") {
//         $offDay->fullday_off_note = $request->input('fullday_off_note', '');
//         $offDay->save();

//         return response()->json([
//             'success' => true,
//             'message' => 'Off Day saved successfully.',
//             'data' => $offDay,
//         ], 200);
//     }

//     // Handle "duration" off_type
//     if ($request->input('off_type') === "duration") {
//         $offTimeStart = $request->input('off_time_start');
//         $offTimeEnd = $request->input('off_time_end');
//         $shortNote = $request->input('short_note', []);

//         $offTimes = [];
//         foreach ($offTimeStart as $index => $startTime) {
//             $endTime = $offTimeEnd[$index];
//             $note = isset($shortNote[$index]) ? $shortNote[$index] : '';

//             // Check for booking overlap
//             $isOverlap = false;
//             foreach ($bookings as $booking) {
//                 if (($startTime >= $booking->booking_start_time && $startTime < $booking->booking_end_time) ||
//                     ($endTime > $booking->booking_start_time && $endTime <= $booking->booking_end_time) ||
//                     ($startTime <= $booking->booking_start_time && $endTime >= $booking->booking_end_time)) {
//                     $isOverlap = true;
//                     break;
//                 }
//             }

//             if ($isOverlap) {
//                 return response()->json([
//                     'success' => false,
//                     'errors' => __('Failed! There is an existing booking that overlaps with the requested time slots.')
//                 ], 300);
//             }

//             $offTimes[] = [
//                 'open_time' => $startTime,
//                 'close_time' => $endTime,
//                 'short_note' => $note,
//             ];
//         }

//         $offDay->off_time = json_encode($offTimes);
//         $offDay->save();

//         return response()->json([
//             'success' => true,
//             'message' => 'Off Time stored successfully.',
//             'data' => $offDay,
//         ], 200);
//     }
// }

    public function off_multiple_days(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'off_days' => ['required'],
        ]);
        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->first()
            ], 300);
        }
        // Convert the comma-separated string to an array
        $offDaysArray = $request->off_days;

        if (isset(Auth::user()->role_name) && Auth::user()->role_name == "partner") {
            $existingBookings = Booking::whereIn('booking_date', $offDaysArray)->where('partner_id', Auth::user()->id)->where('status', '!=', 'cancel')->get();
        } else if (isset(Auth::user()->role_name) && Auth::user()->role_name == "employee") {
            $existingBookings = Booking::whereIn('booking_date', $offDaysArray)->where('employee_id', Auth::user()->id)->where('status', '!=', 'cancel')->get();
        } else {

            $existingBookings = Booking::whereIn('booking_date', $offDaysArray)
                ->where(function ($query) {
                    $user_id = Auth::user()->id;
                    $query->where('partner_id', $user_id)
                        ->orWhere('employee_id', $user_id);
                })
                ->where('status', '!=', 'cancel')
                ->get();
        }

        // Convert the string of dates into an array
        $datesArray = $request->off_days;

        $chck_duration_set = OffDay::where('user_id', Auth::user()->id)->whereIn('date', $datesArray)
            ->whereNotNull('off_time')
            ->get();

        //        dd($chck_duration_set);
        if ($chck_duration_set->isNotEmpty()){
            return response()->json([
                'success' => false,
                'errors' => 'you have set duration on selected dates'
            ], 300);
        }

        //dd($existingBookings ,  $existingBookings->isEmpty());
        if ($existingBookings->isEmpty()){

            OffDay::where('user_id', Auth::user()->id)->whereNull('off_time')->delete();

            foreach ($offDaysArray as $offDay) {
                // Create a new OffDay record for each date
                $offDayModel            =   new OffDay();
                $offDayModel->user_id   =   Auth::user()->id;
                /*
                if(isset($offDay->fullday_off_note) && $offDay->fullday_off_note != null){
                    $offDayModel->fullday_off_note = $offDay->fullday_off_note;
                }
                if(isset($offDay->date)){
                    $offDayModel->date = Carbon::createFromFormat('Y-m-d', $offDay->)->toDateString();
                }
                */

                $offDayModel->date = Carbon::createFromFormat('Y-m-d', $offDay)->toDateString();
                $offDayModel->save();
            }

        } else {

            $bookingDates =  "";
            if(isset($existingBookings) && $existingBookings != null){
                foreach ($existingBookings as $booking) {
                    $bookingDates .= $booking->booking_date . ",";
                }
                $bookingDates = rtrim($bookingDates, ',');
            }
            //dd($bookingDates) ;

            return response()->json([
                'success' => false,
                'errors' => __('You have booking on selected dates ') .' '. $bookingDates
            ], 300);
        }

        return response()->json([
            'success' => true,
            'message' => 'Off Multiple Days',
            'data' => $offDayModel,
        ], 200);
    }

    // public function off_multiple_days(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'off_days' => ['required', 'array'], // Ensuring 'off_days' is an array
    //     ]);
    
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'errors' => $validator->errors()->first()
    //         ], 300);
    //     }
    
    //     // Clean the offDaysArray to remove invalid dates (like "0000-00-00")
    //     $offDaysArray = array_filter($request->off_days, function ($date) {
    //         return strtotime($date) !== false; // Ensure valid dates
    //     });
    //     $offDaysArray = array_values($offDaysArray); // Reindex the array after filtering
    
    //     // Debug: Log the cleaned offDaysArray
    //     \Log::info('Cleaned Off Days Array:', $offDaysArray);
    
    //     // Check for existing bookings (same logic as before)
    //     if (isset(Auth::user()->role_name) && Auth::user()->role_name == "partner") {
    //         $existingBookings = Booking::whereIn('booking_date', $offDaysArray)
    //             ->where('partner_id', Auth::user()->id)
    //             ->where('status', '!=', 'cancel')
    //             ->get();
    //     } else if (isset(Auth::user()->role_name) && Auth::user()->role_name == "employee") {
    //         $existingBookings = Booking::whereIn('booking_date', $offDaysArray)
    //             ->where('employee_id', Auth::user()->id)
    //             ->where('status', '!=', 'cancel')
    //             ->get();
    //     } else {
    //         $existingBookings = Booking::whereIn('booking_date', $offDaysArray)
    //             ->where(function ($query) {
    //                 $user_id = Auth::user()->id;
    //                 $query->where('partner_id', $user_id)
    //                     ->orWhere('employee_id', $user_id);
    //             })
    //             ->where('status', '!=', 'cancel')
    //             ->get();
    //     }
    
    //     // Check if the dates are already set with off_time
    //     $chck_duration_set = OffDay::where('user_id', Auth::user()->id)
    //         ->whereIn('date', $offDaysArray)
    //         ->whereNotNull('off_time')
    //         ->get();
    
    //     if ($chck_duration_set->isNotEmpty()) {
    //         return response()->json([
    //             'success' => false,
    //             'errors' => 'You have set duration on selected dates'
    //         ], 300);
    //     }
    
    //     // If there are no conflicting bookings
    //     if ($existingBookings->isEmpty()) {
    //         // Create or update the OffDay record with multiple dates in one row
    //         $offDayModel = OffDay::firstOrNew(['user_id' => Auth::user()->id]);
    //         $offDayModel->user_id = Auth::user()->id;
    
    //         // Store the dates as a JSON array
    //         $offDayModel->date = $offDaysArray;  // Save as JSON array
    
    //         // Debug: Log before saving
    //         \Log::info('Saving off day model:', $offDayModel->toArray());
    
    //         // Save the model
    //         $offDayModel->save();
    
    //         // Check if the model was saved successfully
    //         if ($offDayModel->exists) {
    //             \Log::info('Data saved successfully:', $offDayModel->toArray());
    //         } else {
    //             \Log::error('Failed to save data:', $offDayModel->toArray());
    //         }
    //     } else {
    //         $bookingDates = implode(',', $existingBookings->pluck('booking_date')->toArray());
    //         return response()->json([
    //             'success' => false,
    //             'errors' => __('You have booking on selected dates ') . ' ' . $bookingDates
    //         ], 300);
    //     }
    
    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Off Multiple Days',
    //         'data' => $offDayModel,
    //     ], 200);
    // }
    

}
