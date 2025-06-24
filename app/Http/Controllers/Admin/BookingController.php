<?php

namespace App\Http\Controllers\Admin;

use App\Models\GuestUser;
use Validator;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Admin;
use App\Models\Booking;
use App\Models\Partner;
use App\Models\AdminOwe;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class BookingController extends Controller
{
    //allBooking
    public function index(Request $request){
        if ($request->ajax()) {

            $data = Booking::select();

            //filter
            if(isset($request->status) && $request->status != "all"){
                $data->where('status', $request->status);
            }

            return DataTables::of($data)
                ->addIndexColumn()

                ->editColumn('employee_id', function($row) {
                    $val = $row->employee->name ?? ''; // Use null coalescing operator
                    return $val;
                })
                ->editColumn('created_at', function($row){
                    return strftime('%d %B %Y',strtotime($row->created_at));
                })
                ->editColumn('customer_id', function($row) {
                    if (isset($row->customer->name)) {
                        $name = $row->customer->name;
                    } else if(isset($row->guest_user_id)){
                        $username = GuestUser::find($row->guest_user_id);
                        if(isset($username) && $username->name != null){
                            $name = $username->name;
                        }else{
                            $name = 'Guest User';
                        }
                    } else {
                        $name = 'Guest User';
                    }
                    $val = '<a href="' . url('/admin/booking/booking-details/' . $row->id) . '">' . $name . '</a>';
                    return $val;
                })

                ->editColumn('status', function($row){
                    $btn = '<div class="badge badge-'.getStatusClass($row->status).' fw-bolder text-capitalize">'.$row->status.'</div>';

                    return $btn;
                })
                ->addColumn('action', function($row){
                    $btn = '<div class="d-flex justify-content-start flex-shrink-0">
                    <a href="'.url('/admin/booking/booking-details/'.$row->id).'" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                        <span class="svg-icon svg-icon-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M15 12c0 1.654-1.346 3-3 3s-3-1.346-3-3 1.346-3 3-3 3 1.346 3 3zm9-.449s-4.252 8.449-11.985 8.449c-7.18 0-12.015-8.449-12.015-8.449s4.446-7.551 12.015-7.551c7.694 0 11.985 7.551 11.985 7.551zm-7 .449c0-2.757-2.243-5-5-5s-5 2.243-5 5 2.243 5 5 5 5-2.243 5-5z" fill="black"/></svg>
                        </span>
                    </a>
                    </div>';
                    return $btn;
                })

                ->rawColumns(['status', 'employee_id', 'customer_id', 'action','created_at'])
                ->make(true);
        }

        return view('admin.booking.index');
    }

    //bookingDetails
    public function bookingDetails($id){
        // $booking = Booking::where('id',$id)->first();
                $booking = Booking::with(['customer', 'guest_customer', 'partner', 'employee'])->find($id);
        if(empty($booking)){
            return back()->withErrors(__('No booking found!'));
        }
        // "Feb 14, 2022 14:30:25"
        $appointment_date_time = $booking->booking_date.' '.$booking->booking_start_time;
        $appointment_date_time = date("M d, Y H:i:s",strtotime($appointment_date_time));
        // dd($appointment_date_time);
        // dd($booking);
        return view('admin.booking.details',compact('booking','appointment_date_time'));
    }

    //assignEmployee
    public function assignEmployee(Request $request){
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'employee_id' => ['required'],
            'booking_id' => ['required'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{
            $booking = Booking::find($request->booking_id);
            $booking->employee_id = $request->employee_id;
            if ($booking->update())
            {
                //send notification to employee
                //send notification to customer

                return response()->json([
                    'success' => true,
                    'message'=> __('Employee assign successfully!')
                ], 200);
            }else{
                return response()->json([
                    'error' => true,
                    'message' => __('Failed!.')
                ]);

            }

        }
    }

    //updateStatus
    public function updateStatus(Request $request){
        $validator = Validator::make($request->all(), [
            'status' => ['required'],
            'booking_id' => ['required'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{
                $booking = Booking::find($request->booking_id);

                if($booking->status != "completed"){
                    if($request->status == 'completed' || $request->status == "completed"){ //if booking completed then add partner balance
                        $total_amount = $booking->total_amount ;// this amount customer paid
                        $partner_received_amount = ($total_amount * getOption('PARTNER_RECEIVED_PARCENTAGE')) / 100 ;
                        $admin_received_amount = $total_amount - $partner_received_amount;

                        //update admin total earning
                        $admin = Admin::where('role_id',1)->first();
                        Admin::where('id',$admin->id)->update([
                            'total_earning' => $admin->total_earning
                        ]);

                        $partner = User::find($booking->partner_id);

                        if($booking->payment_method == 'cash' || $booking->payment_method == "cash"){ // cash payment mean system owner owe 13% from partner
                            // mark transaction as successed
                            Transaction::where('booking_id',$booking->id)->update([
                                'status' => 'succeeded'
                            ]);

                            //create transaction for partner
                            $transaction = new UserTransaction();
                            $transaction->transaction_id = transactionIdGenerate();
                            $transaction->booking_id =  $booking->id;
                            $transaction->user_id =  $partner->id;
                            $transaction->amount = $partner_received_amount;
                            $transaction->type = 'credit';
                            $transaction->details = __('Booking Revenue.');
                            $transaction->created_at = Carbon::now();
                            $transaction->save();

                            // admin will be collect his 13% from partner monthly
                            //update partner total earning
                            Partner::where('id',$partner->partner_info->id)->update([
                                'total_earnings' => $partner->partner_info->total_earnings + $partner_received_amount,
                                'total_orders' => $partner->partner_info->total_orders + 1,
                            ]);
                             //add partner owe balance
                             $partner->owe_balance = $partner->owe_balance + $admin_received_amount ;
                             $partner->update();


                            $admin_owe = new AdminOwe();
                            $admin_owe->booking_id = $booking->id;
                            $admin_owe->partner_id = $partner->id; // partner mean users
                            $admin_owe->amount = $admin_received_amount;  // 13%
                            $admin_owe->status = 'unpaid';  // paid and unpaid
                            $admin_owe->created_at = Carbon::now();
                            $admin_owe->save();


                        }else{ // partner owe 87% to the sysem owner
                            //update partner total earning
                            Partner::where('id',$partner->partner_info->id)->update([
                                'total_earnings' => $partner->partner_info->total_earnings + $partner_received_amount,
                                'total_orders' => $partner->partner_info->total_orders + 1,
                            ]);

                            //add partner balance
                            $partner->balance = $partner->balance + $partner_received_amount ;
                            $partner->update();

                            //create transaction for partner
                            $transaction = new UserTransaction();
                            $transaction->transaction_id = transactionIdGenerate();
                            $transaction->booking_id =  $booking->id;
                            $transaction->user_id =  $partner->id;
                            $transaction->amount = $partner_received_amount;
                            $transaction->type = 'credit';
                            $transaction->details = __('Booking Revenue.');
                            $transaction->created_at = Carbon::now();
                            $transaction->save();

                        }


                    }


                    $booking->status = $request->status;
                    if ($booking->update())
                    {
                        //send notification to employee
                        //send notification to customer

                        return response()->json([
                            'success' => true,
                            'message'=> __('Booking Status Updates Successfully!')
                        ], 200);
                    }else{
                        return response()->json([
                            'error' => true,
                            'message' => __('Failed!.')
                        ]);

                    }
                }else{
                    return response()->json([
                        'error' => true,
                        'message' => __('You can not change the status.')
                    ]);

                }

        }
    }

    //Rechnung drucken
    public function printInvoice($booking_id){
        $booking = Booking::find($booking_id);
        return view('admin.booking.invoice',compact('booking'));
    }

}
