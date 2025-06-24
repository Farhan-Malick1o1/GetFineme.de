<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\OffDay;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Product;
use App\Models\Schedule;
use Yajra\DataTables\Facades\DataTables;
use DB;
use Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DashboardController extends Controller
{
    //dashboard
    public function dashboard(){

        $partnerUpdate   =   Partner::where('user_id',Auth::user()->id)->where('slug',null)->first();
        // dd($partnerUpdate);
        if(isset($partnerUpdate) && $partnerUpdate != null) {
            if ($partnerUpdate->shop_name && $partnerUpdate->shop_name !=  null && ($partnerUpdate->slug ==  null || $partnerUpdate->slug == "")) {
                    $shopname       = $partnerUpdate->shop_name;
                    // Replace German umlauts with their alternatives and convert to lowercase
                    $shopname       = strtolower(str_replace(['ä','Ä','ö','Ö','ü','Ü','ß'], ['ae','ae', 'oe','oe', 'ue','ue', 'ss'], $shopname));
                    // Replace spaces with hyphens to create a slug
                    $slug           =   str_replace(' ', '-', $shopname);

                $partnerUpdate->slug = $slug;
                $partnerUpdate->save();
            }

        }

        $partner_employees      = Employee::where('partner_id', Auth::user()->id)->pluck('user_id');
        // dd($partner_employees);
        $employees              = User::whereIn('id', $partner_employees)->get();
        // dd($employees);
        $total_servces          = Product::where('user_id',Auth::user()->id)->count();
        $upcomming_booking      = Booking::where('partner_id',Auth::user()->id)->whereIn('status',['pending','accepted','processing'])->count();
        $completed_booking      =  Booking::where('partner_id',Auth::user()->id)->whereIn('status',['completed'])->count();
        $offDays                = OffDay::where('user_id', Auth::user()->id)->get();
        $fulloffDays            = OffDay::where('user_id', Auth::user()->id)
                                    ->whereNull('off_time')
                                    ->get();

        $partnerId = auth()->user()->id;

        $stats = DB::table('partners')
        ->join('users', 'partners.user_id', '=', 'users.id')
        ->join('addresses', 'users.address_id', '=', 'addresses.id')
        ->where('partners.user_id', $partnerId)
        ->select(
            'partners.*',
            'addresses.city',
            'addresses.country',
            'partners.impression_count as impressions',
            'partners.visit_count as visits'
        )
        ->get();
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
        // dd($stats);
        $partnersQuery = Partner::select([
            'partners.user_id',
            'partners.slug',
          
        ])
        ->where('partners.user_id', Auth::user()->id);  
        $partner = $partnersQuery->first();
        return view('partner.dashboard',compact(['partner','complete_profile','completion','stats','total_servces','upcomming_booking','completed_booking','offDays','fulloffDays','employees']));

    }


    public function partner_bonus(){

        $total_servces = Product::where('user_id',Auth::user()->id)->count();
        $upcomming_booking = Booking::where('partner_id',Auth::user()->id)->whereIn('status',['pending','accepted','processing'])->count();
        $completed_booking =  Booking::where('partner_id',Auth::user()->id)->whereIn('status',['completed'])->count();

        return view('partner.bonus',compact(['total_servces','upcomming_booking','completed_booking']));
    }

    // public function getBookingEvents(){
    //     $current_date = date('Y-m-d',strtotime(Carbon::now()));
    //     $bookings = Booking::where('partner_id',Auth::user()->id)
    //         ->where('booking_date','>=', $current_date)
    //         ->where('status', '!=', 'cancel')
    //         ->get();
        

    //     $booking_events = [];
    //     foreach($bookings as $booking){
    //       $start_date = $booking->booking_date.'T'.$booking->booking_start_time;
    //       $end_date = $booking->booking_date.'T'.$booking->booking_end_time;
    //       $booking_events[] = [
    //         'title' => __('Appointment with').' ' .$booking->customer->name.' ('.__($booking->status).')',
    //         'start' =>  $start_date,
    //         'end' => $end_date,
    //         'className' => "fc-event-solid-danger fc-event-light",
    //         'description' => __('Appointment with').' ' .$booking->customer->name,
    //           'url' => url('partner/booking/'.$booking->id),
    //       ];
    //     }
    //     return response()->json($booking_events);
    // }

  
    // public function getBookingEvents() {
    //     $current_date = date('Y-m-d', strtotime(Carbon::now()));
    
    //     if (!Auth::check()) {
    //         return response()->json(['error' => 'Unauthorized'], 401);
    //     }
    
    //     try {
    //         // Fetch bookings
    //         $bookings = Booking::where('partner_id', Auth::user()->id)
    //             ->where('booking_date', '>=', $current_date)
    //             ->where('status', '!=', 'cancel')
    //             ->get();
    
    //         // Fetch blocked holidays from the Schedule model
    //         $isBlockedHoliday = Schedule::where('isBlockedHoliday', 1)->exists();
    
    //         // Fetch Germany off days
    //         $GermanyoffDays = [];
    //         if ($isBlockedHoliday) {
    //             $GermanyoffDays = [
    //                 [
    //                     "date" => "2024-01-01",
    //                     "localName" => "Neujahr",
    //                     "name" => "New Year's Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => true,
    //                     "counties" => null,
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-01-06",
    //                     "localName" => "Heilige Drei Könige",
    //                     "name" => "Epiphany",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-BW", "DE-BY", "DE-ST"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-03-08",
    //                     "localName" => "Internationaler Frauentag",
    //                     "name" => "International Women's Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-BE", "DE-MV"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-03-29",
    //                     "localName" => "Karfreitag",
    //                     "name" => "Good Friday",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => true,
    //                     "counties" => null,
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-03-31",
    //                     "localName" => "Ostersonntag",
    //                     "name" => "Easter Sunday",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-BB"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-04-01",
    //                     "localName" => "Ostermontag",
    //                     "name" => "Easter Monday",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => true,
    //                     "counties" => null,
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-05-01",
    //                     "localName" => "Tag der Arbeit",
    //                     "name" => "Labour Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => true,
    //                     "counties" => null,
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-05-09",
    //                     "localName" => "Christi Himmelfahrt",
    //                     "name" => "Ascension Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => true,
    //                     "counties" => null,
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-05-19",
    //                     "localName" => "Pfingstsonntag",
    //                     "name" => "Pentecost",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-BB", "DE-HE"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-05-20",
    //                     "localName" => "Pfingstmontag",
    //                     "name" => "Whit Monday",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => true,
    //                     "counties" => null,
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-05-30",
    //                     "localName" => "Fronleichnam",
    //                     "name" => "Corpus Christi",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-BW", "DE-BY", "DE-HE", "DE-NW", "DE-RP", "DE-SL"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-08-15",
    //                     "localName" => "Mariä Himmelfahrt",
    //                     "name" => "Assumption Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-SL"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-09-20",
    //                     "localName" => "Weltkindertag",
    //                     "name" => "World Children's Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-TH"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-10-03",
    //                     "localName" => "Tag der Deutschen Einheit",
    //                     "name" => "German Unity Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => true,
    //                     "counties" => null,
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-10-31",
    //                     "localName" => "Reformationstag",
    //                     "name" => "Reformation Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-BB", "DE-MV", "DE-SN", "DE-ST", "DE-TH", "DE-HB", "DE-HH", "DE-NI", "DE-SH"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-11-01",
    //                     "localName" => "Allerheiligen",
    //                     "name" => "All Saints' Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-BW", "DE-BY", "DE-NW", "DE-RP", "DE-SL"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-11-20",
    //                     "localName" => "Buß- und Bettag",
    //                     "name" => "Repentance and Prayer Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => false,
    //                     "counties" => ["DE-SN"],
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-12-25",
    //                     "localName" => "Erster Weihnachtstag",
    //                     "name" => "Christmas Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => true,
    //                     "counties" => null,
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ],
    //                 [
    //                     "date" => "2024-12-26",
    //                     "localName" => "Zweiter Weihnachtstag",
    //                     "name" => "St. Stephen's Day",
    //                     "countryCode" => "DE",
    //                     "fixed" => false,
    //                     "global" => true,
    //                     "counties" => null,
    //                     "launchYear" => null,
    //                     "type" => "0"
    //                 ]
    //             ];
    //         }
    
    //         // Process bookings
    //         $booking_events = [];
    //         foreach($bookings as $booking){
    //             $start_date = $booking->booking_date.'T'.$booking->booking_start_time;
    //             $end_date = $booking->booking_date.'T'.$booking->booking_end_time;
    //             $booking_events[] = [
    //             'title' => __('Appointment with').' ' .$booking->customer->name.' ('.__($booking->status).')',
    //             'start' =>  $start_date,
    //             'end' => $end_date,
    //             'className' => "fc-event-solid-danger fc-event-light",
    //             'description' => __('Appointment with').' ' .$booking->customer->name,
    //                 'url' => url('partner/booking/'.$booking->id),
    //             ];
    //         }
    
    //         // Combine booking events and Germany off days
    //         $all_events = array_merge($booking_events, $GermanyoffDays);
    
    //         // Return response as JSON
    //         return response()->json([
    //             'events' => $all_events,
    //             'isBlockedHoliday' => $isBlockedHoliday
    //         ]);
    
    //     } catch (\Exception $e) {
    //         \Log::error('Error fetching booking events: ' . $e->getMessage());
    //         return response()->json(['error' => 'An error occurred'], 500);
    //     }
    // }

    public function getBookingEvents() {
        // Get the current date
        $current_date = date('Y-m-d', strtotime(Carbon::now()));
    
        // Check if the user is authenticated
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    
        try {
            // Fetch bookings
            $bookings = Booking::where('partner_id', Auth::user()->id)
                ->where('booking_date', '>=', $current_date)
                ->where('status', '!=', 'cancel')
                ->get();
    
            // Fetch blocked holidays from the Schedule model
            $isBlockedHoliday = Schedule::where('user_id',Auth::user()->id)->where('isBlockedHoliday', 1)->exists();
       
            // Process bookings into event format
            $booking_events = [];
            foreach ($bookings as $booking) {
                $start_date = $booking->booking_date . 'T' . $booking->booking_start_time;
                $end_date = $booking->booking_date . 'T' . $booking->booking_end_time;
                $booking_events[] = [
                    'title' => __('Appointment with') . ' ' . $booking->customer->name . ' (' . __($booking->status) . ')',
                    'start' => $start_date,
                    'end' => $end_date,
                    'className' => "fc-event-solid-danger fc-event-light",
                    'description' => __('Appointment with') . ' ' . $booking->customer->name,
                    'url' => url('partner/booking/' . $booking->id),
                ];
            }
    
            // Combine booking events and Germany off days
            $all_events = array_merge($booking_events);
    
            // Return response as JSON with the isBlockedHoliday flag
            return response()->json([
                'events' => $all_events,
                'isBlockedHoliday' => $isBlockedHoliday
            ]);
    
        } catch (\Exception $e) {
            // Handle exceptions and return error response
            return response()->json(['error' => 'Failed to retrieve booking events', 'message' => $e->getMessage()], 500);
        }
    }
    
    
    
    

