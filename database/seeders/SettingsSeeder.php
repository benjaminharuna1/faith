<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General & contact
            ['site_name', 'Faith & Fun Global Foundation', 'general'],
            ['site_tagline', 'Faith, Joy & Impact', 'general'],
            ['contact_email', 'hello@faithandfunglobalfoundation.org', 'general'],
            ['contact_phone', '+234 806 962 2668', 'general'],
            ['contact_phone_raw', '+2348069622668', 'general'],
            ['contact_address', "Number 1, Koinonia Avenue,\nKatampe Extension, FCT, Nigeria", 'general'],
            ['office_hours', "Monday - Friday: 9:00 AM - 5:00 PM\nSaturday: 10:00 AM - 2:00 PM", 'general'],
            ['instagram_url', 'https://www.instagram.com/faithandfunglobalfoundation', 'general'],
            ['youtube_url', 'https://youtube.com/@faithandfunwithladysandra?si=UFAiQAXgft3MzuHg', 'general'],
            ['map_embed_url', 'https://www.google.com/maps?q=Number%201%2C%20Koinonia%20Avenue%2C%20Katampe%20Extension%2C%20Abuja%2C%20Nigeria&output=embed', 'general'],
            ['gallery_external_url', 'https://faithandfunglobalfoundation.pixieset.com/', 'general'],
            ['footer_description', 'A faith-based, non-profit organisation dedicated to nurturing children\'s wellbeing, values, and life skills through joyful community programmes.', 'general'],
            ['footer_copyright', '© 2026 Faith and Fun Global Foundation. All rights reserved.', 'general'],
            ['footer_credit', 'for children everywhere', 'general'],

            // SEO defaults & scripts
            ['default_meta_title', 'Faith & Fun Global Foundation | Faith, Joy & Impact', 'seo'],
            ['default_meta_description', 'Faith & Fun Global Foundation is committed to nurturing faith, joy, and positive impact through community-focused initiatives, education, and outreach.', 'seo'],
            ['default_meta_keywords', 'children, nonprofit, Nigeria, faith-based, education, child welfare, SDG, community development, child safeguarding, youth empowerment', 'seo'],
            ['default_og_image', '/images/og-image.jpg', 'seo'],
            ['default_robots', 'index, follow', 'seo'],
            ['google_analytics_id', '', 'seo'],
            ['head_scripts', '', 'seo'],
            ['body_scripts', '', 'seo'],
            ['robots_txt', "User-agent: *\nAllow: /\nDisallow: /admin", 'seo'],

            // Payments & donations
            ['paystack_enabled', '0', 'payments'],
            ['paystack_public_key', '', 'payments'],
            ['paystack_secret_key', '', 'payments'],
            ['paystack_currency', 'NGN', 'payments'],
            ['donation_preset_amounts', '5000,10000,25000,50000,100000', 'payments'],
            ['bank_name', 'Example Bank', 'payments'],
            ['bank_account_name', 'Faith & Fun Global Foundation', 'payments'],
            ['bank_account_number', '0123456789', 'payments'],
            ['bank_instructions', "Please use your donation reference as the transfer narration and send proof of payment to hello@faithandfunglobalfoundation.org so we can confirm your gift.", 'payments'],

            // Captcha
            ['captcha_enabled', '1', 'captcha'],
            ['captcha_provider', 'math', 'captcha'],
            ['captcha_recaptcha_site_key', '', 'captcha'],
            ['captcha_recaptcha_secret_key', '', 'captcha'],
            ['captcha_turnstile_site_key', '', 'captcha'],
            ['captcha_turnstile_secret_key', '', 'captcha'],
            ['captcha_hcaptcha_site_key', '', 'captcha'],
            ['captcha_hcaptcha_secret_key', '', 'captcha'],

            // Sitemap
            ['sitemap_enabled', '1', 'sitemap'],
        ];

        foreach ($settings as [$key, $value, $group]) {
            Setting::query()->updateOrCreate(
                ['setting_key' => $key],
                ['setting_value' => $value, 'group' => $group]
            );
        }

        Setting::flushCache();
    }
}
