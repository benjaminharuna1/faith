<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $seo = $seo ?? seo_for($pageKey ?? 'home');
        $siteName = setting('site_name', 'Faith & Fun Global Foundation');
        $ig = setting('instagram_url', '');
        $yt = setting('youtube_url', '');
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'NGO',
                    '@id' => url('/').'#organization',
                    'name' => $siteName,
                    'url' => url('/'),
                    'logo' => asset('images/logo.png'),
                    'description' => setting('default_meta_description'),
                    'email' => setting('contact_email'),
                    'telephone' => setting('contact_phone_raw'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Number 1, Koinonia Avenue, Katampe Extension',
                        'addressLocality' => 'Abuja',
                        'addressRegion' => 'FCT',
                        'addressCountry' => 'NG',
                    ],
                    'sameAs' => array_values(array_filter([$ig, $yt])),
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/').'#website',
                    'url' => url('/'),
                    'name' => $siteName,
                    'publisher' => ['@id' => url('/').'#organization'],
                ],
            ],
        ];
    @endphp

    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    @if (! empty($seo['keywords']))
        <meta name="keywords" content="{{ $seo['keywords'] }}">
    @endif
    <meta name="author" content="{{ $siteName }}">
    <meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:image" content="{{ $seo['og_image'] }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['description'] }}">
    <meta name="twitter:image" content="{{ $seo['og_image'] }}">

    <link rel="icon" type="image/png" sizes="512x512" href="/images/favicon.png">
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/site.css">

    @if ($gaId = setting('google_analytics_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($gaId) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($gaId));
        </script>
    @endif

    {!! setting('head_scripts', '') !!}

    @if (\App\Services\CaptchaService::enabled())
        @if (\App\Services\CaptchaService::provider() === 'recaptcha')
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        @elseif (\App\Services\CaptchaService::provider() === 'turnstile')
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @elseif (\App\Services\CaptchaService::provider() === 'hcaptcha')
            <script src="https://js.hcaptcha.com/1/api.js" async defer></script>
        @endif
    @endif

    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</head>
<body>
    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    @include('partials.flash')

    <div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Image preview">
        <button type="button" class="lightbox-close" data-lightbox-close aria-label="Close image preview">&times;</button>
        <img src="" alt="">
        <p class="lightbox-caption"></p>
    </div>

    <script src="/js/site.js"></script>
    {!! setting('body_scripts', '') !!}
</body>
</html>
