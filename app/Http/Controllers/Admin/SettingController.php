<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    /**
     * Editable setting keys with their validation rules.
     *
     * @return array<string, array{group: string, rules: array<int, mixed>, type?: string}>
     */
    public static function fields(): array
    {
        return [
            // General
            'site_name' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:191']],
            'site_tagline' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:191']],
            'contact_email' => ['group' => 'general', 'rules' => ['nullable', 'email', 'max:191']],
            'contact_phone' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:60']],
            'contact_phone_raw' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:60']],
            'contact_address' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:500']],
            'office_hours' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:500']],
            'instagram_url' => ['group' => 'general', 'rules' => ['nullable', 'url', 'max:500']],
            'youtube_url' => ['group' => 'general', 'rules' => ['nullable', 'url', 'max:500']],
            'map_embed_url' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:2000']],
            'gallery_external_url' => ['group' => 'general', 'rules' => ['nullable', 'url', 'max:500']],
            'footer_description' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:1000']],
            'footer_copyright' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:191']],
            'footer_credit' => ['group' => 'general', 'rules' => ['nullable', 'string', 'max:191']],

            // SEO
            'default_meta_title' => ['group' => 'seo', 'rules' => ['nullable', 'string', 'max:191']],
            'default_meta_description' => ['group' => 'seo', 'rules' => ['nullable', 'string', 'max:2000']],
            'default_meta_keywords' => ['group' => 'seo', 'rules' => ['nullable', 'string', 'max:2000']],
            'default_og_image' => ['group' => 'seo', 'rules' => ['nullable', 'string', 'max:191']],
            'default_robots' => ['group' => 'seo', 'rules' => ['nullable', 'string', 'max:191']],
            'google_analytics_id' => ['group' => 'seo', 'rules' => ['nullable', 'string', 'max:100']],
            'head_scripts' => ['group' => 'seo', 'rules' => ['nullable', 'string', 'max:20000']],
            'body_scripts' => ['group' => 'seo', 'rules' => ['nullable', 'string', 'max:20000']],
            'robots_txt' => ['group' => 'seo', 'rules' => ['nullable', 'string', 'max:5000']],

            // Payments
            'paystack_enabled' => ['group' => 'payments', 'type' => 'bool', 'rules' => ['nullable']],
            'paystack_public_key' => ['group' => 'payments', 'rules' => ['nullable', 'string', 'max:191']],
            'paystack_secret_key' => ['group' => 'payments', 'type' => 'secret', 'rules' => ['nullable', 'string', 'max:191']],
            'paystack_currency' => ['group' => 'payments', 'rules' => ['nullable', 'string', 'max:10']],
            'donation_preset_amounts' => ['group' => 'payments', 'rules' => ['nullable', 'string', 'max:191']],
            'bank_name' => ['group' => 'payments', 'rules' => ['nullable', 'string', 'max:191']],
            'bank_account_name' => ['group' => 'payments', 'rules' => ['nullable', 'string', 'max:191']],
            'bank_account_number' => ['group' => 'payments', 'rules' => ['nullable', 'string', 'max:60']],
            'bank_instructions' => ['group' => 'payments', 'rules' => ['nullable', 'string', 'max:2000']],

            // Captcha
            'captcha_enabled' => ['group' => 'captcha', 'type' => 'bool', 'rules' => ['nullable']],
            'captcha_provider' => ['group' => 'captcha', 'rules' => ['nullable', Rule::in(['math', 'recaptcha', 'turnstile', 'hcaptcha'])]],
            'captcha_recaptcha_site_key' => ['group' => 'captcha', 'rules' => ['nullable', 'string', 'max:191']],
            'captcha_recaptcha_secret_key' => ['group' => 'captcha', 'type' => 'secret', 'rules' => ['nullable', 'string', 'max:191']],
            'captcha_turnstile_site_key' => ['group' => 'captcha', 'rules' => ['nullable', 'string', 'max:191']],
            'captcha_turnstile_secret_key' => ['group' => 'captcha', 'type' => 'secret', 'rules' => ['nullable', 'string', 'max:191']],
            'captcha_hcaptcha_site_key' => ['group' => 'captcha', 'rules' => ['nullable', 'string', 'max:191']],
            'captcha_hcaptcha_secret_key' => ['group' => 'captcha', 'type' => 'secret', 'rules' => ['nullable', 'string', 'max:191']],

            // Sitemap
            'sitemap_enabled' => ['group' => 'sitemap', 'type' => 'bool', 'rules' => ['nullable']],
        ];
    }

    public function index(Request $request): View
    {
        $values = [];
        foreach (array_keys(static::fields()) as $key) {
            $values[$key] = (string) setting($key, '');
        }

        $tab = (string) $request->query('tab', 'general');

        return view('admin.settings.index', [
            'values' => $values,
            'fields' => static::fields(),
            'tab' => in_array($tab, ['general', 'seo', 'payments', 'captcha', 'sitemap'], true) ? $tab : 'general',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = static::fields();
        $rules = [];
        $attributes = [];

        foreach ($fields as $key => $config) {
            if (($config['type'] ?? null) === 'bool') {
                continue;
            }
            $rules[$key] = $config['rules'];
            $attributes[$key] = str_replace('_', ' ', $key);
        }

        $validated = $request->validate($rules, [], $attributes);

        foreach ($fields as $key => $config) {
            $type = $config['type'] ?? 'text';

            if ($type === 'bool') {
                if (! $request->has($key)) {
                    continue;
                }
                Setting::setValue($key, $request->boolean($key) ? '1' : '0', $config['group']);
                continue;
            }

            if ($type === 'secret') {
                if ($request->boolean('clear_'.$key)) {
                    Setting::setValue($key, '', $config['group']);
                } elseif ($request->filled($key)) {
                    Setting::setValue($key, (string) $request->input($key), $config['group']);
                }
                continue;
            }

            if (! $request->exists($key)) {
                continue;
            }

            Setting::setValue($key, (string) ($validated[$key] ?? ''), $config['group']);
        }

        Setting::flushCache();

        $tab = (string) $request->input('active_tab', 'general');

        return redirect()
            ->route('admin.settings.index', ['tab' => $tab])
            ->with('success', 'Settings saved.');
    }
}
