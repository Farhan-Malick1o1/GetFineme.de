<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\Partner;
use Illuminate\Support\Facades\Auth;


class FeedbackController extends Controller
{
    //feedback index
    public function index()
    {
        $partnersQuery = Partner::select([
            'partners.user_id',
            'partners.slug',
          
        ])
        ->where('partners.user_id', Auth::user()->id);  
        $partner = $partnersQuery->first();
        $feedbacks = Feedback::where('user_id', Auth::id())->orderBy('created_at',"desc")->get();
        return view('user.feedback.index',compact('feedbacks','partner'));
    }

    //feedback store
    public function save(Request $request)
    {
        // $request->validate([
        //     'feedback' => 'required',
        // ]);

        if($request->feedback == null){
            return redirect()->back()->with('error', __('Provide your feedback'));
        }

        $feedback = new Feedback();
        $feedback->user_id = Auth::id();
        $feedback->feedback = $request->feedback;
        $feedback->star = isset($request->star) ? $request->star : 5;
        $feedback->save();

        return redirect()->back()->with('success', __('Feedback sent successfully'));
    }
}
