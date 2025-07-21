<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use DB,Auth,Cookie;
use Carbon\Carbon;


class CookieConsentController extends Controller
{
    public function __invoke(Request $request)
    {
        Cookie::queue('cookie-consent', 1, 60 * 24 * 365 * 1);

        return response()->json(['success' => true]);
    }

}
