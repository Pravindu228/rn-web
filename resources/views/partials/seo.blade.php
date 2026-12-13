{{--
    Search engine & social sharing metadata for every public page.
    Pages override with @section('title'), ('meta_description'), ('canonical'),
    ('og_type'), ('og_image'), ('robots') and push extra JSON-LD to @stack('structured_data').
--}}
@php
    $seo = config('seo');
    // yieldContent() returns escaped text (sections and defaults); decode once so {{ }} escapes exactly once.
    $section = fn ($name, $default) => trim(html_entity_decode($__env->yieldContent($name, $default), ENT_QUOTES | ENT_HTML5));
    $assetUrl = fn ($path) => asset(str_replace(' ', '%20', $path));
    $pageTitle = $section('title', $seo['name'] . ' | ' . $seo['tagline']);
    $pageDescription = preg_replace('/\s+/', ' ', $section('meta_description', $seo['description']));
    $canonical = $section('canonical', url()->current());
    $ogImage = $section('og_image', $assetUrl($seo['default_image']));
    $address = $seo['address'];

    $business = [
        '@context' => 'https://schema.org',
        '@type' => 'AutoDealer',
        '@id' => url('/') . '#business',
        'name' => $seo['name'],
        'alternateName' => $seo['alternate_names'],
        'description' => $seo['description'],
        'url' => url('/'),
        'logo' => $assetUrl($seo['logo']),
        'image' => $assetUrl($seo['default_image']),
        'telephone' => $seo['phone'],
        'email' => $seo['email'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $address['street'],
            'addressLocality' => $address['locality'],
            'addressRegion' => $address['region'],
            'addressCountry' => $address['country'],
        ],
        'openingHours' => $seo['opening_hours'],
        'areaServed' => ['@type' => 'Country', 'name' => $seo['area_served']],
        'contactPoint' => array_map(fn ($p) => [
            '@type' => 'ContactPoint',
            'telephone' => $p,
            'contactType' => 'sales',
            'areaServed' => 'LK',
            'availableLanguage' => ['English', 'Sinhala'],
        ], $seo['phones']),
    ];
    if (!empty($seo['social'])) {
        $business['sameAs'] = $seo['social'];
    }

    $website = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => url('/') . '#website',
        'name' => $seo['name'],
        'alternateName' => $seo['alternate_names'],
        'url' => url('/'),
        'publisher' => ['@id' => url('/') . '#business'],
    ];
@endphp
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
<meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1')">
<link rel="canonical" href="{{ $canonical }}">
<meta name="author" content="{{ $seo['name'] }}">
<meta name="theme-color" content="#0a0a0a">
<meta name="geo.region" content="{{ $seo['geo_region'] }}">
<meta name="geo.placename" content="{{ $address['locality'] }}, Sri Lanka">
@if($seo['google_site_verification'])
<meta name="google-site-verification" content="{{ $seo['google_site_verification'] }}">
@endif
@if($seo['bing_site_verification'])
<meta name="msvalidate.01" content="{{ $seo['bing_site_verification'] }}">
@endif

{{-- Open Graph (Facebook, WhatsApp) & Twitter --}}
<meta property="og:site_name" content="{{ $seo['name'] }}">
<meta property="og:locale" content="en_LK">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">

<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" href="{{ $assetUrl($seo['logo']) }}">

<script type="application/ld+json">{!! json_encode($business, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
<script type="application/ld+json">{!! json_encode($website, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@stack('structured_data')
