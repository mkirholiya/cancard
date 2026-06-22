<?php

namespace App\Rules\Frontend;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;

class RecaptchaRule implements Rule
{
    public function passes($attribute, $value)
    {
        $host = request()->getHost();
        if ($host === 'localhost' || $host === '127.0.0.1') {
            return true;
        }

        if (! $value) {
            return false;
        }

        $secret = env('RECAPTCHA_SECRET_KEY');
        info(json_encode(['secret'=>$secret,'value'=>$value]));
        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret' => $secret,
                'response' => $value,
                'remoteip' => request()->ip(),
            ]
        );
        info(json_encode($response->json()));

        return $response->json()['success'] ?? false;
    }

    public function message()
    {
        return 'Please confirm you are not a robot.';
    }
}
