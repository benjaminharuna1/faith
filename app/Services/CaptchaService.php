<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CaptchaService
{
    public static function enabled(): bool
    {
        return setting_enabled('captcha_enabled', true);
    }

    public static function provider(): string
    {
        $provider = setting('captcha_provider', 'math');

        return in_array($provider, ['math', 'recaptcha', 'turnstile', 'hcaptcha'], true) ? $provider : 'math';
    }

    public static function siteKey(string $provider): string
    {
        return (string) setting('captcha_'.$provider.'_site_key', '');
    }

    /**
     * Create an internal (math) challenge and store the expected answer in the session.
     *
     * @return array{token: string, question: string}
     */
    public static function createMathChallenge(): array
    {
        $a = random_int(1, 12);
        $b = random_int(1, 12);
        $token = Str::random(24);

        session()->put('captcha.'.$token, [
            'answer' => $a + $b,
            'expires' => now()->addMinutes(15)->timestamp,
        ]);

        return [
            'token' => $token,
            'question' => $a.' + '.$b,
        ];
    }

    public static function verify(Request $request): bool
    {
        if (trim((string) $request->input('website', '')) !== '') {
            return false;
        }

        if (! static::enabled()) {
            return true;
        }

        $provider = static::provider();

        if ($provider === 'math') {
            return static::verifyMath($request);
        }

        return static::verifyRemote($request, $provider);
    }

    protected static function verifyMath(Request $request): bool
    {
        $token = (string) $request->input('captcha_token', '');
        $answer = $request->input('captcha_answer');

        if ($token === '' || $answer === null) {
            return false;
        }

        $stored = session()->pull('captcha.'.$token);

        if (! is_array($stored) || ($stored['expires'] ?? 0) < now()->timestamp) {
            return false;
        }

        return (string) $stored['answer'] === trim((string) $answer);
    }

    protected static function verifyRemote(Request $request, string $provider): bool
    {
        $config = match ($provider) {
            'recaptcha' => [
                'secret' => (string) setting('captcha_recaptcha_secret_key', ''),
                'input' => 'g-recaptcha-response',
                'url' => 'https://www.google.com/recaptcha/api/siteverify',
            ],
            'turnstile' => [
                'secret' => (string) setting('captcha_turnstile_secret_key', ''),
                'input' => 'cf-turnstile-response',
                'url' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
            ],
            'hcaptcha' => [
                'secret' => (string) setting('captcha_hcaptcha_secret_key', ''),
                'input' => 'hcaptcha-response',
                'url' => 'https://hcaptcha.com/siteverify',
            ],
        };

        $token = (string) $request->input($config['input'], '');

        if ($token === '' || $config['secret'] === '') {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post($config['url'], [
                    'secret' => $config['secret'],
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]);

            if (! $response->successful()) {
                return false;
            }

            $data = $response->json();

            return (bool) ($data['success'] ?? false);
        } catch (\Throwable $e) {
            Log::warning('Captcha verification failed', ['provider' => $provider, 'error' => $e->getMessage()]);

            return false;
        }
    }
}
