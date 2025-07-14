<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\FacebookProvider;
use App\Models\InstagramImage;
use App\Models\Setting;

class InstagramController extends Controller
{
    private function getFacebookProvider(): FacebookProvider
    {
        $config = [
            'client_id' => Setting::getOption('FACEBOOK_ID'),
            'client_secret' => Setting::getOption('FACEBOOK_SECRET'),
            'redirect' => Setting::getOption('FACEBOOK_URL'), // must match Facebook App redirect URI
        ];

        return Socialite::buildProvider(FacebookProvider::class, $config);
    }

    public function redirectToFacebook()
    {
        return $this->getFacebookProvider()
            ->scopes(['pages_show_list', 'instagram_basic'])
            ->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $user = $this->getFacebookProvider()->stateless()->user();
            $accessToken = $user->token;

            return redirect()->route('instagram.import', ['token' => $accessToken]);
        } catch (\Exception $e) {
            return redirect()->route('instagram.index')->with('error', 'Facebook login failed.');
        }
    }

    public function import(Request $request)
    {
        $token = $request->get('token');

        $pages = Http::get('https://graph.facebook.com/me/accounts', [
            'access_token' => $token,
        ])->json();

        if (empty($pages['data'][0]['id'])) {
            return redirect()->route('instagram.index')->with('error', 'No Facebook pages found.');
        }

        $pageId = $pages['data'][0]['id'];

        $instagramAccount = Http::get("https://graph.facebook.com/{$pageId}", [
            'fields' => 'instagram_business_account',
            'access_token' => $token,
        ])->json();

        if (empty($instagramAccount['instagram_business_account']['id'])) {
            return redirect()->route('instagram.index')->with('error', 'No Instagram Business account linked.');
        }

        $igUserId = $instagramAccount['instagram_business_account']['id'];

        return redirect()->route('instagram.fetch', ['id' => $igUserId, 'token' => $token]);
    }

    public function fetch(Request $request)
    {
        $id = $request->get('id');
        $token = $request->get('token');

        $media = Http::get("https://graph.facebook.com/{$id}/media", [
            'fields' => 'id,caption,media_type,media_url,timestamp',
            'access_token' => $token,
        ])->json();

        $user = Auth::user();

        foreach ($media['data'] ?? [] as $item) {
            InstagramImage::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'instagram_id' => $item['id'],
                ],
                [
                    'caption' => $item['caption'] ?? null,
                    'media_type' => $item['media_type'],
                    'media_url' => $item['media_url'],
                    'posted_at' => $item['timestamp'] ?? null,
                ]
            );
        }

        return redirect()->route('instagram.index')->with('success', 'Images imported successfully.');
    }
}



?>
