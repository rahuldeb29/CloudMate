@php
    /*
    | SEO tags for every page. A page sets title, meta_description and (optionally)
    | robots, og_title, og_description, twitter_title, twitter_description.
    | Social tags fall back to the page's own title and description.
    | Yielded values are already HTML-escaped, so they are printed with {!! !!}.
    */
    $siteUrl = rtrim(config('cloudmate.site_url'), '/');
    $path = request()->path();
    $canonical = $siteUrl . ($path === '/' ? '/' : '/' . $path);
    // Near-identical pages (hosting by city) set 'canonical' to the page search engines should list.
    if ($__env->hasSection('canonical')) {
        $canonical = $siteUrl . trim($__env->yieldContent('canonical'));
    }

    $title = trim($__env->yieldContent('title', 'CloudMate | Hosting in India'));
    $description = trim($__env->yieldContent('meta_description', 'Reliable hosting solutions in India from CloudMate.'));
    $robots = trim($__env->yieldContent('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));
    $pick = fn (string $section, string $fallback) => $__env->hasSection($section) ? trim($__env->yieldContent($section)) : $fallback;

    // Page theme (config/theme.php): accent colour family and hero layout. Home has none.
    $theme = config('theme.pages.' . (request()->route()?->getName() ?? '-')) ?? config('theme.pages.' . $path);

    $shareImage = $siteUrl . '/assets/images/og-cloudmate.png';
    $indexable = ! str_contains($robots, 'noindex');

    // Site-wide structured data: who CloudMate is, plus a breadcrumb on inner pages.
    $organization = [
        '@type' => 'Organization',
        '@id' => $siteUrl . '/#organization',
        'name' => 'CloudMate',
        'url' => $siteUrl . '/',
        'logo' => $siteUrl . '/assets/images/cloudmate-logo-dark.png',
        'email' => config('cloudmate.support_email'),
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'customer support',
            'telephone' => config('cloudmate.support_phone'),
            'email' => config('cloudmate.support_email'),
            'areaServed' => 'IN',
            'availableLanguage' => ['English', 'Hindi'],
        ],
        'sameAs' => [config('cloudmate.trustpilot.url')],
    ];
    $graph = [
        $organization,
        [
            '@type' => 'WebSite',
            '@id' => $siteUrl . '/#website',
            'name' => 'CloudMate',
            'url' => $siteUrl . '/',
            'publisher' => ['@id' => $siteUrl . '/#organization'],
            'inLanguage' => 'en-IN',
        ],
        [
            '@type' => 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => html_entity_decode($title, ENT_QUOTES),
            'description' => html_entity_decode($description, ENT_QUOTES),
            'isPartOf' => ['@id' => $siteUrl . '/#website'],
            'inLanguage' => 'en-IN',
        ],
    ];
    if ($path !== '/' && $indexable) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl . '/'],
                // Page name = first part of the title, e.g. "VPS Hosting India".
                ['@type' => 'ListItem', 'position' => 2, 'name' => trim(explode('|', html_entity_decode($title, ENT_QUOTES))[0]), 'item' => $canonical],
            ],
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="en-IN">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- PRIMARY SEO -->
    <title>{!! $title !!}</title>

    <meta name="description" content="{!! $description !!}">

    <meta name="robots" content="{!! $robots !!}">

    <link rel="canonical" href="{{ $canonical }}">

    <meta name="author" content="CloudMate">
    <meta name="application-name" content="CloudMate">
    <meta name="theme-color" content="#ffffff">

    <!-- ICONS -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/icon-192.png') }}" sizes="192x192">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/apple-touch-icon.png') }}">

    <!-- OPEN GRAPH -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudMate">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="{!! $pick('og_title', $title) !!}">
    <meta property="og:description" content="{!! $pick('og_description', $description) !!}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="CloudMate – hosting in India">

    <!-- TWITTER / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{!! $pick('twitter_title', $pick('og_title', $title)) !!}">
    <meta name="twitter:description" content="{!! $pick('twitter_description', $pick('og_description', $description)) !!}">
    <meta name="twitter:image" content="{{ $shareImage }}">

    <!-- STRUCTURED DATA (site-wide) -->
    {{-- "@@context" is escaped: Blade has a directive of that name and would compile it to PHP. --}}
    <script type="application/ld+json">{!! json_encode(['@@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    <!-- PAGE-SPECIFIC SEO AND STRUCTURED DATA -->
    @stack('seo')

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @if ($theme)
        {{-- Theme fonts: display face for headings, monospace for technical details --}}
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @endif

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- SITE-WIDE CSS: brand colours first, then navbar/shared styles, then footer -->
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/tokens.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/footer.css') }}">
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
        }
    </style>

    <!-- PAGE AND SECTION CSS (pushed by each page/component) -->

    @stack('styles')

    @if ($theme || $path === '/')
        <!-- SCROLL REVEAL: home page and themed pages -->
        <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/reveal.css') }}">
    @endif
    @if ($theme)
        <!-- PAGE THEME (config/theme.php): accent colours, type, textures, hero layouts -->
        <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/theme.css') }}">
        <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/theme-sections.css') }}">
    @endif

    <!-- COMPARISON TABLES ON PHONES (plan picker, list tables as cards): compare-mobile.js -->
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/compare-mobile.css') }}">

    <!-- PHONE AND TABLET FIXES: must stay last so it can override the page CSS above -->
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/mobile.css') }}">

</head>

<body @if ($theme) class="cm-themed" data-family="{{ $theme['family'] }}" data-hero="{{ $theme['hero'] ?? 'split' }}" @endif>

    <!-- NAVBAR -->
    @include('components.navbar')

    <!-- PAGE CONTENT -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('components.footer')

    <!-- NAVBAR JAVASCRIPT -->
    <script src="{{ \App\Support\Asset::url('assets/js/navbar.js') }}" defer></script>

    <!-- COMPARISON TABLES ON PHONES: compare-mobile.css -->
    <script src="{{ \App\Support\Asset::url('assets/js/compare-mobile.js') }}" defer></script>

    {{-- Livewire is not loaded: no page uses a Livewire component. Add @livewireStyles in
         <head> and @livewireScripts here again if one is ever added. --}}

    @stack('scripts')

    @if ($theme)
        <script src="{{ \App\Support\Asset::url('assets/js/theme.js') }}" defer></script>
    @endif
    @if ($theme || $path === '/')
        <script src="{{ \App\Support\Asset::url('assets/js/reveal.js') }}" defer></script>
    @endif

    {{-- Live chat (config/cloudmate.php, 'tawk') --}}
    @if (config('cloudmate.tawk.enabled'))
        <script src="{{ config('cloudmate.tawk.src') }}" async charset="UTF-8" crossorigin="*"></script>
    @endif

</body>

</html>
