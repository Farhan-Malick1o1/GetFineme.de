<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Rules\ReCaptcha;
class CaptchaController extends Controller
{
    public function showCaptchaForm()
    {
         return route('/');
        //return view('captcha');
    }

    public function verifyCaptcha(Request $request)
    {

        $request->validate([
            'g-recaptcha-response' => ['required', new ReCaptcha],
        ]);

//        Cookie::queue('captcha_verified', true, 60 * 24 * 30); // Cookie valid for 30 days
        Cookie::queue('captcha_verified', true, 60 * 24 * 3); // Cookie valid for 3 days

        return redirect()->back();
//        return redirect('/');
        //return redirect()->back()->with('success',@lang("Captcha Verified successfully."));
    }
}
