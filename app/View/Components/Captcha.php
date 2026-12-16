<?php

namespace App\View\Components;

use App\Services\CaptchaService;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Captcha extends Component
{
    public string $provider;

    public string $siteKey = '';

    public string $token = '';

    public string $question = '';

    public function __construct()
    {
        $this->provider = CaptchaService::provider();
    }

    public function render(): View|string
    {
        if (! CaptchaService::enabled()) {
            return '';
        }

        if ($this->provider === 'math') {
            $challenge = CaptchaService::createMathChallenge();
            $this->token = $challenge['token'];
            $this->question = $challenge['question'];
        } else {
            $this->siteKey = CaptchaService::siteKey($this->provider);
        }

        return view('components.captcha');
    }
}
