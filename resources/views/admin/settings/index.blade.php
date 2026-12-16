@extends('admin.layout')

@section('title', 'Settings')

@section('content')
    @php
        $tabs = [
            'general' => 'General & Contact',
            'seo' => 'SEO & Scripts',
            'payments' => 'Donations & Paystack',
            'captcha' => 'Captcha & Forms',
            'sitemap' => 'Sitemap',
        ];
        $groupFields = array_filter($fields, fn ($config) => $config['group'] === $tab);
        $textareaKeys = ['contact_address', 'office_hours', 'footer_description', 'default_meta_description', 'default_meta_keywords', 'bank_instructions', 'head_scripts', 'body_scripts', 'robots_txt'];
        $urlKeys = ['instagram_url', 'youtube_url', 'gallery_external_url'];
        $labels = [
            'site_name' => 'Site Name',
            'site_tagline' => 'Site Tagline',
            'contact_email' => 'Contact Email',
            'contact_phone' => 'Contact Phone (display)',
            'contact_phone_raw' => 'Contact Phone (tel: link)',
            'contact_address' => 'Office Address',
            'office_hours' => 'Office Hours',
            'instagram_url' => 'Instagram URL',
            'youtube_url' => 'YouTube URL',
            'map_embed_url' => 'Google Maps Embed URL',
            'gallery_external_url' => 'External Gallery URL ("View More")',
            'footer_description' => 'Footer Description',
            'footer_copyright' => 'Footer Copyright Text',
            'footer_credit' => 'Footer Credit Text',
            'default_meta_title' => 'Default Meta Title',
            'default_meta_description' => 'Default Meta Description',
            'default_meta_keywords' => 'Default Meta Keywords',
            'default_og_image' => 'Default OG / Social Image',
            'default_robots' => 'Default Robots Directive',
            'google_analytics_id' => 'Google Analytics Measurement ID',
            'head_scripts' => 'Custom <head> Scripts / Tags',
            'body_scripts' => 'Custom Scripts Before </body>',
            'robots_txt' => 'robots.txt Content',
            'paystack_enabled' => 'Enable Paystack Online Payments',
            'paystack_public_key' => 'Paystack Public Key',
            'paystack_secret_key' => 'Paystack Secret Key',
            'paystack_currency' => 'Paystack Currency',
            'donation_preset_amounts' => 'Donation Preset Amounts',
            'bank_name' => 'Bank Name',
            'bank_account_name' => 'Bank Account Name',
            'bank_account_number' => 'Bank Account Number',
            'bank_instructions' => 'Bank Transfer Instructions',
            'captcha_enabled' => 'Enable Captcha on Forms',
            'captcha_provider' => 'Captcha Provider',
            'captcha_recaptcha_site_key' => 'reCAPTCHA Site Key',
            'captcha_recaptcha_secret_key' => 'reCAPTCHA Secret Key',
            'captcha_turnstile_site_key' => 'Cloudflare Turnstile Site Key',
            'captcha_turnstile_secret_key' => 'Cloudflare Turnstile Secret Key',
            'captcha_hcaptcha_site_key' => 'hCaptcha Site Key',
            'captcha_hcaptcha_secret_key' => 'hCaptcha Secret Key',
            'sitemap_enabled' => 'Enable XML Sitemap',
        ];
        $hints = [
            'contact_address' => 'Use line breaks to split the address across lines.',
            'office_hours' => 'One line per entry, e.g. Monday - Friday: 9:00 AM - 5:00 PM',
            'contact_phone_raw' => 'Used for tel: links. Digits with country code, e.g. +2348069622668',
            'map_embed_url' => 'Paste the src URL from a Google Maps embed (Share &rarr; Embed a map). Leave blank to show the static map image.',
            'donation_preset_amounts' => 'Comma-separated preset amounts, e.g. 5000,10000,25000,50000,100000',
            'google_analytics_id' => 'e.g. G-XXXXXXXXXX. Leave blank to disable.',
            'head_scripts' => 'Analytics, verification tags, or other scripts placed before </head>.',
            'body_scripts' => 'Scripts placed before </body> on every public page.',
            'robots_txt' => 'Served at /robots.txt. A Sitemap line is appended automatically when the sitemap is enabled.',
            'default_og_image' => 'Path like /images/og-image.jpg or a full https:// URL.',
            'robots_txt_note' => '',
        ];
        $secretPlaceholders = [
            'paystack_secret_key' => 'Leave blank to keep the current secret key',
            'captcha_recaptcha_secret_key' => 'Leave blank to keep the current secret key',
            'captcha_turnstile_secret_key' => 'Leave blank to keep the current secret key',
            'captcha_hcaptcha_secret_key' => 'Leave blank to keep the current secret key',
        ];
    @endphp

    <div class="tabs">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('admin.settings.index', ['tab' => $key]) }}" class="{{ $tab === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="form-grid">
        @csrf
        @method('PUT')
        <input type="hidden" name="active_tab" value="{{ $tab }}">

        <div class="card">
            <div class="card-header">
                <h2>{{ $tabs[$tab] }}</h2>
            </div>
            <div class="card-body">
                @if ($tab === 'payments')
                    <div class="help-box" style="margin-bottom:18px;">
                        <strong>Paystack setup:</strong> Enter your Paystack public and secret keys (found in your Paystack dashboard under Settings &rarr; API Keys &amp; Webhooks), enable Paystack payments, and set your webhook URL in Paystack to:
                        <span class="mono">{{ route('payments.paystack.webhook') }}</span>.
                        Donations paid via Paystack are confirmed automatically on callback and through the webhook.
                    </div>
                @elseif ($tab === 'captcha')
                    <div class="help-box" style="margin-bottom:18px;">
                        <strong>Captcha:</strong> The built-in <em>Internal math challenge</em> works immediately with no keys. To use Google reCAPTCHA v2, Cloudflare Turnstile, or hCaptcha, choose the provider and enter its site key and secret key. Captcha is applied to all contact and donation forms.
                    </div>
                @elseif ($tab === 'sitemap')
                    <div class="help-box" style="margin-bottom:18px;">
                        <strong>XML Sitemap:</strong> When enabled, the sitemap is served at <a href="{{ route('sitemap') }}" target="_blank" rel="noopener" style="color:var(--a-orange);font-weight:600;">/sitemap.xml</a> and robots.txt points search engines to it. Manage and add individual entries in the <a href="{{ route('admin.sitemap.index') }}" style="color:var(--a-orange);font-weight:600;">Sitemap manager</a>.
                    </div>
                @elseif ($tab === 'seo')
                    <div class="help-box" style="margin-bottom:18px;">
                        <strong>SEO:</strong> These are the global fallback meta tags. Edit per-page titles and descriptions in the <a href="{{ route('admin.seo.index') }}" style="color:var(--a-orange);font-weight:600;">SEO manager</a>.
                    </div>
                @endif

                <div class="form-grid cols-2">
                    @foreach ($groupFields as $key => $config)
                        @php
                            $type = $config['type'] ?? 'text';
                            $value = $values[$key] ?? '';
                            $label = $labels[$key] ?? ucwords(str_replace('_', ' ', $key));
                        @endphp

                        @if ($type === 'bool')
                            <div class="form-group span-full">
                                <span class="form-label">{{ $label }}</span>
                                <input type="hidden" name="{{ $key }}" value="0">
                                <label class="form-check">
                                    <input type="checkbox" name="{{ $key }}" value="1" @checked($value === '1')>
                                    {{ $label }}
                                </label>
                            </div>
                        @elseif ($type === 'secret')
                            <div class="form-group">
                                <label for="{{ $key }}" class="form-label">{{ $label }}</label>
                                <input id="{{ $key }}" type="password" name="{{ $key }}" value="" autocomplete="new-password" class="form-control" placeholder="{{ $secretPlaceholders[$key] ?? 'Leave blank to keep current value' }}">
                                @if ($value !== '')
                                    <label class="form-check" style="margin-top:4px;">
                                        <input type="checkbox" name="clear_{{ $key }}" value="1"> Clear saved value
                                    </label>
                                    <span class="form-hint">A value is currently saved.</span>
                                @else
                                    <span class="form-hint">No value saved yet.</span>
                                @endif
                                @error($key)<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        @elseif ($key === 'captcha_provider')
                            <div class="form-group">
                                <label for="{{ $key }}" class="form-label">{{ $label }}</label>
                                <select id="{{ $key }}" name="{{ $key }}" class="form-control">
                                    <option value="math" @selected($value === 'math')>Internal math challenge (no keys needed)</option>
                                    <option value="recaptcha" @selected($value === 'recaptcha')>Google reCAPTCHA v2 (checkbox)</option>
                                    <option value="turnstile" @selected($value === 'turnstile')>Cloudflare Turnstile</option>
                                    <option value="hcaptcha" @selected($value === 'hcaptcha')>hCaptcha</option>
                                </select>
                                <span class="form-hint">Switching providers takes effect immediately for all forms.</span>
                                @error($key)<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        @elseif (in_array($key, $textareaKeys, true))
                            <div class="form-group span-full">
                                <label for="{{ $key }}" class="form-label">{{ $label }}</label>
                                <textarea id="{{ $key }}" name="{{ $key }}" class="form-control {{ in_array($key, ['head_scripts', 'body_scripts']) ? 'code' : '' }}" style="{{ in_array($key, ['head_scripts', 'body_scripts']) ? 'min-height:150px;' : '' }}">{{ old($key, $value) }}</textarea>
                                @if (! empty($hints[$key]))
                                    <span class="form-hint">{!! $hints[$key] !!}</span>
                                @endif
                                @error($key)<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        @else
                            <div class="form-group {{ in_array($key, ['map_embed_url'], true) ? 'span-full' : '' }}">
                                <label for="{{ $key }}" class="form-label">{{ $label }}</label>
                                <input
                                    id="{{ $key }}"
                                    type="{{ $key === 'contact_email' ? 'email' : (in_array($key, $urlKeys, true) ? 'url' : 'text') }}"
                                    name="{{ $key }}"
                                    value="{{ old($key, $value) }}"
                                    class="form-control"
                                >
                                @if (! empty($hints[$key]))
                                    <span class="form-hint">{!! $hints[$key] !!}</span>
                                @endif
                                @error($key)<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;">
            <a href="{{ route('admin.settings.index', ['tab' => $tab]) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </div>
    </form>
@endsection
