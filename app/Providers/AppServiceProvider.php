<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
//use Illuminate\Support\Facades\Validator;
//use ReCaptcha\ReCaptcha;
use Illuminate\Support\Facades\View;
use App\Models\Language;
use App\Models\ThemeManagement;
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

        /*Validator::extend('recaptcha', function ($attribute, $value, $parameters, $validator) {
            $recaptcha = new ReCaptcha(config('services.recaptcha.secret'));
            $response = $recaptcha->verify($value, $_SERVER['REMOTE_ADDR']);
            return $response->isSuccess();
        });*/
        
     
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
