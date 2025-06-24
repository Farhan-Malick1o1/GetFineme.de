<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\OffDay;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Helper;
use App\Models\Employee;
use App\Models\Address;
use App\Models\Booking;
use App\Models\User;
use DataTables,Validator,Auth;
use Carbon\Carbon;
use Image;
use Str;
use Hash;
use App\Events\NotificationMailSend;

class EmployeeController extends Controller
{
     //all category
     public function index(Request $request){

        if ($request->ajax()) {

            $data = Employee::with('user_info')->where('partner_id', Auth::user()->id)->select();
             //filter status
             if(isset($request->status) && $request->status != "all"){
                $data->whereHas('user_info', function($q) use ($request){
                    $q->where('status',$request->status);
                });
            }

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('name', function($row){
                        $img = '<div class="d-flex align-items-center">
                            <!--begin::icon-->
                            <a href="#" class="symbol symbol-50px">
                                <span class="symbol-label" style="background-image:url('.asset($row->user_info->avatar).');"></span>
                            </a>
                            <!--end::icon-->
                            <div class="ms-5">
                                <!--begin::Title-->
                                <a href="#" class="text-gray-800 text-hover-primary fs-5 fw-bolder">'.$row->user_info->name.'</a>
                                <!--end::Title-->
                            </div>
                        </div>';
                        return $img;
                    })
                    ->editColumn('user_info.status', function($row){
                        if($row->user_info->status == 1){
                            $btn = '<div class="badge badge-light-success fw-bolder">'.__('Active').'</div>';
                        }else{
                            $btn = '<div class="badge badge-light-danger fw-bolder">'.__('Deactive').'</div>';

                        }
                        return $btn;
                    })
                ->editColumn('user_info.id', function($row){
                    return '<a href="' . route('get_employee_calendar', $row->user_info->id) . '"  title="' . __('Secret Login') . '" class="btn btn-danger btn-sm me-1">
                    ' . __('View Calendar') . '
                    </a>';

                    })
                    ->editColumn('user_info.created_at', function($row){
                        return $row->user_info->created_at->diffForHumans();
                    })

                    ->addColumn('action', function($row){
                        $btn = '<div class="d-flex justify-content-start flex-shrink-0">
                            <a href="javascript:;" onclick="edit('.$row->user_info->id.')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                                <!--begin::Svg Icon | path: icons/duotune/art/art005.svg-->
                                <span class="svg-icon svg-icon-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black"></path>
                                        <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="black"></path>
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </a>
                            <a href="javascript:;" onclick="deleteEmployee('.$row->user_info->id.')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm">
                                <!--begin::Svg Icon | path: icons/duotune/general/gen027.svg-->
                                <span class="svg-icon svg-icon-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
                                        <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
                                        <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </a>
                            <a href="' . url('/partner/secret_login_partner', $row->user_info->id) . '"  title="' . __('Secret Login') . '" class="btn btn-danger btn-sm me-1">
                            ' . __('Secret Login') . '
                            </a>
                        </div>';

                        return $btn;
                    })
                    ->rawColumns(['action','name', 'user_info.status','user_info.id','user_info.created_at'])
                    ->make(true);
        }


        return view('partner.employee.index');

    }


