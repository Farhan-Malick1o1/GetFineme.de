<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Http;

class InstagramController extends Controller
{
    
public function redirectToFacebook()
{
    return Socialite::driver('facebook')
        ->scopes(['pages_show_list', 'instagram_basic'])
        ->redirect();
}

public function handleFacebookCallback()
{
    $user = Socialite::driver('facebook')->stateless()->user();

    $accessToken = $user->token;

    // ✅ Save this token to fetch media later or store in DB

    return redirect()->route('instagram.import', ['token' => $accessToken]);
}

public function import($token)
{
    $pages = Http::get('https://graph.facebook.com/me/accounts', [
        'access_token' => $token,
    ])->json();

    $pageId = $pages['data'][0]['id'];

    $instagramAccount = Http::get("https://graph.facebook.com/{$pageId}", [
        'fields' => 'instagram_business_account',
        'access_token' => $token,
    ])->json();

    $igUserId = $instagramAccount['instagram_business_account']['id'];

    return redirect()->route('instagram.fetch', ['id' => $igUserId, 'token' => $token]);
}
public function fetch($id, $token)
{
    $media = Http::get("https://graph.facebook.com/{$id}/media", [
        'fields' => 'id,caption,media_type,media_url,timestamp',
        'access_token' => $token,
    ])->json();

    return view('instagram.images', ['media' => $media['data'] ?? []]);
}


}
