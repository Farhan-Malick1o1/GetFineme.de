<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Level;
use App\Models\Booking;
use App\Models\WithdrawalMethod;
use Auth,Carbon\Carbon;

class LevelController extends Controller
{
    //earnings
    public function index(){
        $completed_booking =  Booking::where('customer_id',Auth::user()->id)->whereIn('status',['completed'])->count();

        return view('user.level.index',compact('completed_booking'));
    }

    //getAjaxLevel
    public function getAjaxLevel(Request $request){
            $Levels = [];
            
            $view = view('user.level.list', [
                'Levels' => $Levels
            ])->render();
      

            return response([
                'html' => $view,
                'total' => $Levels->total(),
                'total_page' => $Levels->lastPage()
            ]);
    }

}
