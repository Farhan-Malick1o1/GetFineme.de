<?php

namespace App\Http\Controllers\Api\Partner;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Booking;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class EmployeeController extends Controller
{
    //all category
    public function index(Request $request)
    {

        $data = Employee::with('user_info')->where('partner_id', Auth::user()->id)->orderBy('created_at', 'desc')->paginate($request->per_page ?? 10);
        //filter status
        if (isset($request->status) && $request->status != "all") {
            $data->whereHas('user_info', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    public function save(Request $request)
    {
        $max_mb = (int) getOption('MAX_FILE_SIZE_ALLOW') / 1024;
        if (isset($request->employee_id)) {
            $validator = Validator::make($request->all(), [
                'name' => ['required'],
                'email' => ['required','email'],
                'mobile' => ['required'],
                'icon' => ['mimes:jpg,bmp,png,jpeg', 'max:' . getOption('MAX_FILE_SIZE_ALLOW')],
            ], [
                'name.required' => 'Das Name-Feld ist erforderlich.',
                'email.required' => 'Das E-Mail-Feld ist erforderlich.',
                'email.email' => 'Die E-Mail-Adresse muss eine gültige E-Mail-Adresse sein.',
                'mobile.required' => 'Ihre Handynummer ist erforderlich.',
                'icon.mimes' => 'Das Bild muss im JPG, BMP, PNG oder JPEG Format sein.',
                'icon.max' => 'Dasollte das Bild nicht größer als ' . $max_mb . 'MB sein.',
            ]);

        } else {
            $validator = Validator::make($request->all(), [
                'name' => ['required'],
                'email' => ['required','email','unique:users'],
                'mobile' => ['required'],
                'icon' => ['mimes:jpg,bmp,png,jpeg', 'max:' . getOption('MAX_FILE_SIZE_ALLOW')],
                'password' => ['required', 'confirmed'],
                'password_confirmation' => ['required'],
            ], [
                'name.required' => 'Das Name-Feld ist erforderlich.',
                'email.required' => 'Das E-Mail-Feld ist erforderlich.',
                'email.email' => 'Die E-Mail-Adresse muss eine gültige E-Mail-Adresse sein.',
                'email.unique' => 'E-Mail ist bereits vorhanden.',
                'mobile.required' => 'Ihre Handynummer ist erforderlich.',
                'icon.mimes' => 'Das Bild muss im JPG, BMP, PNG oder JPEG Format sein.',
                'icon.max' => 'Dasollte das Bild nicht größer als ' . $max_mb . 'MB sein.',
                'password.required' => 'Das Passwort muss eingegeben werden.',
                'password_confirmation.required' => 'Das Passwort-Bestätigungsfeld ist erforderlich.',
            ]);

        }

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 300);
        } else {

            if (isset($request->employee_id) && $user = User::find($request->employee_id)) { //update
                //dd($request->employee_id);
                $user->name = $request->name;
                $user->email = $request->email;
                $user->mobile = $request->mobile;
                $user->password = Hash::make($request->password);
                $user->status = $request->status;

                $user->updated_at = Carbon::now();

                //image upload
                if ($request->file('icon')) {
                    //unlink old file
                    if ($user->avatar) {
                        $photo_path = base_path() . '/public/' . $user->avatar;
                        //remove domain because of api added domain with path
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                            unlink($photo_path);
                        }
                    }

                    $image = $request->file('icon');
                    $image_name = time() . '.' . $image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/employee');

                    $imgFile = Image::make($image->getRealPath());

                    $imgFile->resize(150, 150, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($destinationPath . '/' . $image_name);

                    // $image->move($destinationPath, $image_name);

                    $user->avatar = '/uploads/employee/' . $image_name;
                }

                if ($user->update()) {
                    return response()->json([
                        'success' => true,
                        'message' => __('Employee updated successfully!'),
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => __('Failed!'),
                    ], 300);

                }

            } else { //create new

                //check if email is not exists
                if(User::where('email', $request->email)->exists()){
                    return response()->json([
                        'success' => false,
                        'message' => __('Email already exists')
                    ], 200);
                }

                // Generate the initial slug from the user's name
                $slug = Str::slug($request->name);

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

                $user = new User();
                $user->name = $request->name;
                $user->username = $slug;
                $user->email = $request->email;
                $user->mobile = $request->mobile;
                $user->password = Hash::make($request->password);
                $user->status = 1;
                $user->address_id = Auth::user()->address_id;
                $user->email_verified_at = Carbon::now();
                $user->role_name = 'employee';

                $user->created_at = Carbon::now();
                //image upload
                if ($request->file('icon')) {
                    $image = $request->file('icon');
                    $image_name = time() . '.' . $image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/employee');

                    $imgFile = Image::make($image->getRealPath());

                    $imgFile->resize(150, 150, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($destinationPath . '/' . $image_name);

                    //for upload original
                    // $destinationPath = public_path('/uploads/products');
                    //$image->move($destinationPath, $image_name);

                    $user->avatar = '/uploads/employee/' . $image_name;
                }

                if ($user->save()) {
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
                        'message' => __("Employee saved successfully!"),
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => __('Failed!'),
                    ], 300);

                }

            }

        }

    }

    //getEmployee
    public function getEmployee($id)
    {
        $data = User::find($id);
        // dd($data);
        return response()->json([
            'success' => true,
            'employee_data' => $data,
        ], 200);
    }

    //deleteEmployee
    public function delete($id)
    {

        $user = User::find($id);
        //unlink old file
        if($user->avatar && $user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
            $photo_path = base_path().'/public/'.$user->avatar;
            //remove domain from path
            $photo_path = str_replace(url('/'), '', $photo_path);
            if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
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
            'message' => __('Employee deleted successfully!'),
        ], 200);
    }
}
