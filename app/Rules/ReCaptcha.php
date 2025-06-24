<?php
namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;
//use Illuminate\Contracts\Validation\ValidationRule;
//use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
class ReCaptcha implements Rule
{
    /*public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $gResponseToken = (string) $value;

        $response = Http::asForm()->post(
            '<https://www.google.com/recaptcha/api/siteverify>',
            ['secret' => env('RECAPTCHA_SECRET_KEY'), 'response' => $gResponseToken]
        );

        if (!json_decode($response->body(), true)['success']) {
            $fail('Invalid recaptcha');
        }
    }*/

    public function passes($attribute, $value)
    {
        $client = new Client();

        $response = $client->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'form_params' => [
                    'secret' => env('GOOGLE_RECAPTCHA_SECRET','6LfT5c0pAAAAAE1nmuADCznVFQuTcdgYHY9zMG2e'),
                    'response' => $value,
                ],
            ]
        );

        $body = json_decode((string)$response->getBody());
        return $body->success;
    }



    public function message()
    {
        return 'The google recaptcha is required.';
    }

    /*public static function validateRecaptcha($attribute, $value, $parameters, $validator)
    {
        $recaptcha = new self();
        return $recaptcha->passes($attribute, $value);
    }*/
}
