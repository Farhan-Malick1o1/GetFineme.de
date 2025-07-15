<?php

namespace App\Http\Controllers;

use App\Models\InstagramImage;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\FacebookProvider;

class InstagramController extends Controller
{
    /**
     * Build dynamic Facebook provider using DB settings.
     */
    private function getFacebookProvider(): FacebookProvider
    {
        $config = [
            'client_id' => Setting::getOption('INSTAGRAM_ID'),
            'client_secret' => Setting::getOption('INSTAGRAM_SECRET'),
            'redirect' => Setting::getOption('INSTAGRAM_CALLBACK_URL'),
        ];

        return Socialite::buildProvider(FacebookProvider::class, $config);
    }

    /**
     * Step 1: Redirect to Facebook for login
     */
    public function redirectToFacebook()
    {
        return $this->getFacebookProvider()
            ->scopes(['pages_show_list', 'instagram_basic'])
            ->redirect();
    }

    /**
     * Step 2: Handle Facebook OAuth callback
     */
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

    /**
     * Step 3: Import Instagram business account from linked Facebook page
     */
    public function import(Request $request)
    {
        $token = $request->get('token');

        // Get user's Facebook pages
        $pages = Http::get('https://graph.facebook.com/me/accounts', [
            'access_token' => $token,
        ])->json();

        if (empty($pages['data'][0]['id'])) {
            return redirect()->route('instagram.index')->with('error', 'No Facebook pages found.');
        }

        $pageId = $pages['data'][0]['id'];

        // Get Instagram business account ID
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

    /**
     * Step 4: Fetch Instagram media and save to DB
     */
    public function fetch(Request $request)
    {
        $id = $request->get('id');
        $token = $request->get('token');

        $mediaResponse = Http::get("https://graph.facebook.com/{$id}/media", [
            'fields' => 'id,caption,media_type,media_url,timestamp',
            'access_token' => $token,
        ])->json();

        $user = Auth::user();

        foreach ($mediaResponse['data'] ?? [] as $item) {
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

    /**
     * Show user's imported images (gallery)
     */
    public function index()
    {
        $user = Auth::user();
        $images = InstagramImage::where('user_id', $user->id)->latest()->get();

        return view('instagram.index', compact('images'));
    }
}
