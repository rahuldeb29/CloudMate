<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- PRIMARY SEO -->
    <title>@yield('title', 'CloudMate | Hosting in India')</title>

    <meta name="description"
        content="@yield('meta_description', 'Reliable hosting solutions in India from CloudMate.')">

    <meta name="robots"
        content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">

    <meta name="googlebot" content="index, follow">

    <link rel="canonical" href="@yield('canonical', url()->current())">

    <meta name="author" content="CloudMate">
    <meta name="application-name" content="CloudMate">
    <meta name="theme-color" content="#ffffff">

    <!-- OPEN GRAPH -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CloudMate">
    <meta property="og:locale" content="en_IN">

    <meta property="og:title" content="@yield('og_title', 'CloudMate')">

    <meta property="og:description" content="@yield('og_description', 'Reliable hosting solutions in India.')">

    <meta property="og:url" content="@yield('og_url', url()->current())">

    <!-- TWITTER / X -->
    <meta name="twitter:card" content="summary">

    <meta name="twitter:title" content="@yield('twitter_title', 'CloudMate')">

    <meta name="twitter:description" content="@yield('twitter_description', 'Reliable hosting solutions in India.')">

    <!-- PAGE-SPECIFIC SEO AND STRUCTURED DATA -->
    @stack('seo')

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- SITE-WIDE CSS: brand colours first, then navbar/shared styles, then footer -->
    <link rel="stylesheet" href="{{ asset('assets/css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
        }
    </style>

    <!-- PAGE AND SECTION CSS (pushed by each page/component) -->

    @stack('styles')

    @livewireStyles

</head>

<body>

    <!-- NAVBAR -->
    @include('components.navbar')

    <!-- PAGE CONTENT -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('components.footer')

    <!-- NAVBAR JAVASCRIPT -->
    <script src="{{ asset('assets/js/navbar.js') }}" defer></script>

    @livewireScripts

    @stack('scripts')

</body>

</html>