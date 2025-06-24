<?php

namespace App\Http\Controllers\Api\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function notifications(Request $request){
        if(isset($request->type) && $request->type == 'unread'){
            $notifications = auth()->user()->unreadNotifications()->orderBy('created_at','desc')->paginate(10);
        }else{
            $notifications = auth()->user()->notifications()->orderBy('created_at','desc')->paginate(10);
        }
        return response()->json([
            'success' => true,
            'data' => $notifications
        ], 200);
    }
    //markAsRead
    public function markAsRead($id){
        auth()->user()->unreadNotifications()->where('id',$id)->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'message'=> __('Notification mark as read')
        ], 200);
    }
}
