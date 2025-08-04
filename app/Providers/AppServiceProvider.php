<?php

namespace App\Providers;

use App\Models\Language;
//use Illuminate\Support\Facades\Validator;
//use ReCaptcha\ReCaptcha;
use App\Models\ThemeManagement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // \URL::forceScheme('https');
        /*Validator::extend(
            'recaptcha',
            'App\\Validators\\ReCaptcha@validate'
        );*/
        if (Session::has('locale')) {
        App::setLocale(Session::get('locale'));
             }
        /*Validator::extend('recaptcha', function ($attribute, $value, $parameters, $validator) {
            $recaptcha = new ReCaptcha(config('services.recaptcha.secret'));
            $response = $recaptcha->verify($value, $_SERVER['REMOTE_ADDR']);
            return $response->isSuccess();
        });*/

      View::composer('layout.app', function ($view) {
            $categories = DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
               $allowedCategories = ['Barbier', 'Friseure', 'Mobiler Friseur'];

            $view->with([
                'categories' => $categories,
                'allowedCategories' => $allowedCategories
            ]);
        });
        View::composer('*', function ($view) {
            $local = \App::getLocale();
            $language = Language::where('code', $local)->first();
            $footer = null;

            if ($language) {
                $footer = ThemeManagement::where('slug', 'footer-section')
                    ->where('language', $language->id)
                    ->first();

                if ($footer) {
                    $footer = json_decode($footer->data);
                }
            }

            $view->with('footer_section', $footer);
        });

    }
}
