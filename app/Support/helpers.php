<?php

use App\Models\SeoMeta;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::getValue($key, $default);
    }
}

if (! function_exists('setting_enabled')) {
    function setting_enabled(string $key, bool $default = false): bool
    {
        $value = setting($key, $default ? '1' : '0');

        return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset($path);
    }
}

if (! function_exists('seo_for')) {
    /**
     * Resolve SEO meta for a page key with global defaults and optional overrides.
     *
     * @return array<string, string>
     */
    function seo_for(string $pageKey, array $overrides = []): array
    {
        $meta = SeoMeta::query()->where('page_key', $pageKey)->first();

        $defaults = [
            'title' => setting('default_meta_title', setting('site_name', 'Faith & Fun Global Foundation | Faith, Joy & Impact')),
            'description' => setting('default_meta_description', 'Faith & Fun Global Foundation is committed to nurturing faith, joy, and positive impact through community-focused initiatives, education, and outreach.'),
            'keywords' => setting('default_meta_keywords', 'children, nonprofit, Nigeria, faith-based, education, child welfare, SDG, community development, child safeguarding, youth empowerment'),
            'og_image' => media_url(setting('default_og_image', '/images/og-image.jpg')),
            'canonical' => url()->current(),
            'robots' => setting('default_robots', 'index, follow'),
        ];

        $resolved = $defaults;

        if ($meta) {
            foreach (['title', 'description', 'keywords', 'og_image', 'canonical_url', 'robots'] as $field) {
                $value = $meta->{$field};
                if ($value === null || $value === '') {
                    continue;
                }
                if ($field === 'og_image') {
                    $value = media_url($value);
                }
                $resolved[$field === 'canonical_url' ? 'canonical' : $field] = $value;
            }
        }

        foreach ($overrides as $key => $value) {
            if ($value !== null && $value !== '') {
                $resolved[$key] = $value;
            }
        }

        return $resolved;
    }
}

if (! function_exists('store_public_upload')) {
    function store_public_upload(UploadedFile $file, string $folder): string
    {
        $folder = trim($folder, '/');
        $directory = public_path('uploads/'.$folder);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = Str::random(24).'.'.strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $file->move($directory, $filename);

        return '/uploads/'.$folder.'/'.$filename;
    }
}

if (! function_exists('remove_public_upload')) {
    function remove_public_upload(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        if (Str::startsWith($path, '/uploads/')) {
            $full = public_path(ltrim($path, '/'));
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}
