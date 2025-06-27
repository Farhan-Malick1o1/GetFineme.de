<?php

namespace App\Providers;

use App\Models\Language;
//use Illuminate\Support\Facades\Validator;
//use ReCaptcha\ReCaptcha;
use App\Models\ThemeManagement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Illuminate\Support\Facades\Blade;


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

//       View::composer('*', function ($view) {
//     $currentLocale = app()->getLocale();

//     $tr = new GoogleTranslate($currentLocale);

//     $view->with([
//         'tr' => $tr,
//         'currentLocale' => $currentLocale,
//     ]);
// });

Blade::directive('translate', function ($expression) {
        return "<?php echo (new \Stichoza\GoogleTranslate\GoogleTranslate(app()->getLocale()))->translate($expression); ?>";
    });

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