//     public function save_off_days(Request $request)
// {
//     $credentials = $request->validate([
//         'off_days' => ['required'],
//     ]);

//     // Convert the comma-separated string to an array
//     $offDaysArray = explode(',', $request->off_days);

//     $existingBookings = Booking::whereIn('booking_date', $offDaysArray)->where('status', '!=', 'cancel')->get();
    
//     // Check if there are existing bookings on selected dates
//     if ($existingBookings->isNotEmpty()) {
//         return response()->json(['error' => __('You have bookings on selected dates')], 422);
//     }

//     // Check if there are duration settings on selected dates
//     $chck_duration_set = OffDay::where('user_id', Auth::user()->id)
//         ->whereIn('date', $offDaysArray)
//         ->whereNotNull('off_time')
//         ->get();

//     if ($chck_duration_set->isNotEmpty()) {
//         return response()->json(['error' => __('You have set duration on selected dates')], 422);
//     }

//     // Delete existing off days for the user
//     OffDay::where('user_id', Auth::user()->id)->delete();

//     // Save new off days
//     foreach ($offDaysArray as $offDay) {
//         // Create a new OffDay record for each date
//         $offDayModel = new OffDay();
//         $offDayModel->user_id = Auth::user()->id;
//         $offDayModel->date = Carbon::createFromFormat('Y-m-d', $offDay)->toDateString();
//         $offDayModel->save();
//     }

