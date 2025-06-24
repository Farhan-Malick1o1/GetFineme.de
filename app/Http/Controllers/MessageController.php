<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MessageController extends Controller
{
    //index
    public function index(){
        return view('message.inbox');
    }
}