    public function save(Request $request)
    {
        if ($request->employee_id === null){
            if (Auth::user()->planSubscription == null){
                $employees = Employee::where('partner_id', Auth::user()->id)->count();
                if ($employees >= 1){
                    return response()->json([
                        'error' => true,
                        'message' => __('You are not allowed to create more than one employee! To add more employees, upgrade your plan.')
                    ]);
                }
            }
            if (Auth::user()->planSubscription != null && Auth::user()->planSubscription->plan->plan_type == 'silver' && Auth::user()->planSubscription->plan->status == 'captured'){
                $employees = Employee::where('partner_id', Auth::user()->id)->count();
                if ($employees >= 3){
                    return response()->json([
                        'error' => true,
                        'message' => __('You are not allowed to create more than three employee! To add more employees, upgrade your plan.')
                    ]);
                }
            }
        }
         $max_mb = (int)getOption('MAX_FILE_SIZE_ALLOW') / 1024 ;
         if(isset($request->employee_id)){
            $validator = Validator::make($request->all(), [
                'name' => ['required'],
                'email' => ['required'],
                'mobile' => ['required'],
                'icon' => ['mimes:jpg,bmp,png,jpeg','max:'.getOption('MAX_FILE_SIZE_ALLOW')]
            ],[
               'name.required' => 'Das Name-Feld ist erforderlich.',
               'email.required' => 'Das E-Mail-Feld ist erforderlich.',
               'mobile.required' => 'Ihre Handynummer ist erforderlich.',
                'icon.mimes' => 'Das Bild muss im JPG, BMP, PNG oder JPEG Format sein.',
                'icon.max' => 'Dasollte das Bild nicht größer als '.$max_mb.'MB sein.'
            ]);

         }else{
            $validator = Validator::make($request->all(), [
                'name' => ['required'],
                'email' => ['required','unique:users,email'],
                'mobile' => ['required'],
                'icon' => ['mimes:jpg,bmp,png,jpeg','max:'.getOption('MAX_FILE_SIZE_ALLOW')],
                'password' => ['required','confirmed'],
                'password_confirmation' => ['required']
            ],[
                'name.required' => 'Das Name-Feld ist erforderlich.',
                'email.required' => 'Das E-Mail-Feld ist erforderlich.',
                'mobile.required' => 'Ihre Handynummer ist erforderlich.',
                 'icon.mimes' => 'Das Bild muss im JPG, BMP, PNG oder JPEG Format sein.',
                 'icon.max' => 'Dasollte das Bild nicht größer als '.$max_mb.'MB sein.',
                 'password.required' => 'Das Passwort muss eingegeben werden.',
                 'password_confirmation.required' => 'Das Passwort-Bestätigungsfeld ist erforderlich.',
             ]);

         }

         if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
         }else{

            if(isset($request->employee_id) &&  $user = User::find($request->employee_id)){ //update
               //dd($request->employee_id);
                $user->name = $request->name;
                $user->email = $request->email;
                $user->mobile = $request->mobile;
                $user->password = Hash::make($request->password);
                $user->status =  $request->status;

                $user->updated_at = Carbon::now();

                //image upload
                if($request->file('icon')){
                    //unlink old file
                    if($user->avatar){
                        $photo_path = base_path().'/public/'.$user->avatar;
                        //remove domain from path
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path)){
                            unlink($photo_path);
                        }
                    }

                    $image = $request->file('icon');
                    $image_name = time().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/employee');

                    $imgFile = Image::make($image->getRealPath());

                    $imgFile->resize(150, 150)->save($destinationPath.'/'.$image_name);

                    $user->avatar = '/uploads/employee/'.$image_name;
                }


