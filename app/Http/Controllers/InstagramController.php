<?php

namespace App\Http\Controllers;

use App\Models\InstagramImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\FacebookProvider;

class InstagramController extends Controller
{
    /**
     * Get Facebook (Instagram Business) provider instance.
     */
    private function getFacebookProvider(): FacebookProvider
    {
        return Socialite::buildProvider(FacebookProvider::class, [
            'client_id' => config('services.instagram.client_id'),
            'client_secret' => config('services.instagram.client_secret'),
            'redirect' => config('services.instagram.redirect'),
        ]);
    }

    /**
     * Step 1: Redirect user to Instagram login via Facebook.
     */
    public function redirectToFacebook()
    {
        return $this->getFacebookProvider()
            ->scopes([
                'pages_show_list',
                'instagram_basic',
                'instagram_content_publish',
                'instagram_manage_insights',
                'pages_read_engagement',
                'pages_read_user_content',
                'pages_manage_metadata',
            ])
            ->redirect();
    }

    /**
     * Step 2: Handle Instagram OAuth callback.
     */
    public function handleFacebookCallback()
    {
        try {
            $user = $this->getFacebookProvider()->stateless()->user();
            $accessToken = $user->token;

            return redirect()->route('instagram.import', ['token' => $accessToken]);
        } catch (\Exception $e) {
            return redirect()->route('instagram.index')->with('error', 'Instagram login failed: ' . $e->getMessage());
        }
    }

    /**
     * Step 3: Import Instagram Business Account.
     */
    public function import(Request $request)
    {
        $token = $request->get('token');

        $pages = Http::get('https://graph.facebook.com/me/accounts', [
            'access_token' => $token,
        ])->json();

        $pageId = $pages['data'][0]['id'] ?? null;

        if (!$pageId) {
            return redirect()->route('instagram.index')->with('error', 'No Facebook pages found.');
        }

        $instagramAccount = Http::get("https://graph.facebook.com/{$pageId}", [
            'fields' => 'instagram_business_account',
            'access_token' => $token,
        ])->json();

        $igUserId = $instagramAccount['instagram_business_account']['id'] ?? null;

        if (!$igUserId) {
            return redirect()->route('instagram.index')->with('error', 'No Instagram Business account linked.');
        }

        return redirect()->route('instagram.fetch', ['id' => $igUserId, 'token' => $token]);
    }

    /**
     * Step 4: Fetch Instagram Media and Save to DB.
     */
    public function fetch(Request $request)
    {
        $igUserId = $request->get('id');
        $token = $request->get('token');

        $media = Http::get("https://graph.facebook.com/{$igUserId}/media", [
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

        return redirect()->route('instagram.index')->with('success', 'Instagram media imported successfully.');
    }

    /**
     * Step 5: Show all imported Instagram media.
     */
    public function index()
    {
        $user = Auth::user();
        $images = InstagramImage::where('user_id', $user->id)->latest()->get();

        return view('instagram.index', compact('images'));
    }
}
