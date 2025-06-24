<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Employee;
use App\Models\OffDay;
use App\Models\Schedule;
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
        if (Schedule::where('user_id', $user_id)->count() == 0) {
            $schedule_data = '[{"day":"Monday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Tuesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Wednesday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Thursday","open_time":"8:00","close_time":"22:00","closed":0},{"day":"Friday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Saturday","open_time":"8:00","close_time":"22:00","closed":1},{"day":"Sunday","open_time":"8:00","close_time":"22:00","closed":0}]';
            $sch                = new Schedule();
            $sch->user_id       = $user_id;
            $sch->json_data     = $schedule_data;
            $sch->created_at    = Carbon::now();
            $sch->save();
        }

        if(isset(Auth::user()->role_name) && (Auth::user()->role_name == "employee" || Auth::user()->role_name == "Employee")) {
            $employeeDetails = Employee::where('user_id',Auth::user()->id)->first();
            if(isset($employeeDetails) && $employeeDetails != null){
                $user_id = $employeeDetails->partner_id;
            }
        }

        $data = $schedule = Schedule::where('user_id', Auth::user()->id)->first();

        $data = json_decode($data->json_data);

        return view('partner.schedule.schedule_index', compact('data', 'schedule'));

    }

    // public function save(Request $request)
    // {

    //     //dd($request->all());
    //     $merge_data = [];

    //     foreach ($request->day as $key => $day) {
    //         $merge_data[] = [
    //             'day' => $day,
    //             'open_time' => isset($request->open_time[$key]) ? $request->open_time[$key] : 0,
    //             'close_time' => isset($request->close_time[$key]) ? $request->close_time[$key] : 0,
    //             'short_note' => isset($request->short_note[$key]) ? $request->short_note[$key] : "",
    //             'closed' => isset($request->closed[$key]) ? 0 : 1,
    //         ];
    //     }

    //     $sch = Schedule::where('user_id', Auth::user()->id)->first();
    //     $sch->user_id = Auth::user()->id;
    //     $sch->isBlockedHoliday = $request->isBlockedHoliday ? $request->isBlockedHoliday : 0;
    //     $sch->json_data = json_encode($merge_data);
    //     $sch->update_by_partner = 1;
    //     $sch->created_at = Carbon::now();

    //     if ($sch->update()) {
    //         return redirect()->to(url(Auth::user()->role_name . '/portfolio'))->with('success', __('Schedule updated successfully!'));

    //     } else {
    //         return back()->with('error', __('Failed!'));
    //     }

    // }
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
        ];
    }

    $sch = Schedule::where('user_id', Auth::user()->id)->first();
    $sch->user_id = Auth::user()->id;
    $sch->isBlockedHoliday = $request->isBlockedHoliday ? $request->isBlockedHoliday : 0;
    $sch->json_data = json_encode($merge_data);
    $sch->update_by_partner = 1;
    $sch->created_at = Carbon::now();

    if ($sch->update()) {
        // Recalculate profile quality score
        $partner = Auth::user()->partner_info;
        if ($partner) {
            \App\Helpers\RankingHelper::calculateProfileQuality($partner);
        }

        return redirect()->back()->with('success', __('Schedule updated successfully!'));
    } else {
        return back()->with('error', __('Failed!'));
    }
}

    public function get_off_time(Request $request)
    {
        $date = $request->query('date');
        $offDay = OffDay::where('date', $date)->where('user_id', Auth::user()->id)->first();

        if ($offDay){
            return response()->json(['success' => true,'data' => $offDay], 200);
        }else{
            return response()->json(['error' => true,'data' => null], 200);
        }
    }

    public function off_day_time(Request $request)
    {

        //dd($request->all());
        // Validation rules
        $rules = [
            'date' => 'required',
            'off_type' => 'required',
        ];

        // If off_type is "duration", add validation rules for off_time_start and off_time_end
        if ($request->input('off_type') === 'duration') {
            $rules['off_time_start.*'] = 'required|date_format:H:i';
            $rules['off_time_end.*'] = 'required|date_format:H:i|after:off_time_start.*';

            // If off_time_start and off_time_end are not set, send an error message
            if (!$request->has('off_time_start') || !$request->has('off_time_end')) {
                return response()->json(['error' => true,'message' => 'Bitte addieren Sie die Start- und Endzeit der Ausschaltzeit.'], 200);
            }
        }

        // Custom error messages
        $messages = [
            'date.required' => __('The date field is required.'),
            'off_type.required' => __('The off type field is required.'),
            'off_time_start.*.required' => __('The off time start is required.'),
            'off_time_start.*.date_format' => __('The off time start does not match the format H:i.'),
            'off_time_end.*.required' => __('The off time end is required.'),
            'off_time_end.*.date_format' => __('The off time end does not match the format H:i.'),
            'off_time_end.*.after' => __('The off time end must be after off time start.'),
        ];

        // Validate the request data
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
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
                        'success' => true,
                        'message' => __('Something went wrong.')
                    ], 200);
                }
            }
            $bookings = Booking::where('partner_id', Auth::user()->id)->where('booking_date', $request->date)->get();
            if ($offDay && $request->off_type === 'full') {
                return response()->json([
                    'error' => true,
                    'message' => __('Failed! Off Day already exists.')
                ], 200);
            } else {
                // check booking exist or not on given date and duration
                if ($bookings->isNotEmpty() && $request->input('off_type') === "full"){
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed! You have booking on this date')
                    ], 200);
                }

                if ($offDay && $request->input('off_type') === "duration"){
                    $offDateTime = $offDay;
                }else{
                    $offDateTime = new OffDay; // Create a new OffDay instance
                }

                if ($request->input('off_type') === "full") {
                    $message = "Off Day saved successfully.";
                    $fullday_off_note = $request->input('fullday_off_note');
                    //dd($fullday_off_note);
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
                                'error' => true,
                                'message' => __('Failed! There is an error with slots that overlaps with the requested time slots.')
                            ], 200);
                        }

                        // Update previous duration
                        $prevStartTime  =   $currentStartTime;
                        $prevEndTime    =   $currentEndTime;
                        $prevShortNote  =   $currentShortNote;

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
                                'error' => true,
                                'message' => __('Failed! There is an existing booking that overlaps with the requested time slots.')
                            ], 200);
                        }

                        $offTimes[] = ['open_time' => $startTime, 'close_time' => $endTime, 'short_note' => $shortNote];
                    }
                    $offDateTime->off_time = json_encode($offTimes);
                }


                /*if(isset(Auth::user()->role_name) && Auth::user()->role_name == "partner" || Auth::user()->role_name == "Partner"){

                }*/

                // Set user ID and date
                $offDateTime->user_id = Auth::user()->id;
                $offDateTime->date = $request->date;
                $offDateTime->save(); // Save the off-day/off-time data

                return response()->json([
                    'success' => true,
                    'message' => __($message)
                ], 200);
            }
        }
    }
}

