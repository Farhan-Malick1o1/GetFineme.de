<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    //index
    public function index(){
        return view('admin.notifications');
    }

    //markAsRead
    public function markAsRead($id){
        auth()->user()->unreadNotifications()->where('id',$id)->update(['read_at' => now()]);
    }

    // Read All
    public function readAll()
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
    }
}