//     // Return success response
//     return response()->json(['message' => __('Off Days added successfully!')]);
// }
// public function save_off_days(Request $request)
// {
//     $credentials = $request->validate([
//         'off_days' => ['required'],
//     ]);

//     // Convert the comma-separated string to an array
//     $offDaysArray = explode(',', $request->off_days);

//     $existingBookings = Booking::whereIn('booking_date', $offDaysArray)
//         ->where('status', '!=', 'cancel')
//         ->get();
    
//     // Check if there are existing bookings on selected dates
//     if ($existingBookings->isNotEmpty()) {
//         return response()->json(['error' => __('You have bookings on selected dates')], 422);
//     }

//     // Check if there are duration settings on selected dates
//     $chck_duration_set = OffDay::where('user_id', Auth::user()->id)
//         ->whereIn('date', $offDaysArray)
//         ->whereNotNull('off_time')
//         ->get();

//     if ($chck_duration_set->isNotEmpty()) {
//         return response()->json(['error' => __('You have set duration on selected dates')], 422);
//     }

//     // Retrieve existing off days for comparison
//     $existingOffDays = OffDay::where('user_id', Auth::user()->id)
//         ->pluck('date')
//         ->toArray();

//     // Determine which dates are new and which are to be removed
//     $datesToRemove = array_diff($existingOffDays, $offDaysArray);
//     $datesToAdd = array_diff($offDaysArray, $existingOffDays);

