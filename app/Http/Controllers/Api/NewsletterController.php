<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class NewsletterController extends Controller
{
    public function subscriber(Request $request)
    {
        //dd('here');
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'unique:newsletter']
        ], [
            'email.required' => 'Das E-Mail-Feld ist erforderlich',
            'email.email' => 'Diese Eingabe muss E-Mail sein',
            'email.unique' => 'Diese E-Mail existiert bereits',
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 303);
        }else{

            //create new

            $newsletter = new Newsletter();

            $newsletter->email = $request->email;

            $newsletter->created_at = Carbon::now();

            if ($newsletter->save())
            {
                return response()->json([
                    'success' => true,
                    'message'=> __("Subscription successfull!") 
                ], 200);
            }else{
                return response()->json([
                    'success' => false,
                    'message' =>  __("Failed!") 
                ], 303);
            }
        }
    }

   
}
