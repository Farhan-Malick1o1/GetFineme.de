<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use App\Models\PartnerCategory; // Import the PartnerCategory model

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    protected $namespace = 'App\\Http\\Controllers';
    protected $admin_namespace = 'App\\Http\\Controllers\Admin'; //all admin controller will be load from this Admin controllers folder

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        // parent::boot();

        // Route::bind('partner_categories', function ($value) {
        //     $locale = app()->getLocale();
          
        //     return PartnerCategory::whereJsonContains("translations->$locale->slug", $value)
        //            ->orWhere('cat_slug', $value)
        //            ->firstOrFail();
        // });

        $this->configureRateLimiting();


        $this->routes(function () {

            //need to modify it by session
            $locale = 'en';
            if (! in_array($locale, ['en', 'de'])) {
                abort(400);
            }

            App::setLocale($locale);


            Route::prefix('api')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware('admin')
                ->prefix('admin')
                ->namespace($this->admin_namespace)
                ->group(base_path('routes/admin.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));


        });


    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });
    }

}