//     // Remove off days that are no longer selected
//     OffDay::where('user_id', Auth::user()->id)
//         ->whereIn('date', $datesToRemove)
//         ->delete();

//     // Add new off days
//     foreach ($datesToAdd as $offDay) {
//         $offDayModel = new OffDay();
//         $offDayModel->user_id = Auth::user()->id;
//         $offDayModel->date = Carbon::createFromFormat('Y-m-d', $offDay)->toDateString();
//         $offDayModel->save();
//     }

//     // Determine the success message
//     $message = '';
//     if (empty($datesToAdd) && empty($datesToRemove)) {
//         $message = __('Es wurden keine Änderungen vorgenommen.');
//     } elseif (empty($datesToRemove)) {
//         $message = __('Ruhetage erfolgreich hinzugefügt. Sie können es schließen oder weitere Tage hinzufügen!');
//     } elseif (empty($datesToAdd)) {
//         $message = __('Off Days Removed successfully!');
//     } else {
//         $message = __('Off Days updated successfully!');
//     }

//     // Return success response
//     return response()->json(['message' => $message]);
// }
public function save_off_days(Request $request)
{
    Log::info('save_off_days called');

    try {
        // Validate request data
        $credentials = $request->validate([
            'off_days' => ['nullable'],
        ]);
        Log::info('Validated off_days: ', ['off_days' => $request->off_days]);

        // Handle case where off_days is null or empty
        $offDaysString = $request->off_days ?? '';
        $offDaysArray = array_filter(array_map('trim', explode(',', $offDaysString))); // Remove empty values
        Log::info('Off days array: ', $offDaysArray);

        // Retrieve existing off days for comparison
        $existingOffDays = OffDay::where('user_id', Auth::user()->id)
            ->pluck('date')
            ->toArray();
        Log::info('Existing off days: ', $existingOffDays);

        // Determine which dates are new and which are to be removed
        $datesToRemove = array_diff($existingOffDays, $offDaysArray);
        $datesToAdd = array_diff($offDaysArray, $existingOffDays);

        Log::info('Dates to remove: ', $datesToRemove);
        Log::info('Dates to add: ', $datesToAdd);

        // Remove off days that are no longer selected
        if (!empty($datesToRemove)) {
            OffDay::where('user_id', Auth::user()->id)
                ->whereIn('date', $datesToRemove)
                ->delete();
            Log::info('Removed off days: ', $datesToRemove);
        }

        // Add new off days
        if (!empty($datesToAdd)) {
            foreach ($datesToAdd as $offDay) {
                // Validate date format
                if (Carbon::createFromFormat('Y-m-d', $offDay, 'UTC')->format('Y-m-d') === $offDay) {
                    $offDayModel = new OffDay();
                    $offDayModel->user_id = Auth::user()->id;
                    $offDayModel->date = Carbon::createFromFormat('Y-m-d', $offDay)->toDateString();
                    $offDayModel->save();
                } else {
                    Log::error('Invalid date format: ', ['date' => $offDay]);
                }
            }
            Log::info('Added off days: ', $datesToAdd);
        }

        // Determine the success message
        $message = '';
        if (empty($datesToAdd) && empty($datesToRemove)) {
            $message = __('Es wurden keine Änderungen vorgenommen.');
        } elseif (empty($datesToRemove)) {
            $message = __('Ruhetage erfolgreich hinzugefügt. Sie können es schließen oder weitere Tage hinzufügen!');
        } elseif (empty($datesToAdd)) {
            $message = __('Off Days Removed successfully!');
        } else {
            $message = __('Off Days updated successfully!');
        }

        Log::info('Final success message: ', ['message' => $message]);

        // Return success response
        return response()->json(['message' => $message]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Validation errors: ', $e->errors());
        return response()->json(['error' => 'Validation error', 'details' => $e->errors()], 422);
    } catch (\Exception $e) {
        Log::error('Error in save_off_days: ', ['exception' => $e->getMessage()]);
        return response()->json(['error' => 'Error processing request'], 500);
    }
}


}
