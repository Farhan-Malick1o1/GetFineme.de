<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    //index
    public function index(){
        return view('notifications');
    }

    //markAsRead
    public function markAsRead($id){
        auth()->user()->unreadNotifications()->where('id',$id)->update(['read_at' => now()]);
    }
}