                if ($user->update())
                {
                    return response()->json([
                        'success' => true,
                        'message'=> __('Employee updated successfully!')
                    ], 200);
                }else{
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed!')
                    ]);

                }

            }else{ //create new

                // Generate the initial slug from the user's name
                $slug = \Illuminate\Support\Str::slug($request->name);

                // Check if the slug is unique
                if (User::where('username', $slug)->exists()) {
                    // If not, append a number to make it unique
                    $count = 1;
                    while (User::where('username', $slug . '-' . $count)->exists()) {
                        $count++;
                    }
                    // Append the count to the slug
                    $slug .= '-' . $count;
                }


                $user                   = new User();
                $user->name             = $request->name;
                $user->username         = $slug;
                $user->email            = $request->email;
                $user->mobile           = $request->mobile;
                $user->password         = Hash::make($request->password);
                $user->status           =  1;
                $user->address_id       =  Auth::user()->address_id;
                $user->email_verified_at =  Carbon::now();
                $user->role_name        =  'employee';
                $user->created_at       = Carbon::now();
                //image upload
                if($request->file('icon')){
                    $image = $request->file('icon');
                    $image_name = time().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/employee');

                    $imgFile = Image::make($image->getRealPath());

                    $imgFile->resize(150, 150)->save($destinationPath.'/'.$image_name);

                    $user->avatar = '/uploads/employee/'.$image_name;
                }


                if ($user->save())
                {
                    $user->employee_password = $request->password;

                    //store user information into empoyees table
                    $employee = new Employee();
                    $employee->user_id = $user->id;
                    $employee->partner_id = Auth::user()->id;
                    $employee->save();


                    try {
                        //1=data, 2= mail type based on mail templates table,
                        NotificationMailSend::dispatch($user, 'created_new_employee', $request->password);
                    }catch(\Exception $e){

                    }
                    return response()->json([
                        'success' => true,
                        'message'=> __("Employee saved successfully!")
                    ], 200);
                }else{
                    return response()->json([
                        'error' => true,
                        'message' => __('Failed!')
                    ]);

                }

            }

         }

    }

    //getEmployee
    public function getEmployee($id){
        $data = User::find($id);
        // dd($data);
        return response($data);
    }

    //deleteEmployee
    public function delete($id){
        $user = User::find($id);
         //unlink old file
         if($user->avatar && $user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
             $photo_path = base_path().'/public/'.$user->avatar;
             //remove domain from path
             $photo_path = str_replace(url('/'), '', $photo_path);
             if (file_exists($photo_path)){
                 unlink($photo_path);
             }
         }
         //delete employee
         Employee::where('user_id',$id)->delete();
         //unassign this employee from booking
         Booking::where('employee_id',$id)->update(['employee_id'=>0]);
         //delete this user address
         if($user->address_id){
             Address::where('id',$user->address_id)->delete();
         }
         $user->delete();

        return response()->json([
            'success' => true,
            'message'=> __('Employee deleted successfully!')
        ], 200);
    }

    //secretLogin

    public function secretLoginPartner(Request $request, $user_id)
    {
        // Get the current partner's ID
        $partner_id = Auth::id();

        // Retrieve the user with the given ID
        $user = User::with('employee.partnerInfo')->find($user_id);

        if (!$user) {
            // Handle the case where the user with the provided ID does not exist
            return redirect()->route('login')->with('error', 'User not found.');
        }

        // Log in the retrieved user
        Auth::login($user);

        // Store data in the session for further use
        $request->session()->put('back_to_partner', true);
        $request->session()->put('partner_id', $partner_id);

        $redirect_url = route('employee.dashboard');
        // Redirect the user to the determined URL
        return redirect()->to($redirect_url);
    }


    //dashboard
    public function getEmployeeCalendar($id){

        $offDays = OffDay::where('user_id', $id)->get();

        $fulloffDays = OffDay::where('user_id', $id)
            ->whereNull('off_time')
            ->get();

        //dd($offDays, $fulloffDays);
        $employeeData = User::find($id);

        //$upcomming_booking = Booking::where('employee_id',$id)->whereIn('status',['pending','accepted','processing'])->count();
        //$completed_booking =  Booking::where('employee_id',$id)->whereIn('status',['completed'])->count();

        return view('partner.employee.employee_calendar',compact(['offDays','fulloffDays','employeeData']));
    }

    public function getBookingEventsAll($id) {

        $current_date = date('Y-m-d',strtotime(Carbon::now()));

        $bookings = Booking::where('employee_id',$id)->where('booking_date','>=', $current_date)->get();

        $booking_events = [];

        foreach($bookings as $booking){

            $start_date = $booking->booking_date.'T'.$booking->booking_start_time;

            $end_date = $booking->booking_date.'T'.$booking->booking_end_time;

            $booking_events[]   = [
                'title' => __('Appointment with').' ' .$booking->customer->name.' ('.$booking->status.')',
                'start' =>  $start_date,
                'end' => $end_date,
                'className' => "fc-event-solid-danger fc-event-light",
                'description' => __('Appointment with').' ' .$booking->customer->name,
                'url' => url('employee/booking/'.$booking->id),
            ];

        }
        return response()->json($booking_events);
    }



}
