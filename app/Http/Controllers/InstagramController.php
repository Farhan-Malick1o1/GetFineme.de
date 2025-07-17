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
     * Build Facebook provider directly with hardcoded keys or .env
     */
    private function getFacebookProvider(): FacebookProvider
    {
        $config = [
            'client_id' =>  '1143784744454454',
            'client_secret' => '77ddf507045b78341cb008d15049b532',
            'redirect' => 'https://localhost:8000/auth/instagram/callback',
        ];

        return Socialite::buildProvider(FacebookProvider::class, $config);
    }

    /**
     * Step 1: Redirect to Facebook (Instagram Business API)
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
                'pages_manage_metadata'
            ])
            ->redirect();
    }

    /**
     * Step 2: Handle OAuth callback
     */
    public function handleFacebookCallback()
    {
        try {
            $user = $this->getFacebookProvider()->stateless()->user();
            $accessToken = $user->token;

            return redirect()->route('instagram.import', ['token' => $accessToken]);
        } catch (\Exception $e) {
            return redirect()->route('instagram.index')->with('error', 'Facebook login failed: ' . $e->getMessage());
        }
    }

    /**
     * Step 3: Import Instagram Business Account
     */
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

    /**
     * Step 4: Fetch Instagram media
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
     * Show Instagram media
     */
    public function index()
    {
        $user = Auth::user();
        $images = InstagramImage::where('user_id', $user->id)->latest()->get();

        return view('instagram.index', compact('images'));
    }
}
