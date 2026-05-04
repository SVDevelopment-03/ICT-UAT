<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait ValidatesCaptcha
{
    public $captcha;

    public function validateCaptcha()
    {
        if (!$this->captcha) {
            $this->addError('captcha', __('Please complete the reCAPTCHA challenge.'));
            return false;
        }

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret_key'),
            'response' => $this->captcha,
            'remoteip' => request()->ip(),
        ]);

        if (!data_get($response->json(), 'success')) {
            $this->addError('captcha', __('Captcha verification failed. Please try again.'));
            $this->resetCaptchaWidget();
            return false;
        }

        return true;
    }

    public function resetCaptchaWidget()
    {
        $this->captcha = null;
        $this->dispatch('reset-captcha');
    }
}
