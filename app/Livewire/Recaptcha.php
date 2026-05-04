<?php

namespace App\Livewire;

use Livewire\Component;

class Recaptcha extends Component
{
    public $token;

    protected $listeners = [
        'recaptchaResponse' => 'setToken',
        'resetCaptcha' => 'resetCaptcha'
    ];

    public function setToken($token)
    {
        $this->token = $token;

        // send token to parent component
        $this->dispatch('captchaUpdated', $token);
    }

    public function resetCaptcha()
    {
        $this->dispatch('resetCaptchaJs');
        $this->token = null;
    }

    public function render()
    {
        return view('livewire.recaptcha');
    }
}
